# Projet UnReal Games – Sprint 3 – Groupe 1

> **Pour Claude** : ce fichier est envoyé par un étudiant du Groupe 1. Il va te donner son prénom. Sers-toi de ce document pour lui expliquer **uniquement sa tâche**, étape par étape, en suivant les règles d'aide ci-dessous.

## Contexte

Étudiants en BTS SIO 1ʳᵉ année. Projet web « UnReal Games » : site du festival de jeux de rôle de l'association RPG-PLAYERS (20 et 21 mars 2027). Groupe de 4, méthode Agile, 6 sprints de 4h.

**Sprint 3 : inscriptions interactives et sécurisées.** La séance compte environ 3h30 de développement, puis la Sprint Review et la mini-fiche n°3.
**Mario est absent pour ce sprint** : le travail est réparti entre Maxime, Adrien et Lucas.

Technologies : PHP 8 + PDO, MySQL (WampServer, phpMyAdmin), Bootstrap 5.3, JavaScript natif (`fetch()`), GitHub + VS Code, Trello.

## Ce qui existe déjà (Sprints 1 et 2)

- Base `bdd_unreal_groupe1` :
  - `participants` (id_participant AUTO_INCREMENT, nom, prenom, sexe VARCHAR(1) 'M'/'F', date_naissance DATE, telephone VARCHAR(15), ville, mail)
  - `jeux_roles` (id_jeu, nom_jeu, theme_jeu, description) : 14 jeux
  - `jouer` (id_participant, id_jeu) : clé primaire composée + 2 clés étrangères
- `Includes/cnx.php` crée la variable **`$cnx`** (objet PDO, compte `user_unreal_g1`, `ERRMODE_EXCEPTION`). ⚠️ Le sujet écrit `$pdo->lastInsertId()` : chez nous, c'est **`$cnx->lastInsertId()`**.
- `Includes/header.php` (navbar Bootstrap : Accueil, Jeux, Mentions légales) et `Includes/footer.php` (JS Bootstrap bundle).
- `SiteWeb/index.php`, `SiteWeb/mentions_legales.php`, `SiteWeb/list_jeux.php` (catalogue par onglets, fait par Mario).
- `CSS/style.css` : charte sombre et dorée (`#c9a227`), classe de bouton `btn-festival`.
- Sur certains PC, WAMP tourne sur le port 8080 (`http://localhost:8080/...`) à cause d'un conflit avec IIS.

## Règles d'aide (pour Claude)

1. Commence par saluer l'étudiant par son prénom et résume sa tâche en 3 ou 4 lignes.
2. Explique ensuite sa tâche étape par étape. **L'équipe a choisi que tu peux donner le code complet** de ses fichiers quand il le demande.
3. Chaque fois que tu donnes du code, ajoute des **commentaires dans le code** et une **explication ligne par ligne** en dessous. À la soutenance, l'étudiant devra modifier son code en direct, sans Internet ni IA, et tout code qu'il ne sait pas expliquer est compté comme non acquis. Termine par 2 ou 3 questions courtes qu'on pourrait lui poser, avec les réponses.
4. Reste dans les notions vues en cours : HTML/CSS, formulaires, PHP (variables, tableaux, `foreach`, `if`, `$_POST`, `isset`, `empty`, `trim`, `filter_var`, `preg_match`), PDO (`prepare` avec **marqueurs nommés** `:nom`, `execute`, `fetchAll`, `lastInsertId`), `htmlspecialchars()`, JavaScript simple (`document.getElementById`, `addEventListener`, `fetch`, `.then`, `JSON`). Bootstrap : uniquement des classes et composants de la documentation officielle. Pas de POO, pas de framework, pas de jQuery.
5. **Respecte les noms de champs, de fichiers et d'identifiants HTML ci-dessous** : les 3 membres travaillent en parallèle et leurs fichiers doivent s'emboîter.
6. À la fin, rappelle-lui la routine Git (`git pull --no-rebase`, `git add .`, `git commit -m "message qui décrit ce qui a été fait"`, `git push`) et ce qu'il doit noter dans la mini-fiche.

## Le « contrat » commun (à respecter par tout le monde)

**Formulaire d'inscription** (`SiteWeb/inscription.php`, envoyé en `POST` vers `traitement_inscription.php`), avec l'attribut `novalidate` sur la balise `<form>` (pour que ce soit notre JavaScript qui contrôle, et pour pouvoir tester le contrôle PHP) :

| Champ | `name` / `id` | Type |
|---|---|---|
| Nom | `nom` | text |
| Prénom | `prenom` | text |
| Sexe | `sexe` | radio, valeurs `M` et `F` |
| Date de naissance | `date_naissance` | date (format reçu : AAAA-MM-JJ) |
| Téléphone | `telephone` | tel |
| Ville | `ville` | text |
| E-mail | `mail` | email |
| Jeux choisis | `jeux[]` | checkbox, `value` = `id_jeu` (générées depuis `jeux_roles`) |

- Le formulaire a l'identifiant **`form-inscription`**, et une zone **`<div id="erreurs-js"></div>`** pour afficher les erreurs JavaScript.
- **Règles de validation**, identiques en JS et en PHP :
  - aucun champ vide ;
  - e-mail valide (`filter_var(..., FILTER_VALIDATE_EMAIL)` en PHP) ;
  - téléphone français : **10 chiffres commençant par 0**, après suppression des espaces (expression régulière `^0[1-9][0-9]{8}$`) ;
  - date de naissance cohérente : dans le passé, et âge entre 5 et 120 ans ;
  - sexe `M` ou `F` ;
  - **au moins un jeu coché**.

**Consultation des inscrits** (`SiteWeb/list_jeux.php`) :
- une liste déroulante `<select id="select-jeu">` dont les options ont pour `value` l'`id_jeu` ;
- une zone `<div id="liste-inscrits"></div>` où s'affichent les inscrits ;
- le script `SiteWeb/ajax_inscrits.php?id_jeu=3` renvoie les inscrits du jeu en **JSON**.

**Fichier JavaScript partagé `JS/validation.js`**, chargé sur toutes les pages par le footer (`<script src="../JS/validation.js"></script>`, après le JS Bootstrap). Il contient **2 sections commentées**, une par personne :
- `// ===== 1. FETCH : inscrits par jeu (Maxime) =====`
- `// ===== 2. VALIDATION du formulaire d'inscription (Adrien) =====`

Chaque section commence par vérifier que son élément existe sur la page (`if (selectJeu) { ... }`, `if (formInscription) { ... }`), sinon le script plante sur les autres pages.

## Répartition des tâches

### 1. Maxime – Consultation des inscrits en AJAX (US 3.1) + chef de projet
- **`SiteWeb/ajax_inscrits.php`** :
  - récupère `$_GET['id_jeu']` et vérifie que c'est un nombre ;
  - requête **préparée** avec un marqueur nommé : jointure `participants` ⟷ `jouer` sur `id_participant`, filtrée sur `id_jeu = :id_jeu`, triée par nom ;
  - renvoie le résultat en JSON : `header('Content-Type: application/json');` puis `echo json_encode($inscrits);`.
  - Tester directement dans le navigateur : `.../SiteWeb/ajax_inscrits.php?id_jeu=1`.
- **`SiteWeb/list_jeux.php`** (page de Mario, absent) : ajouter sous les onglets une section « Qui joue à quoi ? » avec le `<select id="select-jeu">` rempli depuis `jeux_roles` (option par défaut « Choisissez un jeu ») et la zone `<div id="liste-inscrits">`.
- **`JS/validation.js`, section 1** : au changement du `select` (`addEventListener('change', ...)`), appel `fetch('ajax_inscrits.php?id_jeu=' + id)`, puis `.then(reponse => reponse.json())`, puis affichage de la liste dans `liste-inscrits` (message « Aucun inscrit pour ce jeu » si la liste est vide). Échapper les noms affichés (utiliser `textContent` plutôt que `innerHTML`).
- **Créer `JS/validation.js`** avec les 2 sections commentées vides et le pousser **en premier**, pour qu'Adrien écrive dans sa section sans conflit.
- Commits : « Création de validation.js », « API JSON ajax_inscrits.php », « Inscrits par jeu en fetch ».
- Chef de projet : Trello du Sprint 3, suivi de l'équipe, mini-fiche n°3 (en indiquant l'absence de Mario).

### 2. Adrien – Formulaire d'inscription + validation JavaScript (US 3.2 + partie JS de l'US 3.3)
- **`SiteWeb/inscription.php`** (header, footer, `cnx.php`) :
  - formulaire Bootstrap (`form-label`, `form-control`, `form-check`) avec tous les champs du contrat, `method="post"`, `action="traitement_inscription.php"`, `id="form-inscription"`, `novalidate` ;
  - les **cases à cocher des jeux générées en PHP** : `SELECT id_jeu, nom_jeu FROM jeux_roles ORDER BY nom_jeu`, puis un `foreach` qui affiche une case `name="jeux[]"` `value="<?php echo $jeu['id_jeu']; ?>"` par jeu, avec `htmlspecialchars()` sur le nom ;
  - la zone `<div id="erreurs-js"></div>` et un bouton « Valider mon inscription » (`btn-festival`).
- **`Includes/footer.php`** : ajouter `<script src="../JS/validation.js"></script>` après le JS Bootstrap.
- **`Includes/header.php`** : ajouter un lien « Inscription » (`inscription.php`) dans la navbar.
- **`JS/validation.js`, section 2** (après le `git pull` du fichier créé par Maxime) : à l'envoi du formulaire (`addEventListener('submit', ...)`), vérifier toutes les règles du contrat ; s'il y a des erreurs, `event.preventDefault()` et afficher la liste des erreurs dans `erreurs-js` (alerte Bootstrap `alert alert-danger`).
- Commits : « Formulaire inscription.php », « Lien Inscription + chargement de validation.js », « Validation JS du formulaire ».

### 3. Lucas – Contrôle PHP, insertion en base et justificatif (partie PHP de l'US 3.3)
- **`SiteWeb/traitement_inscription.php`** (header, footer, `cnx.php`) :
  1. Si la page est ouverte sans formulaire (`$_SERVER['REQUEST_METHOD'] !== 'POST'`), rediriger vers `inscription.php`.
  2. Récupérer les champs avec `trim()` (et supprimer les espaces du téléphone avec `str_replace`) ; `$_POST['jeux']` est un **tableau** d'`id_jeu` (vérifier `isset` et `is_array`).
  3. **Contrôler toutes les règles du contrat** et ranger chaque erreur dans un tableau `$erreurs` (`filter_var` pour l'e-mail, `preg_match` pour le téléphone, la date comparée à la date du jour, `in_array` pour le sexe…).
  4. **S'il y a des erreurs** : les afficher (alerte Bootstrap, avec `htmlspecialchars`) et un lien « Revenir au formulaire ». Rien n'est inséré.
  5. **Sinon** :
     - `INSERT INTO participants (...) VALUES (:nom, :prenom, :sexe, :date_naissance, :telephone, :ville, :mail)` avec `prepare` + `execute` (marqueurs nommés) ;
     - `$id = $cnx->lastInsertId();` ;
     - une **requête préparée** `INSERT INTO jouer (id_participant, id_jeu) VALUES (:id_participant, :id_jeu)`, exécutée dans un `foreach` sur les jeux cochés ;
     - afficher le **justificatif** : « Inscription confirmée », les coordonnées saisies et la **liste des noms des jeux choisis** (à relire depuis `jeux_roles`), le tout avec `htmlspecialchars()`.
- **Pour tester le critère 2** (JS désactivé) : dans Chrome, F12 > ⚙️ Paramètres > cocher « Désactiver JavaScript », puis envoyer un formulaire vide ou faux : PHP doit afficher les erreurs.
- En attendant le formulaire d'Adrien, Lucas peut commencer par le contrôle des champs, en s'appuyant sur le tableau du contrat.
- Commits : « Contrôle PHP des champs », « Insertion participants + jouer », « Justificatif d'inscription ».

## Déroulé de la séance

| Moment | Qui | Quoi |
|---|---|---|
| 0h00 – 0h15 | Tous | `git pull`, Trello, chacun ouvre sa conversation Claude avec ce fichier |
| 0h15 – 0h30 | Maxime | Crée et pousse `JS/validation.js` (2 sections vides) |
| 0h15 – 1h30 | Adrien | `inscription.php` + lien navbar + chargement du JS, push |
| 0h15 – 1h30 | Lucas | Contrôles PHP dans `traitement_inscription.php` |
| 0h30 – 2h00 | Maxime | `ajax_inscrits.php`, puis le `select` dans `list_jeux.php`, puis le `fetch` |
| 1h30 – 3h00 | Adrien / Lucas | Validation JS / insertion + justificatif |
| 3h00 – 3h30 | Tous | `git pull`, tests croisés : inscription valide, inscription invalide avec et sans JS, nouvel inscrit visible dans le `select` |
| 3h30 – 4h00 | Tous | Sprint Review, démo, mini-fiche n°3 |

## Critères de validation (Sprint Review)
1. Choisir un jeu dans le `select` de `list_jeux.php` affiche ses inscrits **sans recharger la page**.
2. **JavaScript désactivé** : PHP bloque quand même une saisie invalide.
3. Une inscription valide remplit **`participants` et `jouer`** et affiche le justificatif.
4. Commits individuels sur GitHub et mini-fiche n°3 remise.

## Routine Git (rappel)
`git pull --no-rebase` (ou 🔄 dans VS Code) → coder → Ctrl + S → `git add .` → `git commit -m "ce que j'ai fait"` → `git push`.
