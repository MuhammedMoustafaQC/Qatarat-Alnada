<h1>نسيت كلمة المرور؟</h1>
<?php if ($sent): ?>
    <div class="alert alert-success" role="status">لو البيانات دي لحساب عليه إيميل استرجاع، هيوصلك عليه رابط لتغيير كلمة المرور خلال دقايق. الرابط شغال لمدة ساعة.</div>
    <p class="muted">موصلكش حاجة؟ بص في الرسائل غير المرغوب فيها (Spam)، أو <a href="<?= url('/admin/forgot') ?>">اطلب رابط تاني</a>. لو حسابك من غير إيميل استرجاع، اطلب من مدير تاني يدخل ويعملك حساب جديد.</p>
<?php else: ?>
    <p class="muted">اكتب اسم المستخدم أو إيميل الاسترجاع، وهنبعتلك رابط لتغيير كلمة المرور على إيميل الاسترجاع المسجل في حسابك.</p>
    <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="form" action="<?= url('/admin/forgot') ?>">
        <?= csrf_field() ?>
        <label class="field"><span>اسم المستخدم أو الإيميل</span><input type="text" name="login" required autofocus autocomplete="username" dir="ltr" value="<?= e($_POST['login'] ?? '') ?>"></label>
        <button class="btn btn-primary btn-block btn-lg">ابعت الرابط</button>
    </form>
<?php endif; ?>
<a href="<?= url('/admin/login') ?>" class="back-link"><?= icon('chevron-r', 16) ?> رجوع لتسجيل الدخول</a>
