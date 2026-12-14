<?php
require_once __DIR__ . '/includes/config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$categoryStatement = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
$categoryStatement->execute([$id ?: 0]);
$category = $categoryStatement->fetch();
if (!$category) {
    http_response_code(404);
}
$productStatement = $pdo->prepare('SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE p.category_id = ? AND p.is_active = 1 ORDER BY p.created_at DESC');
$productStatement->execute([$id ?: 0]);
$products = $productStatement->fetchAll();
$pageTitle = $category ? $category['name'] : 'Danh mục không tồn tại';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner"><p class="eyebrow">BỘ SƯU TẬP AH</p><h1><?= e($category['name'] ?? 'Không tìm thấy danh mục') ?></h1><p><?= $category ? e($category['description']) : 'Danh mục bạn tìm hiện không tồn tại.' ?></p></section>
<section class="section wrap"><div class="product-grid">
<?php foreach ($products as $product): ?>
    <article class="product-card"><a class="product-image" href="<?= BASE_URL ?>/product.php?id=<?= (int) $product['id'] ?>"><img src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>" loading="lazy"><span class="quick-view">Xem sản phẩm <b>↗</b></span></a><div class="product-meta"><span><?= e($category['name']) ?></span><span>♡</span></div><h3><a href="<?= BASE_URL ?>/product.php?id=<?= (int) $product['id'] ?>"><?= e($product['name']) ?></a></h3><p class="product-price"><?= money($product['price']) ?></p><p class="product-stock">Số lượng: <?= (int) $product['stock'] ?></p></article>
<?php endforeach; ?>
<?php if (!$products): ?><div class="empty-state"><h3>Danh mục đang được cập nhật</h3><a class="button button-dark" href="<?= BASE_URL ?>/index.php">Quay lại cửa hàng</a></div><?php endif; ?>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
