# 🎯 All in One - Système de Gestion Client/Entreprise

## 📋 Description

**All in One** est une application web complète permettant de gérer les informations des clients particuliers et des entreprises. Le système offre des fonctionnalités d'inscription, d'authentification, de recherche avancée et de pagination.

---

## ✨ Fonctionnalités

### 🔐 Authentification
- Connexion sécurisée avec email et mot de passe
- Inscription séparée pour particuliers et entreprises
- Gestion des sessions
- Mot de passe hashé avec bcrypt

### 👥 Gestion des Clients
- Affichage de tous les clients avec pagination
- Recherche en temps réel (minimum 3 caractères)
- Suppression avec confirmation SweetAlert
- Statistiques en temps réel

### 🏢 Gestion des Entreprises
- Enregistrement des informations entreprise
- Comptage et affichage des statistiques

### 🎨 Interface Utilisateur
- Design moderne et responsive
- Animations fluides
- Interface intuitive
- Compatible mobile, tablette et desktop

---

## 🗂️ Structure du Projet

```
all-in-one/
│
├── config/
│   └── database.php              # Configuration BDD et fonctions utilitaires
│
├── includes/
│   ├── header.php                # En-tête commun
│   └── footer.php                # Pied de page commun
│
├── assets/
│   ├── css/
│   │   └── style.css             # Tous les styles CSS
│   ├── js/
│   │   └── app.js                # Scripts JavaScript
│   └── images/
│       └── logo.png              # Logo du site
│
├── pages/
│   ├── login.php                 # Page de connexion
│   ├── status.php                # Choix du statut
│   ├── register-client.php       # Inscription client
│   ├── register-company.php      # Inscription entreprise
│   └── dashboard.php             # Tableau de bord
│
├── actions/
│   ├── login-action.php          # Traitement connexion
│   ├── register-client-action.php    # Traitement inscription client
│   ├── register-company-action.php   # Traitement inscription entreprise
│   ├── delete-client.php         # Suppression client
│   └── logout.php                # Déconnexion
│
├── index.php                     # Page d'accueil
└── database.sql                  # Structure de la base de données
```

---

## 🚀 Installation

### Prérequis
- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Serveur web (Apache/Nginx)
- Extension PHP PDO activée

### Étapes d'installation

1. **Cloner ou télécharger le projet**
   ```bash
   cd /votre/repertoire/web
   ```

2. **Créer la base de données**
   - Ouvrir phpMyAdmin
   - Créer une nouvelle base de données nommée `all_in_one`
   - Importer le fichier `database.sql`

3. **Configurer la connexion**
   - Ouvrir `config/database.php`
   - Modifier les constantes si nécessaire :
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'all_in_one');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

4. **Vérifier les permissions**
   ```bash
   chmod -R 755 /chemin/vers/all-in-one
   ```

5. **Accéder à l'application**
   - Ouvrir votre navigateur
   - Aller à : `http://localhost/all-in-one/`

---

## 📱 Utilisation

### 🏠 Page d'accueil
- Cliquez sur **"Commencer maintenant"** pour vous connecter
- Cliquez sur **"Créer un compte"** pour l'inscription

### 🔑 Connexion
1. Entrez votre email
2. Entrez votre mot de passe
3. Cliquez sur "Se connecter"

### ✍️ Inscription

#### Particulier
1. Choisissez "Client"
2. Remplissez tous les champs requis
3. Le mot de passe doit contenir minimum 6 caractères
4. Confirmez votre mot de passe

#### Entreprise
1. Choisissez "Entreprise"
2. Remplissez les informations de l'entreprise
3. Ajoutez l'adresse complète
4. Créez un mot de passe sécurisé

### 🎛️ Tableau de bord

#### Statistiques
- Nombre total de clients
- Nombre total d'entreprises
- Total des inscrits

#### Recherche
- Tapez au moins 3 caractères
- La recherche se lance automatiquement
- Recherche dans : nom, prénom, email

#### Liste des clients
- Affichage paginé (10 par page)
- Tri par date d'inscription (récent → ancien)
- Bouton de suppression avec confirmation

#### Pagination
- Navigation entre les pages
- Affichage du numéro de page actuel
- Boutons Précédent/Suivant

---

## 🔒 Sécurité

### Mesures implémentées
- ✅ Mots de passe hashés avec `password_hash()`
- ✅ Protection contre les injections SQL (requêtes préparées)
- ✅ Protection XSS (htmlspecialchars)
- ✅ Sessions sécurisées
- ✅ Validation des données côté serveur
- ✅ Vérification d'authentification sur les pages protégées

---

## 🎨 Technologies Utilisées

### Backend
- PHP 7.4+
- MySQL
- PDO (PHP Data Objects)

### Frontend
- HTML5
- CSS3 (avec variables CSS)
- JavaScript (ES6+)
- SweetAlert2 (pour les alertes)

### Design
- Design responsive (mobile-first)
- Animations CSS
- Gradient backgrounds
- Glassmorphism effects

---

## 📊 Base de Données

### Table `clients`
```sql
- id (INT, PRIMARY KEY, AUTO_INCREMENT)
- nom (VARCHAR 100)
- prenom (VARCHAR 100)
- email (VARCHAR 150, UNIQUE)
- telephone (VARCHAR 20)
- mot_de_passe (VARCHAR 255)
- statut (ENUM 'client')
- date_inscription (TIMESTAMP)
```

### Table `entreprises`
```sql
- id (INT, PRIMARY KEY, AUTO_INCREMENT)
- nom_entreprise (VARCHAR 200)
- email (VARCHAR 150, UNIQUE)
- telephone (VARCHAR 20)
- adresse (TEXT)
- mot_de_passe (VARCHAR 255)
- statut (ENUM 'entreprise')
- date_inscription (TIMESTAMP)
```

---

## 🐛 Résolution de problèmes

### Erreur de connexion à la base de données
- Vérifiez les identifiants dans `config/database.php`
- Assurez-vous que MySQL est démarré
- Vérifiez que la base `all_in_one` existe

### Les styles ne s'affichent pas
- Vérifiez le chemin des fichiers CSS
- Videz le cache du navigateur (Ctrl + F5)

### Erreur 404 sur les pages
- Vérifiez la structure des dossiers
- Assurez-vous que mod_rewrite est activé (Apache)

### Les sessions ne fonctionnent pas
- Vérifiez que `session.save_path` est accessible
- Vérifiez les permissions du dossier tmp

---

## 🔄 Améliorations Futures

- [ ] Récupération de mot de passe par email
- [ ] Export des données en CSV/PDF
- [ ] Filtres avancés (par date, statut, etc.)
- [ ] Dashboard avec graphiques
- [ ] Gestion des rôles et permissions
- [ ] API RESTful
- [ ] Mode sombre
- [ ] Notifications en temps réel

---

## 📝 Notes Importantes

- **Sécurité HTTPS** : En production, utilisez HTTPS et modifiez `session.cookie_secure` à `1`
- **Sauvegarde** : Effectuez régulièrement des sauvegardes de la base de données
- **Mise à jour** : Gardez PHP et MySQL à jour
- **Logs** : Activez les logs d'erreur en développement

---

## 👨‍💻 Support

Pour toute question ou problème :
- Consultez la documentation
- Vérifiez les logs d'erreur PHP
- Examinez la console du navigateur (F12)

---

## 📄 Licence

Ce projet est développé à des fins éducatives et professionnelles.

---

## 🎉 Crédits

- **Développement** : Application complète PHP native
- **Design** : Interface moderne et responsive
- **Bibliothèques** : SweetAlert2 pour les alertes

---

**Version** : 1.0.0  
**Date** : 2025

---

### 🚀 Bon développement !