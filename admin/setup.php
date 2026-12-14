<?php
require_once __DIR__ . '/../includes/config.php';
$adminCount = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
$errors = [];
if ($adminCount > 0) {
    http_response_code(403);
    exit('Tài khoản quản trị đầu tiên đã được tạo. Hãy đăng nhập bằng tài khoản đó.');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    if (mb_strlen($name) < 2 || mb_strlen($name) > 100) $errors[] = 'Họ tên không hợp lệ.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) $errors[] = 'Email không hợp lệ.';
    if (strlen($password) < 12 || strlen($password) > 72) $errors[] = 'Mật khẩu quản trị cần có từ 12 đến 72 ký tự.';
    if (!$errors) {
        $insert = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')");
        try {
            $insert->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            flash('success', 'Đã tạo tài khoản quản trị. Hãy đăng nhập để tiếp tục.');
            redirect('login.php');
        } catch (PDOException $exception) {
            $errors[] = 'Email này đã được sử dụng.';
        }
    }
}
$pageTitle = 'Thiết lập quản trị';
require __DIR__ . '/../includes/header.php';
?>
<section class="auth-section"><div class="auth-card"><p class="eyebrow">THIẾT LẬP LẦN ĐẦU</p><h1>Tạo quản trị viên</h1><p>Trang này tự khóa sau khi tài khoản quản trị đầu tiên được tạo.</p><?php foreach ($errors as $error): ?><div class="form-error"><?= e($error) ?></div><?php endforeach; ?><form method="post" class="form-card"><?= csrf_field() ?><label>Họ và tên<input name="name" required maxlength="100"></label><label>Email<input name="email" type="email" required maxlength="190"></label><label>Mật khẩu (tối thiểu 12 ký tự)<input name="password" type="password" required minlength="12" maxlength="72"></label><button class="button button-gold button-block" type="submit">Tạo quản trị viên</button></form></div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
