# Exemples d'utilisation de l'API SERP

## 🔐 Authentification

### Inscription d'un nouveau vendeur
```bash
curl -X POST http://localhost:8000/api/v1/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Garage Dupont",
    "email": "garage.dupont@example.com",
    "password": "motdepasse123",
    "password_confirmation": "motdepasse123",
    "role": "VENDEUR",
    "phone": "01 23 45 67 89",
    "address": "123 Rue de la Paix",
    "city": "Paris",
    "postal_code": "75001",
    "company_name": "Garage Dupont SARL",
    "siret": "12345678901234",
    "tva_number": "FR12345678901"
  }'
```

### Inscription d'un client
```bash
curl -X POST http://localhost:8000/api/v1/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Jean Martin",
    "email": "jean.martin@example.com",
    "password": "motdepasse123",
    "password_confirmation": "motdepasse123",
    "role": "CLIENT",
    "phone": "06 12 34 56 78",
    "address": "456 Avenue des Champs",
    "city": "Lyon",
    "postal_code": "69000"
  }'
```

### Connexion
```bash
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "jean.martin@example.com",
    "password": "motdepasse123"
  }'
```

**Réponse :**
```json
{
  "success": true,
  "message": "Connexion réussie",
  "data": {
    "user": {
      "id": 1,
      "name": "Jean Martin",
      "email": "jean.martin@example.com",
      "role": {
        "value": "CLIENT",
        "label": "Client"
      },
      "phone": "06 12 34 56 78",
      "is_verified": false,
      "is_active": true,
      "created_at": "2024-01-01T00:00:00.000000Z"
    },
    "token": "1|abcdefghijklmnopqrstuvwxyz",
    "token_type": "Bearer"
  }
}
```

### Récupération du profil utilisateur
```bash
curl -X GET http://localhost:8000/api/v1/auth/me \
  -H "Authorization: Bearer 1|abcdefghijklmnopqrstuvwxyz"
```

### Déconnexion
```bash
curl -X POST http://localhost:8000/api/v1/auth/logout \
  -H "Authorization: Bearer 1|abcdefghijklmnopqrstuvwxyz"
```

## 🔒 Gestion des rôles et permissions

### Accès aux routes spécifiques par rôle

#### Client - Accès aux commandes
```bash
# Accessible uniquement aux utilisateurs avec le rôle CLIENT
curl -X GET http://localhost:8000/api/v1/client/orders \
  -H "Authorization: Bearer CLIENT_TOKEN"
```

#### Vendeur - Gestion des produits
```bash
# Accessible uniquement aux utilisateurs avec le rôle VENDEUR
curl -X GET http://localhost:8000/api/v1/seller/products \
  -H "Authorization: Bearer VENDEUR_TOKEN"
```

#### Transporteur - Gestion des livraisons
```bash
# Accessible uniquement aux utilisateurs avec le rôle TRANSPORTEUR
curl -X GET http://localhost:8000/api/v1/transporter/deliveries \
  -H "Authorization: Bearer TRANSPORTEUR_TOKEN"
```

## 📝 Gestion des erreurs

### Tentative d'accès non autorisé
```bash
curl -X GET http://localhost:8000/api/v1/seller/products \
  -H "Authorization: Bearer CLIENT_TOKEN"
```

**Réponse d'erreur :**
```json
{
  "success": false,
  "message": "Accès non autorisé"
}
```

### Données invalides lors de l'inscription
```bash
curl -X POST http://localhost:8000/api/v1/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "",
    "email": "email-invalide",
    "password": "123",
    "role": "ROLE_INVALIDE"
  }'
```

**Réponse de validation :**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "name": ["Le nom est obligatoire"],
    "email": ["L'email doit être valide"],
    "password": ["Le mot de passe doit contenir au moins 8 caractères"],
    "role": ["Le rôle sélectionné n'est pas valide"]
  }
}
```

## 🧪 Tests avec PHPUnit

### Lancer tous les tests
```bash
php artisan test
```

### Lancer uniquement les tests d'authentification
```bash
php artisan test --filter AuthTest
```

### Lancer les tests avec couverture
```bash
php artisan test --coverage
```

## 🔧 Commandes utiles pour le développement

### Créer une nouvelle entité complète
```bash
# Exemple pour créer l'entité Product
php artisan make:model Product -a
php artisan make:resource ProductResource
php artisan make:service ProductService
php artisan make:repository ProductRepository
php artisan make:test ProductTest
```

### Vider le cache et recharger l'autoload
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
composer dump-autoload
```

### Générer des données de test
```bash
php artisan db:seed
```

## 📱 Exemples d'intégration frontend

### JavaScript/Axios
```javascript
// Configuration Axios
const api = axios.create({
  baseURL: 'http://localhost:8000/api/v1',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  }
});

// Intercepteur pour ajouter le token
api.interceptors.request.use(config => {
  const token = localStorage.getItem('auth_token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

// Inscription
const register = async (userData) => {
  try {
    const response = await api.post('/auth/register', userData);
    localStorage.setItem('auth_token', response.data.data.token);
    return response.data;
  } catch (error) {
    console.error('Erreur inscription:', error.response.data);
  }
};

// Connexion
const login = async (email, password) => {
  try {
    const response = await api.post('/auth/login', { email, password });
    localStorage.setItem('auth_token', response.data.data.token);
    return response.data;
  } catch (error) {
    console.error('Erreur connexion:', error.response.data);
  }
};
```

### Curl avec variables d'environnement
```bash
# Définir le token dans une variable
export API_TOKEN="1|abcdefghijklmnopqrstuvwxyz"
export API_URL="http://localhost:8000/api/v1"

# Utiliser les variables
curl -X GET $API_URL/auth/me \
  -H "Authorization: Bearer $API_TOKEN"
```