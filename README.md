# Game Over - Projet Annuel ESGI

Site web style instant gaming développée dans le cadre du projet annuel ESGI 1ère année.

## Fonctionnalités

- Système d'inscription/connexion sécurisé
- Boutique de jeux avec panier
- Gestion des événements gaming
- Messagerie entre utilisateurs
- Système de newsletter
- Dashboard administrateur

## Technologies utilisées

**Backend :**
- PHP 8+
- MySQL
- PDO pour l'accès aux données
- PHPMailer pour l'envoi d'emails

**Frontend :**
- HTML / CSS
- Bootstrap
- JavaScript

## Installation

1. Cloner le repository
2. Créer un fichier `.env` avec vos paramètres :
   ```
   DB_HOST=localhost
   DB_NAME=votre_base
   DB_USER=votre_user
   DB_PASS=votre_password
   
   SMTP_HOST=smtp.office365.com
   SMTP_PORT=587
   SMTP_USER=votre-email@outlook.fr
   SMTP_PASS=votre-mot-de-passe
   ```
3. Créer la base de données MySQL nommée selon votre DB_NAME
4. Importer le fichier SQL avec les tables : `projet_annuel.sql`
5. Démarrer un serveur web local (XAMPP, WAMP, ou serveur PHP intégré)

## Structure du projet

- `includes/` - Fichiers d'inclusion (connexion DB, header, footer)
- `assets/` - Ressources CSS, JS et images
- `uploads/` - Fichiers uploadés par les utilisateurs
- `PHPMailer/` - Librairie d'envoi d'emails
- `newsletterTheme/` - Templates pour les newsletters

## Note

Projet étudiant développé à des fins pédagogiques. Ne pas utiliser en production sans audit de sécurité.