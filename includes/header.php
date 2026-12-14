<?php
$pageTitle = $pageTitle ?? 'Trang sức tinh tế dành cho bạn';
$headerCategories = active_categories($pdo);
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101010">
    <title><?= e($pageTitle) ?> | AH Jewelry</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="topbar">MIỄN PHÍ GIAO HÀNG CHO ĐƠN TỪ 1.500.000₫ <span>✦</span> CHẾ TÁC TỈ MỈ, TRAO GỬI YÊU THƯƠNG</div>
<header class="site-header">
    <div class="header-inner">
        <button class="menu-toggle" type="button" aria-label="Mở menu" aria-expanded="false">☰</button>
        <a class="brand" href="<?= BASE_URL ?>/index.php">AH<span>JEWELRY</span></a>
        <nav class="main-nav" aria-label="Điều hướng chính">
            <a href="<?= BASE_URL ?>/index.php">Trang chủ</a>
            <div class="nav-dropdown">
                <a href="<?= BASE_URL ?>/index.php#san-pham">Bộ sưu tập</a>
                <div class="dropdown-menu">
                    <?php foreach ($headerCategories as $navCategory): ?>
                        <a href="<?= BASE_URL ?>/category.php?id=<?= (int) $navCategory['id'] ?>"><?= e($navCategory['name']) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <a href="<?= BASE_URL ?>/labs/index.php">Lab thực hành</a>
        </nav>
        <div class="header-actions">
            <form class="search-form" action="<?= BASE_URL ?>/index.php" method="get">
                <input type="search" name="q" placeholder="Tìm trang sức..." value="<?= e($_GET['q'] ?? '') ?>" aria-label="Tìm sản phẩm">
                <button aria-label="Tìm kiếm" type="submit">⌕</button>
            </form>
            <?php if (current_user()): ?>
                <a class="account-link" href="<?= (current_user()['role'] ?? '') === 'admin' ? BASE_URL . '/admin/index.php' : BASE_URL . '/index.php' ?>" aria-label="Tài khoản">♙</a>
                <a class="account-link signout-link" href="<?= BASE_URL ?>/logout.php">Thoát</a>
            <?php else: ?>
                <a class="account-link" href="<?= BASE_URL ?>/login.php" aria-label="Đăng nhập">♙</a>
            <?php endif; ?>
            <a class="cart-link" href="<?= BASE_URL ?>/cart.php" aria-label="Giỏ hàng">♧ <span><?= cart_count() ?></span></a>
        </div>
    </div>
</header>
<main>
<?php if ($notice = flash('success')): ?><div class="flash flash-success"><?= e($notice) ?></div><?php endif; ?>
<?php if ($notice = flash('error')): ?><div class="flash flash-error"><?= e($notice) ?></div><?php endif; ?>
