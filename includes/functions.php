<?php
require_once __DIR__ . '/../config/db.php';

/* ==========================================================
   Système de langue (FR / EN) — traduction de l'interface
   ========================================================== */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_GET['lang']) && in_array($_GET['lang'], ['fr', 'en'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
}
if (empty($_SESSION['lang'])) {
    $_SESSION['lang'] = 'fr';
}
$GLOBALS['__lang'] = $_SESSION['lang'];

/**
 * Dictionnaire des textes d'interface (menus, boutons, libellés, formulaires).
 * Le contenu publié depuis l'admin (titres/textes des pages) reste dans la langue où il a été écrit.
 */
function translations(): array
{
    return [
        'nav_home'        => ['fr' => 'Accueil',        'en' => 'Home'],
        'nav_about'       => ['fr' => 'À propos',        'en' => 'About'],
        'nav_services'    => ['fr' => 'Services',        'en' => 'Services'],
        'nav_formations'  => ['fr' => 'Formations',      'en' => 'Trainings'],
        'nav_vendre'      => ['fr' => 'Vendre',          'en' => 'Shop'],
        'nav_contact'     => ['fr' => 'Contact',         'en' => 'Contact'],
        'search_placeholder' => ['fr' => 'Rechercher sur le site...', 'en' => 'Search the site...'],
        'search_results_for' => ['fr' => 'Résultats pour', 'en' => 'Results for'],
        'search_no_results'  => ['fr' => 'Aucun résultat trouvé.', 'en' => 'No results found.'],
        'search_page_title'  => ['fr' => 'Recherche', 'en' => 'Search'],

        // Contact
        'contact_name'          => ['fr' => 'Nom', 'en' => 'Name'],
        'contact_email'         => ['fr' => 'E-mail', 'en' => 'Email'],
        'contact_subject'       => ['fr' => 'Sujet', 'en' => 'Subject'],
        'contact_message'       => ['fr' => 'Message', 'en' => 'Message'],
        'contact_send'          => ['fr' => 'Envoyer', 'en' => 'Send'],
        'contact_success'       => ['fr' => 'Votre message a bien été envoyé. Merci !', 'en' => 'Your message has been sent. Thank you!'],
        'contact_err_required'  => ['fr' => 'Merci de remplir tous les champs obligatoires.', 'en' => 'Please fill in all required fields.'],
        'contact_err_email'     => ['fr' => 'Adresse e-mail invalide.', 'en' => 'Invalid email address.'],

        // Formations
        'formations_cta' => ['fr' => "S'inscrire à une formation", 'en' => 'Register for a training'],

        // Formulaire d'inscription
        'reg_page_title'       => ['fr' => 'Inscription aux formations', 'en' => 'Training registration'],
        'reg_back'             => ['fr' => 'Retour à la page Formations', 'en' => 'Back to Trainings'],
        'reg_title'            => ['fr' => 'Inscription à une formation', 'en' => 'Training registration'],
        'reg_success'          => ['fr' => 'Merci ! Votre inscription a bien été enregistrée. Notre équipe vous contactera prochainement.', 'en' => 'Thank you! Your registration has been recorded. Our team will contact you soon.'],
        'reg_fix_errors'       => ['fr' => 'Merci de corriger les éléments suivants :', 'en' => 'Please correct the following:'],
        'reg_fullname'         => ['fr' => 'Nom et prénom', 'en' => 'Full name'],
        'reg_phone'            => ['fr' => 'Téléphone', 'en' => 'Phone'],
        'reg_phone_country_placeholder' => ['fr' => 'Pays', 'en' => 'Country'],
        'reg_phone_placeholder'         => ['fr' => 'Numéro sans le code pays', 'en' => 'Number without country code'],
        'reg_phone_hint_default'        => ['fr' => "Sélectionnez d'abord le pays pour connaître le nombre de chiffres attendu.", 'en' => 'Select the country first to see the expected number of digits.'],
        'reg_phone_hint_number'         => ['fr' => 'Numéro %s : %s chiffres maximum.', 'en' => 'Number %s: %s digits maximum.'],
        'reg_email'            => ['fr' => 'Mail', 'en' => 'Email'],
        'reg_province'         => ['fr' => 'Province', 'en' => 'Province'],
        'reg_choose'           => ['fr' => '-- Choisir --', 'en' => '-- Choose --'],
        'reg_country'          => ['fr' => 'Pays', 'en' => 'Country'],
        'reg_commune'          => ['fr' => 'Commune', 'en' => 'Commune'],
        'reg_age'              => ['fr' => 'Âge', 'en' => 'Age'],
        'reg_age_hint'         => ['fr' => 'Inscription réservée aux personnes de 16 à 80 ans.', 'en' => 'Registration is limited to people aged 16 to 80.'],
        'reg_education'        => ['fr' => "Niveau d'étude", 'en' => 'Education level'],
        'reg_institution'      => ['fr' => 'Établissement fréquenté', 'en' => 'Institution attended'],
        'reg_domains'          => ['fr' => 'Domaine(s) de formation', 'en' => 'Training field(s)'],
        'reg_domains_max'      => ['fr' => '(3 maximum)', 'en' => '(3 maximum)'],
        'reg_engaged_q'        => ['fr' => "Vous êtes engagé(e) à prendre la formation à l'ITS ?", 'en' => 'Are you committed to taking the training at ITS?'],
        'reg_yes'              => ['fr' => 'Oui', 'en' => 'Yes'],
        'reg_no'               => ['fr' => 'Non', 'en' => 'No'],
        'reg_reason'           => ['fr' => 'Merci de préciser le motif', 'en' => 'Please specify the reason'],
        'reg_submit'           => ['fr' => 'Envoyer mon inscription', 'en' => 'Submit my registration'],

        'reg_err_fullname'       => ['fr' => 'Le nom et prénom sont obligatoires.', 'en' => 'Full name is required.'],
        'reg_err_phone_country'  => ['fr' => 'Choisissez un pays valide pour le téléphone.', 'en' => 'Choose a valid country for the phone.'],
        'reg_err_phone_number'   => ['fr' => 'Le numéro de téléphone doit contenir entre %s et %s chiffres pour ce pays.', 'en' => 'The phone number must contain between %s and %s digits for this country.'],
        'reg_err_email'          => ['fr' => 'Adresse e-mail invalide.', 'en' => 'Invalid email address.'],
        'reg_err_province'       => ['fr' => 'Choisissez une province valide.', 'en' => 'Choose a valid province.'],
        'reg_err_country'        => ['fr' => 'Précisez le pays.', 'en' => 'Please specify the country.'],
        'reg_err_commune'        => ['fr' => 'La commune est obligatoire.', 'en' => 'Commune is required.'],
        'reg_err_age_format'     => ['fr' => "L'âge doit être un nombre de 1 ou 2 chiffres.", 'en' => 'Age must be a 1 or 2 digit number.'],
        'reg_err_age_range'      => ['fr' => "L'inscription est réservée aux personnes âgées de 16 à 80 ans.", 'en' => 'Registration is limited to people aged 16 to 80.'],
        'reg_err_education'      => ['fr' => "Choisissez un niveau d'étude valide.", 'en' => 'Choose a valid education level.'],
        'reg_err_institution'    => ['fr' => "L'établissement fréquenté est obligatoire.", 'en' => 'Institution attended is required.'],
        'reg_err_domains_min'    => ['fr' => 'Choisissez au moins un domaine de formation.', 'en' => 'Choose at least one training field.'],
        'reg_err_domains_max'    => ['fr' => 'Vous ne pouvez pas choisir plus de 3 domaines.', 'en' => 'You cannot choose more than 3 fields.'],
        'reg_err_engaged'        => ['fr' => "Merci de préciser si vous êtes engagé(e) à suivre la formation.", 'en' => 'Please specify whether you are committed to the training.'],
        'reg_err_reason'         => ['fr' => "Merci d'indiquer le motif si vous n'êtes pas engagé(e).", 'en' => 'Please indicate the reason if you are not committed.'],

        'reg_js_too_young'  => ['fr' => "Trop jeune : l'inscription est réservée aux 16 ans et plus.", 'en' => 'Too young: registration is limited to ages 16 and up.'],
        'reg_js_too_old'    => ['fr' => 'Âge trop élevé : l\'inscription est réservée aux 80 ans et moins.', 'en' => 'Age too high: registration is limited to ages 80 and under.'],
        'reg_js_max_domains'=> ['fr' => 'Vous ne pouvez pas choisir plus de 3 domaines.', 'en' => 'You cannot choose more than 3 fields.'],
        'reg_js_check_age'  => ['fr' => "Merci de vérifier l'âge saisi (entre 16 et 80 ans).", 'en' => 'Please check the age entered (between 16 and 80).'],

        'edu_general'     => ['fr' => 'Humaine générale', 'en' => 'General Humanities'],
        'edu_technique'   => ['fr' => 'Enseignement technique', 'en' => 'Technical Education'],
        'edu_universitaire' => ['fr' => 'Universitaire', 'en' => 'University'],

        'domain_maintenance_info'   => ['fr' => 'Maintenance des équipements informatiques', 'en' => 'Computer equipment maintenance'],
        'domain_maintenance_reseau' => ['fr' => 'Maintenance réseau', 'en' => 'Network maintenance'],
        'domain_maintenance_electro'=> ['fr' => 'Maintenance électroménager', 'en' => 'Home appliance maintenance'],
        'domain_electricite'        => ['fr' => 'Électricité générale', 'en' => 'General electricity'],
        'domain_electronique'       => ['fr' => 'Électronique', 'en' => 'Electronics'],
        'domain_programmation'      => ['fr' => 'Programmation de base', 'en' => 'Basic programming'],

        'province_autres' => ['fr' => 'AUTRES', 'en' => 'OTHER'],

        // Page Vendre
        'vendre_empty'      => ['fr' => 'Aucun produit publié pour le moment.', 'en' => 'No products published yet.'],
        'vendre_order_btn'  => ['fr' => 'Commander ce produit', 'en' => 'Order this product'],
        'vendre_order_hint' => ['fr' => 'Cliquez sur « Commander » pour nous contacter au sujet d\'un produit.', 'en' => 'Click "Order" to contact us about a product.'],
        'vendre_order_message' => ['fr' => 'Bonjour, je souhaite commander :', 'en' => 'Hello, I would like to order:'],

        // Bloc coordonnées (page Contact)
        'contact_our_details'  => ['fr' => 'Nos coordonnées', 'en' => 'Our contact details'],
        'contact_phone_label'  => ['fr' => 'Téléphone', 'en' => 'Phone'],
        'contact_whatsapp_label' => ['fr' => 'WhatsApp', 'en' => 'WhatsApp'],
        'contact_whatsapp_btn' => ['fr' => 'Discuter sur WhatsApp', 'en' => 'Chat on WhatsApp'],
        'contact_email_label'  => ['fr' => 'E-mail', 'en' => 'Email'],
        'contact_locations'    => ['fr' => 'Nos localisations', 'en' => 'Our locations'],
        'contact_hours_label'  => ['fr' => 'Horaires', 'en' => 'Opening hours'],
        'testimonials_heading' => ['fr' => 'Ce que disent nos clients', 'en' => 'What our clients say'],

        // Sous-pages Services
        'service_back'       => ['fr' => 'Retour aux Services', 'en' => 'Back to Services'],
        'service_learn_more' => ['fr' => 'En savoir plus', 'en' => 'Learn more'],

        // Pied de page
        'footer_rights' => ['fr' => 'Tous droits réservés.', 'en' => 'All rights reserved.'],
    ];
}

/**
 * Retourne la traduction d'une clé dans la langue active (repli sur le français).
 */
function t(string $key): string
{
    $dict = translations();
    $lang = $GLOBALS['__lang'] ?? 'fr';
    return $dict[$key][$lang] ?? ($dict[$key]['fr'] ?? $key);
}

/**
 * Traduction avec paramètres façon sprintf (ex: tf('reg_err_phone_number', 8, 11)).
 */
function tf(string $key, ...$args): string
{
    return vsprintf(t($key), $args);
}

/**
 * Construit une URL vers la même page avec une langue différente (pour le sélecteur FR/EN).
 */
function lang_url(string $lang): string
{
    $params = $_GET;
    $params['lang'] = $lang;
    return '?' . http_build_query($params);
}

/**
 * Retourne un vrai petit drapeau dessiné en SVG (France ou Royaume-Uni).
 * Utilisé à la place des emojis 🇫🇷/🇬🇧, qui ne s'affichent pas correctement sur Windows.
 */
function flag_svg(string $code): string
{
    if ($code === 'en') {
        return '<svg class="flag-icon" viewBox="0 0 60 30" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <rect width="60" height="30" fill="#00247d"/>
            <path d="M0,0 L60,30 M60,0 L0,30" stroke="#ffffff" stroke-width="6"/>
            <path d="M0,0 L60,30" stroke="#cf142b" stroke-width="2"/>
            <path d="M60,0 L0,30" stroke="#cf142b" stroke-width="2"/>
            <rect x="24" width="12" height="30" fill="#ffffff"/>
            <rect y="12" width="60" height="6" fill="#ffffff"/>
            <rect x="26" width="8" height="30" fill="#cf142b"/>
            <rect y="13" width="60" height="4" fill="#cf142b"/>
        </svg>';
    }
    // France par défaut
    return '<svg class="flag-icon" viewBox="0 0 60 30" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <rect width="20" height="30" fill="#0055A4"/>
        <rect x="20" width="20" height="30" fill="#FFFFFF"/>
        <rect x="40" width="20" height="30" fill="#EF4135"/>
    </svg>';
}

/* ==========================================================
   Contenu des pages / images / réglages
   ========================================================== */

/**
 * Récupère le contenu d'une section précise d'une page depuis la base de données.
 */
function get_content(PDO $pdo, string $page_slug, string $section_key): array
{
    $stmt = $pdo->prepare("SELECT heading, content FROM page_content WHERE page_slug = ? AND section_key = ?");
    $stmt->execute([$page_slug, $section_key]);
    $row = $stmt->fetch();
    return $row ?: ['heading' => '', 'content' => ''];
}

/**
 * Nettoie une chaîne avant affichage HTML.
 */
function clean(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Affiche le contenu (autorise les retours à la ligne simples en <br>).
 */
function render_content(string $value): string
{
    return nl2br(clean($value));
}

/**
 * Récupère l'image optionnelle publiée pour une page (titre, texte, chemin).
 */
function get_page_image(PDO $pdo, string $page_slug): ?array
{
    $stmt = $pdo->prepare("SELECT title, text, image_path FROM page_images WHERE page_slug = ? AND image_path IS NOT NULL AND image_path != ''");
    $stmt->execute([$page_slug]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Récupère TOUTES les sections de contenu d'une page, dans l'ordre.
 */
function get_content_all(PDO $pdo, string $page_slug, array $exclude_keys = []): array
{
    $stmt = $pdo->prepare("SELECT * FROM page_content WHERE page_slug = ? ORDER BY id ASC");
    $stmt->execute([$page_slug]);
    $rows = $stmt->fetchAll();
    if ($exclude_keys) {
        $rows = array_filter($rows, fn($r) => !in_array($r['section_key'], $exclude_keys, true));
    }
    return array_values($rows);
}

/**
 * Récupère un réglage du site (logo, e-mail entreprise, bandeau, etc.).
 */
function get_setting(PDO $pdo, string $key, string $default = ''): string
{
    $stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $val = $stmt->fetchColumn();
    return $val !== false ? $val : $default;
}

/**
 * Enregistre un réglage du site.
 */
function set_setting(PDO $pdo, string $key, string $value): void
{
    $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?)
        ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
    $stmt->execute([$key, $value]);
}

/**
 * Récupère les témoignages clients publiés (les plus récents en premier).
 */
function get_testimonials(PDO $pdo, int $limit = 6): array
{
    $stmt = $pdo->prepare("SELECT * FROM testimonials ORDER BY created_at DESC LIMIT ?");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}
