<?php
require 'config.php';

$q = $db->prepare('SELECT * FROM products WHERE id=?');
$q->execute([$_GET['id'] ?? 0]);
$p = $q->fetch() ?: fail('محصول پیدا نشد');

if (isset($_POST['mobile'])) {
    // ساخت فاکتور
    $db->prepare('INSERT INTO payments (amount, product) VALUES (?,?)')->execute([$p['price'], $p['id']]);
    $id = $db->lastInsertId();


    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host   = $_SERVER['HTTP_HOST']; // localhost
    $dir    = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'); // /zibal/shop-app
    $baseUrl = $scheme . '://' . $host . $dir ;


    // درخواست به زیبال
    $res = zibal('/v1/request', [
        'merchant' => $merchant,
        'amount' => (int) $p['price'] * 10,
        'callbackUrl' => $baseUrl."/verify.php?order_id=$id",
        'description' => $p['title'],
        'orderId' => $id,
        'mobile' => $_POST['mobile'],
    ]);

    $db->prepare('UPDATE payments SET payment_info=? WHERE id=?')->execute([json_encode(['request' => $res]), $id]);

    if (($res['result'] ?? 0) == 100) {
        header("Location: https://gateway.zibal.ir/start/" . $res['trackId']);
        exit;
    }
    $error = 'خطا در اتصال به درگاه';
}
?>
<?php page_head($p['title']); ?>
<main class="container narrow">
    <a class="back" href="index.php">→ بازگشت به محصولات</a>
    <div class="card">
        <div class="product-head">
            <h2><?= e($p['title']) ?></h2>
            <span class="price"><?= money($p['price']) ?> <small>تومان</small></span>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif ?>

        <form method="post">
            <div class="field">
                <label for="mobile">شماره موبایل</label>
                <input id="mobile" name="mobile" type="tel" dir="ltr" placeholder="09123456789"
                       pattern="09[0-9]{9}" maxlength="11" required>
            </div>
            <button class="btn-block">پرداخت و خرید</button>
        </form>
    </div>
</main>
<?php page_foot(); ?>
