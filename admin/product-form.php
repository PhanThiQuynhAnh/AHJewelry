<?php
require_once __DIR__ . '/../includes/config.php';
require_admin();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$product = ['name' => '', 'category_id' => '', 'price' => '', 'stock' => 0, 'image' => '', 'description' => '', 'is_active' => 1];
if ($id) {
    $find = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $find->execute([$id]);
    $existing = $find->fetch();
    if (!$existing) {
        flash('error', 'Không tìm thấy sản phẩm.');
        redirect('admin/products.php');
    }
    $product = $existing;
}
$categories = active_categories($pdo);
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string) ($_POST['name'] ?? ''));
    $categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
    $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
    $stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);
    $image = trim((string) ($_POST['image'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    $isActive = isset($_POST['is_active']) ? 1 : 0;
    if (mb_strlen($name) < 2 || mb_strlen($name) > 180) $errors[] = 'Tên sản phẩm cần có từ 2 đến 180 ký tự.';
    if (!$categoryId) $errors[] = 'Vui lòng chọn danh mục.';
    if ($price === false || $price <= 0 || $price > 999999999) $errors[] = 'Giá sản phẩm phải lớn hơn 0.';
    if ($stock === false || $stock < 0 || $stock > 1000000) $errors[] = 'Số lượng tồn kho không hợp lệ.';
    $isLocalImage = preg_match('~^' . preg_quote(BASE_URL, '~') . '/assets/images/products/[A-Za-z0-9._-]+\.(?:jpe?g|png|webp)$~iD', $image) === 1;
    $imageFile = $isLocalImage ? dirname(__DIR__) . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'products' . DIRECTORY_SEPARATOR . basename($image) : '';
    if (!$isLocalImage || strlen($image) > 1000 || !is_file($imageFile)) $errors[] = 'Vui lòng chọn ảnh thực tế đang có trong thư mục assets/images/products.';
    if (mb_strlen($description) > 5000) $errors[] = 'Mô tả không được vượt quá 5000 ký tự.';
    if (!$errors) {
        $data = [$categoryId, $name, $description, $price, $image, $stock, $isActive];
        if ($id) {
            $data[] = $id;
            $save = $pdo->prepare('UPDATE products SET category_id = ?, name = ?, description = ?, price = ?, image = ?, stock = ?, is_active = ? WHERE id = ?');
            $save->execute($data);
            flash('success', 'Đã cập nhật sản phẩm.');
        } else {
            $save = $pdo->prepare('INSERT INTO products (category_id, name, description, price, image, stock, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $save->execute($data);
            flash('success', 'Đã thêm sản phẩm mới.');
        }
        redirect('admin/products.php');
    }
    $product = array_merge($product, ['name' => $name, 'category_id' => $categoryId, 'price' => $price, 'stock' => $stock, 'image' => $image, 'description' => $description, 'is_active' => $isActive]);
}
$pageTitle = $id ? 'Cập nhật sản phẩm' : 'Thêm sản phẩm';
require __DIR__ . '/../includes/header.php';
?>
<section class="wrap section admin-page"><div class="admin-heading"><div><p class="eyebrow">AH JEWELRY · QUẢN TRỊ</p><h1><?= $id ? 'Cập nhật sản phẩm' : 'Thêm sản phẩm' ?></h1></div></div><?php require __DIR__ . '/nav.php'; ?><?php foreach ($errors as $error): ?><div class="form-error"><?= e($error) ?></div><?php endforeach; ?><form class="form-card admin-form" method="post"><?= csrf_field() ?><label>Tên sản phẩm<input name="name" required maxlength="180" value="<?= e($product['name']) ?>"></label><label>Danh mục<select name="category_id" required><option value="">-- Chọn danh mục --</option><?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>" <?= (int) $product['category_id'] === (int) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option><?php endforeach; ?></select></label><div class="form-row"><label>Giá (₫)<input name="price" type="number" required min="1" step="1000" value="<?= e($product['price']) ?>"></label><label>Số lượng tồn kho<input name="stock" type="number" required min="0" value="<?= e($product['stock']) ?>"></label></div><label>Đường dẫn hình ảnh<input name="image" type="text" required maxlength="1000" placeholder="/AH/assets/images/products/ten-anh.jpg" value="<?= e($product['image']) ?>"></label><label>Mô tả<textarea name="description" rows="5" maxlength="5000"><?= e($product['description']) ?></textarea></label><label class="checkbox-label"><input type="checkbox" name="is_active" value="1" <?= $product['is_active'] ? 'checked' : '' ?>> Hiển thị sản phẩm trên cửa hàng</label><div class="form-actions"><button class="button button-gold" type="submit">Lưu sản phẩm</button><a class="text-link" href="<?= BASE_URL ?>/admin/products.php">Hủy</a></div></form></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
