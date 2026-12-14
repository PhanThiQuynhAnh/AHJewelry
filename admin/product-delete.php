<?php
require_once __DIR__ . '/../includes/config.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Phương thức không được hỗ trợ.');
}
verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $delete = $pdo->prepare('DELETE FROM products WHERE id = ?');
    $delete->execute([$id]);
    flash('success', $delete->rowCount() ? 'Đã xóa sản phẩm.' : 'Không tìm thấy sản phẩm.');
} else {
    flash('error', 'Mã sản phẩm không hợp lệ.');
}
redirect('admin/products.php');
