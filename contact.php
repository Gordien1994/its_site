<?php
require_once __DIR__ . '/includes/functions.php';
$base = '';
$page_title = t('nav_contact');

$sections = get_content_all($pdo, 'contact', ['intro']);
$intro = get_content($pdo, 'contact', 'intro');

$phone = get_setting($pdo, 'phone_number', '+257 69 16 32 66');
$whatsapp = get_setting($pdo, 'whatsapp_number', $phone);
$whatsapp_digits = preg_replace('/\D/', '', $whatsapp);
$company_email = get_setting($pdo, 'company_email', 'contact@its.bi');
$location_1 = get_setting($pdo, 'location_1', 'Bujumbura, Centre-ville');
$location_2 = get_setting($pdo, 'location_2', 'Kamenge, Gare du Nord');
$opening_hours = get_setting($pdo, 'opening_hours', "Lundi - Vendredi : 8h - 12h, pause, 13h - 17h\nSamedi : 10h - 14h");

$success = false;
$error = '';
$prefill_message = $_GET['message'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $message === '') {
        $error = t('contact_err_required');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = t('contact_err_email');
    } else {
        $stmt = $pdo->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, '', $message]);
        $success = true;
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="block">
    <div class="container">
        <h2><?= clean($intro['heading']) ?></h2>
        <p style="margin-bottom:30px;"><?= render_content($intro['content']) ?></p>

        <?php foreach ($sections as $section): ?>
            <div style="margin-bottom:30px;">
                <?php if (!empty($section['heading'])): ?><h3><?= clean($section['heading']) ?></h3><?php endif; ?>
                <p><?= render_content($section['content']) ?></p>
            </div>
        <?php endforeach; ?>

        <div class="contact-layout">
            <div class="contact-info-card">
                <h3><?= t('contact_our_details') ?></h3>

                <div class="contact-info-item">
                    <div class="contact-info-icon">📞</div>
                    <div>
                        <h4><?= t('contact_phone_label') ?></h4>
                        <a href="tel:<?= clean(preg_replace('/\s+/', '', $phone)) ?>"><?= clean($phone) ?></a>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="contact-info-icon">📧</div>
                    <div>
                        <h4><?= t('contact_email_label') ?></h4>
                        <a href="mailto:<?= clean($company_email) ?>"><?= clean($company_email) ?></a>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="contact-info-icon">💬</div>
                    <div>
                        <h4><?= t('contact_whatsapp_label') ?></h4>
                        <a href="https://wa.me/<?= clean($whatsapp_digits) ?>" target="_blank" rel="noopener" class="whatsapp-btn">
                            💬 <?= t('contact_whatsapp_btn') ?>
                        </a>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="contact-info-icon">🏠</div>
                    <div>
                        <h4><?= t('contact_locations') ?></h4>
                        <p style="margin:0;"><?= clean($location_1) ?></p>
                        <p style="margin:0;"><?= clean($location_2) ?></p>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="contact-info-icon">🕒</div>
                    <div>
                        <h4><?= t('contact_hours_label') ?></h4>
                        <p style="margin:0;white-space:pre-line;"><?= clean($opening_hours) ?></p>
                    </div>
                </div>
            </div>

            <form class="contact-form" method="POST" action="contact.php">
                <?php if ($success): ?>
                    <div class="alert alert-success"><?= t('contact_success') ?></div>
                <?php elseif ($error): ?>
                    <div class="alert alert-error"><?= clean($error) ?></div>
                <?php endif; ?>

                <label for="name"><?= t('contact_name') ?> *</label>
                <input type="text" id="name" name="name" required value="<?= clean($_POST['name'] ?? '') ?>">

                <label for="email"><?= t('contact_email') ?> *</label>
                <input type="email" id="email" name="email" required value="<?= clean($_POST['email'] ?? '') ?>">

                <label for="message"><?= t('contact_message') ?> *</label>
                <textarea id="message" name="message" rows="6" required><?= clean($_POST['message'] ?? $prefill_message) ?></textarea>

                <button type="submit"><?= t('contact_send') ?></button>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
