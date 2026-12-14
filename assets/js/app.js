// Empêche la double soumission d'un formulaire (double-clic, connexion lente, etc.)
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form').forEach(function (form) {
        form.addEventListener('submit', function () {
            var btn = form.querySelector('button[type="submit"], input[type="submit"]');
            if (btn && !btn.disabled) {
                setTimeout(function () {
                    btn.disabled = true;
                    if (btn.tagName === 'BUTTON') {
                        btn.dataset.originalText = btn.innerHTML;
                        btn.innerHTML = 'Veuillez patienter...';
                    } else {
                        btn.dataset.originalText = btn.value;
                        btn.value = 'Veuillez patienter...';
                    }
                }, 0);
            }
        });
    });
});
