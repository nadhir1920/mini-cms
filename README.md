# Mini-CMS

## Description

Mini-CMS est une application web et une API REST construite avec **Laravel 13**, **Blade**, **Tailwind CSS**, **SQLite** et **Laravel Sanctum** dans le cadre de l'atelier _Framework Côté Serveur_. Elle permet de publier, classer (catégories et tags), gérer et exposer des articles via une interface web authentifiée par session et une API JSON protégée par jetons Bearer.

## Fonctionnalités

- **Site public & articles** : page d'accueil avec les derniers articles publiés, filtrage par archive, catégorie ou tag, pagination, pages d'erreur personnalisées (404, 503).
- **Authentification manuelle & rôles** : inscription, connexion (« Se souvenir de moi »), déconnexion avec régénération et invalidation de session, rôles `author` et `admin`, page « Mes articles » (`/mes-articles`).
- **Back-office administrateur (`/admin`)** : gestion complète des catégories, des tags et des rôles utilisateurs, protégée par le middleware `admin` (`EnsureUserIsAdmin`), les Gates (`manage-categories`, `manage-tags`, `Gate::before`) et les Form Requests avec messages en français.
- **Autorisations fines (`PostPolicy`)** : un auteur ne peut modifier, dépublier, supprimer ou consulter en brouillon que ses propres articles ; l'administrateur accède à tous les articles.
- **API REST JSON (`/api`)** : lecture publique paginée avec filtres (`?category=`, `?tag=`, `?per_page=`), endpoints `/api/categories` et `/api/tags` avec comptage des articles publiés, authentification par jetons Sanctum (`/api/login`, `/api/logout`) et écritures protégées réutilisant `StorePostRequest`, `UpdatePostRequest` et `PostPolicy`.
- **Tests automatisés Pest** : 94 tests couvrant le site web, les autorisations, les pages d'erreur, la lecture et l'écriture de l'API.

## Installation

### Bash

```bash
git clone https://github.com/nadhir1920/mini-cms.git
cd mini-cms
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test
```

### PowerShell

```powershell
git clone https://github.com/nadhir1920/mini-cms.git
cd mini-cms
composer install
npm install
npm run build
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test
```

## Comptes de test

Le seeder (`DatabaseSeeder`) crée un administrateur et deux auteurs (mot de passe commun : `password`) :

| Rôle                     | E-mail                                                         | Mot de passe |
| ------------------------ | -------------------------------------------------------------- | ------------ |
| Administrateur (`admin`) | `admin@example.com`                                            | `password`   |
| Auteur (`author`)        | Deux comptes générés par `UserFactory` (visibles dans `users`) | `password`   |

## API

### Endpoints

| Méthode   | URI                          | Nom                    | Accès                       | Action                              |
| --------- | ---------------------------- | ---------------------- | --------------------------- | ----------------------------------- |
| POST      | `/api/login`                 | `api.login`            | Public                      | `Api\AuthController@login`          |
| POST      | `/api/logout`                | `api.logout`           | `auth:sanctum`              | `Api\AuthController@logout`         |
| GET       | `/api/user`                  | —                      | `auth:sanctum`              | Profil de l'utilisateur authentifié |
| GET       | `/api/posts`                 | `api.posts.index`      | Public                      | `Api\PostController@index`          |
| GET       | `/api/posts/{post}`          | `api.posts.show`       | Public (`PostPolicy::view`) | `Api\PostController@show`           |
| POST      | `/api/posts`                 | `api.posts.store`      | `auth:sanctum`              | `Api\PostController@store`          |
| PUT/PATCH | `/api/posts/{post}`          | `api.posts.update`     | `auth:sanctum`              | `Api\PostController@update`         |
| DELETE    | `/api/posts/{post}`          | `api.posts.destroy`    | `auth:sanctum`              | `Api\PostController@destroy`        |
| GET       | `/api/categories`            | `api.categories.index` | Public                      | `Api\CategoryController@index`      |
| GET       | `/api/categories/{category}` | `api.categories.show`  | Public                      | `Api\CategoryController@show`       |
| GET       | `/api/tags`                  | `api.tags.index`       | Public                      | `Api\TagController@index`           |
| GET       | `/api/tags/{tag}`            | `api.tags.show`        | Public                      | `Api\TagController@show`            |

### Authentification par jeton

1. Envoyer `POST /api/login` avec `Accept: application/json` et un corps JSON `{ "email": "admin@example.com", "password": "password" }`.
2. L'API répond `201 Created` avec `{ "token": "...", "token_type": "Bearer" }`.
3. Ajouter l'en-tête `Authorization: Bearer VOTRE_JETON` et `Accept: application/json` sur chaque requête protégée (`/api/posts` en écriture, `/api/logout`, `/api/user`).
4. `POST /api/logout` supprime uniquement le jeton courant (`204 No Content`).

### Codes d'erreur

| Code                  | Signification                                                         |
| --------------------- | --------------------------------------------------------------------- |
| `200` / `201` / `204` | Succès (lecture / création / suppression ou déconnexion)              |
| `401`                 | Jeton absent, invalide ou révoqué (`{"message": "Unauthenticated."}`) |
| `403`                 | Utilisateur authentifié mais non autorisé par `PostPolicy`            |
| `404`                 | Ressource introuvable ou brouillon inaccessible                       |
| `422`                 | Données ou paramètres invalides (`errors` détaillés en français)      |

### Exemple curl.exe

```bash
curl.exe -X POST -H "Accept: application/json" -H "Authorization: Bearer VOTRE_JETON" http://localhost:8000/api/logout
```

## Captures d'écran

### Session 08

![Formulaire de modification avec la catégorie et les tags](screenshots/s08-formulaire-relations.png)

![Page des articles d'une catégorie](screenshots/s08-page-categorie.png)

### Session 09

![Page d'un article avec le message flash « Article créé. »](screenshots/s09-message-flash.png)

![Page Article introuvable pour un identifiant inexistant](screenshots/s09-article-introuvable.png)

### Session 10

![Erreurs de validation en français sur le formulaire de création de catégorie](screenshots/s10-validation.png)

![Page 404 personnalisée intégrée dans le layout du site](screenshots/s10-404.png)

### Session 11

![Connexion réussie avec le nom de l'utilisateur dans la barre de navigation](screenshots/s11-connexion.png)

![Page 403 affichée lorsqu'un auteur tente de modifier l'article d'un autre utilisateur](screenshots/s11-interdit.png)

### Session 12

![Page 403 « Réservé aux administrateurs. » pour un compte auteur sur /admin/tags](screenshots/s12-admin-interdit.png)

![Barre de navigation d'un compte auteur, sans les liens Catégories et Tags](screenshots/s12-menu-auteur.png)

### Session 13

![Postman : réponse JSON de GET /api/posts?per_page=2, avec data, links et meta](screenshots/s13-postman-liste.png)

![Postman : réponse 422 de GET /api/posts?per_page=500, avec le message en français](screenshots/s13-postman-422.png)

### Session 14

![Postman : POST /api/posts avec un jeton Bearer, onglet Body, réponse 201 Created](screenshots/s14-postman-201.png)

![Postman : PUT sur l'article d'un autre auteur, réponse 403](screenshots/s14-postman-403.png)

## Choix d'architecture

### Pourquoi les écritures de l'API passent par PostPolicy

Une seule règle centralisée dans `PostPolicy` décide qui peut voir, créer, modifier ou supprimer un article, aussi bien pour les formulaires web que pour l'API JSON. Si une règle métier évolue, elle est mise à jour à un seul endroit et les deux points d'entrée restent cohérents : l'API ne peut jamais devenir un raccourci permettant de contourner les autorisations du site.

### Pourquoi preventLazyLoading est activé

En développement, `Model::preventLazyLoading(! app()->isProduction())` détecte immédiatement les accès à des relations non chargées dans une boucle (problème N+1, où 20 articles déclencheraient 20 requêtes SQL supplémentaires). Transformer cet oubli silencieux en erreur explicite oblige à utiliser `with()` ou `withCount()` dans les contrôleurs et `whenLoaded()` / `whenCounted()` dans les Resources, tout en restant désactivé en production pour ne pas interrompre le service.

### Pourquoi l'API utilise des jetons et non la session

Le groupe de routes `api` est sans état (_stateless_) : il ne démarre pas de session et n'utilise ni cookie ni protection CSRF, contrairement au site web. Un client non-navigateur (application mobile, script `curl.exe`, Postman) prouve son identité à chaque requête via un jeton Sanctum dans l'en-tête `Authorization: Bearer`, qui peut être révoqué individuellement par `/api/logout` sans affecter les autres appareils connectés.
