<?php
require_once __DIR__ . '/../includes/config.php';
require_admin();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? '');
    if ($action === 'add') {
        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        if (mb_strlen($name) < 2 || mb_strlen($name) > 120) $error = 'Tên danh mục cần có từ 2 đến 120 ký tự.';
        elseif (mb_strlen($description) > 500) $error = 'Mô tả không được vượt quá 500 ký tự.';
        else {
            $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $name)), '-'));
            $insert = $pdo->prepare('INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)');
            try {
                $insert->execute([$name, $slug ?: 'danh-muc-' . bin2hex(random_bytes(3)), $description]);
                flash('success', 'Đã thêm danh mục.');
                redirect('admin/categories.php');
            } catch (PDOException $exception) {
                $error = 'Tên danh mục hoặc đường dẫn đã tồn tại.';
            }
        }
    } elseif ($action === 'delete') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $delete = $pdo->prepare('DELETE FROM categories WHERE id = ?');
            $delete->execute([$id]);
            flash('success', 'Đã xóa danh mục. Sản phẩm thuộc danh mục này được chuyển về chưa phân loại.');
            redirect('admin/categories.php');
        }
    }
}
$categories = $pdo->query('SELECT c.*, COUNT(p.id) AS product_count FROM categories c LEFT JOIN products p ON p.category_id = c.id GROUP BY c.id ORDER BY c.name')->fetchAll();
$pageTitle = 'Quản lý danh mục';
require __DIR__ . '/../includes/header.php';
?>
<section class="wrap section admin-page"><div class="admin-heading"><div><p class="eyebrow">AH JEWELRY · QUẢN TRỊ</p><h1>Danh mục</h1></div></div><?php require __DIR__ . '/nav.php'; ?><?php if ($error): ?><div class="form-error"><?= e($error) ?></div><?php endif; ?><div class="category-admin-layout"><form class="form-card" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="add"><h2>Thêm danh mục</h2><label>Tên danh mục<input name="name" required maxlength="120" value="<?= e($_POST['name'] ?? '') ?>"></label><label>Mô tả<textarea name="description" rows="3" maxlength="500"><?= e($_POST['description'] ?? '') ?></textarea></label><button class="button button-gold" type="submit">＋ Thêm danh mục</button></form><div class="table-wrap"><table><thead><tr><th>Tên danh mục</th><th>Sản phẩm</th><th>Thao tác</th></tr></thead><tbody><?php foreach ($categories as $category): ?><tr><td><strong><?= e($category['name']) ?></strong><small class="table-sub"><?= e($category['slug']) ?></small></td><td><?= (int) $category['product_count'] ?></td><td><form method="post" data-confirm="Xóa danh mục này? Sản phẩm sẽ không còn danh mục."><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $category['id'] ?>"><button class="remove-link" type="submit">Xóa</button></form></td></tr><?php endforeach; ?></tbody></table></div></div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
