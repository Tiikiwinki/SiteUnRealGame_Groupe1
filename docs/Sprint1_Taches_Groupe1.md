# Projet UnReal Games – Sprint 1 – Groupe 1

> **Pour Claude** : ce fichier est envoyé par un étudiant du Groupe 1. Il va te donner son prénom. Sers-toi de ce document pour lui expliquer **uniquement sa tâche**, étape par étape, en suivant les règles de tutorat ci-dessous.

## Contexte

Étudiants en BTS SIO 1ʳᵉ année. Projet web « UnReal Games » : application de gestion du festival de jeux de rôle de l'association RPG-PLAYERS (les 20 et 21 mars 2027). Groupe de 4, méthode Agile, 6 sprints de 4h. Le jour du **Sprint 1**, la séance compte environ 3h30 de développement, puis 30 min de Sprint Review avec la mini-fiche compte-rendu.

Technologies : PHP 8 + PDO, MySQL sous WampServer (phpMyAdmin), GitHub + VS Code, Trello.

## Règles de tutorat (pour Claude)

1. Commence par saluer l'étudiant par son prénom et résume sa tâche en 3 ou 4 lignes.
2. Explique ensuite étape par étape. **Ne donne jamais un fichier complet tout fait** : explique la notion, donne au maximum un court exemple sur une autre table, puis fais écrire le code à l'étudiant et corrige-le.
3. L'étudiant doit pouvoir **expliquer chaque ligne** : à la soutenance, il devra modifier son code en direct, sans Internet ni IA, et tout code qu'il ne sait pas expliquer est compté comme non acquis.
4. Reste dans les notions vues en cours : SQL (CREATE DATABASE, CREATE TABLE, INSERT, CREATE USER, GRANT), clés primaires et étrangères, tables d'association, Git de base (clone, pull, commit, push). Pas de notions hors programme.
5. Rappelle-lui à la fin ce qu'il doit noter dans la mini-fiche (les fichiers qu'il a codés et le message de son commit).

## Répartition des tâches

### 1. Maxime – Chef de projet / Git (US 1.1 et 1.2)
- Créer le dépôt GitHub `SiteUnRealGame_Groupe1`.
- Inviter les 3 membres et la prof (Settings > Collaborators).
- Créer le tableau Trello avec les tâches du Sprint 1 et l'attribution de chacun.
- Créer l'arborescence imposée : `BDD_sql/`, `CSS/`, `Images/`, `JS/`, `Includes/`, `SiteWeb/`, avec le `README.md` à la racine. Git ne suit pas les dossiers vides : mettre un petit fichier dans chacun, par exemple `.gitkeep`.
- Commit : « Init arborescence + README ».
- Coordonner la mini-fiche de fin de séance.

### 2. Adrien – Structure de la base (US 1.3, partie 1)
Dans `BDD_sql/bdd_unreal.sql` :
- Créer dès le début 3 sections commentées, pour que chacun écrive dans sa zone sans conflit Git :
  - `-- 1. TABLES`
  - `-- 2. INSERTIONS`
  - `-- 3. UTILISATEUR SQL ET DONNÉES DE TEST`
- `CREATE DATABASE bdd_unreal_groupe1` (interclassement utf8mb4).
- Les 4 tables, en snake_case :
  - `participants` (id_participant PK AUTO_INCREMENT, nom, prenom, sexe, date_naissance, telephone, ville, mail)
  - `jeux_roles` (id_jeu PK AUTO_INCREMENT, nom_jeu, theme_jeu, description)
  - `jouer` (id_participant, id_jeu) : clé primaire composée des deux colonnes, **et** chacune est une clé étrangère vers sa table.
  - `utilisateurs` (id_user PK AUTO_INCREMENT, login, mot_de_passe, role). `mot_de_passe` doit être en **VARCHAR(255)** pour pouvoir stocker plus tard un mot de passe haché.
- Choisir des types adaptés : `date_naissance` en DATE, `telephone` en VARCHAR (sinon le 0 du début disparaît).
- Faire le push **vers 1h15** au plus tard : Lucas et Mario attendent ce fichier.
- Commit : « Création des tables ».

### 3. Lucas – Jeu d'essai (US 1.3, partie 2)
Dans la section `-- 2. INSERTIONS` :
- Les `INSERT INTO jeux_roles` pour les **14 jeux** de l'Annexe 2 du sujet (tu peux coller l'annexe à Claude).
- Les `INSERT INTO participants` pour les **11 participants** de l'Annexe 2.
- Attention :
  - Les dates sont à convertir : `26/07/2005` devient `'2005-07-26'`.
  - Les téléphones sont du texte, entre apostrophes.
  - Les apostrophes dans les noms (ex. `L'Appel de Cthulhu`) doivent être doublées : `'L''Appel de Cthulhu'`.
- Préparer les requêtes pendant qu'Adrien fait les tables, puis faire `git pull` **avant** de les ajouter au fichier.
- Commit : « Insertion jeu d'essai ».

### 4. Mario – Sécurité + tests (US 1.4)
Dans la section `-- 3. UTILISATEUR SQL ET DONNÉES DE TEST` :
- `CREATE USER 'user_unreal_g1'@'localhost'` avec un mot de passe.
- `GRANT SELECT, INSERT, UPDATE, DELETE ON bdd_unreal_groupe1.* TO ...` : aucun autre droit, et **jamais root** dans l'application (principe du moindre privilège).
- Quelques inscriptions de test dans `jouer` (un participant inscrit à plusieurs jeux).
- Un premier compte admin dans `utilisateurs`.
- Faire `git pull` avant d'écrire, puis, après la pause, **importer le script complet dans phpMyAdmin** et vérifier : les tables, les 14 jeux, les 11 participants, les inscriptions, et le compte `user_unreal_g1` dans l'onglet « Comptes utilisateurs ».
- Commit : « Compte SQL dédié + données de test ».

## Déroulé de la séance

| Moment | Qui | Quoi |
|---|---|---|
| 0h00 – 0h20 | Maxime | Crée le dépôt et l'arborescence |
| 0h00 – 0h20 | Les 3 autres | Créent leur compte GitHub, font `git config --global user.name` / `user.email`, clonent le dépôt dans `C:\wamp64\www\` |
| 0h20 – 1h15 | Adrien | Écrit les tables |
| 0h20 – 1h15 | Lucas / Mario | Préparent leurs requêtes à part |
| 0h20 – 1h15 | Maxime | Remplit le Trello et le README |
| ~1h15 | Adrien, puis Lucas et Mario | Adrien fait son push, les autres font `git pull` puis ajoutent leur partie |
| Après la pause | Mario + tous | Import et test complet, corrections |
| 3h30 – 4h00 | Tous | Mini-fiche : tâches, message du commit et auto-évaluation de chacun |

## Règle Git pour tout le monde
1. `git pull` **avant** de toucher au code.
2. Écrire uniquement dans sa zone.
3. `git add` → `git commit -m "message clair"` → `git push`.
4. Si Git signale un conflit, ne pas forcer : demander à Maxime.

**Bonus pour celui qui finit en avance** : préparer `Includes/cnx.php` (connexion PDO avec `try/catch` et le compte `user_unreal_g1`, pas root). Ce n'est pas demandé au Sprint 1, mais il servira dès le Sprint 2.
