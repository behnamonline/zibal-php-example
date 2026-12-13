<?php
require 'auth.php';
require '../config.php';
$status = [0 => ['pending', 'در انتظار'], 1 => ['paid', 'پرداخت شده'], 2 => ['canceled', 'ناموفق']];
page_head('پرداخت‌ها', '../', true, 'payments');
?>
<main class="container">
    <h1>پرداخت‌ها</h1>

    <div class="table-card"><div class="table-wrap" style="margin-top:0">
    <table>
        <thead><tr><th>شناسه</th><th>محصول</th><th>مبلغ (تومان)</th><th>وضعیت</th><th>payment_info</th></tr></thead>
        <tbody>
<?php foreach ($db->query('SELECT * FROM payments ORDER BY id DESC') as $row): $st = $status[$row['status']] ?? ['canceled', '؟']; ?>
        <tr>
            <td><?= e($row['id']) ?></td>
            <td><?= e($row['product']) ?></td>
            <td><?= money($row['amount']) ?></td>
            <td><span class="badge badge-<?= $st[0] ?>"><?= $st[1] ?></span></td>
            <td><div class="info-cell" dir="ltr"><?= e($row['payment_info']) ?></div></td>
        </tr>
<?php endforeach ?>
        </tbody>
    </table>
    </div></div>
</main>
<?php page_foot(); ?>
