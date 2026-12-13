<?php
require __DIR__ . '/../auth.php';
require_api_auth();
header('Content-Type: application/json; charset=utf-8');

const TICKET_STATES   = ['backlog', 'todo', 'progress', 'done', 'cancelled', 'minecraft'];
const TICKET_PRIOS    = ['urgent', 'high', 'medium', 'low', 'none'];
const TICKET_PROJECTS = ['SRV', 'WEB', 'STF'];

function fail($code, $message) {
    http_response_code($code);
    echo json_encode(['error' => $message]);
    exit;
}

function formatTicket(array $r) {
    return [
        'id'       => (int) $r['id'],
        'title'    => $r['title'],
        'desc'     => $r['description'],
        'state'    => $r['state'],
        'prio'     => $r['priority'],
        'project'  => $r['project'],
        'assignee' => $r['assignee'],
        'labels'   => $r['labels'] === ''
            ? []
            : array_values(array_filter(
                array_map('trim', explode(',', $r['labels'])),
                static fn($label) => $label !== ''
            )),
    ];
}

function fetchTicket($id) {
    $st = db()->prepare("SELECT * FROM project_tickets WHERE id = ?");
    $st->execute([$id]);
    $row = $st->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        fail(404, 'Ticket introuvable');
    }

    return formatTicket($row);
}

function readEnum($value, array $allowed, $label) {
    if (!is_string($value) || !in_array($value, $allowed, true)) {
        fail(400, $label . ' invalide');
    }
    return $value;
}

function readFields(array $in) {
    $title = trim((string) ($in['title'] ?? ''));
    if ($title === '' || mb_strlen($title) > 120) {
        fail(400, 'Titre invalide');
    }

    $assignee = trim((string) ($in['assignee'] ?? ''));
    if (mb_strlen($assignee) > 32) {
        fail(400, 'Pseudo trop long');
    }

    $labels = [];
    foreach ((array) ($in['labels'] ?? []) as $label) {
        $label = trim(str_replace(',', '', (string) $label));
        if ($label !== '' && mb_strlen($label) <= 24 && !in_array($label, $labels, true)) {
            $labels[] = $label;
        }
    }

    return [
        'title'       => $title,
        'description' => mb_substr(trim((string) ($in['desc'] ?? '')), 0, 5000),
        'state'       => readEnum($in['state'] ?? 'todo', TICKET_STATES, 'État'),
        'priority'    => readEnum($in['prio'] ?? 'none', TICKET_PRIOS, 'Priorité'),
        'project'     => readEnum($in['project'] ?? '', TICKET_PROJECTS, 'Projet'),
        'assignee'    => $assignee,
        'labels'      => implode(',', array_slice($labels, 0, 8)),
    ];
}

try {
    db()->exec(
        "CREATE TABLE IF NOT EXISTS project_tickets (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(120) NOT NULL,
            description TEXT NOT NULL,
            state VARCHAR(16) NOT NULL DEFAULT 'todo',
            priority VARCHAR(16) NOT NULL DEFAULT 'none',
            project VARCHAR(8) NOT NULL,
            assignee VARCHAR(32) NOT NULL DEFAULT '',
            labels VARCHAR(255) NOT NULL DEFAULT '',
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_project_state (project, state)
        )"
    );

    $method = $_SERVER['REQUEST_METHOD'];

    // Liste des tickets
    if ($method === 'GET') {
        $rows = db()->query("SELECT * FROM project_tickets ORDER BY id ASC")
                    ->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(array_map('formatTicket', $rows));
        exit;
    }

    if ($method !== 'POST') {
        fail(405, 'Méthode non autorisée');
    }

    $in = json_decode(file_get_contents('php://input'), true);
    if (!is_array($in)) {
        fail(400, 'Requête invalide');
    }

    $action = $in['action'] ?? '';
    $id = (int) ($in['id'] ?? 0);

    if ($action === 'create') {
        $f = readFields($in);
        $st = db()->prepare(
            "INSERT INTO project_tickets (title, description, state, priority, project, assignee, labels)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $st->execute([
            $f['title'], $f['description'], $f['state'], $f['priority'],
            $f['project'], $f['assignee'], $f['labels'],
        ]);
        echo json_encode(fetchTicket((int) db()->lastInsertId()));
        exit;
    }

    if ($id <= 0) {
        fail(400, 'Identifiant invalide');
    }

    if ($action === 'update') {
        fetchTicket($id); // 404 si inexistant
        $f = readFields($in);
        $st = db()->prepare(
            "UPDATE project_tickets
             SET title = ?, description = ?, state = ?, priority = ?, project = ?, assignee = ?, labels = ?
             WHERE id = ?"
        );
        $st->execute([
            $f['title'], $f['description'], $f['state'], $f['priority'],
            $f['project'], $f['assignee'], $f['labels'], $id,
        ]);
        echo json_encode(fetchTicket($id));
        exit;
    }

    // Changement d'état seul (glisser-déposer)
    if ($action === 'state') {
        fetchTicket($id);
        $state = readEnum($in['state'] ?? '', TICKET_STATES, 'État');
        $st = db()->prepare("UPDATE project_tickets SET state = ? WHERE id = ?");
        $st->execute([$state, $id]);
        echo json_encode(fetchTicket($id));
        exit;
    }

    if ($action === 'project') {
        fetchTicket($id);
        $project = readEnum($in['project'] ?? '', TICKET_PROJECTS, 'Projet');
        $st = db()->prepare("UPDATE project_tickets SET project = ? WHERE id = ?");
        $st->execute([$project, $id]);
        echo json_encode(fetchTicket($id));
        exit;
    }

    if ($action === 'delete') {
        fetchTicket($id);
        $st = db()->prepare("DELETE FROM project_tickets WHERE id = ?");
        $st->execute([$id]);
        echo json_encode(['deleted' => $id]);
        exit;
    }

    fail(400, 'Action inconnue');

} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Erreur serveur']);
}