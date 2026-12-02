# Session 14 - Défi

Connexion enregistre le jeton toute seule : oui
Créer un article répond 201 sans copier le jeton : oui
Le fichier exporté ne contient aucun jeton : oui

1. Le dépôt est public. Que risquez-vous si le fichier exporté contient un jeton, et comment l'annuler ?

N'importe qui lisant le dépôt public peut utiliser ce jeton pour agir en votre nom (créer, modifier ou supprimer des articles), d'autant plus qu'un jeton Sanctum n'expire pas par défaut. Pour l'annuler, il faut appeler `POST /api/logout` avec ce jeton ou supprimer sa ligne dans la table `personal_access_tokens`.

2. Pourquoi les écritures de l'API passent-elles par les Form Requests et `PostPolicy` plutôt que par des règles écrites dans `Api\PostController` ?

Une seule règle pour deux portes : toute modification de validation ou d'autorisation dans les Form Requests ou `PostPolicy` s'applique simultanément au site web et à l'API, sans duplication ni risque de contradiction.
