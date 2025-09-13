# 🛒 Système de Gestion de Commandes E-commerce

Une application web complète de gestion de commandes développée avec Laravel et MongoDB Atlas, spécialement conçue pour le marché africain.

## 🚀 Fonctionnalités

### 📦 Gestion des Commandes
- ✅ Ajouter une nouvelle commande avec produits multiples
- ✅ Consulter la liste des commandes avec pagination
- ✅ Rechercher les commandes par client ou date
- ✅ Supprimer une commande avec restauration automatique du stock
- ✅ Calcul automatique des totaux en FCFA
- ✅ Gestion des statuts de commande (En attente, Confirmée, Expédiée, Livrée)

### 👥 Gestion des Clients
- ✅ CRUD complet des clients
- ✅ Profils clients avec informations de contact
- ✅ Historique des commandes par client

### 🏷️ Gestion des Produits
- ✅ CRUD complet des produits
- ✅ Gestion des stocks avec alertes
- ✅ Prix en Franc CFA (FCFA)
- ✅ Descriptions détaillées des produits

### 🎨 Interface Utilisateur
- ✅ Design moderne et responsive avec Bootstrap 5
- ✅ Icônes Font Awesome
- ✅ Interface intuitive et conviviale
- ✅ Thème adapté au contexte africain

## 🛠️ Technologies Utilisées

- **Backend**: Laravel 11.x
- **Base de données**: MongoDB Atlas (NoSQL Cloud)
- **Frontend**: Blade Templates, Bootstrap 5, Font Awesome
- **Stockage**: Champs JSON pour approche NoSQL flexible
- **Authentification**: Laravel Auth (prêt à l'emploi)

## 📋 Prérequis

- PHP 8.2+
- Composer
- Extension PHP MongoDB (`ext-mongodb`)
- Compte MongoDB Atlas

## 🔧 Installation

### 1. Cloner le projet
```bash
git clone <repository-url>
cd gestion-commandes
```

### 2. Installer les dépendances
```bash
composer install
```

### 3. Installer l'extension MongoDB PHP
```bash
# Sur macOS avec Homebrew
pecl install mongodb

# Vérifier l'installation
php -m | grep mongodb
```

### 4. Configuration de l'environnement
```bash
# Copier le fichier d'environnement
cp .env.example .env

# Générer la clé d'application
php artisan key:generate
```

### 5. Configurer MongoDB Atlas
Modifier le fichier `.env` avec vos informations MongoDB Atlas :
```env
DB_CONNECTION=mongodb
DB_DSN=mongodb+srv://username:password@cluster.mongodb.net/
DB_DATABASE=gestion_commandes
```

### 6. Peupler la base de données
```bash
# Exécuter les seeders pour créer des données de test
php artisan db:seed
```

### 7. Démarrer le serveur
```bash
php artisan serve
```

L'application sera accessible sur `http://127.0.0.1:8000`

## 📊 Structure de la Base de Données

### Collections MongoDB

#### `clients`
```json
{
  "_id": "ObjectId",
  "nom": "string",
  "email": "string",
  "telephone": "string",
  "adresse": "string",
  "created_at": "date",
  "updated_at": "date"
}
```

#### `produits`
```json
{
  "_id": "ObjectId",
  "nom": "string",
  "description": "string",
  "prix": "float",
  "stock": "integer",
  "created_at": "date",
  "updated_at": "date"
}
```

#### `commandes`
```json
{
  "_id": "ObjectId",
  "client_id": "ObjectId",
  "produits": [
    {
      "produit_id": "ObjectId",
      "nom": "string",
      "prix": "float",
      "quantite": "integer"
    }
  ],
  "total": "float",
  "statut": "string",
  "date_commande": "date",
  "created_at": "date",
  "updated_at": "date"
}
```

## 🌍 Données de Test

L'application inclut des données de test réalistes pour le contexte africain :

- **Clients** : Noms africains authentiques avec coordonnées locales
- **Produits** : Articles typiques du marché africain (textiles, épices, artisanat)
- **Prix** : Tous les montants en Franc CFA (FCFA)
- **Commandes** : Exemples de commandes avec différents statuts

## 🔍 Fonctionnalités de Recherche

- **Recherche par client** : Trouvez toutes les commandes d'un client spécifique
- **Recherche par date** : 
  - Date exacte (format: YYYY-MM-DD)
  - Période (format: YYYY-MM-DD to YYYY-MM-DD)
- **Filtrage par statut** : En attente, Confirmée, Expédiée, Livrée

## 🚀 Déploiement

### MongoDB Atlas
1. Créer un cluster sur [MongoDB Atlas](https://www.mongodb.com/atlas)
2. Configurer les règles de sécurité réseau
3. Créer un utilisateur de base de données
4. Copier la chaîne de connexion dans `.env`

### Serveur Web
L'application peut être déployée sur tout serveur supportant PHP 8.2+ avec l'extension MongoDB.
