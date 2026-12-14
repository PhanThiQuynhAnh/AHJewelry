<?php
$pageTitle = 'Bài 01 · Làm quen với PHP';
require_once __DIR__ . '/../../includes/config.php';
require __DIR__ . '/../../includes/header.php';
$topics = ['Biến và kiểu dữ liệu', 'Phép toán và biểu thức', 'Câu điều kiện', 'Vòng lặp'];
?>
<section class="wrap section lab-detail"><a class="text-link" href="<?= BASE_URL ?>/labs/index.php">← Tất cả bài Lab</a><p class="eyebrow">BÀI THỰC HÀNH 01</p><h1>Làm quen với PHP</h1><p class="lab-intro">PHP chạy phía máy chủ, xử lý dữ liệu và tạo nội dung HTML gửi đến trình duyệt.</p><div class="lab-demo"><h2>Xin chào từ PHP 👋</h2><p>Hôm nay là ngày <strong><?= e(date('d/m/Y')) ?></strong>.</p><h3>Các chủ đề trong bài</h3><ol><?php foreach ($topics as $topic): ?><li><?= e($topic) ?></li><?php endforeach; ?></ol><p>Tổng các số từ 1 đến 10 là <strong><?php $sum = 0; for ($i = 1; $i <= 10; $i++) $sum += $i; echo $sum; ?></strong>.</p></div><div class="lab-tip"><strong>Thử thách:</strong> Tạo một tệp PHP mới trong thư mục bài Lab này và hiển thị bảng cửu chương bạn yêu thích.</div></section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
