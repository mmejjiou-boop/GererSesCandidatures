# Suivi d'alternance

Application web de suivi de candidatures d'alternance. Elle permet à chaque utilisateur de gérer ses entreprises cibles, de suivre l'avancement de ses candidatures (avec un statut à chaque étape), et de stocker son CV et sa lettre de motivation. Chaque utilisateur ne voit et ne gère que ses propres données.

Projet développé avec Symfony 7.4 dans le cadre de la préparation au titre professionnel **DWWM** (Développeur Web et Web Mobile).

---

## Sommaire

- [Fonctionnalités](#fonctionnalités)
- [Stack technique](#stack-technique)
- [Modèle de données](#modèle-de-données)
- [Prérequis](#prérequis)
- [Installation](#installation)
- [Configuration de la base de données](#configuration-de-la-base-de-données)
- [Lancement du projet](#lancement-du-projet)
- [Sécurité](#sécurité)
- [Structure du projet](#structure-du-projet)
- [Pistes d'évolution](#pistes-dévolution)

---

## Fonctionnalités

- **Authentification complète** : création de compte, connexion, déconnexion, mots de passe hachés.
- **Gestion des entreprises** : création, consultation, modification et suppression (CRUD complet).
- **Gestion des candidatures** : CRUD complet, chaque candidature étant rattachée à une entreprise et dotée d'un statut.
- **Statut de candidature** piloté par une énumération PHP (menu déroulant) : Brouillon, Envoyée, Relancée, Entretien, Acceptée, Refusée.
- **Cloisonnement par utilisateur** : chaque personne ne voit que ses propres entreprises et candidatures.
- **Espace profil** : téléversement du CV et de la lettre de motivation (PDF), avec lien de téléchargement.
- **Tableau de bord** : compteurs de candidatures et d'entreprises sur la page d'accueil.
- **Interface stylisée** avec Tailwind CSS et une barre de navigation commune.

---

## Stack technique

| Domaine | Technologie |
|---|---|
| Langage | PHP 8.3 |
| Framework | Symfony 7.4 |
| ORM | Doctrine ORM |
| Base de données | MySQL 5.7 (via MAMP) |
| Templates | Twig |
| Style | Tailwind CSS 4 (`symfonycasts/tailwind-bundle`) |
| Gestion des fichiers | VichUploaderBundle |
| Assets | AssetMapper |
| Serveur de dev | Symfony CLI |

---

## Modèle de données

Le modèle repose sur trois entités principales et une énumération.

**User** — l'utilisateur authentifié.
- `email`, `roles`, `password`
- `cvFilename`, `lettreFilename` (noms des fichiers stockés, gérés par Vich)
- Relations : possède plusieurs `Entreprise` et plusieurs `Candidature`

**Entreprise** — une entreprise cible.
- `nom`, `ville` (obligatoires)
- `secteur`, `adresse`, `codePostal`, `email`, `telephone`, `siteWeb`, `notes` (facultatifs)
- Relation : appartient à un `User`

**Candidature** — une candidature envoyée à une entreprise.
- `poste`, `statut` (énumération), `dateEnvoi`
- Relations : rattachée à une `Entreprise` et à un `User`

**StatutCandidature** (énumération) — Brouillon, Envoyée, Relancée, Entretien, Acceptée, Refusée.

Relations : un `User` possède plusieurs `Entreprise` et plusieurs `Candidature` ; une `Entreprise` reçoit plusieurs `Candidature`.

---

## Prérequis

- PHP 8.3 ou supérieur, avec les extensions `pdo_mysql`, `intl`, `mbstring`, `fileinfo`
- Composer
- MySQL (par exemple via MAMP)
- Symfony CLI
- Node.js et npm (le binaire Tailwind est téléchargé automatiquement par le bundle)

---

## Installation

Cloner le dépôt puis installer les dépendances PHP :

```bash
git clone <url-du-depot> suivi-alternance
cd suivi-alternance
composer install
```

Installer et initialiser Tailwind (si ce n'est pas déjà fait par `composer install`) :

```bash
php bin/console tailwind:init
```

Créer le dossier de destination des fichiers uploadés :

```bash
mkdir public/uploads
```

---

## Configuration de la base de données

Les identifiants de connexion ne sont **pas** versionnés. Créer un fichier `.env.local` à la racine du projet et y définir la variable `DATABASE_URL`. Exemple pour une base MySQL servie par MAMP (port 8888, utilisateur et mot de passe `root`) :

```dotenv
DATABASE_URL="mysql://root:root@127.0.0.1:8888/suivi_alternance?serverVersion=5.7.24&charset=utf8mb4"
```

Adapter le port, l'utilisateur, le mot de passe et la version de MySQL à votre environnement.

Créer ensuite la base et appliquer les migrations :

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

---

## Lancement du projet

Le projet nécessite **deux processus** lancés en parallèle, dans deux terminaux distincts.

Terminal 1 — le serveur web (Symfony CLI, qui sert aussi les assets à la volée) :

```bash
symfony server:start
```

Terminal 2 — la compilation continue de Tailwind CSS :

```bash
symfony console tailwind:build --watch
```

L'application est alors accessible à l'adresse indiquée par le serveur, généralement **http://127.0.0.1:8000**.

Pour un premier usage : se rendre sur `/register` pour créer un compte, puis se connecter.

---

## Sécurité

Plusieurs mesures assurent la protection des données :

- **Mots de passe hachés** automatiquement (algorithme `auto`, bcrypt ou argon selon disponibilité).
- **Protection CSRF** sur le formulaire de connexion et sur toutes les suppressions.
- **Contrôle d'accès** : l'ensemble des contrôleurs métier requiert le rôle `ROLE_USER`.
- **Cloisonnement par propriétaire** : chaque requête de liste est filtrée par l'utilisateur connecté, chaque création rattache automatiquement l'objet à son auteur, et l'accès aux fiches d'un autre utilisateur est refusé (erreur 403).
- **Filtrage des formulaires** : le menu de sélection d'entreprise dans une candidature ne propose que les entreprises appartenant à l'utilisateur connecté.

---

## Structure du projet
suivi-alternance/
├── assets/
│ └── styles/app.css # Point d'entrée Tailwind
├── config/
│ └── packages/
│ ├── security.yaml # Firewall, provider, hachage
│ └── vich_uploader.yaml # Mapping des fichiers uploadés
├── migrations/ # Migrations Doctrine
├── public/
│ └── uploads/ # CV et lettres stockés
├── src/
│ ├── Controller/ # HomeController, EntrepriseController,
│ │ # CandidatureController, ProfilController,
│ │ # SecurityController, RegistrationController
│ ├── Entity/ # User, Entreprise, Candidature
│ ├── Enum/
│ │ └── StatutCandidature.php
│ ├── Form/ # EntrepriseType, CandidatureType, ProfilType,
│ │ # RegistrationFormType
│ └── Repository/
└── templates/ # Vues Twig (base + une par contrôleur)
---

## Pistes d'évolution

- Entité `Commentaire` : notes libres horodatées rattachées à une candidature.
- Filtres et recherche incrémentale sur la liste des candidatures.
- Répartition des candidatures par statut et candidatures à relancer sur le tableau de bord.
- Mode sombre.
- Export PDF du suivi de candidatures.

---

## Auteur

Projet réalisé par Mohamed Amine dans le cadre de la formation Développeur Web et Web Mobile (DWWM).