<?php
require 'config.php';

$q = $db->prepare('SELECT * FROM payments WHERE id=?');
$q->execute([$_GET['order_id'] ?? 0]);
$pay = $q->fetch() ?: fail('سفارش پیدا نشد');

$info = json_decode($pay['payment_info'], true);
$trackId = $info['request']['trackId'] ?? '';

// تا کسی با عوض کردن order_id خرید دیگران را نبیند
if (!$trackId || ($_GET['trackId'] ?? '') != $trackId) {
    fail('درخواست نامعتبر');
}

if ($pay['status'] != 1) {
    $res = zibal('/v1/verify', ['merchant' => $merchant, 'trackId' => $trackId]);
    $info['verify'] = $res;

    $ok = ($res['result'] ?? 0) == 100 && ($res['amount'] ?? 0) == $pay['amount'] * 10;
    $pay['status'] = $ok ? 1 : 2;

    $db->prepare('UPDATE payments SET payment_info=?, status=? WHERE id=?')
       ->execute([json_encode($info), $pay['status'], $pay['id']]);
}
?>
<?php
if ($pay['status'] != 1) {
    fail('پرداخت ناموفق بود');
}

$q = $db->prepare('SELECT content FROM products WHERE id=?');
$q->execute([$pay['product']]);

page_head('پرداخت موفق');
?>
<main class="container narrow">
    <div class="card result ok">
        <div class="icon">✓</div>
        <h2>پرداخت با موفقیت انجام شد</h2>
        <p class="muted">محتوای محصول شما:</p>
        <div class="content-box"><?= nl2br(e($q->fetchColumn())) ?></div>
        <p><a class="btn btn-ghost" href="index.php">بازگشت به فروشگاه</a></p>
    </div>
</main>
<?php page_foot(); ?>
