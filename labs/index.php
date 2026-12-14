<?php
require_once __DIR__ . '/../includes/config.php';
$labs = [
    ['title' => 'Bài 01 · Làm quen với PHP', 'description' => 'Biến, biểu thức, vòng lặp và hiển thị dữ liệu.', 'path' => 'bai-01-php-co-ban/index.php'],
];
$labs = array_merge($labs, [
    ['title' => 'Tuần 1', 'description' => 'Các ví dụ và bài tập PHP tuần 1.', 'path' => 'tuan1/index.php'],
    ['title' => 'Tuần 2', 'description' => 'Các bài thực hành PHP tuần 2.', 'path' => 'tuan2/index.php'],
    ['title' => 'Tuần 3', 'description' => 'Các bài thực hành PHP tuần 3.', 'path' => 'tuan3/index.php'],
    ['title' => 'Tuần 4', 'description' => 'Các bài thực hành PHP tuần 4.', 'path' => 'tuan4/index.php'],
    ['title' => 'Tuần 5', 'description' => 'Các bài thực hành PHP tuần 5.', 'path' => 'tuan5/index.php'],
    ['title' => 'Tuần 6', 'description' => 'Các bài thực hành PHP tuần 6.', 'path' => 'tuan6/index.php'],
    ['title' => 'Tuần 7', 'description' => 'Các bài thực hành PHP tuần 7.', 'path' => 'tuan7/index.php'],
    ['title' => 'Tuần 8', 'description' => 'Các bài thực hành PHP tuần 8.', 'path' => 'tuan8/index.php'],
    ['title' => 'Tuần 9', 'description' => 'Các bài thực hành PHP tuần 9.', 'path' => 'tuan9/index.php'],
    ['title' => 'Tuần 10', 'description' => 'Các bài thực hành PHP tuần 10.', 'path' => 'tuan10/index.php'],
]);
$pageTitle = 'Lab thực hành';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-banner"><p class="eyebrow">HỌC HỎI · THỰC HÀNH · SÁNG TẠO</p><h1>Lab thực hành</h1><p>Khu vực tập hợp các bài Lab, có thể chạy trực tiếp ngay trên website.</p></section>
<section class="wrap section lab-grid"><?php foreach ($labs as $index => $lab): ?><article class="lab-card"><span class="lab-index">0<?= $index + 1 ?></span><p class="eyebrow">PHP CƠ BẢN</p><h2><?= e($lab['title']) ?></h2><p><?= e($lab['description']) ?></p><a class="text-link" href="<?= BASE_URL ?>/labs/<?= e($lab['path']) ?>">Mở bài thực hành <span>↗</span></a></article><?php endforeach; ?><article class="lab-card lab-add"><span class="lab-index">+</span><p class="eyebrow">DÀNH CHO BẠN</p><h2>Thêm bài Lab mới</h2><p>Tạo thư mục riêng trong <code>labs/</code> và thêm liên kết vào danh sách.</p></article></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
