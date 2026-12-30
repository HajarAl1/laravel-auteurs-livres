# Gestion Auteurs & Livres — CRUD avec Laravel

Application Laravel qui gère des **auteurs** et leurs **livres**, avec une relation un-à-plusieurs (1 → *) : un auteur peut écrire plusieurs livres, un livre appartient à un seul auteur.

Les quatre opérations CRUD sont disponibles pour les deux tables : afficher la liste, ajouter, modifier et supprimer.

## Aperçu

### Liste des auteurs
![Liste des auteurs](screenshots/auteurs.png)

### Liste des livres
![Liste des livres](screenshots/livres.png)

### Suppression bloquée si l'auteur a encore des livres
![Message d'erreur](screenshots/suppression-bloquee.png)

## Modèle de données

| Auteur | Livre |
|---|---|
| `id` : INT (clé primaire) | `id` : INT (clé primaire) |
| `nom` : VARCHAR(100) | `titre` : VARCHAR(150) |
| `biographie` : TEXT (facultatif) | `isbn` : VARCHAR(20), unique |
| | `auteur_id` : INT (clé étrangère → `auteurs.id`) |

Clé étrangère `livres.auteur_id` :

- **ON DELETE RESTRICT** : impossible de supprimer un auteur qui a encore des livres.
- **ON UPDATE CASCADE** : si l'`id` d'un auteur change, `auteur_id` est mis à jour automatiquement.

## Structure du code

| Élément | Fichier |
|---|---|
| Migrations | `database/migrations/xxxx_create_auteurs_table.php`, `xxxx_create_livres_table.php` |
| Modèles | `app/Models/Auteur.php` (`hasMany`), `app/Models/Livre.php` (`belongsTo`) |
| Contrôleurs | `app/Http/Controllers/AuteurController.php`, `LivreController.php` |
| Routes | `routes/web.php` (`Route::resource(...)->except(['show'])`) |
| Vues | `resources/views/layout.blade.php`, `auteurs/` et `livres/` (`index`, `create`, `edit`) |

## Installation

Prérequis : PHP 8.4.1 ou plus, Composer et MySQL.

```bash
git clone https://github.com/HajarAl1/laravel-auteurs-livres.git
cd laravel-auteurs-livres
composer install
cp .env.example .env
php artisan key:generate
```

Dans `.env`, configurer la base de données :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nom_de_la_base
DB_USERNAME=root
DB_PASSWORD=
```

Puis créer la base dans MySQL (par exemple avec phpMyAdmin) et lancer :

```bash
php artisan migrate
php artisan serve
```

## Utilisation

- Auteurs : http://127.0.0.1:8000/auteurs
- Livres : http://127.0.0.1:8000/livres

Commencer par ajouter au moins un auteur : la liste déroulante du formulaire des livres affiche les auteurs existants.

## Présentation

Le fichier `Presentation_Laravel_Auteurs_Livres.pptx` explique le code étape par étape : diagramme, migrations, modèles, routes, contrôleurs, vues et démonstration.
