# Session 13 - Défi

/api/posts/3 affiche tags avec des noms : oui
/api/posts ne contient aucun body, /api/posts/3 en contient un : oui
Aucune LazyLoadingViolationException : oui

1. Pourquoi ne pas envoyer `body` dans la liste, et qui en profite ?

La liste reste légère : moins d'octets à transmettre sur le réseau et une réponse plus rapide, ce qui profite surtout aux clients mobiles ou à faible bande passante. Le client ne charge le contenu complet (`body`) que lorsqu'un utilisateur ouvre un article précis (`/api/posts/{post}`).

2. Un brouillon renvoie 403. Quel avantage aurait un 404 pour un brouillon ?

Un 404 ne révèle pas qu'un brouillon existe à cet identifiant, alors qu'un 403 confirme son existence tout en refusant l'accès. Le site web fait le même choix que l'API (403 depuis la session 12), car la même règle dans `PostPolicy::view` protège les deux portes.
