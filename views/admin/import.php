<?php
$new = array_filter($items, fn($p) => !$p['exists']);
$byBrand = [];
foreach ($items as $p) $byBrand[$p['brand']][] = $p;
?>
<?php if (!$items): ?>
<section class="panel"><div class="empty-state"><?= icon('box', 36) ?><p>مفيش ملف منتجات جاهز للاستيراد.</p></div></section>
<?php else: ?>
<form method="post" class="import-form">
    <?= csrf_field() ?>
    <section class="panel">
        <div class="panel-head">
            <div>
                <h2><?= count($items) ?> منتج جاهز للإضافة</h2>
                <p class="muted small">الصور متجهزة بخلفية الموقع. المنتج بيتضاف بالسعر والوصف والمواصفات اللي قدامك، وتقدر تعدّل أي حاجة بعدين من صفحة المنتج. المنتجات اللي اتضافت قبل كده مش هتتكرر.</p>
            </div>
        </div>
        <div class="import-actions">
            <label class="check"><input type="checkbox" data-check-all checked> اختيار الكل (<?= count($new) ?> جديد)</label>
            <label class="check"><input type="checkbox" name="active" value="1" checked> تظهر في الموقع على طول</label>
            <?php if ($demo): ?><label class="check"><input type="checkbox" name="hide_demo" value="1" checked> إخفاء المنتجات التجريبية (<?= $demo ?> منتج) وماركاتها</label><?php endif; ?>
            <small class="field-hint">شيل علامة «تظهر في الموقع» لو عايز تراجع الأسعار الأول: المنتجات هتتضاف مخفية، وتظهرها من صفحة المنتجات. المنتجات التجريبية بتتخفى بس ومبتتمسحش.</small>
            <button class="btn btn-primary" <?= $new || $demo ? '' : 'disabled' ?>><?= icon('plus', 18) ?> إضافة المنتجات المختارة</button>
        </div>
    </section>

    <?php foreach ($byBrand as $slug => $list): ?>
    <section class="panel panel-flush">
        <div class="panel-head pad"><h2><?= e($brands[$slug] ?? $slug) ?> <small class="muted">(<?= count($list) ?>)</small></h2></div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th style="width:40px"></th><th>المنتج</th><th>القسم</th><th>السعر</th><th>المخزون</th><th>الحالة</th></tr></thead>
                <tbody>
                <?php foreach ($list as $p): ?>
                    <tr>
                        <td><?php if (!$p['exists']): ?><input type="checkbox" name="keys[]" value="<?= e($p['key']) ?>" checked data-import-item aria-label="اختيار <?= e($p['name']) ?>"><?php endif; ?></td>
                        <td>
                            <div class="prod-cell">
                                <img src="<?= e(img($p['image'])) ?>" alt="" loading="lazy">
                                <div><b><?= e($p['name']) ?></b><?php if ($p['gallery']): ?><small class="muted">+<?= count($p['gallery']) ?> صور</small><?php endif; ?></div>
                            </div>
                        </td>
                        <td><?= e($categories[$p['category']] ?? $p['category']) ?></td>
                        <td><b><?= money($p['price']) ?></b><?php if ($p['old_price'] && $p['old_price'] > $p['price']): ?><br><del class="muted small"><?= money($p['old_price']) ?></del><?php endif; ?></td>
                        <td><?= $p['in_stock'] ? '<span class="badge badge-success">متوفر</span>' : '<span class="badge badge-danger">غير متوفر</span>' ?></td>
                        <td><?= $p['exists'] ? '<span class="badge badge-info">موجود بالفعل</span>' : '<span class="badge badge-warning">جديد</span>' ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
    <?php endforeach; ?>
</form>
<?php endif; ?>
