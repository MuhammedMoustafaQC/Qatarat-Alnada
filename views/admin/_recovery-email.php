<?php
// فورم إيميل استرجاع كلمة المرور للمدير الداخل حالياً (بيظهر في الإعدادات وفي صفحة المديرين)
// المتغيرات: $errors، و$action (الصفحة اللي الفورم بيتبعت لها)
$me = admin();
$isEmail = ($_POST['action'] ?? '') === 'email';
$current = $isEmail ? (string)($_POST['email'] ?? '') : (string)($me['email'] ?? '');
?>
<section class="panel pw-panel" id="recovery">
    <h2>إيميل استرجاع كلمة المرور</h2>
    <?php if (empty($me['email'])): ?>
    <div class="alert alert-warning"><?= icon('alert', 18) ?> حسابك مفيهوش إيميل استرجاع، فلو نسيت كلمة المرور مش هتعرف ترجعها.</div>
    <?php endif; ?>
    <p class="muted">لو نسيت كلمة المرور، دوس «نسيت كلمة المرور؟» في صفحة الدخول، وهنبعت رابط تغييرها على الإيميل ده. استخدم إيميل انت بس اللي بتفتحه.</p>
    <form method="post" class="form" action="<?= e($action) ?>#recovery">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="email">
        <div class="cards-grid">
            <label class="field"><span>الإيميل</span><input type="email" name="email" value="<?= e($current) ?>" dir="ltr" autocomplete="email" class="<?= $isEmail ? inv($errors, 'email') : '' ?>"><?= $isEmail ? err($errors, 'email') : '' ?></label>
            <label class="field"><span>كلمة المرور الحالية</span><input type="password" name="current_password" required autocomplete="current-password" class="<?= $isEmail ? inv($errors, 'current_password') : '' ?>"><?= $isEmail ? err($errors, 'current_password') : '' ?></label>
        </div>
        <button class="btn btn-primary"><?= icon('mail', 18) ?> حفظ الإيميل</button>
    </form>
</section>
