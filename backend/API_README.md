# API Laravel - Agrégateur de Transporteurs

Backend API complet pour application de logistique.

## Structure

- **Authentification**: Laravel Sanctum (token-based)
- **Base de données**: MySQL
- **Architecture**: MVC avec Form Requests

## Endpoints API

### Authentification (Publique)

| Méthode | Endpoint | Description |
|---------|----------|-------------|
| POST | `/api/register` | Inscription (client/transporteur) |
| POST | `/api/login` | Connexion |

### Authentification (Protégé)

| Méthode | Endpoint | Description |
|---------|----------|-------------|
| POST | `/api/logout` | Déconnexion |
| GET | `/api/me` | Profil utilisateur |

### Transporteurs (Protégé)

| Méthode | Endpoint | Description |
|---------|----------|-------------|
| GET | `/api/transporteurs` | Liste (+ recherche par destination) |
| POST | `/api/transporteurs` | Créer un transporteur |
| GET | `/api/transporteurs/{id}` | Détails |
| PUT | `/api/transporteurs/{id}` | Modifier |
| DELETE | `/api/transporteurs/{id}` | Supprimer |

### Commandes (Protégé)

| Méthode | Endpoint | Description |
|---------|----------|-------------|
| GET | `/api/commandes` | Liste (filtrable par statut) |
| POST | `/api/commandes` | Créer (client uniquement) |
| GET | `/api/commandes/{id}` | Détails |
| PUT | `/api/commandes/{id}` | Modifier (statut: transporteur uniquement) |
| DELETE | `/api/commandes/{id}` | Supprimer |

## Exemples de Requêtes

### Inscription
```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password",
    "password_confirmation": "password",
    "role": "client"
  }'
```

### Connexion
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password"
  }'
```

### Liste des transporteurs (avec token)
```bash
curl -X GET http://localhost:8000/api/transporteurs \
  -H "Authorization: Bearer VOTRE_TOKEN"
```

### Recherche par destination
```bash
curl -X GET "http://localhost:8000/api/transporteurs?destination=Paris" \
  -H "Authorization: Bearer VOTRE_TOKEN"
```

### Créer une commande
```bash
curl -X POST http://localhost:8000/api/commandes \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer VOTRE_TOKEN" \
  -d '{
    "transporteur_id": 1,
    "destination": "Paris",
    "poids": 5.5,
    "description": "Colis fragile"
  }'
```

### Modifier statut commande (transporteur uniquement)
```bash
curl -X PUT http://localhost:8000/api/commandes/1 \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer VOTRE_TOKEN" \
  -d '{
    "statut": "en_cours"
  }'
```

## Utilisateurs de test (Seeders)

| Email | Mot de passe | Rôle |
|-------|--------------|------|
| client@test.com | password | client |
| transporteur@test.com | password | transporteur |

## Démarrer le serveur

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

## Migrations et Seeders

```bash
php artisan migrate:fresh --seed
```

## Modèles et Relations

- **User**: id, name, email, password, role (client/transporteur)
  - hasMany → Commande
  
- **Transporteur**: id, nom, destination, prix, telephone
  - hasMany → Commande
  
- **Commande**: id, user_id, transporteur_id, destination, poids, description, statut
  - belongsTo → User
  - belongsTo → Transporteur

## Statuts de commande

- `en_attente` (défaut)
- `en_cours`
- `livre`

## Sécurité

- Authentification via Sanctum tokens
- Hash des mots de passe (bcrypt)
- Validation des entrées via Form Requests
- Contrôle d'accès basé sur les rôles
