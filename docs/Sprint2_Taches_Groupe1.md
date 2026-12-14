# Projet UnReal Games – Sprint 2 – Groupe 1

> **Pour Claude** : ce fichier est envoyé par un étudiant du Groupe 1. Il va te donner son prénom. Sers-toi de ce document pour lui expliquer **uniquement sa tâche**, étape par étape, en suivant les règles de tutorat ci-dessous.

## Contexte

Étudiants en BTS SIO 1ʳᵉ année. Projet web « UnReal Games » : site du festival de jeux de rôle de l'association RPG-PLAYERS (Lackrum, Calvados ; responsable Gilbert Ereshkigal ; festival les 20 et 21 mars 2027, ouverture à 10h00). Groupe de 4, méthode Agile, 6 sprints de 4h.

**Sprint 2 : socle applicatif, vitrine et catalogue des jeux.** La séance compte environ 3h30 de développement, puis la Sprint Review et la mini-fiche n°2.

Technologies : PHP 8 + PDO, MySQL (WampServer, phpMyAdmin), Bootstrap 5.3 (via CDN : https://getbootstrap.com/docs/5.3/getting-started/introduction/#quick-start), GitHub + VS Code, Trello.

**Ce qui existe déjà (Sprint 1)** : le dépôt `SiteUnRealGame_Groupe1` et le script `BDD_sql/bdd_unreal.sql`, avec la base `bdd_unreal_groupe1` (tables `participants`, `jeux_roles`, `jouer`, `utilisateurs`), 11 participants, 14 jeux **sans thème** et le compte MySQL `user_unreal_g1`.

## Règles d'aide (pour Claude)

1. Commence par saluer l'étudiant par son prénom et résume sa tâche en 3 ou 4 lignes.
2. Explique ensuite sa tâche étape par étape. **L'équipe a choisi que tu peux donner le code complet** de ses fichiers quand il le demande.
3. Chaque fois que tu donnes du code, ajoute des **commentaires dans le code** et une **explication ligne par ligne** en dessous. À la soutenance, l'étudiant devra modifier son code en direct, sans Internet ni IA, et tout code qu'il ne sait pas expliquer est compté comme non acquis. Termine par 2 ou 3 questions courtes qu'on pourrait lui poser, avec les réponses.
4. Reste dans les notions vues en cours : HTML/CSS, PHP (variables, tableaux, `foreach`, `if`, `require_once`), PDO (`new PDO`, `try/catch`, `query`/`prepare`, `fetchAll`), `htmlspecialchars()`, SQL (`SELECT`, `ORDER BY`, `UPDATE`). Pour Bootstrap, utilise uniquement des classes CSS et des composants de la documentation officielle. Pas de notions hors programme (pas de POO, pas de framework).
5. Respecte les chemins et noms de fichiers ci-dessous (pages dans `SiteWeb/`, `../Includes/`, `mentions_legales.php`…).
6. À la fin, rappelle-lui la routine Git (`git pull --no-rebase`, `git add .`, `git commit -m "..."`, `git push`) et ce qu'il doit noter dans la mini-fiche (les fichiers qu'il a codés et le message de son commit).

**Infos utiles déjà en place** : `Includes/cnx.php` crée la variable `$cnx` (compte `user_unreal_g1`) ; `header.php` et `footer.php` existent (Bootstrap 5.3 via CDN, JS bundle dans le footer) ; les thèmes de la table `jeux_roles` sont : Fantastique, Historique, Horreur, Science-Fiction. Sur certains PC, WAMP tourne sur le port 8080 (`http://localhost:8080/...`) à cause d'un conflit avec IIS.

## Règles communes à tout le groupe

- **Toutes les pages sont dans `SiteWeb/`**. Les chemins se font donc depuis ce dossier :
  - `require_once '../Includes/cnx.php';` et `require_once '../Includes/header.php';`
  - la feuille de style : `../CSS/style.css`, les images : `../Images/nom.jpg`
  - les liens entre les pages : `index.php`, `list_jeux.php`, `mentions_legales.php`
- **Chaque page** commence par `require_once '../Includes/header.php';` et se termine par `require_once '../Includes/footer.php';`.
- **Toute donnée affichée qui vient de la base** passe par `htmlspecialchars()`, pour se protéger des failles XSS.
- **Images libres de droits uniquement** (Unsplash, Pixabay, Pexels), avec la source notée dans le README. ⚠️ L'image du sujet est une image iStock avec filigrane : elle n'est **pas** libre de droits, il ne faut pas l'utiliser.
- **Chacun travaille dans ses propres fichiers**, ce qui limite les conflits Git. Le seul fichier partagé, `CSS/style.css`, appartient à Adrien : demandez-lui pour toute modification.

## Répartition des tâches

### 1. Maxime – Connexion PDO + base de données (US 2.1) + mentions légales RGPD (US 2.2) + chef de projet
**À faire en premier : Mario en a besoin pour le catalogue.**
- **Mettre à jour `BDD_sql/bdd_unreal.sql`** :
  - Donner un thème à chacun des 14 jeux (colonne `theme_jeu`). Le sujet n'en fournit pas : l'équipe choisit 4 à 6 thèmes larges (par exemple Horreur, Fantasy, Historique, Aventure / Pulp, Science-fiction / Uchronie), après une vérification rapide du genre de chaque jeu. Le plus propre est de modifier directement l'INSERT des jeux pour ajouter `theme_jeu` (et éventuellement une courte `description`), afin qu'un nouvel import du script redonne une base complète.
  - Remplacer le mot de passe faible `1234` du compte `user_unreal_g1` par un mot de passe solide.
  - Prévenir le groupe : tout le monde doit **réimporter la base** (`DROP DATABASE IF EXISTS bdd_unreal_groupe1;` et `DROP USER IF EXISTS 'user_unreal_g1'@'localhost';`, puis import du script).
- **Créer `Includes/cnx.php`** :
  - connexion PDO à `bdd_unreal_groupe1` avec **`user_unreal_g1`** (jamais root) ;
  - encodage `utf8mb4` dans le DSN ;
  - mode d'erreur `PDO::ERRMODE_EXCEPTION` ;
  - bloc `try / catch` qui affiche un message d'erreur simple et arrête le script.
- Tester `cnx.php` avec une petite page de test (une requête `SELECT COUNT(*) FROM jeux_roles`), puis supprimer la page de test.
- Commits : « Thèmes des jeux + mot de passe SQL » puis « Connexion PDO cnx.php ».
- `SiteWeb/mentions_legales.php` (utilise le header et le footer) :
  - éditeur du site (association RPG-PLAYERS, Lackrum, Calvados) et hébergeur ;
  - **politique de confidentialité RGPD** : quelles données sont collectées à l'inscription (nom, prénom, sexe, date de naissance, téléphone, ville, mail), **pourquoi** (finalité : gérer les inscriptions au festival), **combien de temps** on les garde (durée de conservation), et **les droits** (accès, rectification, suppression, avec un contact pour les exercer).
- Commit : « Mentions légales RGPD ».
- Chef de projet : cartes Trello du Sprint 2, suivi de l'équipe et mini-fiche n°2.

### 2. Adrien – Header, footer et charte graphique (US 2.2)
**À pousser en premier (dans les 30 premières minutes) : toutes les pages l'utilisent.**
- `Includes/header.php` : début du HTML (`<!DOCTYPE html>`, `<head>` avec `meta charset`, `meta viewport`, le titre, le CSS de Bootstrap 5.3 via CDN et `../CSS/style.css`), puis la **barre de navigation Bootstrap** (composant *Navbar* de la documentation) avec les liens : Accueil (`index.php`), Jeux (`list_jeux.php`), Mentions légales (`mentions_legales.php`).
- `Includes/footer.php` : pied de page avec © RPG-PLAYERS, un lien vers `mentions_legales.php`, le script JS de Bootstrap (*bundle*, nécessaire pour le menu mobile et les onglets de Mario), puis la fermeture de `</body></html>`.
- `CSS/style.css` : les couleurs et la police du site (la charte graphique), en gardant quelque chose de simple.
- `SiteWeb/mentions_legales.php` : **repris par Maxime** (voir sa partie).
- Commit : « Header et footer Bootstrap ».

### 3. Lucas – Page d'accueil du festival (US 2.3)
- `SiteWeb/index.php` (utilise le header et le footer) :
  - présentation de l'**association RPG-PLAYERS** (Lackrum, Calvados) et de son responsable **Gilbert Ereshkigal** ;
  - l'**événement UnReal Games** : les **20 et 21 mars 2027**, **ouverture à 10h00**, le lieu ;
  - une mise en page soignée avec les classes Bootstrap (grille `container` / `row` / `col`, et des *cards* ou un bandeau d'accueil) ;
  - un bouton qui mène au catalogue (`list_jeux.php`).
- Chercher 2 ou 3 **images libres de droits** (thème jeux de rôle, dés, cartes…) sur Unsplash, Pixabay ou Pexels. Les ranger dans `Images/` avec des noms simples, sans espaces ni accents (ex. `des-jdr.jpg`), mettre un attribut `alt` à chaque image et noter les sources dans le README.
- En attendant le push d'Adrien : préparer les textes et les images.
- Commit : « Page d'accueil index.php ».

### 4. Mario – Catalogue dynamique des jeux (US 2.4)
- `SiteWeb/list_jeux.php` (utilise le header, le footer et `cnx.php`) :
  - requête SQL qui récupère les jeux de `jeux_roles`, **triés par thème puis par nom** (`ORDER BY theme_jeu, nom_jeu`) ;
  - en PHP, regrouper les jeux par thème dans un tableau (`$jeux_par_theme[$theme][] = $jeu;`) grâce à un `foreach` ;
  - afficher un **onglet Bootstrap par thème** (composant *Navs & tabs* de la documentation), avec la liste des jeux de ce thème dans chaque onglet ;
  - **chaque nom, thème ou description affiché passe par `htmlspecialchars()`**.
- Avant que les thèmes soient remplis : écrire et tester la requête dans phpMyAdmin, et tester l'affichage avec un simple tableau HTML.
- Vérifier à la fin que **les 14 jeux** s'affichent, chacun sous le bon thème.
- Commit : « Catalogue list_jeux.php ».

## Déroulé de la séance

| Moment | Qui | Quoi |
|---|---|---|
| 0h00 – 0h30 | Adrien | Header + footer, push au plus vite |
| 0h00 – 0h30 | Maxime | Thèmes + mot de passe dans le SQL, push, puis tout le monde réimporte la base |
| 0h00 – 0h30 | Lucas / Mario | Textes et images / requête testée dans phpMyAdmin |
| 0h30 – 1h00 | Maxime | `cnx.php`, push |
| 1h00 – 3h00 | Tous | Maxime : mentions légales ; Adrien : CSS ; Lucas : index ; Mario : list_jeux. Commits réguliers |
| 3h00 – 3h30 | Tous | `git pull`, tests croisés : on navigue sur tout le site depuis un seul PC |
| 3h30 – 4h00 | Tous | Sprint Review, démo et mini-fiche n°2 |

## Critères de validation (Sprint Review)
1. `Includes/cnx.php` fonctionne avec `user_unreal_g1` et un `try/catch`.
2. `index.php` et `mentions_legales.php` sont accessibles depuis toutes les pages, via le header et le footer.
3. Les **14 jeux** s'affichent par thématique sur `list_jeux.php`.
4. Le Trello est à jour, il y a des commits nominatifs sur GitHub et la mini-fiche n°2 est remise.

## Routine Git (rappel)
`git pull --no-rebase` → coder → Ctrl + S → `git add .` → `git commit -m "message clair"` → `git push` → `git status` (doit afficher « working tree clean »).
