TransfertPro - Système de Gestion de Transfert de Fonds (Tchad)
TransfertPro est une application web PHP/MySQL conçue pour digitaliser et sécuriser les opérations de transfert d'argent entre les 23 provinces du Tchad. Le système permet une gestion fluide des envois, des retraits et un audit complet pour l'administrateur.

🚀 Fonctionnalités Clés
👤 Espace Agent (Agences locales)
Envoi sécurisé : Formulaire de saisie avec génération automatique de codes de transaction uniques.

Retrait vérifié : Système de recherche de code avec vérification de la ville de destination et du statut de paiement.

Tableau de bord : Vue rapide sur les transactions du jour effectuées par l'agence.

🛡️ Espace Administrateur (Siège)
Dashboard Financier : Statistiques en temps réel sur le volume total payé et les fonds en circulation.

Gestion du Réseau : Création, modification et désactivation des comptes agents par province.

Journal des Flux : Liste exhaustive de toutes les transactions avec filtres avancés (ville, statut).

Audit & Sécurité : Journal des logs (boîtier noir) enregistrant chaque action critique avec l'adresse IP et l'horodatage.

🛠️ Stack Technique
Backend : PHP 8.x (Architecture procédurale sécurisée via PDO).

Base de données : MySQL.

Frontend : HTML5, CSS3 (Custom), Bootstrap 5.3, Bootstrap Icons.

Design : Google Fonts (Plus Jakarta Sans, Inter, JetBrains Mono).

📦 Installation & Configuration
1. Prérequis
Serveur local (XAMPP, WAMP ou Laragon).

PHP >= 7.4.

2. Base de données
Créez une base de données nommée transfert_pro.

Importez le fichier database.sql (fourni dans le dossier /sql).

3. Configuration du projet
Modifiez le fichier includes/config.php avec vos accès locaux :

PHP
define('DB_HOST', 'localhost');
define('DB_NAME', 'transfert_pro');
define('DB_USER', 'root');
define('DB_PASS', '');
4. Accès par défaut
Admin : admin@transfert.td / Mot de passe : admin123

Agent (Exemple) : agent.ndjamena@transfert.td / Mot de passe : agent123

📂 Structure du Projet
Plaintext
/
├── admin/              # Espace d'administration (index, agents, logs, etc.)
├── agent/              # Espace guichet (envoi, réception, dashboard)
├── includes/           # Fichiers de configuration et fonctions globales
│   ├── config.php      # Connexion BDD
│   ├── functions.php   # Sécurité, Auth, Logs
│   ├── header.php      # Barre de navigation commune
│   └── footer.php      # Pied de page
├── assets/             # CSS, JS, Images
├── sql/                # Script de création de la base de données
├── index.php           # Page de connexion (Login)
└── logout.php          # Script de déconnexion
🔒 Sécurité Implémentée
Mots de passe : Hachage via password_hash() avec l'algorithme BCRYPT.

Injections SQL : Utilisation systématique de requêtes préparées avec PDO.

Contrôle d'accès : Fonction checkAuth() pour restreindre les pages selon le rôle (Admin vs Agent).

Audit Trail : Enregistrement de chaque mouvement financier dans la table logs.

👨‍💻 Auteurs
Ahmat - Développeur principal & Lead Designer.