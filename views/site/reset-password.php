<div class="container page-wrap">
    <div class="card form-card auth-card">
        <h1 class="center">كلمة مرور جديدة</h1>
        <?php if ($valid): ?>
            <p class="muted center">اختار كلمة مرور جديدة لحسابك، وبعدها هتدخل على حسابك على طول.</p>
            <form method="post" novalidate>
                <?= csrf_field() ?>
                <div class="form-grid">
                    <label class="field"><span>كلمة المرور الجديدة</span><input type="password" name="password" required minlength="6" autocomplete="new-password" dir="ltr" autofocus class="<?= inv($errors, 'password') ?>"><?= err($errors, 'password') ?></label>
                    <label class="field"><span>تأكيد كلمة المرور</span><input type="password" name="confirm_password" required minlength="6" autocomplete="new-password" dir="ltr" class="<?= inv($errors, 'confirm_password') ?>"><?= err($errors, 'confirm_password') ?></label>
                </div>
                <button class="btn btn-primary btn-lg btn-block">حفظ كلمة المرور</button>
            </form>
        <?php else: ?>
            <div class="alert alert-error">الرابط ده انتهت صلاحيته أو اتستخدم قبل كده.</div>
            <a href="<?= url('/account/forgot') ?>" class="btn btn-primary btn-lg btn-block">اطلب رابط جديد</a>
            <p class="auth-alt"><a href="<?= url('/account/login') ?>"><b>رجوع لتسجيل الدخول</b></a></p>
        <?php endif; ?>
    </div>
</div>
