<?php
require 'auth.php';
require '../config.php';

$products = $db->query('SELECT COUNT(*) FROM products')->fetchColumn();
$paid     = $db->query('SELECT COUNT(*) FROM payments WHERE status=1')->fetchColumn();
$pending  = $db->query('SELECT COUNT(*) FROM payments WHERE status=0')->fetchColumn();
$income   = $db->query('SELECT COALESCE(SUM(amount),0) FROM payments WHERE status=1')->fetchColumn();

page_head('پنل مدیریت', '../', true);
?>
<main class="container">
    <h1>پنل مدیریت</h1>
    <p class="muted">خلاصه وضعیت فروشگاه</p>

    <div class="grid">
        <div class="card">
            <div class="muted">تعداد محصولات</div>
            <div class="price"><?= money($products) ?></div>
        </div>
        <div class="card">
            <div class="muted">پرداخت‌های موفق</div>
            <div class="price"><?= money($paid) ?></div>
        </div>
        <div class="card">
            <div class="muted">در انتظار پرداخت</div>
            <div class="price"><?= money($pending) ?></div>
        </div>
        <div class="card">
            <div class="muted">مجموع درآمد</div>
            <div class="price"><?= money($income) ?> <small>تومان</small></div>
        </div>
    </div>

    <div class="actions" style="margin-top:24px">
        <a class="btn" href="products.php">مدیریت محصولات</a>
        <a class="btn btn-ghost" href="payments.php">مشاهده پرداخت‌ها</a>
    </div>
</main>
<?php page_foot(); ?>