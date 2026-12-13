<?php
require 'auth.php';
require '../config.php';

if (isset($_POST['save'])) {
    $data = [$_POST['title'], $_POST['price'], $_POST['content']];
    if ($_POST['id']) {
        $data[] = $_POST['id'];
        $db->prepare('UPDATE products SET title=?, price=?, content=? WHERE id=?')->execute($data);
    } else {
        $db->prepare('INSERT INTO products (title, price, content) VALUES (?,?,?)')->execute($data);
    }
    header('Location: products.php');
    exit;
}

if (isset($_POST['delete'])) {
    $db->prepare('DELETE FROM products WHERE id=?')->execute([$_POST['delete']]);
    header('Location: products.php');
    exit;
}

$q = $db->prepare('SELECT * FROM products WHERE id=?');
$q->execute([$_GET['edit'] ?? 0]);
$p = $q->fetch() ?: ['id' => '', 'title' => '', 'price' => '', 'content' => ''];
?>
<?php page_head('مدیریت محصولات', '../', true, 'products'); ?>
<main class="container">
    <h1><?= $p['id'] ? 'ویرایش محصول' : 'افزودن محصول' ?></h1>

    <form method="post" class="card">
        <input type="hidden" name="id" value="<?= e($p['id']) ?>">
        <div class="field">
            <label for="title">عنوان</label>
            <input id="title" name="title" placeholder="عنوان محصول" value="<?= e($p['title']) ?>" required>
        </div>
        <div class="field">
            <label for="price">قیمت (تومان)</label>
            <input id="price" name="price" type="number" min="1000" placeholder="مثلاً 50000" value="<?= e($p['price']) ?>" required>
        </div>
        <div class="field">
            <label for="content">محتوا (بعد از پرداخت نمایش داده می‌شود)</label>
            <textarea id="content" name="content" placeholder="محتوا" required><?= e($p['content']) ?></textarea>
        </div>
        <div class="actions">
            <button name="save">ذخیره</button>
            <?php if ($p['id']): ?><a class="btn btn-ghost" href="products.php">انصراف</a><?php endif ?>
        </div>
    </form>

    <h3 class="section-title">لیست محصولات</h3>
    <div class="table-card"><div class="table-wrap" style="margin-top:0">
    <table>
        <thead><tr><th>شناسه</th><th>عنوان</th><th>قیمت</th><th></th></tr></thead>
        <tbody>
<?php foreach ($db->query('SELECT * FROM products') as $row): ?>
        <tr>
            <td><?= e($row['id']) ?></td>
            <td><?= e($row['title']) ?></td>
            <td><?= money($row['price']) ?> تومان</td>
            <td>
                <div class="actions">
                    <a class="btn btn-sm btn-ghost" href="?edit=<?= e($row['id']) ?>">ویرایش</a>
                    <form method="post" onsubmit="return confirm('این محصول حذف شود؟')">
                        <button class="btn-sm btn-danger" name="delete" value="<?= e($row['id']) ?>">حذف</button>
                    </form>
                </div>
            </td>
        </tr>
<?php endforeach ?>
        </tbody>
    </table>
    </div></div>
</main>
<?php page_foot(); ?>
