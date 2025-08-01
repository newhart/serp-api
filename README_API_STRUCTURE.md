# API SERP - Structure Laravel

## 📋 Vue d'ensemble

API Laravel complète pour la plateforme SERP (e-commerce pièces auto/moto + réseau social) suivant les meilleures pratiques et l'architecture Repository Pattern + Service Layer.

## 🏗️ Architecture

### Structure des dossiers
```
app/
├── Http/
│   ├── Controllers/Api/
│   │   ├── BaseApiController.php          # Contrôleur de base avec méthodes communes
│   │   └── V1/
│   │       ├── Auth/
│   │       │   └── AuthController.php     # Authentification (login, register, logout)
│   │       ├── Products/                  # Gestion des produits
│   │       ├── Orders/                    # Gestion des commandes
│   │       ├── Social/                    # Fonctionnalités réseau social
│   │       └── Users/                     # Gestion des utilisateurs
│   ├── Requests/
│   │   └── Auth/
│   │       ├── LoginRequest.php           # Validation connexion
│   │       └── RegisterRequest.php        # Validation inscription
│   ├── Resources/
│   │   ├── BaseResource.php               # Resource de base
│   │   └── UserResource.php               # Resource utilisateur
│   └── Middleware/
│       └── CheckUserRole.php              # Middleware vérification rôles
├── Services/
│   ├── BaseService.php                    # Service de base avec logging
│   └── AuthService.php                    # Service d'authentification
├── Repositories/
│   └── BaseRepository.php                 # Repository de base
├── Enums/
│   ├── UserRole.php                       # Rôles utilisateurs
│   ├── ProductCategory.php                # Catégories produits
│   ├── ProductCondition.php               # États des produits
│   └── OrderStatus.php                    # Status des commandes
├── Models/
│   └── User.php                           # Modèle utilisateur avec rôles
└── Traits/                                # Traits réutilisables
```

## 🔐 Authentification et Autorisation

### Laravel Sanctum
- Authentification par tokens API
- Gestion des rôles utilisateurs
- Middleware de vérification des permissions

### Rôles utilisateurs
- **CLIENT** : Acheter des produits, passer des commandes
- **VENDEUR** : Vendre des produits, gérer les commandes
- **TRANSPORTEUR** : Gérer les livraisons
- **MECANICIEN** : Proposer des services, donner des conseils
- **GARAGE** : Gérer services, personnel, inventaire
- **GROSSISTE** : Ventes en gros, commandes bulk
- **PARTICULIER** : Vendre/acheter entre particuliers

## 🛣️ Routes API

### Structure des routes (`routes/api.php`)
```
/api/v1/
├── auth/
│   ├── POST /register        # Inscription
│   ├── POST /login          # Connexion
│   ├── GET /me              # Profil utilisateur (auth)
│   ├── POST /logout         # Déconnexion (auth)
│   └── POST /refresh        # Rafraîchir token (auth)
├── client/                  # Routes CLIENT (middleware: role:CLIENT)
├── seller/                  # Routes VENDEUR (middleware: role:VENDEUR)
├── transporter/            # Routes TRANSPORTEUR (middleware: role:TRANSPORTEUR)
├── mechanic/               # Routes MECANICIEN (middleware: role:MECANICIEN)
├── garage/                 # Routes GARAGE (middleware: role:GARAGE)
├── wholesaler/             # Routes GROSSISTE (middleware: role:GROSSISTE)
├── individual/             # Routes PARTICULIER (middleware: role:PARTICULIER)
├── products/               # Routes produits (tous utilisateurs auth)
├── social/                 # Routes réseau social (tous utilisateurs auth)
└── public/                 # Routes publiques (sans auth)
```

## 📊 Format de réponse JSON standardisé

### Succès
```json
{
    "success": true,
    "message": "Message optionnel",
    "data": {...},
    "meta": {
        "current_page": 1,
        "last_page": 10,
        "per_page": 20,
        "total": 200
    }
}
```

### Erreur
```json
{
    "success": false,
    "message": "Message d'erreur",
    "errors": {...}
}
```

## 🗄️ Base de données

### Migration utilisateurs
Nouveaux champs ajoutés :
- `role` : Rôle de l'utilisateur (enum)
- `phone` : Numéro de téléphone
- `address`, `city`, `postal_code`, `country` : Adresse complète
- `is_verified`, `is_active` : Statuts du compte
- `profile_image` : Image de profil
- `company_name`, `siret`, `tva_number` : Informations entreprise

## 🧪 Tests

### Tests Feature
- `AuthTest.php` : Tests complets d'authentification
  - Inscription utilisateur
  - Connexion/déconnexion
  - Gestion des tokens
  - Vérification des rôles

## 🚀 Installation et démarrage

### 1. Installation des dépendances
```bash
composer install
```

### 2. Configuration environnement
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Configuration base de données
Modifier `.env` avec vos paramètres de BDD :
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=api_serp
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Migrations
```bash
php artisan migrate
```

### 5. Tests
```bash
php artisan test
```

## 📝 Utilisation de l'API

### Inscription
```bash
POST /api/v1/auth/register
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "CLIENT",
    "phone": "0123456789"
}
```

### Connexion
```bash
POST /api/v1/auth/login
{
    "email": "john@example.com",
    "password": "password123"
}
```

### Utilisation du token
```bash
Authorization: Bearer YOUR_TOKEN_HERE
```

## 🎯 Prochaines étapes

1. **Gestion des produits** : Créer les contrôleurs, services, repositories pour les produits
2. **Système de commandes** : Implémentation complète du workflow de commande
3. **Fonctionnalités sociales** : Posts, commentaires, likes, suivis
4. **Upload d'images** : Gestion des images produits et profils
5. **Notifications** : Système de notifications en temps réel
6. **Recherche avancée** : Elasticsearch ou recherche fulltext
7. **Cache** : Mise en cache des données fréquemment consultées

## 📚 Documentation supplémentaire

- [Documentation Laravel](https://laravel.com/docs)
- [Documentation Sanctum](https://laravel.com/docs/sanctum)
- [Postman Collection](./docs/postman/) (à créer)

## 🤝 Contribution

1. Respecter les conventions de codage définies
2. Suivre l'architecture Repository Pattern + Service Layer
3. Créer des tests pour chaque nouvelle fonctionnalité
4. Documenter les nouvelles routes dans ce README