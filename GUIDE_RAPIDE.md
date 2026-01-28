# 🚀 Guide de Démarrage Rapide - All in One

## ⚡ Installation en 5 minutes

### 1️⃣ Préparation (2 min)

```bash
# Téléchargez tous les fichiers du projet
# Placez-les dans votre dossier web (htdocs, www, public_html, etc.)
```

### 2️⃣ Base de données (1 min)

1. Ouvrez **phpMyAdmin** : `http://localhost/phpmyadmin`
2. Cliquez sur **"Nouvelle base de données"**
3. Nom : `all_in_one`
4. Interclassement : `utf8mb4_unicode_ci`
5. Cliquez sur **SQL** dans le menu
6. Copiez-collez le contenu du fichier `database.sql`
7. Cliquez sur **Exécuter**

✅ **Base de données créée !**

### 3️⃣ Configuration (30 sec)

Ouvrez le fichier `config/database.php` et vérifiez :

```php
define('DB_HOST', 'localhost');     // ✅ OK pour XAMPP/WAMP
define('DB_NAME', 'all_in_one');    // ✅ Nom de votre BDD
define('DB_USER', 'root');          // ✅ Utilisateur MySQL
define('DB_PASS', '');              // ✅ Mot de passe (vide par défaut)
```

### 4️⃣ Test (30 sec)

Ouvrez votre navigateur et allez à :
```
http://localhost/all-in-one/
```

✅ **Ça marche ? Parfait !**

---

## 🎯 Premier Utilisateur

### Créer un compte test

1. Cliquez sur **"Créer un compte"**
2. Choisissez **"Client"**
3. Remplissez :
   - Nom : `Test`
   - Prénom : `Utilisateur`
   - Email : `test@test.com`
   - Téléphone : `+229 12 34 56 78`
   - Mot de passe : `test123`
   - Confirmation : `test123`
4. Cliquez sur **"S'inscrire"**

✅ **Vous êtes connecté au tableau de bord !**

---

## 🔧 Résolution Rapide

### ❌ Erreur : "Connexion à la base de données impossible"

**Solution :**
1. Vérifiez que MySQL est démarré
2. Ouvrez phpMyAdmin pour tester
3. Vérifiez `config/database.php`

### ❌ Page blanche ou erreur 500

**Solution :**
1. Activez l'affichage des erreurs dans `php.ini` :
   ```ini
   display_errors = On
   error_reporting = E_ALL
   ```
2. Redémarrez Apache
3. Rechargez la page

### ❌ Les styles ne s'affichent pas

**Solution :**
1. Vérifiez que le dossier `assets/` existe
2. Videz le cache : `Ctrl + F5`
3. Vérifiez la console (F12)

### ❌ Erreur 404 sur les pages

**Solution :**
1. Vérifiez l'arborescence des dossiers
2. Assurez-vous que `.htaccess` est présent
3. Vérifiez que `mod_rewrite` est activé (Apache)

---

## 📋 Checklist Post-Installation

- [ ] Base de données créée
- [ ] Configuration database.php OK
- [ ] Page d'accueil s'affiche
- [ ] Inscription fonctionne
- [ ] Connexion fonctionne
- [ ] Dashboard s'affiche
- [ ] Recherche fonctionne
- [ ] Suppression avec confirmation fonctionne
- [ ] Pagination fonctionne

---

## 🎨 Personnalisation Rapide

### Changer les couleurs

Ouvrez `assets/css/style.css` et modifiez :

```css
:root {
    --primary-color: #f29b63;    /* Couleur principale */
    --secondary-color: #2b78e4;  /* Couleur secondaire */
    --dark-bg: #0b1c2d;          /* Fond sombre */
}
```

### Changer le logo

Remplacez `LOGO` par votre logo dans :
- `includes/header.php`
- `index.php`
- Toutes les pages

---

## 📞 Besoin d'aide ?

### Vérifications essentielles

```bash
# PHP version (minimum 7.4)
php -v

# Extensions PHP requises
php -m | grep pdo
php -m | grep pdo_mysql

# Apache modules
apache2ctl -M | grep rewrite
```

### Logs utiles

- **Erreurs PHP** : `php_error.log`
- **Erreurs Apache** : `/var/log/apache2/error.log`
- **Console navigateur** : F12 → Console

---

## 🎓 Ressources

- **Documentation complète** : Voir `README.md`
- **Structure du projet** : Voir section arborescence
- **Sécurité** : Toutes les mesures sont déjà implémentées

---

## ✅ C'est tout !

Votre application est maintenant **opérationnelle** ! 🎉

**Prochaines étapes :**
1. Créer plusieurs comptes test
2. Tester toutes les fonctionnalités
3. Personnaliser le design
4. Ajouter vos propres fonctionnalités

---

**Bonne utilisation ! 🚀**