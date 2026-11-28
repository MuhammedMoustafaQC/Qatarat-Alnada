<div class="container page-wrap">
    <div class="card form-card auth-card">
        <h1 class="center">نسيت كلمة المرور؟</h1>
        <?php if ($sent): ?>
            <div class="alert alert-info">لو الرقم ده متسجل عندنا وعليه إيميل، هيوصلك عليه رابط لتغيير كلمة المرور خلال دقايق. الرابط شغال لمدة ساعة.</div>
            <p class="muted center">موصلكش حاجة؟ بص في الرسائل غير المرغوب فيها (Spam)، أو <a href="<?= url('/account/forgot') ?>">اطلب رابط تاني</a>.</p>
        <?php else: ?>
            <p class="muted center">اكتب رقم الموبايل اللي سجلت بيه، وهنبعتلك رابط لتغيير كلمة المرور على الإيميل المسجل في حسابك.</p>
            <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
            <form method="post" action="<?= url('/account/forgot') ?>">
                <?= csrf_field() ?>
                <div class="form-grid">
                    <label class="field"><span>رقم الموبايل</span><input type="tel" name="phone" value="<?= e($_POST['phone'] ?? '') ?>" placeholder="01xxxxxxxxx" required dir="ltr" autocomplete="tel" inputmode="tel" autofocus></label>
                </div>
                <button class="btn btn-primary btn-lg btn-block">ابعت الرابط</button>
            </form>
        <?php endif; ?>
        <p class="auth-alt small">حسابك من غير إيميل؟ <a href="<?= e(wa_link('نسيت كلمة المرور لحسابي على الموقع')) ?>" target="_blank" rel="noopener">كلمنا على واتساب</a></p>
        <p class="auth-alt"><a href="<?= url('/account/login') ?>"><b>رجوع لتسجيل الدخول</b></a></p>
    </div>
</div>
