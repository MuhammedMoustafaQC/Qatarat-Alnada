<!doctype html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>تغيير كلمة المرور</title></head>
<body style="margin:0;padding:0;background:#F3F4FA;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F3F4FA;">
    <tr><td align="center" style="padding:32px 16px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" dir="rtl" style="max-width:520px;background:#FFFFFF;border-radius:16px;font-family:Tahoma,Arial,sans-serif;color:#0C0B2B;text-align:right;">
            <tr><td style="background:#2B04B5;border-radius:16px 16px 0 0;padding:22px 28px;color:#FFFFFF;font-size:20px;font-weight:bold;"><?= e($site) ?></td></tr>
            <tr><td style="padding:30px 28px 8px;font-size:16px;line-height:1.9;">
                <p style="margin:0 0 14px;">أهلاً <?= e($first_name) ?>،</p>
                <p style="margin:0 0 <?= $extra !== '' ? '10' : '22' ?>px;">وصلنا طلب لتغيير كلمة المرور <?= e($where) ?>. دوس على الزرار واختار كلمة مرور جديدة.</p>
                <?php if ($extra !== ''): ?><p style="margin:0 0 22px;font-size:15px;color:#5B5A7A;"><?= e($extra) ?></p><?php endif; ?>
                <p style="margin:0 0 26px;text-align:center;">
                    <a href="<?= e($link) ?>" style="display:inline-block;background:#2B04B5;color:#FFFFFF;text-decoration:none;font-weight:bold;padding:14px 34px;border-radius:12px;">تغيير كلمة المرور</a>
                </p>
                <p style="margin:0 0 8px;font-size:14px;color:#5B5A7A;">الرابط شغال لمدة ساعة ولمرة واحدة بس. لو الزرار مش شغال، انسخ الرابط ده وافتحه في المتصفح:</p>
                <p style="margin:0 0 22px;font-size:13px;direction:ltr;text-align:left;word-break:break-all;"><a href="<?= e($link) ?>" style="color:#2B04B5;"><?= e($link) ?></a></p>
            </td></tr>
            <tr><td style="padding:18px 28px 26px;border-top:1px solid #E6E7F2;font-size:13px;line-height:1.8;color:#5B5A7A;">
                لو مطلبتش تغيير كلمة المرور، تجاهل الرسالة دي، وكلمة المرور بتاعتك هتفضل زي ما هي.
            </td></tr>
        </table>
    </td></tr>
</table>
</body>
</html>
