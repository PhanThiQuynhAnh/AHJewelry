<?php
require_once __DIR__ . '/includes/config.php';

$query = trim((string) ($_GET['q'] ?? ''));
$categoryId = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT);
$sql = 'SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE p.is_active = 1';
$params = [];
if ($query !== '') {
    $sql .= ' AND (p.name LIKE ? OR p.description LIKE ? OR c.name LIKE ?)';
    $like = '%' . $query . '%';
    array_push($params, $like, $like, $like);
}
if ($categoryId) {
    $sql .= ' AND p.category_id = ?';
    $params[] = $categoryId;
}
$sql .= ' ORDER BY p.created_at DESC LIMIT 12';
$statement = $pdo->prepare($sql);
$statement->execute($params);
$products = $statement->fetchAll();
$categories = active_categories($pdo);
$categoryImages = [
    1 => BASE_URL . '/assets/images/products/nhan-anh-kim.jpg',
    2 => BASE_URL . '/assets/images/products/day-chuyen-nang-mai.jpg',
    3 => BASE_URL . '/assets/images/products/bong-tai-giot-suong.jpg',
    4 => BASE_URL . '/assets/images/products/vong-tay-dau-an.jpg',
];
$pageTitle = $query ? 'Tìm kiếm: ' . $query : 'Trang sức tinh tế dành cho bạn';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="hero-copy">
        <p class="eyebrow">BỘ SƯU TẬP 2026 · TINH HOA CHẾ TÁC</p>
        <h1>Vẻ đẹp của bạn,<br><em>theo cách riêng.</em></h1>
        <p class="hero-lead">Những thiết kế trang sức tinh tế lưu giữ khoảnh khắc, tôn vinh cá tính và đồng hành cùng bạn qua năm tháng.</p>
        <a class="button button-gold" href="#san-pham">Khám phá bộ sưu tập <span>↗</span></a>
        <div class="hero-note"><span class="gold-dot"></span> Chế tác thủ công · Bảo hành trọn đời</div>
    </div>
    <div class="hero-visual">
        <div class="hero-image"></div>
        <div class="hero-stamp"><span>AH</span><small>MADE TO<br>BE YOURS</small></div>
        <div class="hero-caption">THE GOLDEN HOUR <span>01 — 06</span></div>
    </div>
</section>
<section class="trust-row wrap">
    <div><span>✧</span><p><strong>Chất liệu tuyển chọn</strong><small>Chuẩn chất lượng, rõ nguồn gốc</small></p></div>
    <div><span>♢</span><p><strong>Chế tác tinh xảo</strong><small>Chăm chút trong từng chi tiết</small></p></div>
    <div><span>↗</span><p><strong>Giao hàng toàn quốc</strong><small>Đóng gói an toàn, chỉn chu</small></p></div>
    <div><span>♡</span><p><strong>Bảo hành tận tâm</strong><small>An tâm đồng hành dài lâu</small></p></div>
</section>
<section class="section wrap" id="san-pham">
    <div class="section-heading">
        <div><p class="eyebrow">TÌM THẤY ĐIỀU BẠN YÊU</p><h2><?= $query ? 'Kết quả tìm kiếm' : 'Dấu ấn tinh tế' ?></h2></div>
        <a class="text-link" href="#danh-muc">Khám phá danh mục <span>↗</span></a>
    </div>
    <?php if ($query): ?><p class="result-caption">Từ khóa: “<?= e($query) ?>” · <?= count($products) ?> sản phẩm</p><?php endif; ?>
    <div class="product-grid">
        <?php foreach ($products as $index => $product): ?>
            <article class="product-card">
                <a class="product-image" href="<?= BASE_URL ?>/product.php?id=<?= (int) $product['id'] ?>">
                    <img src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
                    <?php if ($index < 2): ?><span class="product-tag"><?= $index === 0 ? 'BÁN CHẠY' : 'MỚI' ?></span><?php endif; ?>
                    <span class="quick-view">Xem sản phẩm <b>↗</b></span>
                </a>
                <div class="product-meta"><span><?= e($product['category_name'] ?? 'AH Jewelry') ?></span><span>♡</span></div>
                <h3><a href="<?= BASE_URL ?>/product.php?id=<?= (int) $product['id'] ?>"><?= e($product['name']) ?></a></h3>
                <p class="product-price"><?= money($product['price']) ?></p>
                <p class="product-stock">Số lượng: <?= (int) $product['stock'] ?></p>
            </article>
        <?php endforeach; ?>
        <?php if (!$products): ?><div class="empty-state"><h3>Chưa tìm thấy sản phẩm phù hợp</h3><p>Hãy thử một từ khóa khác hoặc quay lại bộ sưu tập.</p><a class="button button-dark" href="<?= BASE_URL ?>/index.php">Xem tất cả sản phẩm</a></div><?php endif; ?>
    </div>
</section>
<section class="category-section" id="danh-muc">
    <div class="wrap">
        <div class="section-heading"><div><p class="eyebrow">CHỌN THEO PHONG CÁCH</p><h2>Danh mục nổi bật</h2></div></div>
        <div class="category-grid">
            <?php foreach ($categories as $index => $category): ?>
                <?php $categoryImage = $categoryImages[(int) $category['id']] ?? ''; ?>
                <a class="category-card category-card-<?= $index % 3 ?>" href="<?= BASE_URL ?>/category.php?id=<?= (int) $category['id'] ?>" style="--category-image: url('<?= e($categoryImage) ?>')">
                    <span class="category-number">0<?= $index + 1 ?></span><h3><?= e($category['name']) ?></h3><span class="category-arrow">↗</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="story-section wrap">
    <div class="story-image"></div><div class="story-copy"><p class="eyebrow">CHẾ TÁC CÓ CHỦ ĐÍCH</p><h2>Mỗi món trang sức<br>là một <em>câu chuyện.</em></h2><p>Tại AH, vẻ đẹp không nằm ở sự phô trương mà ở những chi tiết được chăm chút. Chúng tôi tạo nên những thiết kế để bạn tự tin là chính mình, mỗi ngày.</p><a class="text-link" href="#san-pham">Tìm món dành cho bạn <span>↗</span></a></div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
