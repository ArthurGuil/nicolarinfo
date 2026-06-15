# NicolarInfo — Gestionnaire de contacts

Application web fullstack permettant la collecte et la gestion de formulaires de contact.

- **FrontOffice** : formulaire public de saisie et de modification
- **BackOffice** : espace administrateur sécurisé (liste, modification, suppression)

---

## Sommaire

1. [Architecture globale](#architecture-globale)
2. [Prérequis](#prérequis)
3. [Installation pas à pas](#installation-pas-à-pas)
4. [Structure des dossiers](#structure-des-dossiers)
5. [Base de données — migrations](#base-de-données--migrations)
6. [Modèles et relations](#modèles-et-relations)
7. [Contrôleurs et méthodes](#contrôleurs-et-méthodes)
8. [Routes API](#routes-api)
9. [Composants VueJS](#composants-vuejs)
10. [Authentification Sanctum](#authentification-sanctum)
11. [Règles de validation](#règles-de-validation)
12. [Compte administrateur par défaut](#compte-administrateur-par-défaut)

---

## Architecture globale

```
Nicolarinfo/
├── backend/      ← API REST Laravel 13
└── frontend/     ← SPA VueJS 3 + Tailwind CSS
```

Le backend expose une **API REST pure** sur le port `8000`.  
Le frontend est une **Single Page Application** qui communique avec l'API via Axios sur le port `5173`.  
L'authentification admin est gérée par **Laravel Sanctum** en mode **token Bearer** (stateless).

```
Navigateur  ──────►  VueJS SPA (Vite / port 5173)
                            │
                            │ HTTP / JSON (Axios)
                            ▼
                     Laravel API (port 8000)
                            │
                            ▼
                       MySQL (nicolarinfo)
```

---

## Prérequis

| Outil | Version minimale |
|-------|-----------------|
| PHP | 8.2 |
| Composer | 2.x |
| Node.js | 18.x |
| npm | 9.x |
| MySQL | 5.7 / 8.0 |

---

## Installation pas à pas

### 1. Cloner / copier le projet

```bash
cd c:/wamp64/www
# Le projet est déjà dans Nicolarinfo/
```

### 2. Backend — Laravel

```bash
cd Nicolarinfo/backend

# 2.1 Copier le fichier d'environnement
cp .env.example .env

# 2.2 Éditer .env : renseigner les informations MySQL
#   DB_DATABASE=nicolarinfo
#   DB_USERNAME=root
#   DB_PASSWORD=

# 2.3 Installer les dépendances PHP
composer install

# 2.4 Générer la clé d'application
php artisan key:generate

# 2.5 Créer la base de données MySQL (dans phpMyAdmin ou en CLI)
#   CREATE DATABASE nicolarinfo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 2.6 Exécuter les migrations
php artisan migrate

# 2.7 Créer le compte administrateur par défaut
php artisan db:seed

# 2.8 Lancer le serveur de développement
php artisan serve
# → API disponible sur http://localhost:8000
```

### 3. Frontend — VueJS

```bash
cd Nicolarinfo/frontend

# 3.1 Copier le fichier d'environnement
cp .env.example .env
# VITE_API_URL=http://localhost:8000/api  (déjà configuré)

# 3.2 Installer les dépendances JS
npm install

# 3.3 Lancer le serveur de développement
npm run dev
# → Application disponible sur http://localhost:5173
```

### 4. Accès

| URL | Description |
|-----|-------------|
| `http://localhost:5173/` | Formulaire de contact public |
| `http://localhost:5173/contact/edit/:id` | Modification d'un contact |
| `http://localhost:5173/admin/login` | Connexion administrateur |
| `http://localhost:5173/admin` | Dashboard admin (protégé) |

---

## Structure des dossiers

### Backend (`backend/`)

```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php          ← Login / Logout / Me
│   │   │   ├── ContactController.php       ← CRUD public (FrontOffice)
│   │   │   └── Admin/
│   │   │       └── ContactController.php   ← CRUD admin (BackOffice)
│   │   └── Requests/
│   │       ├── StoreContactRequest.php     ← Validation création contact
│   │       └── UpdateContactRequest.php    ← Validation modification contact
│   └── Models/
│       ├── User.php                        ← Modèle administrateur
│       └── Contact.php                     ← Modèle contact
├── bootstrap/
│   └── app.php                             ← Point d'entrée Laravel 13
├── config/
│   └── cors.php                            ← Config CORS (autorise le frontend)
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 2024_01_01_000002_create_personal_access_tokens_table.php
│   │   └── 2024_01_01_000003_create_contacts_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php              ← Point d'entrée des seeders
│       └── AdminSeeder.php                 ← Crée le compte admin par défaut
├── routes/
│   ├── api.php                             ← Toutes les routes API
│   └── web.php                             ← Route minimale (page d'accueil API)
├── composer.json
└── .env.example
```

### Frontend (`frontend/`)

```
frontend/
├── src/
│   ├── api/
│   │   └── axios.js            ← Instance Axios configurée (baseURL, token, interceptors)
│   ├── assets/
│   │   └── main.css            ← Directives Tailwind CSS
│   ├── router/
│   │   └── index.js            ← Vue Router (routes + guards de navigation)
│   ├── views/
│   │   ├── ContactFormView.vue ← Écran 1 : formulaire de saisie public
│   │   ├── ContactEditView.vue ← Écran 2 : modification d'un contact
│   │   └── admin/
│   │       ├── LoginView.vue   ← Page de connexion admin
│   │       └── DashboardView.vue ← Tableau de bord + liste + modales
│   ├── App.vue                 ← Composant racine (enveloppe <router-view>)
│   └── main.js                 ← Point d'entrée Vue (createApp)
├── index.html                  ← Template HTML Vite
├── vite.config.js              ← Configuration Vite + alias @/
├── tailwind.config.js          ← Configuration Tailwind (content paths)
├── postcss.config.js           ← PostCSS (Tailwind + Autoprefixer)
├── package.json                ← Dépendances npm
└── .env.example                ← Variables d'environnement Vite
```

---

## Base de données — migrations

### Table `users`

Fichier : `0001_01_01_000000_create_users_table.php`

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT (PK) | Identifiant auto-incrémenté |
| `name` | VARCHAR(255) | Nom de l'administrateur |
| `email` | VARCHAR(255) UNIQUE | Email de connexion |
| `email_verified_at` | TIMESTAMP NULL | Date de vérification email |
| `password` | VARCHAR(255) | Mot de passe hashé (bcrypt) |
| `is_admin` | BOOLEAN | Distingue les comptes admin des comptes normaux |
| `remember_token` | VARCHAR(100) NULL | Token "se souvenir de moi" |
| `created_at` / `updated_at` | TIMESTAMP | Horodatage Laravel |

> La colonne `is_admin` est indispensable : seuls les utilisateurs avec `is_admin = true` peuvent se connecter au back-office.

---

### Table `contacts`

Fichier : `2024_01_01_000003_create_contacts_table.php`

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT (PK) | Identifiant auto-incrémenté |
| `nom` | VARCHAR(100) | Nom de famille |
| `prenom` | VARCHAR(100) | Prénom |
| `email` | VARCHAR(255) | Adresse email |
| `telephone` | VARCHAR(10) | Numéro français (10 chiffres) |
| `adresse` | VARCHAR(255) | Adresse postale |
| `code_postal` | VARCHAR(5) | Code postal (5 chiffres) |
| `ville` | VARCHAR(100) | Commune |
| `commentaire` | TEXT NULL | Message libre (sauts de ligne conservés) |
| `created_at` / `updated_at` | TIMESTAMP | Horodatage Laravel |

---

### Table `personal_access_tokens`

Fichier : `2024_01_01_000002_create_personal_access_tokens_table.php`

Gérée automatiquement par **Laravel Sanctum**. Stocke les tokens Bearer des sessions admin actives.

---

## Modèles et relations

### `App\Models\User`

```php
use HasApiTokens, HasFactory, Notifiable;

$fillable = ['name', 'email', 'password', 'is_admin'];
$hidden   = ['password', 'remember_token'];
$casts    = ['is_admin' => 'boolean', 'password' => 'hashed'];
```

- Trait `HasApiTokens` (Sanctum) : permet `$user->createToken()` et `$user->currentAccessToken()`.
- Pas de relation avec Contact : les contacts sont indépendants, soumis par des visiteurs anonymes.

### `App\Models\Contact`

```php
$fillable = ['nom', 'prenom', 'email', 'telephone', 'adresse', 'code_postal', 'ville', 'commentaire'];
```

- Modèle simple, sans relation.
- Le champ `commentaire` est `nullable` pour permettre la soumission sans message.

---

## Contrôleurs et méthodes

### `AuthController`

| Méthode | Route | Description |
|---------|-------|-------------|
| `login()` | `POST /api/admin/login` | Vérifie email + password + is_admin, retourne un token Sanctum |
| `logout()` | `POST /api/admin/logout` | Révoque le token courant |
| `me()` | `GET /api/admin/me` | Retourne les informations de l'admin connecté |

**Détail de `login()` :**
1. Valide que `email` et `password` sont présents
2. Recherche un User avec cet email ET `is_admin = true`
3. Vérifie le mot de passe avec `Hash::check()`
4. Révoque tous les anciens tokens (1 session à la fois)
5. Crée un nouveau token nommé `'admin-token'`
6. Retourne `{ user, token }`

---

### `ContactController` (public)

| Méthode | Route | Description |
|---------|-------|-------------|
| `store()` | `POST /api/contacts` | Crée un contact depuis le formulaire public |
| `show()` | `GET /api/contacts/{id}` | Récupère un contact pour pré-remplir le formulaire de modif |
| `update()` | `PUT /api/contacts/{id}` | Met à jour un contact existant |

---

### `Admin\ContactController` (protégé)

| Méthode | Route | Description |
|---------|-------|-------------|
| `index()` | `GET /api/admin/contacts` | Liste tous les contacts (ordre décroissant) |
| `show()` | `GET /api/admin/contacts/{id}` | Détail d'un contact |
| `update()` | `PUT /api/admin/contacts/{id}` | Modifie un contact depuis le back-office |
| `destroy()` | `DELETE /api/admin/contacts/{id}` | Supprime définitivement un contact |

---

## Routes API

```
Méthode   URL                              Auth        Description
────────  ───────────────────────────────  ──────────  ─────────────────────────────────
POST      /api/contacts                    Publique    Créer un contact
GET       /api/contacts/{id}               Publique    Lire un contact (pour modif)
PUT       /api/contacts/{id}               Publique    Mettre à jour un contact

POST      /api/admin/login                 Publique    S'authentifier (retourne token)

GET       /api/admin/me                    Sanctum     Infos admin connecté
POST      /api/admin/logout               Sanctum     Déconnexion (révoque token)
GET       /api/admin/contacts             Sanctum     Liste tous les contacts
GET       /api/admin/contacts/{id}        Sanctum     Détail d'un contact
PUT       /api/admin/contacts/{id}        Sanctum     Modifier un contact
DELETE    /api/admin/contacts/{id}        Sanctum     Supprimer un contact
```

**Corps attendu pour `POST /api/contacts` et `PUT /api/contacts/{id}` :**

```json
{
  "nom":         "Dupont",
  "prenom":      "Jean",
  "email":       "jean.dupont@example.com",
  "telephone":   "0612345678",
  "adresse":     "12 rue de la Paix",
  "code_postal": "75001",
  "ville":       "Paris",
  "commentaire": "Bonjour,\nJ'aimerais plus d'informations."
}
```

**Corps attendu pour `POST /api/admin/login` :**

```json
{
  "email":    "admin@admin.fr",
  "password": "password"
}
```

**Réponse du login :**

```json
{
  "user":  { "id": 1, "name": "Administrateur", "email": "admin@admin.fr", "is_admin": true },
  "token": "1|AbCdEfGhIjKlMnOpQrStUvWxYz..."
}
```

---

## Composants VueJS

### `src/main.js`

Point d'entrée de l'application. Crée l'instance Vue, attache Vue Router, monte sur `#app`.

---

### `src/App.vue`

Composant racine minimal. Enveloppe `<router-view>` dans un `div` de base Tailwind.

---

### `src/router/index.js`

Configure Vue Router en mode **history** (URLs propres sans `#`).

| Route | Composant | Guard |
|-------|-----------|-------|
| `/` | `ContactFormView` | Aucun |
| `/contact/edit/:id` | `ContactEditView` | Aucun |
| `/admin/login` | `admin/LoginView` | `guestOnly` (redirige si déjà connecté) |
| `/admin` | `admin/DashboardView` | `requiresAuth` (redirige vers login si non connecté) |

**Guards de navigation :**
- `requiresAuth` : vérifie la présence de `admin_token` dans `localStorage`
- `guestOnly` : si un token existe, redirige vers le dashboard (évite d'afficher le login)

---

### `src/api/axios.js`

Instance Axios centralisée :
- `baseURL` : lue depuis `VITE_API_URL` (`.env`)
- **Intercepteur requête** : injecte `Authorization: Bearer <token>` si `admin_token` est présent dans `localStorage`
- **Intercepteur réponse** : si le serveur retourne un `401`, vide le localStorage et redirige vers `/admin/login`

---

### `src/views/ContactFormView.vue` — Écran 1

Formulaire public de saisie d'un nouveau contact.

**Fonctionnement :**
1. L'utilisateur remplit les 8 champs
2. La **validation temps réel** s'active :
   - `email` : validé à chaque frappe (`@input`) et à la perte de focus (`@blur`)
   - `telephone` : validé à chaque frappe, regex `/^0[1-9][0-9]{8}$/`
   - Autres champs : validés à la perte de focus
3. Au submit : validation complète avant l'appel API
4. En cas de succès : redirection automatique vers `/contact/edit/:id`
5. Les erreurs de validation retournées par le serveur (422) sont affichées champ par champ

---

### `src/views/ContactEditView.vue` — Écran 2

Formulaire de modification d'un contact existant.

**Fonctionnement :**
1. Au montage (`onMounted`) : `GET /api/contacts/:id` pour pré-remplir les champs
2. Même logique de validation temps réel que le formulaire de création
3. Au submit : `PUT /api/contacts/:id`
4. Le `textarea` du commentaire conserve et affiche les sauts de ligne nativement

---

### `src/views/admin/LoginView.vue`

Page de connexion sécurisée.

**Fonctionnement :**
1. `POST /api/admin/login` avec email + password
2. Si succès : stockage du token dans `localStorage.admin_token` et des infos user dans `localStorage.admin_user`
3. Redirection vers `/admin`
4. Si échec 422 : affichage des erreurs de champ

---

### `src/views/admin/DashboardView.vue`

Tableau de bord administrateur (composant le plus complet).

**Fonctionnalités :**
- Chargement de la liste au montage via `GET /api/admin/contacts`
- Tableau récapitulatif (nom, prénom, email, téléphone, ville, date)
- **Modale de modification** : formulaire complet avec validation inline
- **Modale de suppression** : confirmation avant `DELETE /api/admin/contacts/:id`
- Bouton d'actualisation manuel
- Bouton de déconnexion (révoque le token côté serveur puis vide le localStorage)
- Utilise `<Teleport to="body">` pour les modales (évite les problèmes de z-index)

---

## Authentification Sanctum

Le projet utilise **Laravel Sanctum en mode token Bearer** (adapté aux SPA découplées).

### Flux complet

```
1. Admin entre ses identifiants sur /admin/login
2. POST /api/admin/login → Laravel vérifie email + password + is_admin
3. Création d'un token Sanctum → retourné dans la réponse JSON
4. VueJS stocke le token dans localStorage
5. Toutes les requêtes suivantes incluent : Authorization: Bearer <token>
6. Le middleware auth:sanctum valide le token et injecte $request->user()
7. À la déconnexion : POST /api/admin/logout → révocation du token en BDD
```

### Pourquoi les tokens plutôt que les cookies ?

Le frontend et le backend sont sur des origines différentes (`5173` vs `8000`). Les tokens Bearer sont plus simples à gérer dans ce contexte que les cookies SameSite, et ne nécessitent pas de CSRF token.

### Sécurité

- Les anciens tokens sont révoqués à chaque nouveau login (1 session active à la fois)
- Le mot de passe est stocké hashé avec bcrypt (cast `'password' => 'hashed'`)
- La route `/api/admin/login` vérifie explicitement `is_admin = true`

---

## Règles de validation

### Côté Frontend (JavaScript)

| Champ | Règle | Événement déclencheur |
|-------|-------|-----------------------|
| Nom | Non vide | `@blur` |
| Prénom | Non vide | `@blur` |
| Email | Regex `/^[^\s@]+@[^\s@]+\.[^\s@]+$/` | `@input` + `@blur` |
| Téléphone | Regex `/^0[1-9][0-9]{8}$/` | `@input` + `@blur` |
| Adresse | Non vide | `@blur` |
| Code postal | Regex `/^[0-9]{5}$/` | `@input` + `@blur` |
| Ville | Non vide | `@blur` |

L'email et le téléphone sont validés **dès la saisie** (UX réactive). Les autres champs le sont à la perte de focus (moins intrusif).

### Côté Backend (Laravel Form Requests)

| Champ | Règles Laravel |
|-------|---------------|
| `nom` | `required`, `string`, `max:100` |
| `prenom` | `required`, `string`, `max:100` |
| `email` | `required`, `email:rfc,dns`, `max:255` |
| `telephone` | `required`, `regex:/^0[1-9][0-9]{8}$/` |
| `adresse` | `required`, `string`, `max:255` |
| `code_postal` | `required`, `regex:/^[0-9]{5}$/` |
| `ville` | `required`, `string`, `max:100` |
| `commentaire` | `nullable`, `string`, `max:2000` |

**Pourquoi `email:rfc,dns` ?** La règle `rfc` valide le format RFC 5321, `dns` vérifie que le domaine possède un enregistrement DNS. Cela filtre les emails inexistants.

**Pourquoi `regex:/^0[1-9][0-9]{8}$/` pour le téléphone ?**  
- Commence par `0` (obligatoire en France pour les mobiles et fixes)
- Deuxième chiffre entre 1 et 9 (exclut le 00 international)
- Exactement 10 chiffres au total

**Pourquoi `sometimes` dans `UpdateContactRequest` ?**  
La règle `sometimes` permet les mises à jour partielles : seuls les champs envoyés sont validés. Cela rend le PUT plus flexible sans nécessiter un PATCH.

---

## Compte administrateur par défaut

Créé automatiquement par `AdminSeeder` lors de `php artisan db:seed`.

| Champ | Valeur |
|-------|--------|
| Email | `admin@admin.fr` |
| Mot de passe | `password` |
| Nom | Administrateur |
| is_admin | `true` |

> **Important** : changez ce mot de passe en production via `php artisan tinker` :
> ```php
> User::where('email', 'admin@admin.fr')->first()->update(['password' => bcrypt('nouveau_mot_de_passe')]);
> ```

---

## Commandes utiles

```bash
# Backend
php artisan migrate:fresh --seed   # Réinitialise la BDD et recrée l'admin
php artisan route:list             # Liste toutes les routes API
php artisan tinker                 # Console interactive Laravel

# Frontend
npm run dev                        # Serveur de développement (HMR)
npm run build                      # Build de production (dist/)
npm run preview                    # Prévisualiser le build de production
```

---

## Variables d'environnement

### Backend `.env`

| Variable | Exemple | Rôle |
|----------|---------|------|
| `APP_KEY` | `base64:...` | Clé de chiffrement Laravel (générée par `key:generate`) |
| `DB_DATABASE` | `nicolarinfo` | Nom de la base MySQL |
| `DB_USERNAME` | `root` | Utilisateur MySQL |
| `DB_PASSWORD` | *(vide)* | Mot de passe MySQL |
| `FRONTEND_URL` | `http://localhost:5173` | Origine autorisée par CORS |

### Frontend `.env`

| Variable | Valeur par défaut | Rôle |
|----------|-------------------|------|
| `VITE_API_URL` | `http://localhost:8000/api` | URL de base de l'API Laravel |
