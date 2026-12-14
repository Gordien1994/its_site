</main>
<footer class="site-footer">
    <div class="container">
        <p>&copy; <?= date('Y') ?> ITS. <?= t('footer_rights') ?></p>
    </div>
</footer>
<script src="<?= $base ?? '' ?>assets/js/app.js" defer></script>
<script>
(function () {
    var btn = document.getElementById('hamburgerBtn');
    var nav = document.getElementById('mainNav');
    if (btn && nav) {
        btn.addEventListener('click', function () {
            var isOpen = nav.classList.toggle('open');
            btn.classList.toggle('open', isOpen);
            btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    function setupDropdown(dropdownId, caretId) {
        var dropdown = document.getElementById(dropdownId);
        var caret = document.getElementById(caretId);
        if (!dropdown || !caret) return;

        caret.addEventListener('click', function (e) {
            e.preventDefault();
            var isOpen = dropdown.classList.toggle('open');
            caret.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        document.addEventListener('click', function (e) {
            if (!dropdown.contains(e.target)) {
                dropdown.classList.remove('open');
                caret.setAttribute('aria-expanded', 'false');
            }
        });
    }

    setupDropdown('servicesDropdown', 'servicesCaret');
    setupDropdown('langDropdown', 'langCaret');
})();
</script>
</body>
</html>
