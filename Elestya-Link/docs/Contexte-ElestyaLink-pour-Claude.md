# Contexte projet — ElestyaLink

Résumé destiné à une autre instance d’assistant qui doit travailler sur ce dépôt.

## Projet

ElestyaLink est un plugin Minecraft **Paper 1.21.11**, écrit en Java 21. Il fait le lien entre le serveur Elestya, le plugin **ElestyaCore** et une base SQL partagée. ElestyaCore est une dépendance obligatoire. Au démarrage, ElestyaLink charge sa configuration, vérifie ElestyaCore, ouvre la connexion SQL, initialise ses services, commandes, écouteurs et tâches périodiques. Il se désactive si ElestyaCore ou la base est indisponible.

Points d’entrée :

- `src/main/java/org/elestya/plugins/ElestyaLink.java` : cycle de vie, services, commandes et tâches.
- `src/main/resources/plugin.yml` : commandes, permissions et dépendance.
- `src/main/resources/config.yml` : connexion SQL et fréquences.

## Fonctions présentes

### Suggestions en jeu

- `/suggestion <message>` enregistre un ticket dans `project_tickets` avec projet `SRV`, état initial `backlog` et pseudo comme titre.
- Limite : 1 000 caractères. Délai anti-spam : 60 secondes entre envois réussis (stocké en mémoire, donc réinitialisé au redémarrage).
- Un rappel cliquable est diffusé selon `delay.broadcast` (10 minutes par défaut).
- Les joueurs reconnus comme staff par `ElestyaCore` peuvent utiliser `/suggestion list`, `/suggestion show <id>` et `/suggestion view <pseudo>` (20 derniers résultats maximum pour un pseudo).
- Le staff reçoit des notifications ; les tickets consultés sont suivis par membre du staff.
- La table `project_tickets` est attendue par le code : confirmer qu’elle existe et que son schéma est compatible.

### Données synchronisées vers SQL

- `players` : UUID, pseudo, présence et dates de connexion.
- `player_sessions` : connexions, déconnexions et durée ; actualisation chaque minute, récupération des sessions ouvertes lors d’un redémarrage.
- `players_economy` : solde lu depuis ElestyaCore.
- `players_rank_history` : ajoute le grade courant à chaque synchronisation ; des doublons identiques peuvent donc s’accumuler.
- `players_jobs` : niveaux et prestige des métiers.
- `guild_members` : miroir des guildes lu depuis `clans.yml` d’ElestyaCore, remplacé toutes les deux minutes.
- Les synchronisations économie, grade et métiers tournent toutes les 30 secondes par défaut (`delay.job`).

### Discord et sanctions : limites à garder en tête

- `DiscordService` contient le mécanisme de création de code de liaison (valable 10 minutes), stockage SQL et détection périodique de la validation par le bot.
- **Limite actuelle :** `/discordlink` est déclaré dans `plugin.yml` et sa classe `DiscordLinkCommand` existe, mais `ElestyaLink.registerCommands()` ne lui attribue pas d’exécuteur. Le parcours n’est donc pas correctement activé en jeu.
- `SanctionService` crée une table et permet d’ajouter une sanction en interne, mais aucune commande ou interface staff n’expose cette gestion.
- `PlayerEconomyHistoryService` sait créer une table et enregistrer une transaction, mais aucun appel d’enregistrement de transaction n’est actuellement visible dans le flux de synchronisation décrit ici.

## `CommandVisibilityFix.java`

Écoute `PlayerCommandSendEvent` à priorité `HIGHEST`. ElestyaCore retire des commandes de la liste envoyée aux joueurs non-staff ; ce listener y réajoute `suggestion` et `discordlink` lorsque le joueur possède respectivement `elestya.suggestion` ou `elestya.discordlink`.

Ce code corrige **la visibilité côté client uniquement** : il ne donne pas l’autorisation d’exécuter une commande. Les deux permissions sont déclarées par défaut à `true` dans `plugin.yml`. Le listener est enregistré dans `ElestyaLink.registerListeners()`.

## Configuration et exploitation

`config.yml` contient `connection.host`, `connection.port`, `connection.username`, `connection.password`, `connection.db`, ainsi que :

- `delay.broadcast` : minutes entre rappels de suggestion (10 par défaut) ;
- `delay.discord` : période de vérification de liaison (10 secondes par défaut ; première vérification après 5 secondes) ;
- `delay.job` : secondes entre synchronisations économie/grades/métiers (30 par défaut).

Les tables sont créées par les services, mais la base doit être configurée et accessible. Certaines opérations utilisent des tâches asynchrones. Vérifier soigneusement l’accès aux API Bukkit/Paper depuis ces tâches avant de modifier les synchronisations.

## Instructions utiles pour poursuivre le développement

1. Lire le code et le `plugin.yml` avant de supposer qu’une commande déclarée est effectivement raccordée.
2. Distinguer les fonctions réellement utilisables, les services internes et les tables préparées sans interface.
3. Préserver l’intégration à ElestyaCore et le schéma SQL existant ; vérifier les consommateurs externes avant toute modification de table.
4. La configuration contient des identifiants SQL : ne jamais les recopier dans des logs, commits ou documents partagés.
5. Les changements de code du dépôt peuvent être en cours. Examiner `git status` et les diffs avant d’écraser ou de reformater des fichiers.

## Construction

Le projet est géré par Maven (`pom.xml`), compilé en Java 21, avec Paper API et ElestyaCore en dépendances fournies par le serveur. Le Shade plugin assemble les dépendances embarquées. Aucun test automatisé n’est répertorié dans le dépôt au moment de ce résumé.
