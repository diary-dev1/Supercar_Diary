# SuperCar — Application Web Dynamique
**BTS SIO 2024-26 | MCCI Business School**
Prestataire : MultiSys SSII

---

## 📁 Structure du Projet

```
supercar/
│
├── client/                     ← Espace public (visiteurs & clients)
│   ├── index.php               ← Page d'Accueil
│   ├── voitures.php            ← Catalogue (3 marques × 3 voitures)
│   ├── essai.php               ← Demande d'Essai (connexion obligatoire)
│   ├── services.php            ← Services & Événements
│   ├── contact.php             ← Formulaire de Contact
│   ├── login.php               ← Connexion client
│   ├── register.php            ← Inscription client
│   ├── logout.php              ← Déconnexion
│   └── includes/
│       └── footer.php          ← Pied de page partagé
│
├── admin/                      ← Espace administration (séparé)
│   ├── login.php               ← Connexion administrateur
│   ├── dashboard.php           ← Panneau de gestion complet
│   └── logout.php              ← Déconnexion admin
│
├── assets/
│   ├── css/
│   │   ├── style.css           ← CSS site client
│   │   └── admin.css           ← CSS panneau admin
│   └── images/
│       └── cars/               ← Images des véhicules
│
├── config/
│   └── db.php                  ← Connexion PDO à la base de données
│
└── database/
    └── supercar.sql            ← Script SQL complet (tables + données)
```

---

## 🗄️ Base de Données

### Tables principales
| Table            | Description                                |
|------------------|--------------------------------------------|
| `marques`        | Les 3 marques : BMW, Mercedes, Toyota       |
| `voitures`       | 9 voitures (3 par marque), liées aux marques|
| `clients`        | Clients inscrits sur le site                |
| `demandes_essai` | Réservations d'essai des clients            |
| `contacts`       | Messages du formulaire de contact           |
| `admins`         | Comptes administrateurs (séparés des clients)|
| `services`       | Services proposés                           |
| `evenements`     | Événements à venir                          |
| `log_essais`     | Log automatique (Trigger)                   |

### Procédure Stockée
```sql
CALL GetStatsDashboard();
-- Retourne: total_voitures, essais_en_attente, essais_confirmes,
--           messages_non_lus, total_clients, total_marques
```

### Trigger
```sql
-- after_essai_insert: insère une ligne dans log_essais à chaque nouvelle demande
```

---

## 🚀 Installation

### 1. Prérequis
- PHP 7.4+ avec PDO MySQL
- MySQL / MariaDB
- Apache (XAMPP / WAMP / MAMP recommandé)

### 2. Base de données
```bash
mysql -u root -p < database/supercar.sql
```

### 3. Configuration
Modifier `config/db.php` :
```php
define('DB_USER', 'votre_user');
define('DB_PASS', 'votre_mot_de_passe');
```

### 4. Hébergement local
- Placer le dossier `supercar/` dans `htdocs/` (XAMPP) ou `www/` (WAMP)
- Accès client : `http://localhost/supercar/client/`
- Accès admin  : `http://localhost/supercar/admin/`

---

## 🔑 Accès

### Site Client
- **Inscription** : `client/register.php` (gratuit)
- **Connexion** : `client/login.php`
- Compte test : `ravi.gobin@email.mu` / `client123`

### Administration
- **URL** : `admin/login.php`
- **Identifiant** : `admin`
- **Mot de passe** : `admin2026`

> ⚠️ Les sessions admin et client sont **complètement séparées** (session_name différent).

---

## ✨ Fonctionnalités

### Côté Client
- [x] Page d'accueil seule, sans les autres sections
- [x] Page Voitures : 3 marques × 3 voitures depuis la BDD
- [x] Bouton "Faire un Essai" → redirige vers login si non connecté
- [x] Login client (côté droit de la nav)
- [x] Inscription client
- [x] Demande d'essai (requiert connexion, enregistrée en BDD)
- [x] Formulaire de contact (enregistré en BDD)
- [x] Design responsive (mobile / tablette / desktop)

### Côté Admin (séparé)
- [x] Login admin séparé (table `admins`, session séparée)
- [x] Dashboard avec stats (via procédure stockée)
- [x] Gestion voitures : ajout / suppression
- [x] Gestion marques : ajout
- [x] Gestion demandes d'essai : changement de statut
- [x] Gestion messages : changement de statut
- [x] Liste clients

---

## 🛠️ Technologies
- **Frontend** : HTML5 / CSS3 / JavaScript (Vanilla)
- **Backend** : PHP (PDO, sessions, hash SHA-256)
- **Base de données** : MySQL (procédure stockée + trigger)
- **Framework CSS** : Custom (inspiré Bootstrap grid)
- **Serveur** : Apache (XAMPP/WAMP)
- **Police** : Barlow / Barlow Condensed (Google Fonts)
