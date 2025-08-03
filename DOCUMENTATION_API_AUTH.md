# 🔐 Documentation API Authentification - SERP

## 📋 Vue d'ensemble

Cette documentation décrit les endpoints d'authentification de l'API SERP, incluant l'enregistrement, la connexion, la déconnexion et la gestion des tokens.

**Base URL**: `http://localhost:8000/api/v1/auth`

**Type d'authentification**: Bearer Token (Laravel Sanctum)

---

## 🚀 Endpoints Disponibles

### 1. 📝 Enregistrement d'un nouvel utilisateur

**POST** `/register`

Crée un nouveau compte utilisateur sur la plateforme SERP.

#### Paramètres de la requête

| Champ | Type | Obligatoire | Description | Exemple |
|-------|------|-------------|-------------|---------|
| `name` | string | ✅ | Nom complet de l'utilisateur (max: 255) | "Pierre Martin" |
| `email` | string | ✅ | Adresse email unique (max: 255) | "pierre.martin@email.com" |
| `password` | string | ✅ | Mot de passe sécurisé | "MonMotDePasse123!" |
| `password_confirmation` | string | ✅ | Confirmation du mot de passe | "MonMotDePasse123!" |
| `role` | string | ✅ | Rôle utilisateur | "CLIENT" |
| `phone` | string | ❌ | Numéro de téléphone (max: 20) | "06 12 34 56 78" |
| `address` | string | ❌ | Adresse postale (max: 255) | "123 rue de la Paix" |
| `city` | string | ❌ | Ville (max: 100) | "Paris" |
| `postal_code` | string | ❌ | Code postal (max: 10) | "75001" |
| `country` | string | ❌ | Pays (max: 100) | "France" |
| `company_name` | string | ❌ | Nom de l'entreprise (max: 255) | "Auto Pièces Plus" |
| `siret` | string | ❌ | Numéro SIRET (14 caractères) | "12345678901234" |
| `tva_number` | string | ❌ | Numéro de TVA (max: 20) | "FR12345678901" |

#### Rôles utilisateur disponibles

| Valeur | Label | Description |
|--------|-------|-------------|
| `CLIENT` | Client | Utilisateur acheteur |
| `VENDEUR` | Vendeur | Vendeur de pièces auto/moto |
| `TRANSPORTEUR` | Transporteur | Service de livraison |
| `MECANICIEN` | Mécanicien | Professionnel de la réparation |
| `GARAGE` | Garage | Entreprise de réparation |
| `GROSSISTE` | Grossiste | Vendeur en gros |
| `PARTICULIER` | Particulier | Vendeur occasionnel |

#### Exemple de requête

```bash
curl -X POST http://localhost:8000/api/v1/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Pierre Martin",
    "email": "pierre.martin@email.com", 
    "password": "MonMotDePasse123!",
    "password_confirmation": "MonMotDePasse123!",
    "role": "CLIENT",
    "phone": "06 12 34 56 78",
    "address": "123 rue de la Paix",
    "city": "Paris",
    "postal_code": "75001",
    "country": "France"
  }'
```

#### Réponse de succès (201)

```json
{
  "success": true,
  "message": "Utilisateur créé avec succès",
  "data": {
    "user": {
      "id": "550e8400-e29b-41d4-a716-446655440000",
      "name": "Pierre Martin",
      "email": "pierre.martin@email.com",
      "role": {
        "value": "CLIENT",
        "label": "Client"
      },
      "phone": "06 12 34 56 78",
      "address": "123 rue de la Paix",
      "city": "Paris",
      "postal_code": "75001",
      "country": "France",
      "full_address": "123 rue de la Paix, 75001 Paris, France",
      "company_name": null,
      "siret": null,
      "tva_number": null,
      "profile_image": null,
      "is_verified": false,
      "is_active": true,
      "email_verified_at": null,
      "created_at": "2025-08-01T10:30:00.000000Z",
      "updated_at": "2025-08-01T10:30:00.000000Z"
    },
    "token": "1|abcdef123456789...",
    "token_type": "Bearer"
  }
}
```

#### Réponses d'erreur

**Validation (422)**
```json
{
  "success": false,
  "message": "Les données fournies ne sont pas valides",
  "errors": {
    "email": ["Cet email est déjà utilisé"],
    "password": ["La confirmation du mot de passe ne correspond pas"]
  }
}
```

**Erreur serveur (500)**
```json
{
  "success": false,
  "message": "Erreur lors de la création du compte"
}
```

---

### 2. 🔑 Connexion utilisateur

**POST** `/login`

Authentifie un utilisateur existant et retourne un token d'accès.

#### Paramètres de la requête

| Champ | Type | Obligatoire | Description | Exemple |
|-------|------|-------------|-------------|---------|
| `email` | string | ✅ | Adresse email de l'utilisateur | "pierre.martin@email.com" |
| `password` | string | ✅ | Mot de passe de l'utilisateur | "MonMotDePasse123!" |

#### Exemple de requête

```bash
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "pierre.martin@email.com",
    "password": "MonMotDePasse123!"
  }'
```

#### Réponse de succès (200)

```json
{
  "success": true,
  "message": "Connexion réussie",
  "data": {
    "user": {
      "id": "550e8400-e29b-41d4-a716-446655440000",
      "name": "Pierre Martin",
      "email": "pierre.martin@email.com",
      "role": {
        "value": "CLIENT",
        "label": "Client"
      },
      "phone": "06 12 34 56 78",
      "address": "123 rue de la Paix",
      "city": "Paris",
      "postal_code": "75001",
      "country": "France",
      "full_address": "123 rue de la Paix, 75001 Paris, France",
      "company_name": null,
      "siret": null,
      "tva_number": null,
      "profile_image": null,
      "is_verified": false,
      "is_active": true,
      "email_verified_at": null,
      "created_at": "2025-08-01T10:30:00.000000Z",
      "updated_at": "2025-08-01T10:30:00.000000Z"
    },
    "token": "1|abcdef123456789...",
    "token_type": "Bearer"
  }
}
```

#### Réponses d'erreur

**Identifiants incorrects (401)**
```json
{
  "success": false,
  "message": "Identifiants incorrects"
}
```

**Validation (422)**
```json
{
  "success": false,
  "message": "Les données fournies ne sont pas valides",
  "errors": {
    "email": ["L'email doit être valide"],
    "password": ["Le mot de passe est obligatoire"]
  }
}
```

---

### 3. 👤 Récupérer l'utilisateur connecté

**GET** `/me`

Retourne les informations de l'utilisateur actuellement connecté.

#### Headers requis

```
Authorization: Bearer {token}
```

#### Exemple de requête

```bash
curl -X GET http://localhost:8000/api/v1/auth/me \
  -H "Authorization: Bearer 1|abcdef123456789..."
```

#### Réponse de succès (200)

```json
{
  "success": true,
  "data": {
    "id": "550e8400-e29b-41d4-a716-446655440000",
    "name": "Pierre Martin",
    "email": "pierre.martin@email.com",
    "role": {
      "value": "CLIENT",
      "label": "Client"
    },
    "phone": "06 12 34 56 78",
    "address": "123 rue de la Paix",
    "city": "Paris",
    "postal_code": "75001",
    "country": "France",
    "full_address": "123 rue de la Paix, 75001 Paris, France",
    "company_name": null,
    "siret": null,
    "tva_number": null,
    "profile_image": null,
    "is_verified": false,
    "is_active": true,
    "email_verified_at": null,
    "created_at": "2025-08-01T10:30:00.000000Z",
    "updated_at": "2025-08-01T10:30:00.000000Z"
  }
}
```

---

### 4. 🚪 Déconnexion

**POST** `/logout`

Déconnecte l'utilisateur et révoque le token actuel.

#### Headers requis

```
Authorization: Bearer {token}
```

#### Exemple de requête

```bash
curl -X POST http://localhost:8000/api/v1/auth/logout \
  -H "Authorization: Bearer 1|abcdef123456789..."
```

#### Réponse de succès (200)

```json
{
  "success": true,
  "message": "Déconnexion réussie"
}
```

---

### 5. 🔄 Rafraîchir le token

**POST** `/refresh`

Génère un nouveau token d'accès et révoque l'ancien.

#### Headers requis

```
Authorization: Bearer {token}
```

#### Exemple de requête

```bash
curl -X POST http://localhost:8000/api/v1/auth/refresh \
  -H "Authorization: Bearer 1|abcdef123456789..."
```

#### Réponse de succès (200)

```json
{
  "success": true,
  "message": "Token rafraîchi avec succès",
  "data": {
    "token": "2|newtoken123456789...",
    "token_type": "Bearer"
  }
}
```

---

## 🔒 Gestion des erreurs d'authentification

### Token manquant ou invalide (401)

```json
{
  "message": "Unauthenticated."
}
```

### Token expiré (401)

```json
{
  "message": "Token has expired."
}
```

---

## 📊 Codes de statut HTTP

| Code | Description |
|------|-------------|
| 200 | Succès |
| 201 | Créé avec succès |
| 401 | Non authentifié |
| 422 | Erreur de validation |
| 500 | Erreur serveur |

---

## 🛠️ Exemples d'implémentation

### JavaScript/Fetch

```javascript
// Enregistrement
const register = async (userData) => {
  const response = await fetch('http://localhost:8000/api/v1/auth/register', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(userData)
  });
  return await response.json();
};

// Connexion
const login = async (email, password) => {
  const response = await fetch('http://localhost:8000/api/v1/auth/login', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify({ email, password })
  });
  return await response.json();
};

// Utilisation avec token
const getProfile = async (token) => {
  const response = await fetch('http://localhost:8000/api/v1/auth/me', {
    headers: {
      'Authorization': `Bearer ${token}`
    }
  });
  return await response.json();
};
```

### PHP/cURL

```php
// Connexion
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost:8000/api/v1/auth/login');
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'email' => 'pierre.martin@email.com',
    'password' => 'MonMotDePasse123!'
]));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json'
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$data = json_decode($response, true);
curl_close($ch);

// Utilisation du token
$token = $data['data']['token'];
```

### Python/Requests

```python
import requests

# Connexion
login_data = {
    'email': 'pierre.martin@email.com',
    'password': 'MonMotDePasse123!'
}

response = requests.post(
    'http://localhost:8000/api/v1/auth/login',
    json=login_data
)

if response.status_code == 200:
    data = response.json()
    token = data['data']['token']
    
    # Utilisation du token
    headers = {'Authorization': f'Bearer {token}'}
    profile = requests.get(
        'http://localhost:8000/api/v1/auth/me',
        headers=headers
    )
```

---

## 🔐 Comptes de test disponibles

Utilisez ces comptes pour tester l'API :

| Email | Mot de passe | Rôle |
|-------|--------------|------|
| pierre.martin@email.com | password123 | CLIENT |
| contact@autopiecesplus.fr | password123 | VENDEUR |
| a.moreau@expressliv.fr | password123 | TRANSPORTEUR |
| p.durand@mecaniquepro.fr | password123 | MECANICIEN |

---

## 📝 Notes importantes

1. **Tokens** : Les tokens générés n'expirent pas automatiquement mais peuvent être révoqués
2. **Sécurité** : Toujours stocker les tokens de manière sécurisée côté client
3. **HTTPS** : En production, utilisez toujours HTTPS pour les requêtes d'authentification
4. **Rate limiting** : L'API peut implémenter une limitation du taux de requêtes
5. **CORS** : L'API supporte CORS pour les requêtes cross-origin

## 🔄 Réinitialisation de mot de passe

### Demander un lien de réinitialisation

**Endpoint :** `POST /api/v1/auth/forgot-password`

**Description :** Envoie un lien de réinitialisation de mot de passe à l'email spécifié.

**Corps de la requête :**
```json
{
    "email": "user@example.com"
}
```

**Réponse de succès (200) :**
```json
{
    "success": true,
    "message": "Un lien de réinitialisation a été envoyé à votre adresse email",
    "data": {
        "reset_token": "TOKEN_TEMPORAIRE" // Uniquement en développement
    }
}
```

**Réponses d'erreur :**
- **400 Bad Request** : Compte désactivé
- **422 Unprocessable Entity** : Email invalide ou inexistant

### Réinitialiser le mot de passe

**Endpoint :** `POST /api/v1/auth/reset-password`

**Description :** Réinitialise le mot de passe avec le token reçu par email.

**Corps de la requête :**
```json
{
    "token": "TOKEN_DE_REINITIALISATION",
    "email": "user@example.com",
    "password": "NouveauMotDePasse123!",
    "password_confirmation": "NouveauMotDePasse123!"
}
```

**Réponse de succès (200) :**
```json
{
    "success": true,
    "message": "Mot de passe réinitialisé avec succès",
    "data": null
}
```

**Réponses d'erreur :**
- **400 Bad Request** : Token invalide ou expiré
- **422 Unprocessable Entity** : Validation des données échouée

### Règles de validation du mot de passe

Le nouveau mot de passe doit respecter les critères suivants :
- Minimum 8 caractères
- Contenir des lettres minuscules et majuscules
- Contenir au moins un chiffre
- Contenir au moins un caractère spécial
- Confirmation du mot de passe identique

### Sécurité

1. **Expiration des tokens** : Les tokens de réinitialisation expirent après 60 minutes
2. **Token unique** : Un seul token actif par email à la fois
3. **Révocation des sessions** : La réinitialisation révoque tous les tokens d'authentification existants
4. **Hash sécurisé** : Les tokens sont stockés sous forme hashée en base de données

### Exemple d'utilisation complète

```bash
# 1. Demander la réinitialisation
curl -X POST http://localhost:8000/api/v1/auth/forgot-password \
  -H "Content-Type: application/json" \
  -d '{
    "email": "user@example.com"
  }'

# 2. Réinitialiser avec le token reçu
curl -X POST http://localhost:8000/api/v1/auth/reset-password \
  -H "Content-Type: application/json" \
  -d '{
    "token": "TOKEN_RECU",
    "email": "user@example.com",
    "password": "NouveauMotDePasse123!",
    "password_confirmation": "NouveauMotDePasse123!"
  }'

# 3. Se connecter avec le nouveau mot de passe
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "user@example.com",
    "password": "NouveauMotDePasse123!"
  }'
```

---

*Documentation générée pour l'API SERP - Version 1.0*