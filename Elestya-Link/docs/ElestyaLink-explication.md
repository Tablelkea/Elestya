# ElestyaLink — document de présentation

## À quoi sert le plugin ?

**ElestyaLink est la passerelle entre le serveur Minecraft Elestya, ElestyaCore et une base de données partagée.** Il conserve des informations utiles sur les joueurs et leurs activités, synchronise certaines données du jeu, et permet aux joueurs de transmettre des suggestions à l’équipe.

Le plugin fonctionne avec **Paper 1.21.11** et dépend d’**ElestyaCore**. Il a aussi besoin d’une base de données accessible par le serveur. Si ElestyaCore ou la base ne sont pas disponibles au démarrage, ElestyaLink se désactive.

## Ce que cela apporte au projet

- **Côté game design :** un canal de retour joueur en jeu, des données de progression et d’économie centralisées, et une synchronisation des guildes exploitable par les outils connectés.
- **Côté suivi et exploitation :** des traces de connexion et de durée de jeu, un historique de grades, et des tables centralisées que d’autres outils peuvent consulter.
- **Côté communauté :** un rappel en jeu qui invite périodiquement les joueurs à proposer une idée.

## Fonctions disponibles

### Suggestions des joueurs

Un joueur peut envoyer une idée avec `/suggestion <message>`. Le texte est enregistré comme ticket dans la table `project_tickets`, associé au projet `SRV` et placé dans l’état `backlog`. La commande accepte jusqu’à **1 000 caractères** et impose **60 secondes** entre deux envois réussis par joueur. Un rappel cliquable est diffusé selon `delay.broadcast` (10 minutes par défaut).

Les membres du staff reconnus par ElestyaCore disposent aussi de ces sous-commandes :

| Commande | Résultat |
| --- | --- |
| `/suggestion list` | Affiche les suggestions non lues depuis leur prise en compte comme staff. |
| `/suggestion show <id>` | Affiche un ticket par son identifiant. |
| `/suggestion view <pseudo>` | Affiche jusqu’aux 20 dernières suggestions d’un joueur. |

Le staff reçoit une notification à l’arrivée d’une suggestion. Les suggestions consultées sont suivies individuellement pour chaque membre du staff.

### Liaison à Discord

Le code contient un service prévu pour créer un code temporaire puis détecter la validation de la liaison par un bot Discord. Le code est valable 10 minutes ; la vérification est périodique.

**État à connaître :** `/discordlink` est déclaré dans `plugin.yml`, mais son exécuteur n’est pas enregistré au démarrage dans `ElestyaLink`. En l’état du dépôt, la commande n’active donc pas le parcours de liaison décrit par le service. La commande `/unlink` mentionnée dans un message du service est également gérée côté Discord, pas par ce plugin. Il faut raccorder la commande au démarrage avant de présenter la liaison comme une fonction utilisable en jeu.

### Données joueur et synchronisations

| Donnée ou fonction | Comportement actuel |
| --- | --- |
| Présence | Enregistre pseudo, UUID, statut en ligne et dates de connexion dans `players`. |
| Sessions | Enregistre les arrivées, départs et durées de session dans `player_sessions`, avec actualisation chaque minute et récupération des sessions laissées ouvertes après un arrêt. |
| Économie | Copie périodiquement le solde issu d’ElestyaCore dans `players_economy`. La période par défaut est de 30 secondes. |
| Grades | Ajoute périodiquement le grade courant à `players_rank_history` (toutes les 30 secondes par défaut). Il s’agit d’un historique, donc des entrées identiques peuvent se répéter tant que le grade ne change pas. |
| Métiers | Copie périodiquement niveau et prestige des métiers d’ElestyaCore dans `players_jobs` (30 secondes par défaut). |
| Guildes | Lit `clans.yml` d’ElestyaCore et remplace le miroir `guild_members` toutes les deux minutes. Les UUID des membres sont associés au nom de guilde. |

Ces copies sont principalement destinées à rendre les données consultables depuis des outils externes partageant la base. ElestyaLink ne fournit pas d’interface en jeu pour consulter les soldes, les historiques ou les guildes.

### Sanctions : données préparées, pas d’outil staff exposé

Le plugin crée une table `sanctions` et possède des fonctions internes pour y ajouter une sanction. Le dépôt ne contient pas de commande ou d’interface qui permette au staff de gérer ces sanctions. Cette partie doit donc être considérée comme une fondation technique, pas comme une fonctionnalité de modération disponible.

## Installation et configuration

Le serveur doit charger ElestyaCore avant ElestyaLink et disposer d’une base SQL compatible avec les tables créées par le plugin. Le fichier `config.yml` contient les paramètres de connexion et les fréquences :

```yaml
connection:
  host: "adresse de la base"
  port: 3306
  username: "utilisateur"
  password: "mot de passe"
  db: "nom de la base"

delay:
  broadcast: 10 # minutes entre les rappels de suggestion
  discord: 10   # secondes entre les vérifications de liaison
  job: 30       # secondes entre les synchronisations économie/grades/métiers
```

Les valeurs ci-dessus sont des exemples pour les champs de connexion ; celles de fréquence sont les valeurs par défaut du dépôt. Le plugin crée automatiquement plusieurs tables, mais les suggestions utilisent aussi `project_tickets` : cette table doit exister dans la base et respecter le schéma attendu par le projet.

## Permissions et visibilité des commandes

Les permissions déclarées sont `elestya.suggestion` et `elestya.discordlink`, toutes deux accordées par défaut à tous les joueurs. Le listener `CommandVisibilityFix` remet les commandes publiques dans la liste envoyée au client si le joueur a la permission correspondante.

Ce correctif concerne **l’affichage et l’autocomplétion des commandes** : il ne contourne pas les permissions et n’accorde pas de droits supplémentaires. Le staff est déterminé séparément par ElestyaCore pour les fonctions de gestion des suggestions.

## Vue d’ensemble du parcours d’une suggestion

```text
Joueur : /suggestion <idée>
        ↓
Contrôle du texte et du délai anti-spam
        ↓
Enregistrement du ticket dans project_tickets (projet SRV)
        ↓
Notification du staff connecté et consultation depuis le jeu
```

## Points à décider pour la suite

1. **Brancher `/discordlink`** si la liaison de comptes Minecraft et Discord est attendue en production.
2. **Valider le schéma de `project_tickets`** et le flux de traitement des suggestions : le plugin les collecte, mais ne gère pas leur priorisation ni leur réalisation.
3. **Confirmer les besoins de reporting** pour les données d’économie, de sessions, de grades et de métiers, ainsi que leur durée de conservation.
4. **Préciser les règles de modération** avant d’exposer la table des sanctions via une commande ou un outil.

## En bref

ElestyaLink est principalement un **connecteur de données et un canal de suggestions en jeu**. Les suggestions sont utilisables par les joueurs et le staff ; les synchronisations alimentent la base partagée en arrière-plan. La liaison Discord et la gestion des sanctions ne sont pas présentées ici comme disponibles en production, car le code actuel ne les raccorde pas à une commande fonctionnelle.
