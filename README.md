# 🏆 CoachPro - Plateforme de Réservation de Séances Sportives

## 📋 Description

CoachPro est une plateforme web permettant la mise en relation entre sportifs et coachs professionnels. Les sportifs peuvent consulter les profils des coachs, découvrir leurs spécialités et réserver des séances sportives personnalisées en ligne.

## ✨ Fonctionnalités

### Pour les Sportifs
- ✅ Inscription et connexion sécurisées
- 🔍 Recherche et filtrage des coachs par discipline et niveau
- 👤 Consultation des profils détaillés des coachs
- 📅 Réservation de séances avec choix de date et heure
- 📊 Tableau de bord avec statistiques personnelles
- 📋 Gestion des réservations (consultation, annulation)
- 👨 Modification du profil personnel

### Pour les Coachs
- ✅ Inscription et connexion sécurisées
- 📊 Tableau de bord avec statistiques détaillées
- 📋 Gestion des réservations (accepter/refuser)
- 👤 Gestion du profil professionnel (bio, photo, tarifs)
- 🎓 Gestion des certifications
- 🏃 Gestion des disciplines enseignées
- ⏰ Gestion des disponibilités par jour et heure

## 🛠️ Technologies Utilisées

- **Backend**: PHP 7.4+ (procédural, sans OOP)
- **Base de données**: MySQL 5.7+ avec MySQLi
- **Frontend**: HTML5, CSS3 pur (sans framework)
- **JavaScript**: Vanilla JS (sans bibliothèque)
- **Alerts**: SweetAlert2
- **Serveur**: Apache

## 🔒 Sécurité

- ✅ Hashage des mots de passe avec `password_hash()` (bcrypt)
- ✅ Protection contre les injections SQL (mysqli_real_escape_string)
- ✅ Protection contre XSS (htmlspecialchars)
- ✅ Protection CSRF avec tokens
- ✅ Validation côté client (Regex) et serveur
- ✅ Sessions sécurisées

## 📦 Installation

### Prérequis
- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Apache avec mod_rewrite activé
- Navigateur moderne

### Étapes d'installation

1. **Cloner le projet**
```bash
git clone https://github.com/votre-username/coachpro.git
cd coachpro
```

2. **Créer la base de données**
```bash
# Importer le fichier SQL
mysql -u root -p < sql/coachpro.sql
```

3. **Configurer la connexion**
Modifier `config/database.php` avec vos paramètres:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'coachpro');
```

4. **Configurer Apache**
- Placer le projet dans le dossier `htdocs` ou `www`
- Activer mod_rewrite
- Redémarrer Apache

5. **Accéder à l'application**
```
http://localhost/coachpro
```

## 👥 Comptes de test

### Sportif
- Email: `youssef@gmail.com`
- Mot de passe: `password123`

### Coach
- Email: `karim@coach.ma`
- Mot de passe: `password123`

## 📁 Structure du Projet
```
coachpro/
├── config/
│   └── database.php          # Connexion base de données
├── includes/
│   ├── header.php            # En-tête
│   ├── footer.php            # Pied de page
│   └── functions.php         # Fonctions utiles
├── assets/
│   ├── css/
│   │   └── style.css         # Styles CSS
│   ├── js/
│   │   └── main.js           # JavaScript
│   └── images/               # Images
├── auth/
│   ├── login.php             # Connexion
│   ├── register.php          # Inscription
│   ├── process_login.php     # Traitement connexion
│   ├── process_register.php  # Traitement inscription
│   └── logout.php            # Déconnexion
├── sportif/
│   ├── dashboard.php         # Tableau de bord sportif
│   ├── coaches.php           # Liste des coachs
│   ├── coach_profile.php     # Profil d'un coach
│   ├── reserver.php          # Réserver une séance
│   ├── mes_reservations.php  # Mes réservations
│   ├── annuler_reservation.php
│   └── profil.php            # Mon profil
├── coach/
│   ├── dashboard.php         # Tableau de bord coach
│   ├── reservations.php      # Gérer réservations
│   ├── accepter_reservation.php
│   ├── refuser_reservation.php
│   ├── marquer_terminee.php
│   ├── profil.php            # Mon profil
│   └── disponibilites.php    # Mes disponibilités
├── sql/
│   └── coachpro.sql          # Script SQL
├── index.php                 # Page d'accueil
├── 404.php                   # Page erreur 404
├── .htaccess                 # Configuration Apache
└── README.md                 # Documentation
```

## 🎨 Validation des Formulaires

### Regex utilisées:
- **Email**: `/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/`
- **Téléphone**: `/^0[5-7][0-9]{8}$/`
- **Mot de passe**: `/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/`
- **Nom/Prénom**: `/^[a-zA-ZÀ-ÿ\s'-]{2,}$/`

## 📱 Responsive Design

Le site est entièrement responsive et compatible avec:
- 📱 Mobile (320px et plus)
- 📱 Tablette (768px et plus)
- 💻 Desktop (1024px et plus)

## 🐛 Résolution de Problèmes

### Erreur de connexion à la base de données
- Vérifier les identifiants dans `config/database.php`
- Vérifier que MySQL est démarré
- Vérifier que la base `coachpro` existe

### Page 404 non personnalisée
- Vérifier que mod_rewrite est activé
- Vérifier le chemin dans `.htaccess`

### Sessions ne fonctionnent pas
- Vérifier que `session.save_path` est configuré dans php.ini
- Vérifier les permissions du dossier de sessions

## 👨‍💻 Auteur

**Votre Nom**
- GitHub: [@votre-username](https://github.com/votre-username)
- Email: votre.email@example.com

## 📄 Licence

Ce projet est sous licence MIT.

## 🙏 Remerciements

- SweetAlert2 pour les alertes élégantes
- La communauté PHP pour la documentation