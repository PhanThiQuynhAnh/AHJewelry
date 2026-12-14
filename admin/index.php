<?php
require_once __DIR__ . '/../includes/config.php';
require_admin();
$stats = [
    'products' => (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn(),
    'orders' => (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
    'pending' => (int) $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn(),
    'categories' => (int) $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn(),
];
$pageTitle = 'Quản trị cửa hàng';
require __DIR__ . '/../includes/header.php';
?>
<section class="wrap section admin-page"><div class="admin-heading"><div><p class="eyebrow">AH JEWELRY · QUẢN TRỊ</p><h1>Xin chào, <?= e(current_user()['name']) ?></h1></div><a class="button button-dark" href="<?= BASE_URL ?>/index.php">← Về cửa hàng</a></div><nav class="admin-nav"><a class="active" href="<?= BASE_URL ?>/admin/index.php">Tổng quan</a><a href="<?= BASE_URL ?>/admin/products.php">Sản phẩm</a><a href="<?= BASE_URL ?>/admin/categories.php">Danh mục</a><a href="<?= BASE_URL ?>/admin/orders.php">Đơn hàng</a></nav><div class="stats-grid"><div class="stat-card"><span>Sản phẩm</span><strong><?= $stats['products'] ?></strong><a href="<?= BASE_URL ?>/admin/products.php">Quản lý ↗</a></div><div class="stat-card"><span>Danh mục</span><strong><?= $stats['categories'] ?></strong><a href="<?= BASE_URL ?>/admin/categories.php">Quản lý ↗</a></div><div class="stat-card"><span>Đơn hàng</span><strong><?= $stats['orders'] ?></strong><a href="<?= BASE_URL ?>/admin/orders.php">Xem đơn hàng ↗</a></div><div class="stat-card"><span>Chờ xác nhận</span><strong><?= $stats['pending'] ?></strong><a href="<?= BASE_URL ?>/admin/orders.php?status=pending">Xử lý ngay ↗</a></div></div><div class="admin-welcome"><p class="eyebrow">CỬA HÀNG CỦA BẠN</p><h2>Quản lý trải nghiệm mua sắm AH</h2><p>Cập nhật sản phẩm, sắp xếp danh mục và theo dõi các đơn hàng mới tại đây.</p><a class="button button-gold" href="<?= BASE_URL ?>/admin/product-form.php">＋ Thêm sản phẩm mới</a></div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
