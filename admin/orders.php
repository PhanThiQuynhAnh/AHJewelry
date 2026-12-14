<?php
require_once __DIR__ . '/../includes/config.php';
require_admin();
$statuses = ['pending' => 'Chờ xác nhận', 'confirmed' => 'Đã xác nhận', 'shipping' => 'Đang giao', 'completed' => 'Hoàn thành', 'cancelled' => 'Đã hủy'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);
    $status = (string) ($_POST['status'] ?? '');
    if ($id && isset($statuses[$status])) {
        $update = $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $update->execute([$status, $id]);
        flash('success', 'Đã cập nhật trạng thái đơn hàng.');
    } else flash('error', 'Thông tin cập nhật đơn hàng không hợp lệ.');
    redirect('admin/orders.php');
}
$filter = (string) ($_GET['status'] ?? '');
if ($filter && isset($statuses[$filter])) {
    $statement = $pdo->prepare('SELECT * FROM orders WHERE status = ? ORDER BY created_at DESC');
    $statement->execute([$filter]);
} else {
    $statement = $pdo->query('SELECT * FROM orders ORDER BY created_at DESC');
}
$orders = $statement->fetchAll();
$itemQuery = $pdo->prepare('SELECT product_name, quantity FROM order_items WHERE order_id = ?');
$pageTitle = 'Quản lý đơn hàng';
require __DIR__ . '/../includes/header.php';
?>
<section class="wrap section admin-page"><div class="admin-heading"><div><p class="eyebrow">AH JEWELRY · QUẢN TRỊ</p><h1>Đơn hàng</h1></div><form><select name="status" onchange="this.form.submit()"><option value="">Tất cả trạng thái</option><?php foreach ($statuses as $key => $label): ?><option value="<?= e($key) ?>" <?= $filter === $key ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select></form></div><?php require __DIR__ . '/nav.php'; ?><div class="table-wrap"><table class="orders-table"><thead><tr><th>Đơn hàng</th><th>Khách hàng</th><th>Sản phẩm</th><th>Tổng tiền</th><th>Ngày đặt</th><th>Trạng thái</th></tr></thead><tbody><?php foreach ($orders as $order): $itemQuery->execute([(int) $order['id']]); $orderItems = $itemQuery->fetchAll(); ?><tr><td><strong>#<?= (int) $order['id'] ?></strong><small class="table-sub"><?= e($order['phone']) ?><br><?= e($order['address']) ?></small></td><td><?= e($order['customer_name']) ?><small class="table-sub"><?= e($order['note']) ?></small></td><td><?php foreach ($orderItems as $orderItem): ?><span class="order-product"><?= e($orderItem['product_name']) ?> × <?= (int) $orderItem['quantity'] ?></span><?php endforeach; ?></td><td><strong><?= money($order['total']) ?></strong></td><td><?= e(date('d/m/Y H:i', strtotime($order['created_at']))) ?></td><td><form method="post" class="status-form"><?= csrf_field() ?><input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>"><select name="status"><?php foreach ($statuses as $key => $label): ?><option value="<?= e($key) ?>" <?= $order['status'] === $key ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select><button class="small-button" type="submit">Lưu</button></form></td></tr><?php endforeach; ?><?php if (!$orders): ?><tr><td colspan="6">Chưa có đơn hàng.</td></tr><?php endif; ?></tbody></table></div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
