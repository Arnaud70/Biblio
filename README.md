# 📚 Biblio Manager - Système de Gestion de Bibliothèque

Un système complet de gestion de bibliothèque en ligne basé sur PHP, MySQL et une architecture MVC profesionnelle.

## 🚀 Caractéristiques

### Espace Visiteur
- 📖 Catalogue de livres consultable
- 🔍 Recherche multicritère (titre, auteur, catégorie, ISBN)
- 📝 Système d'inscription et connexion sécurisé
- 🎫 Réservation de livres
- 📋 Gestion des réservations personnelles
- 📰 Consultation des actualités
- 📧 Formulaire de contact

### Dashboard Administrateur
- 📊 Statistiques en temps réel
- 📚 CRUD complet pour les livres
- 👥 Gestion des utilisateurs
- 🎟️ Gestion des réservations
- 📰 Publication d'actualités
- 🏷️ Gestion des catégories
- 🔐 Contrôle des accès par rôle

## 🛠️ Stack Technologique

- **Frontend:** HTML5, CSS3, JavaScript vanilla
- **Backend:** PHP 7.4+
- **Base de données:** MySQL 5.7+
- **Serveur:** Apache avec mod_rewrite
- **Architecture:** MVC (Model-View-Controller)

## 📋 Prérequis

- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Apache 2.4 ou supérieur
- WAMP/XAMPP/MAMP installé

## 🔧 Installation

### 1. Télécharger le projet

```bash
# Cloner dans le répertoire WAMP
cd c:/wamp64/www/
git clone <repository-url> biblio
cd biblio
```

### 2. Créer la base de données

```bash
# Ouvrir phpMyAdmin
# Aller dans http://localhost/phpmyadmin

# Créer une nouvelle base de données nommée: library_db
# Importer le script SQL:
# database/library.sql
```

**Ou en ligne de commande MySQL:**

```bash
mysql -u root -p < database/library.sql
```

### 3. Configuration

Éditer `config.php` et vérifier les paramètres:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'library_db');
define('DB_PORT', 3306);
```

### 4. Démarrer le serveur

```bash
# Dans WAMP, cliquer sur "Start All"
# Ou en ligne de commande PHP:
php -S localhost:8000
```

### 5. Accéder à l'application

- **Site public:** http://localhost/biblio
- **Admin:** http://localhost/biblio/index.php?page=admin-dashboard
- **Email admin:** admin@library.local
- **Mot de passe:** (remplacer le hash dans la BD avec password_hash('password'))

## 📁 Structure du Projet

```
biblio/
├── config.php                    # Configuration centralisée
├── index.php                     # Point d'entrée
├── router.php                    # Routeur des requêtes
├── database/
│   └── library.sql              # Script SQL complet
├── app/
│   ├── controllers/             # Contrôleurs MVC
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   ├── BookController.php
│   │   └── AdminController.php
│   ├── models/                  # Modèles de données
│   │   ├── Database.php         # Classe abstraite BD
│   │   ├── User.php
│   │   ├── Book.php
│   │   ├── Category.php
│   │   ├── Reservation.php
│   │   └── News.php
│   └── views/                   # Templates HTML
│       ├── layouts/
│       ├── auth/
│       ├── catalog.php
│       ├── home.php
│       └── admin/
│           ├── dashboard.php
│           ├── books/
│           ├── users/
│           ├── reservations/
│           └── categories/
├── public/
│   ├── css/
│   │   └── style.css           # Styles professionels
│   ├── js/
│   │   └── app.js              # Scripts JavaScript
│   └── uploads/                 # Dossier pour les images
└── logs/                         # Fichiers journaux

```

## 🔐 Sécurité

### Mesures Implémentées

✅ Hachage des mots de passe avec `password_hash()`  
✅ Requêtes préparées PDO contre les injections SQL  
✅ Validation côté serveur  
✅ Tokens CSRF pour les formulaires  
✅ Sessions sécurisées  
✅ Contrôle d'accès par rôle (Admin/User)  
✅ Pagination pour éviter les surcharges  
✅ Logging des actions  

## 👤 Utilisateurs de Test

### Admin
```
Email: admin@library.local
Mot de passe: (voir config.php ou BD)
Rôle: admin
```

### Utilisateur Standard
```
Email: jean.dupont@email.com ou marie.martin@email.com
Mot de passe: (voir la BD)
Rôle: user
```

## 🎯 Fonctionnalités Principales

### 1. Authentification
- Inscription avec validation
- Connexion sécurisée
- Gestion des sessions
- Déconnexion

### 2. Catalogue
- Affichage avec pagination
- Recherche avancée (titre, auteur, catégorie)
- Détails du livre complets
- Couvertures d'images

### 3. Réservations
- Réservation de livres
- Gestion des statuts (en attente, confirmée, retournée)
- Historique des réservations
- Validation par admin

### 4. Admin Dashboard
- **Statistiques:** Livres, utilisateurs, réservations
- **Livres:** CRUD complet, upload d'images
- **Utilisateurs:** Gestion complète, changement de rôle
- **Réservations:** Valider, refuser, marquer comme retournées
- **Catégories:** Gestion des catégories
- **Actualités:** Publication d'actualités

## 📊 Points Terminaux (Routes)

### Publique
```
GET  /index.php?page=home              # Accueil
GET  /index.php?page=catalog           # Catalogue
GET  /index.php?page=book-detail&id=X  # Détails livre
GET  /index.php?page=news              # Actualités
GET  /index.php?page=contact           # Formulaire contact
POST /index.php?page=contact           # Soumettre contact
```

### Authentification
```
GET  /index.php?page=register          # Inscription
POST /index.php?page=register          # Soumettre
GET  /index.php?page=login             # Connexion
POST /index.php?page=login             # Authentifier
GET  /index.php?page=logout            # Déconnexion
GET  /index.php?page=profile           # Profil utilisateur
POST /index.php?page=profile           # Mettre à jour le profil
```

### Admin
```
GET  /index.php?page=admin-dashboard         # TDB Admin
GET  /index.php?page=admin-books             # Liste livres
GET  /index.php?page=admin-books-create      # Ajouter livre
POST /index.php?page=admin-books-store       # Enregistrer
GET  /index.php?page=admin-books-edit&id=X   # Éditer
POST /index.php?page=admin-books-update&id=X # Mettre à jour
POST /index.php?page=admin-books-delete&id=X # Supprimer

GET  /index.php?page=admin-users            # Liste utilisateurs
GET  /index.php?page=admin-user-detail&id=X # Détails
POST /index.php?page=admin-user-update&id=X # Mettre à jour
POST /index.php?page=admin-user-delete&id=X # Supprimer

GET  /index.php?page=admin-reservations             # Liste
GET  /index.php?page=admin-reservation-detail&id=X  # Détails
POST /index.php?page=admin-reservation-confirm&id=X # Confirmer
POST /index.php?page=admin-reservation-reject&id=X  # Refuser
POST /index.php?page=admin-reservation-return&id=X  # Retourné

GET  /index.php?page=admin-categories       # Liste catégories
GET  /index.php?page=admin-category-create  # Créer
GET  /index.php?page=admin-category-edit    # Éditer
```

## 🎨 Design & Responsive

- **Palette:** Bleu foncé (#1a365d), blanc, gris
- **Sidebar fixe** pour l'admin
- **Responsive** pour mobile/tablette/desktop
- **Cartes statistiques** modernes
- **Tableaux** professionnels avec pagination

## 🐛 Débogage & Logs

Les logs sont sauvegardés dans `/logs/`

Pour activer le mode debug, éditer `config.php`:

```php
define('DEBUG_MODE', true); // true = développement, false = production
```

## 📝 Notes Importantes

1. **Uploads d'images:** Les fichiers uploadés vont dans `/public/uploads/`
2. **Permissions:** Assurez-vous que `/public/uploads/` et `/logs/` sont accessibles en écriture
3. **Session timeout:** 1 heure par défaut (configurable dans config.php)
4. **Base de données:** Les données de test sont incluses dans library.sql

## 🚀 Optimisations Futures

- Gestion des avis et évaluations
- Système de notification par email
- Intégration d'un moteur de recherche
- Export de rapports (PDF, Excel)
- Graphiques de statistiques avancés
- API REST pour mobile
- Réservations en ligne avec paiement

## 📄 Licence

Ce projet est fourni à titre d'exemple éducatif.

## 👨‍💻 Auteur

**Biblio Manager Team**

---

Pour toute question ou problème, consulter la documentation technique ou contacter l'équipe de support.

**Bonne gestion de votre bibliothèque! 📚**
