<h1>كلمة مرور جديدة</h1>
<?php if ($valid): ?>
    <p class="muted">اختار كلمة مرور جديدة للوحة التحكم. بعد ما تحفظها هتدخل على طول، وأي جهاز تاني كان داخل بالكلمة القديمة هيتقفل.</p>
    <form method="post" class="form" novalidate>
        <?= csrf_field() ?>
        <label class="field"><span>كلمة المرور الجديدة (8 حروف على الأقل)</span><input type="password" name="password" required minlength="8" autofocus autocomplete="new-password" dir="ltr" class="<?= inv($errors, 'password') ?>"><?= err($errors, 'password') ?></label>
        <label class="field"><span>تأكيد كلمة المرور</span><input type="password" name="confirm_password" required minlength="8" autocomplete="new-password" dir="ltr" class="<?= inv($errors, 'confirm_password') ?>"><?= err($errors, 'confirm_password') ?></label>
        <button class="btn btn-primary btn-block btn-lg">حفظ كلمة المرور</button>
    </form>
<?php else: ?>
    <div class="alert alert-error" role="alert">الرابط ده انتهت صلاحيته أو اتستخدم قبل كده.</div>
    <a href="<?= url('/admin/forgot') ?>" class="btn btn-primary btn-block btn-lg">اطلب رابط جديد</a>
<?php endif; ?>
<a href="<?= url('/admin/login') ?>" class="back-link"><?= icon('chevron-r', 16) ?> رجوع لتسجيل الدخول</a>
