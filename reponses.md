

\# Réponses au TP3 - ClubHub



\## Grande question : les inscriptions et les sessions



\### 1. Que se passe-t-il après une inscription à deux événements ?



Les inscriptions sont enregistrées dans la variable :



`$\_SESSION\['registrations']\[$eventId]`



L'utilisateur peut consulter ses inscriptions dans son espace personnel tant que sa session existe.



\### 2. Que se passe-t-il après la déconnexion et la reconnexion ?



Lors de la déconnexion, la fonction logoutUser() vide les données de session, supprime le cookie de session et détruit la session.



Les inscriptions enregistrées dans $\_SESSION\['registrations'] sont donc perdues.



Après une nouvelle connexion, une nouvelle session est créée. Les anciennes inscriptions ne sont plus disponibles.



\### 3. Comment conserver les inscriptions ?



Il faudrait enregistrer les inscriptions dans une base de données permanente comme MySQL, dans une table appelée registrations.



Cette table pourrait contenir :

\- id : identifiant de l'inscription ;

\- user\_id : identifiant de l'utilisateur ;

\- event\_id : identifiant de l'événement ;

\- motivation : motivation de l'utilisateur ;

\- registered\_at : date de l'inscription.



\### 4. Comment permettre à un organisateur de consulter les inscrits ?



L'organisateur doit avoir un compte avec le rôle organizer.



Une page protégée lui permettrait de consulter les inscriptions aux événements de son club.



Les informations seraient récupérées depuis MySQL en reliant les tables users, events et registrations.



Il faudrait également vérifier que l'organisateur consulte uniquement les événements dont il est responsable.
### Conclusion



Après l'inscription à deux événements, l'utilisateur peut

consulter ses inscriptions dans son espace personnel.



Cependant, après la déconnexion, les inscriptions disparaissent

car elles sont stockées dans $\_SESSION\['registrations'].



Pour conserver les inscriptions même après la déconnexion,

il faut les enregistrer dans une base de données MySQL.



