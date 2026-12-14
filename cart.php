<?php
require_once __DIR__ . '/includes/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? '');
    $id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    if ($action === 'remove' && $id) {
        unset($_SESSION['cart'][$id]);
    } elseif ($action === 'update' && $id) {
        $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
        $check = $pdo->prepare('SELECT stock FROM products WHERE id = ? AND is_active = 1');
        $check->execute([$id]);
        $stock = $check->fetchColumn();
        if ($stock && $quantity && $quantity > 0) {
            $_SESSION['cart'][$id] = min(20, (int) $quantity, (int) $stock);
        } else {
            flash('error', 'Số lượng sản phẩm không hợp lệ.');
        }
    }
    redirect('cart.php');
}
$products = cart_products($pdo);
$total = 0;
foreach ($products as $item) {
    $total += (float) $item['price'] * (int) $item['quantity'];
}
$pageTitle = 'Giỏ hàng';
require __DIR__ . '/includes/header.php';
?>
<section class="wrap section cart-page"><p class="eyebrow">SẮP THÀNH MÓN QUÀ CỦA BẠN</p><h1>Giỏ hàng</h1>
<?php if (!$products): ?><div class="empty-state"><h3>Giỏ hàng đang trống</h3><p>Một món trang sức tinh tế đang chờ bạn khám phá.</p><a class="button button-dark" href="<?= BASE_URL ?>/index.php">Khám phá bộ sưu tập</a></div>
<?php else: ?>
<div class="cart-layout"><div class="cart-items">
<?php foreach ($products as $item): ?><article class="cart-item"><a href="<?= BASE_URL ?>/product.php?id=<?= (int) $item['id'] ?>"><img src="<?= e($item['image']) ?>" alt="<?= e($item['name']) ?>"></a><div class="cart-item-info"><h3><a href="<?= BASE_URL ?>/product.php?id=<?= (int) $item['id'] ?>"><?= e($item['name']) ?></a></h3><p><?= money($item['price']) ?></p><form method="post" class="cart-quantity"><?= csrf_field() ?><input type="hidden" name="action" value="update"><input type="hidden" name="product_id" value="<?= (int) $item['id'] ?>"><label class="sr-only" for="qty-<?= (int) $item['id'] ?>">Số lượng</label><input id="qty-<?= (int) $item['id'] ?>" type="number" min="1" max="<?= min(20, (int) $item['stock']) ?>" name="quantity" value="<?= (int) $item['quantity'] ?>"><button type="submit">Cập nhật</button></form><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="product_id" value="<?= (int) $item['id'] ?>"><button class="remove-link" type="submit">Xóa</button></form></div><strong><?= money($item['price'] * $item['quantity']) ?></strong></article><?php endforeach; ?>
</div><aside class="cart-summary"><h2>Tóm tắt đơn hàng</h2><div><span>Tạm tính</span><strong><?= money($total) ?></strong></div><div><span>Phí vận chuyển</span><span>Tính khi thanh toán</span></div><div class="summary-total"><span>Tổng cộng</span><strong><?= money($total) ?></strong></div><a class="button button-gold button-block" href="<?= BASE_URL ?>/checkout.php">Tiến hành đặt hàng <span>↗</span></a><p class="secure-note">Thanh toán khi nhận hàng · Hỗ trợ tận tâm</p></aside></div>
<?php endif; ?></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
