<?php $isPw = ($_POST['action'] ?? '') === 'password'; ?>
<?php if ($default_pw): ?>
<div class="alert alert-warning"><?= icon('shield', 18) ?> كلمة المرور الحالية هي الافتراضية (admin123)، وأي حد ممكن يعرفها. غيّرها دلوقتي من الجزء اللي تحت.</div>
<?php endif; ?>

<section class="panel pw-panel" id="password">
    <h2>تغيير كلمة مرور لوحة التحكم</h2>
    <form method="post" class="form" action="<?= url('/admin/settings') ?>#password">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="password">
        <div class="cards-grid">
            <label class="field"><span>كلمة المرور الحالية</span><input type="password" name="current_password" required autocomplete="current-password" class="<?= $isPw ? inv($errors, 'current_password') : '' ?>"><?= $isPw ? err($errors, 'current_password') : '' ?></label>
            <label class="field"><span>كلمة المرور الجديدة (8 حروف على الأقل)</span><input type="password" name="new_password" required minlength="8" autocomplete="new-password" class="<?= $isPw ? inv($errors, 'new_password') : '' ?>"><?= $isPw ? err($errors, 'new_password') : '' ?></label>
            <label class="field"><span>تأكيد كلمة المرور الجديدة</span><input type="password" name="confirm_password" required minlength="8" autocomplete="new-password" class="<?= $isPw ? inv($errors, 'confirm_password') : '' ?>"><?= $isPw ? err($errors, 'confirm_password') : '' ?></label>
        </div>
        <button class="btn btn-primary"><?= icon('shield', 18) ?> تغيير كلمة المرور</button>
    </form>
</section>

<?= view('admin/_recovery-email', ['errors' => $errors, 'action' => url('/admin/settings')]) ?>

<form method="post" class="settings-form">
    <?= csrf_field() ?>
    <div class="cards-grid cards-grid-2">
        <?php foreach ($groups as $group => $fields): ?>
        <section class="panel">
            <h2><?= e($group) ?></h2>
            <?php foreach ($fields as $key => $f): [$label, $type] = $f; $v = $values[$key] ?? ''; ?>
                <?php if ($type === 'select'): ?>
                    <label class="field"><span><?= e($label) ?></span>
                        <select name="<?= e($key) ?>">
                            <option value="">— بدون —</option>
                            <?php foreach ($f[2] as $ov => $ol): ?><option value="<?= e($ov) ?>" <?= (string)$v === (string)$ov ? 'selected' : '' ?>><?= e($ol) ?></option><?php endforeach; ?>
                        </select>
                    </label>
                <?php elseif ($type === 'checkbox'): ?>
                    <label class="check"><input type="checkbox" name="<?= e($key) ?>" value="1" <?= $v === '1' ? 'checked' : '' ?>> <?= e($label) ?></label>
                <?php elseif ($type === 'textarea'): ?>
                    <label class="field"><span><?= e($label) ?></span><textarea name="<?= e($key) ?>" rows="4"><?= e($v) ?></textarea></label>
                <?php else: ?>
                    <label class="field"><span><?= e($label) ?></span><input type="<?= $type === 'number' ? 'number' : 'text' ?>" <?= $type === 'number' ? 'step="any" min="0"' : '' ?> name="<?= e($key) ?>" value="<?= e($v) ?>" <?= in_array($type, ['url', 'number'], true) || in_array($key, ['phone', 'phone2', 'whatsapp', 'email', 'wallet_number'], true) ? 'dir="ltr"' : '' ?>></label>
                <?php endif; ?>
            <?php endforeach; ?>
        </section>
        <?php endforeach; ?>
    </div>
    <div class="save-bar">
        <button class="btn btn-primary btn-lg"><?= icon('check', 18) ?> حفظ الإعدادات</button>
    </div>
</form>
