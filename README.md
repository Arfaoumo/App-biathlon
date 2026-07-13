# App Biathlon — suivi de sessions de tir

Application web développée en équipe autour du **tir de précision et du biathlon**. Elle permet de créer un profil, de se connecter et de gérer des sessions de tir à partir d’une interface web.

Ce projet a été réalisé dans le cadre d’une compétition nationale d’ingénierie en 2023-2024. L’équipe a remporté la finale organisée à Grenoble avant de participer à la finale nationale à Paris.

## Contexte du projet

L’objectif était de construire une solution numérique accompagnant un dispositif de carabine laser. L’application devait fournir une interface simple pour identifier les tireurs, organiser leurs sessions et exploiter les données de tir.

Le projet a été mené par :

- Ian Boultchynski
- Mohamed Arfaoui
- Margot Fleury
- Mathis Bogey

## Fonctionnalités

- Création d’un profil tireur
- Connexion à un profil existant
- Création d’une nouvelle session de tir
- Sélection et consultation d’une session
- Manipulation de données de sessions et de coordonnées de tirs au format JSON
- Interface web adaptée à une utilisation locale

## Architecture technique

Le projet suit une architecture web légère adaptée à un prototype pédagogique :

```text
Navigateur
├── Pages HTML             interfaces et formulaires
├── Feuilles CSS           mise en forme
├── JavaScript             interactions et gestion des sessions
└── Scripts PHP            profils, connexion et persistance locale
        ├── fichiers texte
        └── données JSON de tirs
```

### Technologies

- **PHP** — traitement côté serveur
- **HTML5** — structure des pages
- **CSS3** — présentation de l’interface
- **JavaScript** — interactions côté navigateur
- **JSON** — représentation des tireurs, sessions et coordonnées de tirs
- **WampServer / Apache** — environnement local utilisé lors du développement

## Structure principale

```text
TSTI2D-6/
├── index.html             accueil
├── inscrire.html          création de profil
├── connexion.php          authentification locale
├── Menu.php               création et sélection des sessions
├── session.html           affichage d’une session
├── *.css                  styles de l’interface
├── data.json              données structurées de tirs
└── *.txt                  données utilisées par le prototype
```

## Installation

### Prérequis

- PHP 8 ou une version compatible
- Apache, WampServer, XAMPP ou un environnement équivalent
- Un navigateur web récent

### Lancement avec WampServer

```bash
git clone https://github.com/Arfaoumo/App-biathlon.git
```

1. Copier le dossier du projet dans le répertoire web de WampServer, généralement `C:\wamp64\www\`.
2. Vérifier les chemins locaux utilisés par les scripts PHP et les adapter au nom du dossier installé.
3. Démarrer Apache depuis WampServer.
4. Ouvrir `http://localhost/App-biathlon/TSTI2D-6/` dans un navigateur.

> Le projet est un prototype pédagogique ancien. Avant toute mise en ligne, la persistance des comptes doit être remplacée par une base de données, les mots de passe doivent être hachés et les entrées doivent être davantage validées.

## Pistes d’amélioration

- Migrer la persistance vers une base de données relationnelle
- Sécuriser l’authentification et les sessions utilisateur
- Calculer et visualiser automatiquement les performances de tir
- Ajouter des graphiques d’évolution par tireur
- Améliorer l’accessibilité et l’affichage mobile
- Ajouter des tests automatisés

## Ce que ce projet nous a apporté

Ce projet nous a permis de travailler en équipe dans un contexte d’ingénierie concret, de relier une interface web à une logique backend et de mieux comprendre les enjeux de structuration et d’intégrité des données.
