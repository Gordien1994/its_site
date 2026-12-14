<?php
require_once __DIR__ . '/includes/functions.php';
$base = '';
$page_title = t('reg_page_title');

$provinces = ['BUJUMBURA', 'BUHUMUZA', 'BUTANYERERA', 'BURUNGA', 'GITEGA', 'AUTRES'];
$education_levels = [
    'humaine_generale'  => t('edu_general'),
    'technique'         => t('edu_technique'),
    'universitaire'     => t('edu_universitaire'),
];
$domains_list = [
    'maintenance_info'     => t('domain_maintenance_info'),
    'maintenance_reseau'   => t('domain_maintenance_reseau'),
    'maintenance_electro'  => t('domain_maintenance_electro'),
    'electricite_generale' => t('domain_electricite'),
    'electronique'         => t('domain_electronique'),
    'programmation_base'   => t('domain_programmation'),
];
$phone_countries = [
    'BI' => ['label' => '&#x1F1E7;&#x1F1EE; Burundi (+257)', 'code' => '+257', 'max' => 8, 'min' => 8],
    'RW' => ['label' => '&#x1F1F7;&#x1F1FC; Rwanda (+250)',  'code' => '+250', 'max' => 11, 'min' => 8],
    'CD' => ['label' => '&#x1F1E8;&#x1F1E9; Congo (+243)',   'code' => '+243', 'max' => 11, 'min' => 8],
];

$errors = [];
$success = false;
$old = $_POST;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $full_name = trim($_POST['full_name'] ?? '');
    $phone_country = $_POST['phone_country'] ?? '';
    $phone_number = preg_replace('/\D/', '', $_POST['phone_number'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $province = $_POST['province'] ?? '';
    $country = trim($_POST['country'] ?? '');
    $commune = trim($_POST['commune'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $education_level = $_POST['education_level'] ?? '';
    $institution = trim($_POST['institution'] ?? '');
    $domains = $_POST['domains'] ?? [];
    $engaged = $_POST['engaged'] ?? '';
    $reason = trim($_POST['reason'] ?? '');

    if ($full_name === '') $errors[] = t('reg_err_fullname');

    if (!array_key_exists($phone_country, $phone_countries)) {
        $errors[] = t('reg_err_phone_country');
    } else {
        $cfg = $phone_countries[$phone_country];
        if ($phone_number === '' || strlen($phone_number) < $cfg['min'] || strlen($phone_number) > $cfg['max']) {
            $errors[] = tf('reg_err_phone_number', $cfg['min'], $cfg['max']);
        }
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = t('reg_err_email');
    }

    if (!in_array($province, $provinces, true)) {
        $errors[] = t('reg_err_province');
    } elseif ($province === 'AUTRES') {
        if ($country === '') $errors[] = t('reg_err_country');
        $commune = null;
    } else {
        if ($commune === '') $errors[] = t('reg_err_commune');
        $country = null;
    }

    if ($age === '' || !ctype_digit($age) || strlen($age) > 2) {
        $errors[] = t('reg_err_age_format');
    } elseif ((int)$age < 16 || (int)$age > 80) {
        $errors[] = t('reg_err_age_range');
    }

    if (!array_key_exists($education_level, $education_levels)) {
        $errors[] = t('reg_err_education');
    } elseif ($institution === '') {
        $errors[] = t('reg_err_institution');
    }

    $domains = array_intersect($domains, array_keys($domains_list));
    if (count($domains) < 1) {
        $errors[] = t('reg_err_domains_min');
    } elseif (count($domains) > 3) {
        $errors[] = t('reg_err_domains_max');
    }

    if (!in_array($engaged, ['oui', 'non'], true)) {
        $errors[] = t('reg_err_engaged');
    } elseif ($engaged === 'non' && $reason === '') {
        $errors[] = t('reg_err_reason');
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO registrations
            (full_name, phone_country, phone_number, email, province, country, commune, age, education_level, institution, domains, engaged, reason)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $full_name, $phone_country, $phone_number, $email, $province, $country, $commune,
            (int)$age, $education_level, $institution, implode(',', $domains), $engaged,
            $engaged === 'non' ? $reason : null,
        ]);
        $success = true;
        $old = [];
    }
}

function sel($value, $target) { return $value === $target ? 'selected' : ''; }
function chk($value, $target) { return $value === $target ? 'checked' : ''; }

include __DIR__ . '/includes/header.php';
?>

<section class="block">
    <div class="container">
        <p><a href="formations.php"><?= t('reg_back') ?></a></p>
        <h2><?= t('reg_title') ?></h2>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= t('reg_success') ?></div>
        <?php else: ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <strong><?= t('reg_fix_errors') ?></strong>
                    <ul style="margin:10px 0 0 20px;">
                        <?php foreach ($errors as $e): ?><li><?= clean($e) ?></li><?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form class="registration-form" method="POST" action="formations-inscription.php" id="regForm" novalidate>

                <label for="full_name"><?= t('reg_fullname') ?> *</label>
                <input type="text" id="full_name" name="full_name" required value="<?= clean($old['full_name'] ?? '') ?>">

                <label for="phone_number"><?= t('reg_phone') ?> *</label>
                <div class="phone-row">
                    <select id="phone_country" name="phone_country" required onchange="updatePhoneConstraints()">
                        <option value=""><?= t('reg_phone_country_placeholder') ?></option>
                        <?php foreach ($phone_countries as $code => $c): ?>
                            <option value="<?= $code ?>" data-max="<?= $c['max'] ?>" data-min="<?= $c['min'] ?>" data-dial="<?= $c['code'] ?>" <?= sel($old['phone_country'] ?? '', $code) ?>><?= $c['label'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="tel" id="phone_number" name="phone_number" placeholder="<?= clean(t('reg_phone_placeholder')) ?>" required
                           value="<?= clean($old['phone_number'] ?? '') ?>"
                           oninput="this.value=this.value.replace(/\D/g,'')">
                </div>
                <div class="hint" id="phoneHint"><?= clean(t('reg_phone_hint_default')) ?></div>

                <label for="email"><?= t('reg_email') ?> *</label>
                <input type="email" id="email" name="email" required value="<?= clean($old['email'] ?? '') ?>">

                <label for="province"><?= t('reg_province') ?> *</label>
                <select id="province" name="province" required onchange="toggleProvinceFields()">
                    <option value=""><?= t('reg_choose') ?></option>
                    <?php foreach ($provinces as $p): ?>
                        <option value="<?= $p ?>" <?= sel($old['province'] ?? '', $p) ?>><?= $p === 'AUTRES' ? t('province_autres') : $p ?></option>
                    <?php endforeach; ?>
                </select>

                <div id="countryField" class="conditional-field">
                    <label for="country"><?= t('reg_country') ?> *</label>
                    <input type="text" id="country" name="country" value="<?= clean($old['country'] ?? '') ?>">
                </div>

                <div id="communeField" class="conditional-field">
                    <label for="commune"><?= t('reg_commune') ?> *</label>
                    <input type="text" id="commune" name="commune" value="<?= clean($old['commune'] ?? '') ?>">
                </div>

                <label for="age"><?= t('reg_age') ?> *</label>
                <input type="text" id="age" name="age" maxlength="2" inputmode="numeric" required
                       value="<?= clean($old['age'] ?? '') ?>"
                       oninput="this.value=this.value.replace(/\D/g,'').slice(0,2)"
                       onblur="checkAge()">
                <div class="hint"><?= clean(t('reg_age_hint')) ?></div>
                <div class="field-error" id="ageError"></div>

                <label for="education_level"><?= t('reg_education') ?> *</label>
                <select id="education_level" name="education_level" required onchange="toggleInstitution()">
                    <option value=""><?= t('reg_choose') ?></option>
                    <?php foreach ($education_levels as $key => $label): ?>
                        <option value="<?= $key ?>" <?= sel($old['education_level'] ?? '', $key) ?>><?= clean($label) ?></option>
                    <?php endforeach; ?>
                </select>

                <div id="institutionField" class="conditional-field">
                    <label for="institution"><?= t('reg_institution') ?> *</label>
                    <input type="text" id="institution" name="institution" value="<?= clean($old['institution'] ?? '') ?>">
                </div>

                <label><?= t('reg_domains') ?> * <span class="hint"><?= t('reg_domains_max') ?></span></label>
                <div class="checkbox-grid" id="domainsGrid">
                    <?php $oldDomains = $old['domains'] ?? []; ?>
                    <?php foreach ($domains_list as $key => $label): ?>
                        <label>
                            <input type="checkbox" name="domains[]" value="<?= $key ?>" onchange="limitDomains(this)" <?= in_array($key, $oldDomains, true) ? 'checked' : '' ?>>
                            <?= clean($label) ?>
                        </label>
                    <?php endforeach; ?>
                </div>

                <label><?= t('reg_engaged_q') ?> *</label>
                <div class="radio-row">
                    <label><input type="radio" name="engaged" value="oui" onchange="toggleReason()" <?= chk($old['engaged'] ?? '', 'oui') ?>> <?= t('reg_yes') ?></label>
                    <label><input type="radio" name="engaged" value="non" onchange="toggleReason()" <?= chk($old['engaged'] ?? '', 'non') ?>> <?= t('reg_no') ?></label>
                </div>

                <div id="reasonField" class="conditional-field">
                    <label for="reason"><?= t('reg_reason') ?> *</label>
                    <textarea id="reason" name="reason" rows="4"><?= clean($old['reason'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn" style="border:none;cursor:pointer;"><?= t('reg_submit') ?></button>
            </form>

        <?php endif; ?>
    </div>
</section>

<script>
var REG_I18N = {
    phoneHintDefault: <?= json_encode(t('reg_phone_hint_default')) ?>,
    phoneHintTemplate: <?= json_encode(t('reg_phone_hint_number')) ?>,
    tooYoung: <?= json_encode(t('reg_js_too_young')) ?>,
    tooOld: <?= json_encode(t('reg_js_too_old')) ?>,
    maxDomains: <?= json_encode(t('reg_js_max_domains')) ?>,
    checkAgeAlert: <?= json_encode(t('reg_js_check_age')) ?>
};

function toggleProvinceFields() {
    var province = document.getElementById('province').value;
    var countryField = document.getElementById('countryField');
    var communeField = document.getElementById('communeField');
    if (province === 'AUTRES') {
        countryField.classList.add('visible');
        communeField.classList.remove('visible');
        document.getElementById('country').required = true;
        document.getElementById('commune').required = false;
        document.getElementById('commune').value = '';
    } else if (province !== '') {
        countryField.classList.remove('visible');
        communeField.classList.add('visible');
        document.getElementById('country').required = false;
        document.getElementById('country').value = '';
        document.getElementById('commune').required = true;
    } else {
        countryField.classList.remove('visible');
        communeField.classList.remove('visible');
    }
}

function updatePhoneConstraints() {
    var sel = document.getElementById('phone_country');
    var opt = sel.options[sel.selectedIndex];
    var input = document.getElementById('phone_number');
    var hint = document.getElementById('phoneHint');
    if (opt && opt.value) {
        var max = opt.getAttribute('data-max');
        var dial = opt.getAttribute('data-dial');
        input.setAttribute('maxlength', max);
        hint.textContent = REG_I18N.phoneHintTemplate.replace('%s', dial).replace('%s', max);
    } else {
        input.removeAttribute('maxlength');
        hint.textContent = REG_I18N.phoneHintDefault;
    }
}

function checkAge() {
    var age = parseInt(document.getElementById('age').value, 10);
    var err = document.getElementById('ageError');
    if (isNaN(age)) { err.textContent = ''; return true; }
    if (age < 16) { err.textContent = REG_I18N.tooYoung; return false; }
    if (age > 80) { err.textContent = REG_I18N.tooOld; return false; }
    err.textContent = '';
    return true;
}

function toggleInstitution() {
    var level = document.getElementById('education_level').value;
    var field = document.getElementById('institutionField');
    var input = document.getElementById('institution');
    if (level !== '') {
        field.classList.add('visible');
        input.required = true;
    } else {
        field.classList.remove('visible');
        input.required = false;
    }
}

function limitDomains(checkbox) {
    var checked = document.querySelectorAll('#domainsGrid input[type=checkbox]:checked');
    if (checked.length > 3) {
        checkbox.checked = false;
        alert(REG_I18N.maxDomains);
    }
}

function toggleReason() {
    var engaged = document.querySelector('input[name="engaged"]:checked');
    var field = document.getElementById('reasonField');
    var textarea = document.getElementById('reason');
    if (engaged && engaged.value === 'non') {
        field.classList.add('visible');
        textarea.required = true;
    } else {
        field.classList.remove('visible');
        textarea.required = false;
        textarea.value = '';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    toggleProvinceFields();
    updatePhoneConstraints();
    toggleInstitution();
    toggleReason();
});

var regFormEl = document.getElementById('regForm');
if (regFormEl) {
    regFormEl.addEventListener('submit', function (e) {
        if (!checkAge()) {
            e.preventDefault();
            alert(REG_I18N.checkAgeAlert);
        }
    });
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
