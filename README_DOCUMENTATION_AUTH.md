# 📚 Guide d'utilisation de la Documentation API Authentification

## 📋 Fichiers créés

Cette documentation complète comprend 4 fichiers :

### 1. 📖 `DOCUMENTATION_API_AUTH.md`
Documentation complète et détaillée des endpoints d'authentification :
- Description de tous les endpoints
- Paramètres requis et optionnels
- Exemples de requêtes/réponses
- Codes d'erreur
- Exemples d'implémentation en différents langages

### 2. 🧪 `test_auth_endpoints.http`
Fichier de tests pour VS Code/IntelliJ avec l'extension REST Client :
- Tests de tous les endpoints
- Tests des cas d'erreur
- Tests de validation
- Prêt à utiliser avec REST Client

### 3. 🔧 `test_auth_script.php`
Script PHP automatique pour tester l'API :
- Tests automatisés
- Validation des réponses
- Rapport de résultats
- Détection d'erreurs

### 4. 📋 `README_DOCUMENTATION_AUTH.md` (ce fichier)
Guide d'utilisation de tous les documents

---

## 🚀 Comment utiliser la documentation

### Méthode 1: Lecture de la documentation
1. Ouvrez `DOCUMENTATION_API_AUTH.md`
2. Suivez les exemples curl
3. Adaptez les exemples à votre langage

### Méthode 2: Tests avec REST Client (VS Code)
1. Installez l'extension "REST Client" dans VS Code
2. Ouvrez `test_auth_endpoints.http`
3. Cliquez sur "Send Request" pour chaque test
4. Modifiez la variable `@token` avec votre token

### Méthode 3: Tests automatiques avec PHP
1. Assurez-vous que le serveur Laravel fonctionne :
   ```bash
   php artisan serve --host=127.0.0.1 --port=8000
   ```
2. Exécutez le script de test :
   ```bash
   php test_auth_script.php
   ```
3. Analysez les résultats

---

## 🔧 Prérequis

### Pour utiliser la documentation
- Serveur Laravel démarré (`php artisan serve`)
- Base de données migrée et seedée
- Ports 8000 disponible

### Pour les tests REST Client
- VS Code avec l'extension "REST Client"
- ou IntelliJ IDEA avec support HTTP

### Pour le script PHP
- PHP 8.1+ avec curl activé
- Serveur Laravel accessible

---

## 📊 Workflow de test recommandé

### 1. Test rapide
```bash
# Démarrer le serveur
php artisan serve

# Dans un autre terminal
php test_auth_script.php
```

### 2. Test détaillé
1. Ouvrir `test_auth_endpoints.http` dans VS Code
2. Tester chaque endpoint individuellement
3. Analyser les réponses

### 3. Développement
1. Consulter `DOCUMENTATION_API_AUTH.md`
2. Implémenter selon les exemples fournis
3. Valider avec les tests

---

## 🎯 Comptes de test disponibles

Les comptes suivants sont créés automatiquement lors du seeding :

| Email | Mot de passe | Rôle | Utilisation |
|-------|--------------|------|-------------|
| pierre.martin@email.com | password123 | CLIENT | Tests de connexion client |
| contact@autopiecesplus.fr | password123 | VENDEUR | Tests de connexion vendeur |
| a.moreau@expressliv.fr | password123 | TRANSPORTEUR | Tests de connexion transporteur |
| p.durand@mecaniquepro.fr | password123 | MECANICIEN | Tests de connexion mécanicien |

---

## 🐛 Résolution des problèmes

### Erreur "Connection refused"
```bash
# Vérifiez que le serveur Laravel fonctionne
php artisan serve --host=127.0.0.1 --port=8000
```

### Erreur "Unauthenticated"
- Vérifiez que le token est correctement copié
- Assurez-vous d'inclure "Bearer " avant le token
- Le token doit être récent (pas expiré)

### Erreur de validation
- Vérifiez les données envoyées
- Consultez la documentation pour les champs requis
- Respectez les formats (email, mot de passe, etc.)

### Erreur "Email already exists"
- Utilisez un email unique pour les tests d'enregistrement
- Ou modifiez l'email dans les tests

---

## 📈 Métriques de tests

Le script PHP fournit un rapport automatique avec :
- ✅ Tests réussis
- ❌ Tests échoués
- 📊 Pourcentage de réussite
- 🎯 Détails des erreurs

Exemple de sortie :
```
📊 RÉSUMÉ DES TESTS
==================================================
Register        : ✅ SUCCÈS
Login           : ✅ SUCCÈS
Profile         : ✅ SUCCÈS
Refresh         : ✅ SUCCÈS
Logout          : ✅ SUCCÈS
--------------------------------------------------
📈 Total: 5/5 tests réussis
🎉 Tous les tests sont passés avec succès !
```

---

## 🔒 Sécurité

### En développement
- Utilisez HTTP sur localhost
- Les tokens de test sont visibles

### En production
- **OBLIGATOIRE** : Utilisez HTTPS uniquement
- Stockez les tokens de manière sécurisée
- Implémentez une expiration des tokens
- Activez le rate limiting

---

## 🚀 Intégration dans votre projet

### Frontend JavaScript/React
```javascript
// Utilisez les exemples de DOCUMENTATION_API_AUTH.md
const authService = {
  login: async (email, password) => { /* ... */ },
  register: async (userData) => { /* ... */ },
  // ...
};
```

### Backend PHP/Laravel
```php
// Pour communiquer avec l'API SERP depuis une autre app
$client = new GuzzleHttp\Client();
$response = $client->post('http://api-serp.local/api/v1/auth/login', [
    'json' => ['email' => $email, 'password' => $password]
]);
```

### Mobile (React Native/Flutter)
- Adaptez les exemples JavaScript/Python
- Stockez les tokens dans le keychain/keystore
- Gérez l'état d'authentification

---

## 📞 Support

En cas de problème :
1. Vérifiez les logs Laravel : `storage/logs/laravel.log`
2. Testez avec le script automatique
3. Consultez la documentation complète
4. Vérifiez la configuration de base de données

---

*Documentation créée pour l'API SERP - Authentification v1.0*