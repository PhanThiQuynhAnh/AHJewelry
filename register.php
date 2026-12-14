<?php
require_once __DIR__ . '/includes/config.php';
if (current_user()) redirect('index.php');
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    if (mb_strlen($name) < 2 || mb_strlen($name) > 100) $errors[] = 'Họ tên cần có từ 2 đến 100 ký tự.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) $errors[] = 'Email chưa hợp lệ.';
    if (strlen($password) < 8 || strlen($password) > 72) $errors[] = 'Mật khẩu cần có từ 8 đến 72 ký tự.';
    if (!$errors) {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            $errors[] = 'Email này đã được đăng ký.';
        } else {
            $insert = $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
            $insert->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), 'customer']);
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => (int) $pdo->lastInsertId(), 'name' => $name, 'email' => $email, 'role' => 'customer'];
            flash('success', 'Tạo tài khoản thành công. Chào mừng bạn đến với AH Jewelry!');
            redirect('index.php');
        }
    }
}
$pageTitle = 'Tạo tài khoản';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-section"><div class="auth-card"><p class="eyebrow">CHÀO MỪNG ĐẾN VỚI AH</p><h1>Tạo tài khoản</h1><p>Lưu lại những món trang sức bạn yêu thích.</p><?php foreach ($errors as $error): ?><div class="form-error"><?= e($error) ?></div><?php endforeach; ?><form method="post" class="form-card"><?= csrf_field() ?><label>Họ và tên<input name="name" required maxlength="100" autocomplete="name" value="<?= e($_POST['name'] ?? '') ?>"></label><label>Email<input name="email" type="email" required maxlength="190" autocomplete="email" value="<?= e($_POST['email'] ?? '') ?>"></label><label>Mật khẩu<input name="password" type="password" required minlength="8" maxlength="72" autocomplete="new-password"></label><button class="button button-gold button-block" type="submit">Tạo tài khoản</button></form><p class="auth-switch">Đã có tài khoản? <a href="<?= BASE_URL ?>/login.php">Đăng nhập</a></p></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
