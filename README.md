# SiteUnRealGame_Groupe1

Application web de gestion du festival de jeux de rôle **« UnReal Games »** organisé par l'association **RPG-PLAYERS** (Lackrum, Calvados) les 20 et 21 mars 2027.

Projet BTS SIO 1ʳᵉ année – Bloc 1, réalisé en méthode Agile (6 sprints de 4h).

## Équipe – Groupe 1

| Membre | Rôle au Sprint 1 |
|---|---|
| Maxime Gohel | Chef de projet / Git (dépôt, arborescence, README, Trello) |
| Adrien Gautier | Structure de la base de données (tables) |
| Lucas Quesnel | Jeu d'essai (insertion des données) |
| Mario Varga | Sécurité SQL (compte dédié) + tests |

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

## Suivi des sprints

| Sprint | Objectif | Statut |
|---|---|---|
| 1 | Organisation, arborescence, base de données, compte SQL dédié | En cours |
| 2 | – | À venir |
| 3 | – | À venir |
| 4 | – | À venir |
| 5 | – | À venir |
| 6 | Soutenance | À venir |

## Crédits images

Images libres de droits (Unsplash, Pixabay, Pexels) : les sources seront listées ici.
