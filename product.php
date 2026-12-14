<?php
require_once __DIR__ . '/includes/config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$statement = $pdo->prepare('SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE p.id = ? AND p.is_active = 1');
$statement->execute([$id ?: 0]);
$product = $statement->fetch();
if (!$product) {
    http_response_code(404);
    $pageTitle = 'Không tìm thấy sản phẩm';
    require __DIR__ . '/includes/header.php';
    echo '<section class="empty-state"><h1>Sản phẩm không tồn tại</h1><a class="button button-dark" href="' . BASE_URL . '/index.php">Quay lại cửa hàng</a></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
    $quantity = $quantity && $quantity > 0 ? min($quantity, 20) : 1;
    if ((int) $product['stock'] < $quantity) {
        flash('error', 'Số lượng sản phẩm hiện không đủ trong kho.');
    } else {
        $_SESSION['cart'] = $_SESSION['cart'] ?? [];
        $_SESSION['cart'][$product['id']] = min(20, (int) ($_SESSION['cart'][$product['id']] ?? 0) + $quantity);
        flash('success', 'Đã thêm sản phẩm vào giỏ hàng.');
    }
    redirect('product.php?id=' . (int) $product['id']);
}
$pageTitle = $product['name'];
require __DIR__ . '/includes/header.php';
?>
<section class="wrap product-detail">
    <div class="detail-image"><img src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>"></div>
    <div class="detail-copy"><p class="eyebrow"><?= e($product['category_name'] ?? 'AH JEWELRY') ?></p><h1><?= e($product['name']) ?></h1><p class="detail-price"><?= money($product['price']) ?></p><div class="detail-rule"></div><p class="detail-description"><?= nl2br(e($product['description'])) ?></p><p class="stock-note"><?= (int) $product['stock'] > 0 ? '✓ Còn hàng · Số lượng: ' . (int) $product['stock'] . ' · Giao hàng toàn quốc' : 'Tạm hết hàng · Số lượng: 0' ?></p>
        <?php if ((int) $product['stock'] > 0): ?><form method="post" class="add-cart-form"><?= csrf_field() ?><label for="quantity">Số lượng</label><input id="quantity" name="quantity" type="number" min="1" max="<?= min(20, (int) $product['stock']) ?>" value="1"><button class="button button-gold" type="submit">Thêm vào giỏ hàng <span>↗</span></button></form><?php endif; ?>
        <div class="product-promises"><p>✧ Chất liệu được tuyển chọn kỹ lưỡng</p><p>✧ Đóng gói sang trọng, phù hợp làm quà tặng</p><p>✧ Hỗ trợ đổi sản phẩm trong 7 ngày</p></div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
