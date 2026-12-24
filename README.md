\# ClubHub - TP3



\## Sécurité des redirections : safeNext()



La fonction safeNext() permet de vérifier la destination

avant de rediriger un utilisateur après sa connexion.



Sans cette vérification, un attaquant pourrait envoyer

un lien contenant une adresse externe malveillante

dans le paramètre next.



L'utilisateur pourrait être redirigé vers un faux site

qui cherche à récupérer ses informations.



Cette faille est appelée Open Redirect.



La fonction safeNext() accepte uniquement les chemins

locaux commençant par "/" et refuse les destinations

commençant par "//".



Elle permet donc de limiter les redirections aux pages

locales de l'application ClubHub.

