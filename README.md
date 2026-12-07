# Vite & Gourmand

Application web de présentation et de commande de menus pour une entreprise de traiteur située à Bordeaux.

Projet réalisé dans le cadre de l'Évaluation en Cours de Formation (ECF) du titre professionnel Développeur Web et Web Mobile — Studi.

## 1. Présentation du projet

Vite & Gourmand est une entreprise de restauration événementielle proposant des menus adaptés à différentes occasions : Noël, Pâques, repas classiques et événements particuliers.

L'objectif de cette application est de développer la visibilité de l'entreprise, de faciliter la consultation de ses menus et de permettre aux clients de commander directement en ligne.

L'application propose également des interfaces de gestion destinées aux employés et aux administrateurs.

## 2. Liens du projet

- Application en production : https://33viteetgourmand.alwaysdata.net/
- Dépôt GitHub : https://github.com/Stupnitsky99/vite-et-gourmand

## 3. Fonctionnalités

### Visiteur

- Consultation de la page d'accueil.
- Consultation du catalogue des menus.
- Recherche et filtrage dynamique des menus.
- Consultation des plats, allergènes et conditions des menus.
- Consultation des avis clients validés.
- Création d'un compte utilisateur.
- Connexion et réinitialisation du mot de passe.
- Envoi d'un message depuis le formulaire de contact.

### Utilisateur

- Gestion des informations personnelles.
- Commande d'un menu.
- Calcul dynamique du prix de la commande.
- Calcul des frais de livraison.
- Application des réductions commerciales.
- Consultation de l'historique des commandes.
- Modification et annulation des commandes selon leur statut.
- Suivi des différentes étapes d'une commande.
- Réception de notifications par e-mail.
- Publication d'un avis après une prestation terminée.

### Employé

- Gestion des menus et de leur composition.
- Gestion des plats et des allergènes.
- Gestion des images des menus.
- Gestion des horaires d'ouverture.
- Consultation et filtrage des commandes.
- Mise à jour des statuts des commandes.
- Gestion des annulations.
- Gestion du retour du matériel.
- Modération des avis clients.

### Administrateur

- Accès aux fonctionnalités de gestion des employés.
- Création et désactivation des comptes employés.
- Consultation des statistiques commerciales.
- Comparaison du nombre de commandes par menu.
- Consultation du chiffre d'affaires par menu et par période.

## 4. Technologies utilisées

| Domaine | Technologie |
|---|---|
| Structure des interfaces | HTML5 |
| Mise en forme | CSS3 |
| Framework CSS | Bootstrap 5.3.8 |
| Interactions côté client | JavaScript Vanilla |
| Développement côté serveur | PHP 8.2 |
| Accès aux données SQL | PDO |
| Base de données relationnelle | MySQL / MariaDB |
| Base de données non relationnelle | MongoDB |
| Gestion des dépendances PHP | Composer |
| Gestion des dépendances front-end | npm |
| Envoi des e-mails | PHPMailer |
| Serveur web | Apache |
| Environnement local | XAMPP |
| Gestion des versions | Git et GitHub |
| Hébergement | alwaysdata |
| Base NoSQL en production | MongoDB Atlas |
| Service SMTP en production | Brevo |

## 5. Architecture de l'application

L'application repose sur une architecture MVC (Modèle-Vue-Contrôleur).

Cette organisation permet de séparer les responsabilités, de faciliter la maintenance du code et de limiter le couplage entre les différentes parties de l'application.

- Les modèles assurent l'accès aux données et participent à la gestion des règles métier.
- Les vues assurent la présentation des informations.
- Les contrôleurs traitent les requêtes HTTP et coordonnent les traitements.
- Les services regroupent les fonctionnalités transversales, notamment les notifications et le calcul des frais de livraison.

Le fichier `public/index.php` constitue le point d'entrée principal de l'application.

### Arborescence principale

```
vite-et-gourmand/
├── app/
│   ├── config/
│   ├── controllers/
│   ├── models/
│   ├── services/
│   └── views/
├── database/
│   ├── schema.sql
│   ├── password_reset.sql
│   └── seed.sql
├── docs/
├── public/
│   ├── uploads/
│   │   └── menus/
│   └── index.php
├── .env.example
├── .gitignore
├── composer.json
├── composer.lock
├── package.json
├── package-lock.json
└── README.md
```

Les dépendances installées et les fichiers de configuration contenant des informations sensibles ne sont pas destinés à être versionnés.

## 6. Installation en local

### 6.1. Prérequis

Avant d'installer l'application, disposer des outils suivants :

- Git.
- PHP 8.2 ou une version compatible avec les dépendances.
- Composer.
- MySQL ou MariaDB.
- MongoDB Community Server ou une instance MongoDB accessible.
- Node.js et npm.
- Apache ou le serveur de développement intégré à PHP.

L'environnement XAMPP peut être utilisé pour disposer de PHP, Apache et MariaDB.

Les extensions PHP nécessaires comprennent notamment PDO MySQL et MongoDB. Les autres extensions requises peuvent être vérifiées à l'aide de Composer.

### 6.2. Récupération du projet

Cloner le dépôt GitHub :

```bash
git clone https://github.com/Stupnitsky99/vite-et-gourmand.git
```

Accéder au répertoire du projet :

```bash
cd vite-et-gourmand
```

Sélectionner la branche principale :

```bash
git switch main
```

### 6.3. Installation des dépendances PHP

Exécuter :

```bash
composer install
```

Vérifier la compatibilité de l'environnement :

```bash
composer check-platform-reqs
```

### 6.4. Installation des dépendances front-end

Exécuter :

```bash
npm ci
```

Cette commande installe les dépendances front-end définies dans le fichier de verrouillage, notamment Bootstrap.

Le script `npm test` fourni par défaut ne constitue pas une suite de tests automatisés.

### 6.5. Configuration de la base de données relationnelle

Démarrer le serveur MySQL ou MariaDB.

Créer une base de données nommée `vite_et_gourmand` avec un encodage UTF-8 compatible avec `utf8mb4`.

Importer le fichier suivant dans la base de données :

```
database/schema.sql
```

Ce fichier contient la structure complète des 14 tables nécessaires au fonctionnement de l'application.

Importer ensuite :

```
database/seed.sql
```

Ce fichier contient 69 enregistrements de démonstration répartis de la manière suivante :

| Données | Nombre |
|---|---:|
| Thèmes | 4 |
| Régimes alimentaires | 4 |
| Allergènes | 14 |
| Plats | 9 |
| Menus | 4 |
| Associations menus et plats | 12 |
| Associations plats et allergènes | 13 |
| Images des menus | 2 |
| Horaires d'ouverture | 7 |
| Total | 69 |

Les deux fichiers images référencés dans les données de démonstration sont situés dans le dossier `public/uploads/menus/`.

Le fichier `seed.sql` ne contient aucun compte utilisateur, aucune commande client et aucune donnée personnelle.

L'importation peut être effectuée depuis phpMyAdmin ou depuis le client MySQL ou MariaDB.

Exemple depuis le client MySQL ou MariaDB, lancé à la racine du projet :

```sql
CREATE DATABASE vite_et_gourmand
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE vite_et_gourmand;

SOURCE database/schema.sql;
SOURCE database/seed.sql;
```

Ces scripts sont destinés à une installation neuve. Ne pas les réimporter dans une base de production existante sans sauvegarde et vérification préalable.

La table `password_resets` est déjà incluse dans le fichier `schema.sql`.

Le fichier complémentaire `database/password_reset.sql` n'est donc pas nécessaire lors d'une nouvelle installation.

### 6.6. Configuration de MongoDB

Démarrer MongoDB ou disposer d'une instance distante accessible.

Vérifier que l'extension MongoDB est activée dans PHP :

```bash
php --ri mongodb
```

La base MongoDB est utilisée pour les statistiques commerciales, notamment au travers de la collection `commandes_statistics`.

Les informations de connexion doivent être renseignées dans la configuration locale de l'application.

### 6.7. Configuration des variables d'environnement

Un fichier `.env.example` est fourni à la racine du projet afin de faciliter la configuration de l'environnement local.

Sous Windows (PowerShell) :

```powershell
Copy-Item .env.example .env
```

Sous Linux ou macOS :

```bash
cp .env.example .env
```

Ces commandes sont destinées à une première installation. Ne pas écraser un fichier `.env` existant.

Adapter ensuite les variables suivantes à l'environnement utilisé :

| Variable | Description |
|---|---|
| DB_HOST | Adresse du serveur MariaDB |
| DB_PORT | Port du serveur MariaDB |
| DB_NAME | Nom de la base de données relationnelle |
| DB_USER | Utilisateur de la base de données |
| DB_PASSWORD | Mot de passe de la base de données |
| MONGODB_URI | URI de connexion à MongoDB |
| MONGODB_DATABASE | Nom de la base de données MongoDB |
| SMTP_HOST | Adresse du serveur SMTP |
| SMTP_PORT | Port du serveur SMTP |
| SMTP_USERNAME | Identifiant SMTP |
| SMTP_PASSWORD | Mot de passe SMTP |
| SMTP_ENCRYPTION | Protocole de chiffrement SMTP |
| SMTP_FROM_EMAIL | Adresse électronique de l'expéditeur |
| APP_URL | URL de l'application |
| CONTACT_EMAIL | Adresse de réception des messages de contact |

Les valeurs proposées dans le fichier `.env.example` correspondent à un environnement de développement local utilisant XAMPP, MongoDB et Mailpit.

Le fichier `.env` est exclu du versionnement Git afin de protéger les informations sensibles.

Le fichier `.env.example` est destiné à être versionné et ne contient aucun identifiant confidentiel de production.

### 6.8. Configuration des e-mails

L'application utilise PHPMailer pour envoyer les notifications transactionnelles.

En développement, un serveur SMTP de test tel que Mailpit peut être utilisé afin de consulter les messages sans envoyer de véritables e-mails aux destinataires.

En production, les notifications sont envoyées par l'intermédiaire du service SMTP Brevo.

### 6.9. Démarrage de l'application

Depuis la racine du projet, exécuter :

```bash
php -S localhost:8000 -t public
```

Ouvrir ensuite l'adresse suivante dans un navigateur :

http://localhost:8000

Avec Apache, le répertoire racine du site doit pointer vers le dossier `public/`.

## 7. Bases de données

### 7.1. Base de données relationnelle

MariaDB permet de stocker les données métier de l'application :

- Utilisateurs et rôles.
- Menus, thèmes et régimes alimentaires.
- Plats et allergènes.
- Commandes.
- Historique des statuts.
- Avis clients.
- Images des menus.
- Horaires d'ouverture.
- Demandes de réinitialisation de mot de passe.

Les relations entre les tables permettent de garantir la cohérence des données.

### 7.2. Base de données non relationnelle

MongoDB est utilisé pour les statistiques commerciales accessibles depuis l'espace administrateur.

Il permet notamment d'effectuer des agrégations afin de comparer les commandes et le chiffre d'affaires associés aux différents menus.

## 8. Sécurité

Plusieurs mécanismes de sécurité ont été intégrés à l'application :

- Hachage des mots de passe.
- Utilisation de requêtes préparées avec PDO.
- Protection des formulaires contre les attaques CSRF.
- Échappement des données affichées dans les vues.
- Validation des données côté serveur.
- Contrôle des rôles et des autorisations.
- Contrôle de l'accès aux commandes des utilisateurs.
- Limitation des tentatives de connexion.
- Jetons temporaires de réinitialisation des mots de passe.
- Contrôle des fichiers téléversés.
- Configuration sécurisée des cookies de session en production.
- Utilisation du protocole HTTPS.
- Séparation des informations sensibles et du code source.

Ces dispositions participent à la sécurisation de l'application sans constituer une garantie absolue contre l'ensemble des vulnérabilités possibles.

## 9. Accessibilité et responsive design

L'application a été conçue pour être utilisable sur ordinateur, tablette et smartphone.

Une attention particulière a été portée aux éléments suivants :

- Structure sémantique des pages HTML.
- Libellés des champs de formulaire.
- Textes alternatifs des images.
- Navigation au clavier.
- Lisibilité des interfaces.
- Adaptation aux différentes tailles d'écran.

Ces dispositions s'inscrivent dans une démarche d'amélioration de l'accessibilité numérique. Elles ne constituent pas une certification de conformité intégrale au RGAA.

## 10. Gestion des versions

Le développement repose sur une organisation Git comprenant :

- `main` : branche principale destinée à la livraison.
- `develop` : branche d'intégration.
- `feature/*` : branches dédiées aux fonctionnalités.
- `fix/*` : branches dédiées aux corrections.

Les fonctionnalités sont développées et testées sur des branches dédiées avant leur intégration dans la branche de développement.

La version destinée à la production est intégrée dans la branche principale.

## 11. Déploiement

L'application est hébergée sur alwaysdata.

L'environnement de production comprend :

- Un serveur web accessible en HTTPS.
- PHP 8.2.
- Une base de données MariaDB.
- Une base MongoDB Atlas.
- Un service SMTP Brevo.
- Un dépôt Git permettant le déploiement du code source.

Le répertoire public de l'application est configuré pour pointer vers `public/`.

Les paramètres de production sont conservés dans un fichier de configuration non destiné au dépôt public.

## 12. Tests et validation

Des tests fonctionnels et techniques ont été réalisés au cours du développement, notamment sur :

- L'inscription et l'authentification.
- La consultation des menus.
- La création et la modification des commandes.
- L'annulation et le suivi des commandes.
- Le calcul des frais de livraison.
- Les espaces utilisateur, employé et administrateur.
- Les notifications par e-mail.
- Les statistiques MongoDB.
- Les contrôles d'accès.
- La protection CSRF.
- Le fonctionnement de l'application en production.

### Validation de l'installation SQL

Le 4 décembre 2026, une installation a été réalisée sur une base de données locale vierge avec MariaDB 10.4.32.

| Vérification | Résultat |
|---|---|
| Création des 14 tables | Réussie |
| Importation du schéma SQL | Réussie |
| Importation des 69 enregistrements | Réussie |
| Vérification de l'encodage UTF-8 des thèmes | Réussie |
| Erreurs SQL lors de l'importation | Aucune |
| Avertissements SQL lors de l'importation | Aucun |

L'encodage des caractères accentués des thèmes a également été vérifié par lecture de leurs valeurs hexadécimales.

Ce test valide l'installation de la structure relationnelle et des données initiales sur l'environnement MariaDB testé.

Les résultats détaillés, les limites identifiées et les pistes d'amélioration sont destinés à être présentés dans la documentation de tests.

## 13. Documentation

Le dossier `docs/` est destiné à regrouper les livrables documentaires du projet :

- Manuel d'utilisation.
- Charte graphique.
- Maquettes des interfaces.
- Documentation de gestion de projet.
- Documentation technique.
- Diagrammes de modélisation.
- Dossier de tests.

## 14. Contexte pédagogique

Ce projet est réalisé dans le cadre du titre professionnel Développeur Web et Web Mobile.

Il mobilise les compétences relatives au développement front-end et back-end d'une application web sécurisée, à la gestion des données SQL et NoSQL ainsi qu'au déploiement d'une application dynamique.

---

Vite & Gourmand — Projet ECF Studi — 2026.