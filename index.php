<?php require 'config.php'; page_head('فروشگاه'); ?>
<main class="container">
    <h1>محصولات</h1>
    <p class="muted">یک محصول را انتخاب کنید و پرداخت را انجام دهید.</p>

    <div class="grid">
    <?php $count = 0; foreach ($db->query('SELECT * FROM products') as $p): $count++; ?>
        <a class="card product-card" href="product.php?id=<?= e($p['id']) ?>">
            <span class="title"><?= e($p['title']) ?></span>
            <span class="foot">
                <span class="price"><?= money($p['price']) ?> <small>تومان</small></span>
                <span class="btn btn-sm btn-ghost">مشاهده</span>
            </span>
        </a>
    <?php endforeach ?>
    </div>

    <?php if (!$count): ?>
        <div class="card empty">هنوز محصولی اضافه نشده است.</div>
    <?php endif ?>
</main>
<?php page_foot(); ?>
