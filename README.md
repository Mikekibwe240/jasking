# Jasking - Système de Gestion des Déchets

Un système complet de gestion des déchets développé avec Laravel, permettant aux utilisateurs de signaler des déchets, aux collecteurs de les récupérer, et aux administrateurs de gérer l'ensemble du processus.

## Fonctionnalités

### Pour les Utilisateurs
- ✅ Création de compte et authentification
- ✅ Signalement des déchets avec quantité et géolocalisation
- ✅ Historique des signalements
- ✅ Modification du profil
- ✅ Suivi du statut des signalements
- ✅ Messagerie avec administrateurs et collecteurs

### Pour les Administrateurs
- ✅ Vue d'ensemble de tous les signalements
- ✅ Gestion des utilisateurs selon leurs rôles
- ✅ Gestion des signalements (supprimer/modifier)
- ✅ Tableau de bord avec statistiques
- ✅ Planification optimisée des collectes
- ✅ Vue des employés/collecteurs disponibles
- ✅ Attribution des signalements aux collecteurs

### Pour les Collecteurs
- ✅ Vue des signalements assignés
- ✅ Tableau de bord selon les privilèges
- ✅ Accepter/terminer les collectes
- ✅ Navigation GPS
- ✅ Chat avec admin et utilisateurs
- ✅ Suivi du temps de collecte

### Fonctionnalités Techniques
- ✅ Géolocalisation automatique
- ✅ Système de messagerie en temps réel
- ✅ Cartes interactives
- ✅ Gestion des rôles et permissions
- ✅ Interface responsive avec Tailwind CSS

## Technologies Utilisées

- **Backend**: Laravel 12.x
- **Frontend**: Blade + Tailwind CSS
- **Base de données**: MySQL
- **Authentification**: Laravel Breeze
- **Permissions**: Spatie Laravel Permission
- **Temps réel**: Pusher
- **Maps**: Integration prévue pour API de géolocalisation

## Installation

### Prérequis
- PHP 8.1+
- Composer
- Node.js & npm
- MySQL
- Laragon (ou XAMPP/WAMP)

### Étapes d'installation

1. **Cloner le projet**
   ```bash
   git clone <repo-url>
   cd jasking
   ```

2. **Installer les dépendances PHP**
   ```bash
   composer install
   ```

3. **Installer les dépendances Node.js**
   ```bash
   npm install
   ```

4. **Configuration de l'environnement**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configurer la base de données**
   - Créer une base de données MySQL nommée `dechets`
   - Modifier le fichier `.env` avec vos paramètres de base de données :
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=dechets
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Exécuter les migrations et seeders**
   ```bash
   php artisan migrate --seed
   ```

7. **Compiler les assets**
   ```bash
   npm run build
   ```

8. **Démarrer le serveur**
   ```bash
   php artisan serve
   ```

## Comptes de Test

Après l'exécution des seeders, vous aurez accès aux comptes suivants :

- **Administrateur**
  - Email: `admin@jasking.com`
  - Mot de passe: `password123`

- **Collecteur**
  - Email: `collector@jasking.com`
  - Mot de passe: `password123`

- **Utilisateur**
  - Email: `user@jasking.com`
  - Mot de passe: `password123`

## Structure du Projet

```
app/
├── Models/
│   ├── User.php           # Utilisateur avec rôles
│   ├── WasteReport.php    # Signalement de déchets
│   ├── Collection.php     # Collecte assignée
│   └── Message.php        # Système de messagerie
├── Http/Controllers/
│   ├── DashboardController.php
│   ├── WasteReportController.php
│   ├── CollectionController.php
│   └── MessageController.php
database/
├── migrations/            # Migrations de base de données
└── seeders/              # Données de test
resources/
├── views/                # Vues Blade
└── js/                   # Assets JavaScript
```

## Développement

### Commandes utiles

```bash
# Démarrer le serveur de développement
php artisan serve

# Compiler les assets en mode développement
npm run dev

# Exécuter les tests
php artisan test

# Nettoyer le cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Conventions de Code

- Utiliser les conventions Laravel standard
- Noms des variables et méthodes en français pour le contenu utilisateur
- Utiliser les relations Eloquent
- Implémenter les autorisations avec Spatie Permission
- Suivre les conventions RESTful

## Licence

Ce projet est sous licence MIT. Voir le fichier [LICENSE](LICENSE) pour plus de détails.

## Support

Pour toute question ou problème, veuillez créer une issue sur le repository GitHub.
