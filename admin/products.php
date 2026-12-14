<?php
require_once __DIR__ . '/../includes/config.php';
require_admin();
$search = trim((string) ($_GET['q'] ?? ''));
$statement = $pdo->prepare('SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE p.name LIKE ? ORDER BY p.created_at DESC');
$statement->execute(['%' . $search . '%']);
$products = $statement->fetchAll();
$pageTitle = 'Quản lý sản phẩm';
require __DIR__ . '/../includes/header.php';
?>
<section class="wrap section admin-page"><div class="admin-heading"><div><p class="eyebrow">AH JEWELRY · QUẢN TRỊ</p><h1>Sản phẩm</h1></div><a class="button button-gold" href="<?= BASE_URL ?>/admin/product-form.php">＋ Thêm sản phẩm</a></div><?php require __DIR__ . '/nav.php'; ?><div class="admin-toolbar"><form class="admin-search"><input type="search" name="q" placeholder="Tìm tên sản phẩm..." value="<?= e($search) ?>"><button class="button button-dark" type="submit">Tìm kiếm</button></form><span><?= count($products) ?> sản phẩm</span></div><div class="table-wrap"><table><thead><tr><th>Sản phẩm</th><th>Danh mục</th><th>Giá</th><th>Tồn kho</th><th>Trạng thái</th><th>Thao tác</th></tr></thead><tbody><?php foreach ($products as $product): ?><tr><td class="table-product"><img src="<?= e($product['image']) ?>" alt=""><strong><?= e($product['name']) ?></strong></td><td><?= e($product['category_name'] ?? '—') ?></td><td><?= money($product['price']) ?></td><td><?= (int) $product['stock'] ?></td><td><span class="status-pill"><?= $product['is_active'] ? 'Đang bán' : 'Đã ẩn' ?></span></td><td class="table-actions"><a href="<?= BASE_URL ?>/admin/product-form.php?id=<?= (int) $product['id'] ?>">Sửa</a><form method="post" action="<?= BASE_URL ?>/admin/product-delete.php" data-confirm="Xóa sản phẩm này khỏi danh mục?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $product['id'] ?>"><button class="remove-link" type="submit">Xóa</button></form></td></tr><?php endforeach; ?><?php if (!$products): ?><tr><td colspan="6">Chưa có sản phẩm phù hợp.</td></tr><?php endif; ?></tbody></table></div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
