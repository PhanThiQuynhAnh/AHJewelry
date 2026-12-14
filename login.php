<?php
require_once __DIR__ . '/includes/config.php';
if (current_user()) redirect('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '' || strlen($password) > 72) {
        $error = 'Email hoặc mật khẩu chưa chính xác.';
    } else {
        $statement = $pdo->prepare('SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1');
        $statement->execute([$email]);
        $user = $statement->fetch();
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            unset($user['password']);
            $_SESSION['user'] = $user;
            flash('success', 'Đăng nhập thành công. Xin chào ' . $user['name'] . '!');
            redirect(($user['role'] ?? '') === 'admin' ? 'admin/index.php' : 'index.php');
        }
        $error = 'Email hoặc mật khẩu chưa chính xác.';
    }
}
$pageTitle = 'Đăng nhập';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-section"><div class="auth-card"><p class="eyebrow">RẤT VUI ĐƯỢC GẶP LẠI</p><h1>Đăng nhập</h1><p>Đăng nhập để tiếp tục hành trình cùng AH.</p><?php if ($error): ?><div class="form-error"><?= e($error) ?></div><?php endif; ?><form method="post" class="form-card"><?= csrf_field() ?><label>Email<input name="email" type="email" required autocomplete="email" value="<?= e($_POST['email'] ?? '') ?>"></label><label>Mật khẩu<input name="password" type="password" required autocomplete="current-password"></label><button class="button button-gold button-block" type="submit">Đăng nhập</button></form><p class="auth-switch">Chưa có tài khoản? <a href="<?= BASE_URL ?>/register.php">Đăng ký ngay</a></p></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
