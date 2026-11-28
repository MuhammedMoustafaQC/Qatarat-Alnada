<h1>تسجيل الدخول</h1>
<p class="muted">ادخل بيانات حسابك علشان تدير الموقع.</p>
<?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form">
    <?= csrf_field() ?>
    <label class="field"><span>اسم المستخدم</span><input type="text" name="username" id="username" required autofocus autocomplete="username" dir="ltr" value="<?= e($_POST['username'] ?? '') ?>"></label>
    <label class="field"><span>كلمة المرور</span><input type="password" name="password" id="password" required autocomplete="current-password" dir="ltr"></label>
    <button class="btn btn-primary btn-block btn-lg">دخول</button>
</form>
<div class="login-links">
    <a href="<?= url('/') ?>" class="back-link"><?= icon('chevron-r', 16) ?> الرجوع للموقع</a>
    <a href="<?= url('/admin/forgot') ?>" class="back-link">نسيت كلمة المرور؟</a>
</div>
