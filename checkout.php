<?php
require_once __DIR__ . '/includes/config.php';
require_login();
$products = cart_products($pdo);
if (!$products) {
    flash('error', 'Giỏ hàng của bạn đang trống.');
    redirect('cart.php');
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string) ($_POST['customer_name'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $address = trim((string) ($_POST['address'] ?? ''));
    $note = trim((string) ($_POST['note'] ?? ''));
    if (mb_strlen($name) < 2 || mb_strlen($name) > 120) $errors[] = 'Họ tên cần có từ 2 đến 120 ký tự.';
    if (!preg_match('/^[0-9+\s().-]{9,20}$/', $phone)) $errors[] = 'Số điện thoại chưa hợp lệ.';
    if (mb_strlen($address) < 8 || mb_strlen($address) > 500) $errors[] = 'Vui lòng nhập địa chỉ giao hàng đầy đủ.';
    if (mb_strlen($note) > 500) $errors[] = 'Ghi chú không được vượt quá 500 ký tự.';
    if (!$errors) {
        try {
            $pdo->beginTransaction();
            $total = 0;
            $lockedItems = [];
            $lock = $pdo->prepare('SELECT id, name, price, stock FROM products WHERE id = ? AND is_active = 1 FOR UPDATE');
            foreach ($products as $item) {
                $lock->execute([(int) $item['id']]);
                $fresh = $lock->fetch();
                if (!$fresh || (int) $fresh['stock'] < (int) $item['quantity']) {
                    throw new RuntimeException('Một sản phẩm vừa hết hàng hoặc không đủ số lượng. Vui lòng kiểm tra lại giỏ hàng.');
                }
                $fresh['quantity'] = (int) $item['quantity'];
                $total += (float) $fresh['price'] * $fresh['quantity'];
                $lockedItems[] = $fresh;
            }
            $order = $pdo->prepare('INSERT INTO orders (user_id, customer_name, phone, address, note, total, status) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $order->execute([(int) current_user()['id'], $name, $phone, $address, $note, $total, 'pending']);
            $orderId = (int) $pdo->lastInsertId();
            $line = $pdo->prepare('INSERT INTO order_items (order_id, product_id, product_name, price, quantity) VALUES (?, ?, ?, ?, ?)');
            $stockUpdate = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');
            foreach ($lockedItems as $item) {
                $line->execute([$orderId, $item['id'], $item['name'], $item['price'], $item['quantity']]);
                $stockUpdate->execute([$item['quantity'], $item['id']]);
            }
            $pdo->commit();
            $_SESSION['cart'] = [];
            flash('success', 'Đặt hàng thành công! Mã đơn hàng của bạn là #' . $orderId . '.');
            redirect('index.php');
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $errors[] = $exception instanceof RuntimeException ? $exception->getMessage() : 'Đặt hàng chưa thành công. Vui lòng thử lại sau.';
        }
    }
}
$pageTitle = 'Thanh toán';
require __DIR__ . '/includes/header.php';
?>
<section class="wrap section checkout-page"><p class="eyebrow">HOÀN TẤT ĐƠN HÀNG</p><h1>Thông tin giao hàng</h1>
<?php foreach ($errors as $error): ?><div class="form-error"><?= e($error) ?></div><?php endforeach; ?>
<div class="checkout-layout"><form class="form-card" method="post"><?= csrf_field() ?><label>Họ và tên<input name="customer_name" required maxlength="120" value="<?= e($_POST['customer_name'] ?? current_user()['name']) ?>"></label><label>Số điện thoại<input name="phone" type="tel" required maxlength="20" value="<?= e($_POST['phone'] ?? '') ?>"></label><label>Địa chỉ nhận hàng<textarea name="address" required maxlength="500" rows="3"><?= e($_POST['address'] ?? '') ?></textarea></label><label>Ghi chú đơn hàng <span class="muted">(không bắt buộc)</span><textarea name="note" maxlength="500" rows="2"><?= e($_POST['note'] ?? '') ?></textarea></label><button class="button button-gold" type="submit">Xác nhận đặt hàng <span>↗</span></button></form>
<aside class="cart-summary"><h2>Đơn hàng của bạn</h2><?php $total = 0; foreach ($products as $item): $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; ?><div><span><?= e($item['name']) ?> × <?= (int) $item['quantity'] ?></span><strong><?= money($subtotal) ?></strong></div><?php endforeach; ?><div class="summary-total"><span>Tổng cộng</span><strong><?= money($total) ?></strong></div><p class="secure-note">Phương thức thanh toán: tiền mặt khi nhận hàng.</p></aside></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
