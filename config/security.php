<?php
// ============================================================
// config/security.php — Fonctions de Sécurité Centralisées
// SuperCar | MultiSys SSII | BTS SIO 2024-26
// ============================================================
// Ce fichier regroupe TOUTES les protections de sécurité :
//   1. XSS          — Échappement des sorties HTML
//   2. CSRF         — Token anti-falsification de requêtes
//   3. Brute Force  — Limitation des tentatives de connexion
//   4. Validation   — Vérification stricte des données entrantes
//   5. Sanitisation — Nettoyage des données avant traitement
// ============================================================


// ============================================================
// 1. PROTECTION XSS (Cross-Site Scripting)
// ============================================================
// XSS = un attaquant injecte du JavaScript malveillant dans
// une page pour voler des cookies, rediriger l'utilisateur, etc.
// SOLUTION : échapper TOUS les affichages avec htmlspecialchars()
// ============================================================

/**
 * Échappe une valeur pour un affichage HTML sécurisé.
 * Convertit < > " ' & en entités HTML inoffensives.
 * Utiliser pour TOUT ce qui vient de l'utilisateur ou de la BDD.
 *
 * @param  mixed  $val  La valeur à échapper
 * @return string       La valeur sécurisée pour l'affichage HTML
 */
function e($val) {
    return htmlspecialchars((string)$val, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Échappe une valeur pour un attribut HTML (href, value, etc.)
 * @param  mixed  $val
 * @return string
 */
function eAttr($val) {
    return htmlspecialchars((string)$val, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Échappe une URL pour éviter les injections javascript: etc.
 * @param  string $url
 * @return string
 */
function eUrl($url) {
    // Interdit les schémas dangereux comme javascript: ou data:
    $url = trim($url);
    if (preg_match('/^(javascript|data|vbscript):/i', $url)) {
        return '#'; // URL dangereuse → remplacer par #
    }
    return htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
}


// ============================================================
// 2. PROTECTION CSRF (Cross-Site Request Forgery)
// ============================================================
// CSRF = un site malveillant force l'utilisateur connecté à
// effectuer une action sur notre site à son insu (ex: changer
// mot de passe, envoyer un formulaire).
// SOLUTION : générer un token secret unique par session,
// l'inclure dans chaque formulaire, et le vérifier côté serveur.
// ============================================================

/**
 * Génère (ou récupère) le token CSRF de la session.
 * À appeler une seule fois par session.
 *
 * @return string  Token CSRF hexadécimal de 64 caractères
 */
function csrfToken() {
    // Si le token n'existe pas encore en session, on le génère
    if (empty($_SESSION['csrf_token'])) {
        // random_bytes(32) = 32 octets aléatoires sécurisés (256 bits)
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Génère le champ HTML caché contenant le token CSRF.
 * À placer dans CHAQUE formulaire POST.
 *
 * @return string  <input type="hidden" name="csrf_token" value="...">
 */
function csrfField() {
    return '<input type="hidden" name="csrf_token" value="' . csrfToken() . '">';
}

/**
 * Vérifie que le token CSRF soumis correspond à celui de la session.
 * À appeler au début de CHAQUE traitement POST.
 * En cas d'échec → arrêt immédiat (die) avec erreur 403.
 *
 * @return void
 */
function csrfVerify() {
    $tokenSoumis  = $_POST['csrf_token'] ?? '';
    $tokenSession = $_SESSION['csrf_token'] ?? '';

    // hash_equals() = comparaison à temps constant (évite les timing attacks)
    if (empty($tokenSoumis) || !hash_equals($tokenSession, $tokenSoumis)) {
        http_response_code(403);
        die('<h1>403 — Requête invalide (token CSRF manquant ou incorrect).</h1>');
    }
}


// ============================================================
// 3. PROTECTION BRUTE FORCE (Limitation des tentatives)
// ============================================================
// Brute Force = essayer des milliers de mots de passe jusqu'à
// trouver le bon. SOLUTION : bloquer temporairement après
// X tentatives échouées depuis la même IP.
// ============================================================

// Nombre maximum de tentatives avant blocage
define('MAX_LOGIN_ATTEMPTS', 5);

// Durée du blocage en secondes (15 minutes)
define('LOCKOUT_TIME', 900);

/**
 * Enregistre une tentative de connexion échouée pour une IP donnée.
 * Stocke le compteur et l'horodatage en session.
 *
 * @param string $ip  Adresse IP de l'utilisateur
 */
function recordFailedAttempt($ip) {
    $key = 'login_attempts_' . md5($ip); // clé unique par IP

    if (!isset($_SESSION[$key])) {
        // Première tentative : initialiser le compteur
        $_SESSION[$key] = ['count' => 0, 'first_attempt' => time()];
    }

    $_SESSION[$key]['count']++;
    $_SESSION[$key]['last_attempt'] = time();
}

/**
 * Vérifie si une IP est actuellement bloquée.
 *
 * @param  string $ip  Adresse IP
 * @return bool        true = bloquée, false = autorisée
 */
function isLockedOut($ip) {
    $key = 'login_attempts_' . md5($ip);

    if (!isset($_SESSION[$key])) {
        return false; // Jamais tenté → pas bloqué
    }

    $data = $_SESSION[$key];

    // Vérifier si le délai de blocage est expiré
    if (isset($data['last_attempt'])) {
        $tempsEcoule = time() - $data['last_attempt'];
        if ($tempsEcoule > LOCKOUT_TIME) {
            // Délai expiré → réinitialiser le compteur
            unset($_SESSION[$key]);
            return false;
        }
    }

    // Bloqué si le nombre de tentatives dépasse le maximum
    return $data['count'] >= MAX_LOGIN_ATTEMPTS;
}

/**
 * Retourne le nombre de secondes restantes avant déblocage.
 *
 * @param  string $ip
 * @return int  Secondes restantes (0 si pas bloqué)
 */
function getLockoutRemaining($ip) {
    $key = 'login_attempts_' . md5($ip);
    if (!isset($_SESSION[$key]['last_attempt'])) return 0;
    $reste = LOCKOUT_TIME - (time() - $_SESSION[$key]['last_attempt']);
    return max(0, $reste);
}

/**
 * Réinitialise le compteur de tentatives après une connexion réussie.
 *
 * @param string $ip
 */
function resetAttempts($ip) {
    $key = 'login_attempts_' . md5($ip);
    unset($_SESSION[$key]);
}

/**
 * Retourne le nombre de tentatives restantes avant blocage.
 *
 * @param  string $ip
 * @return int
 */
function getRemainingAttempts($ip) {
    $key = 'login_attempts_' . md5($ip);
    if (!isset($_SESSION[$key])) return MAX_LOGIN_ATTEMPTS;
    return max(0, MAX_LOGIN_ATTEMPTS - $_SESSION[$key]['count']);
}


// ============================================================
// 4. VALIDATION STRICTE DES DONNÉES
// ============================================================
// Valider = vérifier que les données reçues correspondent
// exactement au format attendu AVANT tout traitement.
// JAMAIS faire confiance aux données envoyées par l'utilisateur.
// ============================================================

/**
 * Valide et nettoie une adresse email.
 *
 * @param  string $email
 * @return string|false  Email valide ou false si invalide
 */
function validateEmail($email) {
    $email = trim(strtolower($email));
    // filter_var avec FILTER_VALIDATE_EMAIL vérifie le format RFC
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : false;
}

/**
 * Valide un numéro de téléphone mauricien.
 * Format accepté : +230 XXXX XXXX ou 5XXXXXXX
 *
 * @param  string $tel
 * @return string|false
 */
function validateTelephone($tel) {
    $tel = preg_replace('/[\s\-\.]/', '', trim($tel)); // supprimer espaces/tirets
    // Accepte : +2305XXXXXXX ou 5XXXXXXX (8 chiffres locaux)
    if (preg_match('/^(\+230)?[0-9]{7,8}$/', $tel)) {
        return $tel;
    }
    return false;
}

/**
 * Valide une date au format YYYY-MM-DD et vérifie qu'elle est dans le futur.
 *
 * @param  string $date
 * @param  bool   $mustBeFuture  Doit être dans le futur ?
 * @return string|false
 */
function validateDate($date, $mustBeFuture = true) {
    // Vérifier le format
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) return false;

    $d = DateTime::createFromFormat('Y-m-d', $date);
    if (!$d || $d->format('Y-m-d') !== $date) return false;

    // Vérifier que la date est dans le futur si requis
    if ($mustBeFuture && $d <= new DateTime('today')) return false;

    return $date;
}

/**
 * Valide un entier positif (ID, année, prix, etc.)
 *
 * @param  mixed $val
 * @param  int   $min  Valeur minimale
 * @param  int   $max  Valeur maximale (0 = pas de max)
 * @return int|false
 */
function validateInt($val, $min = 1, $max = 0) {
    $val = filter_var($val, FILTER_VALIDATE_INT);
    if ($val === false || $val < $min) return false;
    if ($max > 0 && $val > $max) return false;
    return $val;
}

/**
 * Valide un prix (décimal positif)
 *
 * @param  mixed $val
 * @return float|false
 */
function validatePrix($val) {
    $val = filter_var($val, FILTER_VALIDATE_FLOAT);
    return ($val !== false && $val > 0) ? $val : false;
}

/**
 * Valide et nettoie un texte simple (prénom, nom, titre...)
 * Supprime les balises HTML et les caractères dangereux.
 *
 * @param  string $val
 * @param  int    $minLen  Longueur minimale
 * @param  int    $maxLen  Longueur maximale
 * @return string|false
 */
function validateText($val, $minLen = 1, $maxLen = 255) {
    // strip_tags supprime toutes les balises HTML/PHP
    $val = trim(strip_tags($val));
    $len = mb_strlen($val, 'UTF-8');
    if ($len < $minLen || $len > $maxLen) return false;
    return $val;
}

/**
 * Valide un mot de passe (longueur minimale).
 * Le mot de passe n'est jamais modifié (pas de trim).
 *
 * @param  string $pass
 * @param  int    $minLen  Longueur minimale (défaut: 6)
 * @return bool
 */
function validatePassword($pass, $minLen = 6) {
    return mb_strlen($pass, 'UTF-8') >= $minLen;
}

/**
 * Valide qu'une valeur fait partie d'une liste autorisée (whitelist).
 * Utilisé pour les ENUM MySQL (catégorie voiture, statut, etc.)
 *
 * @param  mixed  $val      Valeur à vérifier
 * @param  array  $allowed  Liste des valeurs autorisées
 * @return mixed|false
 */
function validateEnum($val, array $allowed) {
    return in_array($val, $allowed, true) ? $val : false;
}


// ============================================================
// 5. SANITISATION SUPPLÉMENTAIRE
// ============================================================

/**
 * Nettoie une chaîne pour une utilisation sécurisée.
 * - Supprime les balises HTML
 * - Supprime les espaces en début/fin
 * - Limite la longueur
 *
 * @param  string $val
 * @param  int    $maxLen
 * @return string
 */
function sanitize($val, $maxLen = 500) {
    return mb_substr(trim(strip_tags($val)), 0, $maxLen, 'UTF-8');
}

/**
 * Génère un message d'erreur formaté sécurisé (avec échappement XSS).
 *
 * @param  string $msg
 * @return string  HTML de l'alerte
 */
function alertError($msg) {
    return '<div class="alert alert-error">✕ ' . e($msg) . '</div>';
}

/**
 * Génère un message de succès formaté sécurisé.
 *
 * @param  string $msg
 * @return string  HTML de l'alerte
 */
function alertSuccess($msg) {
    return '<div class="alert alert-success">✓ ' . e($msg) . '</div>';
}
