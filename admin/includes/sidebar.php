<div class="admin-sidebar">
    <a href="dashboard.php" class="<?= ($active ?? '') === 'dashboard' ? 'active' : '' ?>">Tableau de bord</a>
    <a href="edit.php?page=home" class="<?= ($active ?? '') === 'home' ? 'active' : '' ?>">Page Accueil</a>
    <a href="edit.php?page=about" class="<?= ($active ?? '') === 'about' ? 'active' : '' ?>">Page À propos</a>
    <a href="edit.php?page=services" class="<?= ($active ?? '') === 'services' ? 'active' : '' ?>">Page Services</a>
    <a href="edit.php?page=service_maintenance" class="<?= ($active ?? '') === 'service_maintenance' ? 'active' : '' ?>" style="padding-left:40px;font-size:.85rem;">↳ Maintenance Info.</a>
    <a href="edit.php?page=service_reseaux" class="<?= ($active ?? '') === 'service_reseaux' ? 'active' : '' ?>" style="padding-left:40px;font-size:.85rem;">↳ Réseaux Info.</a>
    <a href="edit.php?page=service_electricite" class="<?= ($active ?? '') === 'service_electricite' ? 'active' : '' ?>" style="padding-left:40px;font-size:.85rem;">↳ Électricité</a>
    <a href="edit.php?page=service_electronique" class="<?= ($active ?? '') === 'service_electronique' ? 'active' : '' ?>" style="padding-left:40px;font-size:.85rem;">↳ Électronique</a>
    <a href="edit.php?page=formations" class="<?= ($active ?? '') === 'formations' ? 'active' : '' ?>">Page Formations</a>
    <a href="edit.php?page=vendre" class="<?= ($active ?? '') === 'vendre' ? 'active' : '' ?>">Page Vendre</a>
    <a href="edit.php?page=contact" class="<?= ($active ?? '') === 'contact' ? 'active' : '' ?>">Page Contact</a>
    <a href="products.php" class="<?= ($active ?? '') === 'products' ? 'active' : '' ?>">Produits (Vendre)</a>
    <a href="testimonials.php" class="<?= ($active ?? '') === 'testimonials' ? 'active' : '' ?>">Témoignages clients</a>
    <a href="messages.php" class="<?= ($active ?? '') === 'messages' ? 'active' : '' ?>">Messages reçus</a>
    <a href="registrations.php" class="<?= ($active ?? '') === 'registrations' ? 'active' : '' ?>">Inscriptions Formations</a>
    <a href="settings.php" class="<?= ($active ?? '') === 'settings' ? 'active' : '' ?>">Réglages (logo, e-mail, bandeau)</a>
    <a href="change_password.php" class="<?= ($active ?? '') === 'change_password' ? 'active' : '' ?>">Mon compte (identifiant &amp; mot de passe)</a>
</div>
