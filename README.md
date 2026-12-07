# Star Wars – MVC en PHP orienté objet

Application web en PHP qui permet de gérer un univers Star Wars : films, personnages, vaisseaux, planètes, espèces et affiliations. Le projet suit l'architecture **MVC** (Modèle – Vue – Contrôleur) et utilise la **programmation orientée objet**.

## Fonctionnalités

- **CRUD complet** (lister, voir le détail, ajouter, modifier, supprimer) pour :
  - les films
  - les personnages (avec envoi d'image)
  - les vaisseaux
  - les planètes
  - les espèces
  - les affiliations
  - les utilisateurs
- **Favoris** : lister, ajouter, supprimer
- **Commentaires** : lister, ajouter, supprimer

## Technologies

- PHP 8 (POO, PDO)
- MySQL / MariaDB
- HTML / CSS
- XAMPP pour l'environnement local

## Structure du projet

```
├── index.php              # Point d'entrée : charge l'autoloader et appelle le routeur
├── config/
│   ├── Autoloader.php     # Charge automatiquement les classes (plus de require partout)
│   └── Database.php       # Connexion PDO à la base de données
├── controllers/
│   ├── Router.php         # Associe ?action=... à un contrôleur et une méthode
│   ├── Controller.php     # Classe mère des contrôleurs (afficher, droits, upload...)
│   └── FilmController.php, PersonnageController.php...
├── models/
│   ├── Entity.php         # Classe mère des entités (méthode hydrate)
│   ├── Manager.php        # Classe mère des managers (connexion PDO)
│   ├── Film.php, Personnage.php...               # Entités : propriétés privées + getters/setters
│   └── FilmManager.php, PersonnageManager.php... # Managers : requêtes SQL qui renvoient des objets
├── views/                 # Pages HTML/PHP, un dossier par entité
└── public/
    ├── css/               # Feuilles de style
    └── uploads/           # Images envoyées
```

### Fonctionnement en POO

- Une **entité** (ex : `Film`) représente une ligne de la table : ses attributs sont `private` et on y accède avec des getters/setters (`$film->getTitre()`).
- Un **manager** (ex : `FilmManager`) fait les requêtes SQL : `getAll()`, `getById()`, `create()`, `update()`, `delete()`. Il renvoie des objets `Film`.
- Un **contrôleur** (ex : `FilmController`) récupère les données du formulaire, remplit l'objet, appelle le manager puis affiche la vue.
- **Héritage** : toutes les entités héritent de `Entity`, tous les managers de `Manager` et tous les contrôleurs de `Controller`.

## Installation

1. Cloner le dépôt dans le dossier `htdocs` de XAMPP :
   ```bash
   git clone https://github.com/cazeauxnathan20-star/Star_Wars_POO.git
   ```
2. Démarrer **Apache** et **MySQL** depuis le panneau XAMPP.
3. Dans phpMyAdmin, créer une base nommée `starwars_db`.
4. Exécuter le script `sql/ajout_role.sql` dans phpMyAdmin (ajoute la colonne `role` et hache les mots de passe).
5. Vérifier les paramètres de connexion dans `config/Database.php` (hôte, port, utilisateur, mot de passe). Par défaut : `localhost`, port `3307`, utilisateur `root`, sans mot de passe.
6. Ouvrir le site dans le navigateur :
   ```
   http://localhost/star-wars-mvc-poo/
   ```

## Rôles et droits

| Action | Visiteur | Utilisateur connecté | Admin |
|---|---|---|---|
| Voir les films, personnages, planètes... | ✅ | ✅ | ✅ |
| Lire les commentaires | ✅ | ✅ | ✅ |
| Écrire un commentaire | ❌ | ✅ | ✅ |
| Ajouter / retirer ses favoris | ❌ | ✅ | ✅ |
| Ajouter, modifier, supprimer (films, personnages...) | ❌ | ❌ | ✅ |
| Supprimer un commentaire | ❌ | ❌ | ✅ |
| Gérer les utilisateurs | ❌ | ❌ | ✅ |

- La connexion utilise les **sessions PHP** (`$_SESSION`).
- Les mots de passe sont hachés avec `password_hash()` et vérifiés avec `password_verify()`.
- Les droits sont vérifiés dans les contrôleurs avec `verifierAdmin()` et `verifierConnexion()` (classe mère `Controller`).
- Compte admin de test : `admin` / `admin123`.

## Utilisation

La navigation passe par le paramètre `action` dans l'URL, sous la forme `entité` + `Action` :

| URL                                 | Effet                          |
|-------------------------------------|--------------------------------|
| `index.php`                         | Page d'accueil                 |
| `index.php?action=filmListe`        | Liste des films                |
| `index.php?action=personnageAjouter`| Formulaire d'ajout de personnage |
| `index.php?action=vaisseauDetail`   | Détail d'un vaisseau           |

Une action inconnue renvoie une page **404**.

## Auteur

Nathan Cazeaux
