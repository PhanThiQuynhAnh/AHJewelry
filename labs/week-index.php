<?php
require_once __DIR__ . '/../includes/config.php';

$weekDir = realpath($weekDir);
$weekName = basename($weekDir);
$weekNumber = preg_replace('/[^0-9]/', '', $weekName);
$pageTitle = 'Tuần ' . $weekNumber;
$files = [];

if ($weekDir && is_dir($weekDir)) {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($weekDir, FilesystemIterator::SKIP_DOTS)
    );

    foreach ($iterator as $file) {
        if (!$file->isFile() || strtolower($file->getExtension()) !== 'php') {
            continue;
        }

        $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($weekDir) + 1));
        if ($relative === 'index.php') {
            continue;
        }

        $name = pathinfo($relative, PATHINFO_FILENAME);
        $title = trim(str_replace(['_', '-', '.'], ' ', $name));
        $title = preg_replace('/\s+/', ' ', $title);
        $title = mb_convert_case($title, MB_CASE_TITLE, 'UTF-8');
        $files[] = [
            'title' => $title,
            'relative' => $relative,
        ];
    }
}

usort($files, static function (array $a, array $b): int {
    return strnatcasecmp($a['relative'], $b['relative']);
});
require __DIR__ . '/../includes/header.php';
?>
<section class="page-banner">
    <p class="eyebrow">LAB PHP</p>
    <h1><?= e($pageTitle) ?></h1>
    <a class="text-link" href="<?= BASE_URL ?>/labs/index.php">← Quay lại danh sách Lab</a>
</section>
<section class="wrap section lab-grid">
    <?php if ($files): ?>
        <?php foreach ($files as $index => $exercise): ?>
            <article class="lab-card">
                <span class="lab-index"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                <p class="eyebrow"><?= e($pageTitle) ?></p>
                <h2><?= e($exercise['title']) ?></h2>
                <p><code><?= e($exercise['relative']) ?></code></p>
                <?php
                $exerciseUrl = implode('/', array_map(
                    static fn (string $segment): string => rawurlencode($segment),
                    explode('/', $exercise['relative'])
                ));
                ?>
                <a class="text-link" href="<?= BASE_URL ?>/labs/<?= e($weekName) ?>/<?= e($exerciseUrl) ?>">
                    Mở bài tập <span>↗</span>
                </a>
            </article>
        <?php endforeach; ?>
    <?php else: ?>
        <article class="lab-card lab-add">
            <span class="lab-index">+</span>
            <p class="eyebrow"><?= e($pageTitle) ?></p>
            <h2>Chưa có bài tập PHP</h2>
            <p>Thêm file PHP vào thư mục <code>labs/<?= e($weekName) ?>/</code>, trang này sẽ tự hiển thị liên kết.</p>
        </article>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
