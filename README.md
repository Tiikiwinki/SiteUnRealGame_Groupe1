# SiteUnRealGame_Groupe1

Application web de gestion du festival de jeux de rôle **« UnReal Games »** organisé par l'association **RPG-PLAYERS** (Lackrum, Calvados) les 20 et 21 mars 2027.

Projet BTS SIO 1ʳᵉ année – Bloc 1, réalisé en méthode Agile (6 sprints de 4h).

## Équipe – Groupe 1

| Membre | Sprint 1 | Sprint 2 | Sprint 3 |
|---|---|---|---|
| Maxime Gohel | Chef de projet / Git (dépôt, arborescence, README, Trello) | Thèmes des jeux, `cnx.php`, mentions légales RGPD | Inscrits par jeu en AJAX (`ajax_inscrits.php`, `fetch`) |
| Adrien Gautier | Structure de la base de données (tables) | Header, footer, charte graphique CSS | Formulaire `inscription.php` + validation JS |
| Lucas Quesnel | Jeu d'essai (insertion des données) | Page d'accueil `index.php` | Contrôle PHP, insertion et justificatif (`traitement_inscription.php`) |
| Mario Varga | Sécurité SQL (compte dédié) + tests | Catalogue des jeux `list_jeux.php` | Absent |

## Technologies

- HTML5, CSS3 (Bootstrap 5), JavaScript natif
- PHP 8 avec PDO
- MySQL / MariaDB (WampServer, phpMyAdmin)
- Git / GitHub, Trello

## Arborescence

```
SiteUnRealGame_Groupe1/
├── BDD_sql/     # Script SQL : création, insertions, compte SQL dédié
├── CSS/         # Feuille de style personnalisée
├── Images/      # Images libres de droits uniquement
├── JS/          # Contrôles de saisie
├── Includes/    # cnx.php, header.php, footer.php
├── SiteWeb/     # Pages du site
└── docs/        # Documents de suivi du projet
```

## Installation en local

1. Cloner le dépôt dans `C:\wamp64\www\`.
2. Dans phpMyAdmin, importer le script `BDD_sql/bdd_unreal.sql` : il crée la base `bdd_unreal_groupe1`, le jeu d'essai et le compte SQL `user_unreal_g1`.
3. Ouvrir `http://localhost/SiteUnRealGame_Groupe1/SiteWeb/index.php`.

> Si la page affiche une erreur **IIS** (« Erreur HTTP 404.0 »), le port 80 est déjà occupé par IIS : passer WampServer sur le port 8080 (clic gauche sur l'icône WAMP > Apache > Utiliser un port autre que 80) et ouvrir `http://localhost:8080/...`.

## Suivi des sprints

| Sprint | Objectif | Statut | Compte-rendu |
|---|---|---|---|
| 1 | Organisation (Trello, GitHub), arborescence, base de données, compte SQL dédié | ✅ Terminé | [Mini-fiche 1](docs/Mini_fiche%20Sprint1%20Groupe1.docx) |
| 2 | Connexion PDO, header/footer Bootstrap, mentions légales RGPD, page d'accueil, catalogue des jeux par thème | ✅ Terminé | [Mini-fiche 2](docs/Mini_fiche%20Sprint2%20Groupe1.docx) |
| 3 | Inscription multi-jeux, double validation JS + PHP, inscrits par jeu en AJAX | ✅ Terminé | [Mini-fiche 3](docs/Mini_fiche%20Sprint3%20Groupe1.docx) |
| 4 | – | À venir | |
| 5 | – | À venir | |
| 6 | Soutenance | À venir | |

## Crédits images

Images utilisées : `Images/image1jeux.jpg`, `Images/image2jeux.jpg` (sources à préciser).
