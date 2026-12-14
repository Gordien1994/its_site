<?php
/**
 * Protection CSRF — empêche qu'un lien ou site externe déclenche une action
 * (suppression, modification...) dans l'admin à l'insu de la personne connectée.
 * Inclus automatiquement par auth_check.php sur toutes les pages admin.
 */

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Génère le champ caché à insérer dans chaque formulaire admin.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token()) . '">';
}

/**
 * Vérifie le jeton reçu en POST. Bloque la requête si absent ou invalide.
 */
function csrf_verify(): void
{
    $sent = $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $sent)) {
        http_response_code(403);
        die('Requête invalide ou expirée (jeton de sécurité manquant). Reviens en arrière, recharge la page et réessaie.');
    }
}
