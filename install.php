<?php
/**
 * INSTALL.PHP — À exécuter pour initialiser ou mettre à jour le site.
 * Ouvre ce fichier dans ton navigateur : http://localhost/its-site/install.php
 * Sûr à relancer plusieurs fois : n'écrase jamais les données déjà en place.
 * Supprime ce fichier une fois l'installation terminée, pour des raisons de sécurité.
 */

require __DIR__ . '/config/db.php';

$messages = [];

/**
 * Ajoute une colonne à une table seulement si elle n'existe pas déjà (compatible MySQL 5.7+).
 */
function ensure_column(PDO $pdo, string $table, string $column, string $definition, array &$messages): void
{
    $check = $pdo->prepare("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = ? AND column_name = ?");
    $check->execute([$table, $column]);
    if ((int)$check->fetchColumn() === 0) {
        $pdo->exec("ALTER TABLE `$table` ADD COLUMN $definition");
        $messages[] = "Colonne '$column' ajoutée à la table '$table'.";
    }
}

try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS page_content (
        id INT AUTO_INCREMENT PRIMARY KEY,
        page_slug VARCHAR(50) NOT NULL,
        section_key VARCHAR(50) NOT NULL,
        heading VARCHAR(255) DEFAULT '',
        content TEXT,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY unique_section (page_slug, section_key)
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL,
        subject VARCHAR(200),
        message TEXT NOT NULL,
        is_read TINYINT(1) DEFAULT 0,
        status VARCHAR(20) NOT NULL DEFAULT 'non_traite',
        admin_reply TEXT DEFAULT NULL,
        replied_at TIMESTAMP NULL DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    ensure_column($pdo, 'messages', 'status', "status VARCHAR(20) NOT NULL DEFAULT 'non_traite'", $messages);
    ensure_column($pdo, 'messages', 'admin_reply', "admin_reply TEXT DEFAULT NULL", $messages);
    ensure_column($pdo, 'messages', 'replied_at', "replied_at TIMESTAMP NULL DEFAULT NULL", $messages);

    $pdo->exec("CREATE TABLE IF NOT EXISTS registrations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(150) NOT NULL,
        phone_country VARCHAR(20) NOT NULL,
        phone_number VARCHAR(20) NOT NULL,
        email VARCHAR(150) NOT NULL,
        province VARCHAR(50) NOT NULL,
        country VARCHAR(100) DEFAULT NULL,
        commune VARCHAR(100) DEFAULT NULL,
        age INT NOT NULL,
        education_level VARCHAR(50) NOT NULL,
        institution VARCHAR(150) DEFAULT NULL,
        domains VARCHAR(255) NOT NULL,
        engaged VARCHAR(5) NOT NULL,
        reason TEXT DEFAULT NULL,
        status VARCHAR(20) NOT NULL DEFAULT 'en_attente',
        admin_reply TEXT DEFAULT NULL,
        replied_at TIMESTAMP NULL DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    ensure_column($pdo, 'registrations', 'status', "status VARCHAR(20) NOT NULL DEFAULT 'en_attente'", $messages);
    ensure_column($pdo, 'registrations', 'admin_reply', "admin_reply TEXT DEFAULT NULL", $messages);
    ensure_column($pdo, 'registrations', 'replied_at', "replied_at TIMESTAMP NULL DEFAULT NULL", $messages);
    ensure_column($pdo, 'registrations', 'photo_path', "photo_path VARCHAR(255) DEFAULT NULL", $messages);

    $pdo->exec("CREATE TABLE IF NOT EXISTS page_images (
        id INT AUTO_INCREMENT PRIMARY KEY,
        page_slug VARCHAR(50) NOT NULL UNIQUE,
        title VARCHAR(255) DEFAULT '',
        text TEXT DEFAULT '',
        image_path VARCHAR(255) DEFAULT NULL,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        price VARCHAR(50) DEFAULT '',
        description TEXT DEFAULT '',
        image_path VARCHAR(255) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS site_settings (
        setting_key VARCHAR(50) PRIMARY KEY,
        setting_value VARCHAR(255) DEFAULT ''
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS testimonials (
        id INT AUTO_INCREMENT PRIMARY KEY,
        client_name VARCHAR(150) NOT NULL,
        client_role VARCHAR(150) DEFAULT '',
        testimonial_text TEXT NOT NULL,
        photo_path VARCHAR(255) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $messages[] = "Tables créées / mises à jour avec succès.";

    $pdo->exec("INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES ('company_email', 'contact@its.bi')");
    $pdo->exec("INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES ('logo_path', '')");
    // Active le logo officiel fourni, seulement si aucun logo n'est déjà configuré
    $pdo->exec("UPDATE site_settings SET setting_value = 'logo-its.jpg' WHERE setting_key = 'logo_path' AND setting_value = ''");
    $pdo->exec("INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES ('ticker_text', 'Excellence • Innovation • Confiance — ITS (Intelligent Technology Solution) — 📍 Bujumbura, Burundi')");
    $pdo->exec("INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES ('phone_number', '+257 69 16 32 66')");
    $pdo->exec("INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES ('whatsapp_number', '+257 69 16 32 66')");
    $pdo->exec("INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES ('location_1', 'Bujumbura, Centre-ville')");
    $pdo->exec("INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES ('location_2', 'Kamenge, Gare du Nord')");
    $pdo->exec("INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES ('opening_hours', 'Lundi - Vendredi : 8h - 12h, pause, 13h - 17h\nSamedi : 10h - 14h')");

    $defaults = [
        ['home', 'hero_title', '', 'Bienvenue chez ITS'],
        ['home', 'hero_text', '', "Votre partenaire de confiance pour des solutions innovantes et fiables."],
        ['home', 'intro', 'Qui sommes-nous ?', "ITS est une entreprise dédiée à l'excellence et à la satisfaction de ses clients."],
        ['about', 'main', 'À propos de nous', "ITS a été fondée avec pour mission d'offrir des services de qualité supérieure. Modifiez ce texte depuis l'espace admin."],
        ['services', 'main', 'Nos services', "Découvrez l'ensemble de nos services ci-dessous."],
        ['contact', 'intro', 'Contactez-nous', "Une question ? Un projet ? Contactez-nous via le formulaire ci-dessous."],
        ['formations', 'main', 'Nos formations', "ITS propose des formations professionnelles dans plusieurs domaines techniques. Modifiez ce texte depuis l'espace admin."],
        ['vendre', 'intro', 'Nos marchandises', "Découvrez les produits disponibles à la vente."],

        ['service_maintenance', 'intro', 'Maintenance Informatique', "Nous assurons le bon fonctionnement de vos équipements informatiques."],
        ['service_maintenance', 'prestations', 'NOS PRESTATIONS', "- Dépannage et réparation PC Fixe et Portable\n- Installation Windows 10/11 + Drivers + Logiciels\n- Suppression Virus et installation Antivirus\n- Optimisation et accélération de PC lent\n- Sauvegarde et récupération de données\n\nIntervention à domicile et au bureau. Devis gratuit sous 24h."],

        ['service_reseaux', 'intro', 'Réseaux Informatiques', "Nous connectons vos appareils pour un réseau stable et sécurisé."],
        ['service_reseaux', 'prestations', 'NOS PRESTATIONS', "- Câblage RJ45 Cat6 et Fibre Optique\n- Installation WiFi Pro pour maison et bureau\n- Configuration Switch, Routeur, Firewall\n- Mise en place Serveur de fichiers et NAS\n- Audit de sécurité et dépannage réseau\n\nSolutions pour particuliers, cyber et entreprises."],

        ['service_electricite', 'intro', 'Électricité Bâtiment', "Installation électrique aux normes et en toute sécurité."],
        ['service_electricite', 'prestations', 'NOS PRESTATIONS', "- Installation électrique complète neuve\n- Tableaux électriques, disjoncteurs, différentiels\n- Prises, Interrupteurs, Luminaires LED\n- Dépannage panne, court-circuit\n- Mise à la terre et conformité\n- Installation Groupe électrogène et Onduleur\n\nTravail soigné par techniciens qualifiés."],

        ['service_electronique', 'intro', 'Électronique', "Réparation et conception de cartes et appareils électroniques."],
        ['service_electronique', 'prestations', 'NOS PRESTATIONS', "- Réparation cartes mères PC, TV, Alimentation\n- Soudure composants CMS et traversants\n- Diagnostic et dépannage panne électronique\n- Montage de projets Arduino et Raspberry Pi\n- Vente de composants électroniques\n\nDu composant au système complet."],
    ];
    $stmt = $pdo->prepare("INSERT IGNORE INTO page_content (page_slug, section_key, heading, content) VALUES (?, ?, ?, ?)");
    foreach ($defaults as $row) {
        $stmt->execute($row);
    }
    $messages[] = "Contenu par défaut inséré (y compris les 4 pages Services).";

    $username = 'ITS';
    $password = '1234';
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $check = $pdo->query("SELECT COUNT(*) FROM admins");

    if ((int)$check->fetchColumn() > 0) {
        $messages[] = "Un compte admin existe déjà — aucune modification.";
    } else {
        $insert = $pdo->prepare("INSERT INTO admins (username, password_hash) VALUES (?, ?)");
        $insert->execute([$username, $hash]);
        $messages[] = "Compte admin créé : $username / $password";
    }

    $uploadDir = __DIR__ . '/assets/uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
        $messages[] = "Dossier assets/uploads créé.";
    }
    $htaccess = $uploadDir . '/.htaccess';
    if (!file_exists($htaccess)) {
        file_put_contents($htaccess, "php_flag engine off\n");
    }

} catch (PDOException $e) {
    $messages[] = "Erreur : " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Installation - ITS</title>
<style>
body{font-family:Arial,sans-serif;background:#f4f6f8;padding:40px;color:#222}
.box{max-width:600px;margin:auto;background:#fff;padding:30px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,.1)}
h1{color:#0d47a1}
li{margin-bottom:8px}
.warn{background:#fff3cd;padding:12px;border-radius:6px;margin-top:20px;border:1px solid #ffe08a}
</style>
</head>
<body>
<div class="box">
<h1>Installation du site ITS</h1>
<ul>
<?php foreach ($messages as $m): ?>
    <li><?= htmlspecialchars($m) ?></li>
<?php endforeach; ?>
</ul>
<div class="warn">
⚠️ Pour des raisons de sécurité, <strong>supprime le fichier install.php</strong> de ton serveur maintenant que l'installation est terminée.
</div>
<p><a href="index.php">Aller au site</a> — <a href="admin/login.php">Aller à l'espace admin</a></p>
</div>
</body>
</html>
