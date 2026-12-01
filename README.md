# App biathlon

En terminale STI2D, notre équipe a réalisé un prototype pour un club de ski nordique. Le but était de donner aux sportifs une interface pour retrouver leurs sessions. Le projet a remporté le premier prix académique à Grenoble, puis a été présenté à la finale nationale des Olympiades de sciences de l’ingénieur en 2024.

J’ai travaillé sur la partie serveur de l’application web, en PHP. Le prototype permet de créer un profil, de le retrouver et d’ouvrir une session par date. Les dates restent dans le navigateur utilisé.

Équipe du concours : Ian Boultchynski, Mohamed Arfaoui, Margot Fleury et Mathis Bogey.

## Essayer en local

Il faut PHP 8. Depuis la racine du dépôt, lance cette commande.

```sh
php -S 127.0.0.1:8000 -t TSTI2D-6
```

Ouvre [la page d’accueil](http://127.0.0.1:8000/). Crée un profil avec un prénom et un nom fictifs, puis choisis « Nouvelle session ». Le dossier `.local` est créé en dehors du répertoire servi par PHP. Il contient les profils créés sur cette machine.

Le formulaire reconnaît un profil par son prénom et son nom. Il est prévu pour une démonstration locale. Le dépôt web ne comprend pas la chaîne matérielle du prototype présenté au concours.

[Article du lycée](https://www.lycee-louis-lachenal.fr/fr/olympiades-des-sciences-de-lingenieur-2024-concours-academique-des-eleves-de-sti2d-du-lycee)
