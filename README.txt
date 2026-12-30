================================================================================
  ACTIVITÉ N°4 — DONNÉES : MySQL, SQL AVANCÉ, ADMINISTRATION ET PDO/MySQLi
================================================================================
Auteur  : Konan Ulrich
Date    : Juin 2026
Cours   : Développement Web Niveau Intermédiaire — Semaine 4

================================================================================
1. STRUCTURE DU PROJET
================================================================================

Konan_Ulrich_S4_Donnees_MySQL/
├── 00_Atelier_GET_POST/
│   ├── get_form.php
│   ├── get_result.php
│   ├── post_form.php
│   ├── post_result.php
│   └── atelier_get_post_form/
│       ├── index.php
│       ├── form_get.php
│       ├── form_post.php
│       ├── handle_get.php
│       ├── handle_post.php
│       └── css/
│           └── style.css
├── conception/
│   ├── MCD.png
│   ├── MLD.png
│   └── MPD.png
├── sql/
│   ├── gestion_contacts.sql
│   └── schema.sql
├── php/
│   ├── connect_pdo.php
│   └── connect_mysqli.php
├── Volet_B/
│   ├── sql/schema.sql
│   └── php/
│       ├── connect_pdo.php
│       └── connect_mysqli.php
└── README.txt

================================================================================
2. PRÉREQUIS
================================================================================

• Laragon (PHP 8.x + MySQL + Apache)
• phpMyAdmin (inclus dans Laragon)
• VS Code ou éditeur de texte
• Navigateur web

Identifiants MySQL (par défaut Laragon) :
    Hôte        : localhost
    Utilisateur : root
    Mot de passe : (vide)
    Port        : 3306

================================================================================
3. INSTALLATION
================================================================================

3.1 Lancer Laragon
    1. Ouvrir Laragon
    2. Cliquer sur "Start All" (Apache + MySQL)
    3. Vérifier que http://localhost s'ouvre

3.2 Déployer le projet
    1. Copier le dossier dans C:\laragon\www\
    2. Accès : http://localhost/Konan_Ulrich_S4_Donnees_MySQL/

3.3 Importer les bases
    Méthode 1 — phpMyAdmin :
        http://localhost/phpmyadmin → Importer → schema.sql
    Méthode 2 — Ligne de commande :
        mysql -u root -p < "C:\laragon\www\...\sql\schema.sql"

================================================================================
4. URLS DE TEST
================================================================================

Atelier GET/POST :
    http://localhost/.../00_Atelier_GET_POST/get_form.php
    http://localhost/.../00_Atelier_GET_POST/post_form.php
    http://localhost/.../00_Atelier_GET_POST/atelier_get_post_form/

Connexions PHP :
    http://localhost/.../php/connect_pdo.php
    http://localhost/.../php/connect_mysqli.php

phpMyAdmin :
    http://localhost/phpmyadmin

================================================================================
5. FONCTIONNALITÉS RÉALISÉES
================================================================================

Volet A :
✅ Formulaire GET simple (nom, ville) + htmlspecialchars()
✅ Formulaire POST (email, message) + validation email + nl2br()
✅ Formulaire complet (7 champs) avec validation serveur complète
✅ Fonction e() = htmlspecialchars() sur tous les affichages
✅ Design responsive (dark theme, cartes, alertes)
✅ Base gestion_contacts (2 tables, FK CASCADE, données test)

Volet B :
✅ Analyse Merise (4 entités, cardinalités, MCD/MLD/MPD)
✅ Schéma SQL complet (types, contraintes, index, vues)
✅ 7 apprenants, 4 formations, 5 sessions, 14 inscriptions
✅ Connexion PDO (try/catch, exception, utf8mb4, requêtes préparées)
✅ Connexion MySQLi (OO, transactions, requêtes préparées)
✅ Exemples CRUD complets (INSERT, SELECT, UPDATE, DELETE)

================================================================================
6. MESURES DE SÉCURITÉ
================================================================================

XSS          : htmlspecialchars($v, ENT_QUOTES, 'UTF-8') systématique
SQL Injection: Requêtes préparées obligatoires (prepare + execute)
             : bindParam() / bindValue() / bind_param()
Validation   : filter_var(email), ctype_digit(âge), in_array(niveau)
Contraintes  : UNIQUE(email), UNIQUE(apprenant_id, session_id)
             : CHECK(âge, note, dates, places, durée)
Intégrité    : FOREIGN KEY avec ON DELETE CASCADE
Transactions : MySQLi begin_transaction() / commit() / rollback()
Encodage     : utf8mb4 (Unicode complet)

================================================================================