<?php
require 'db.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$catStmt = $pdo->prepare('SELECT * FROM categories WHERE slug = ?');
$catStmt->execute([$slug]);
$category = $catStmt->fetch();

if (!$category) {
    http_response_code(404);
    $pageTitle = 'Not Found';
    require 'header.php';
    echo '<p>Category not found.</p><p><a href="index.php">Back to news</a></p>';
    require 'footer.php';
    exit;
}

$stmt = $pdo->prepare(
    "SELECT * FROM articles WHERE category_id = ? AND status = 'published' ORDER BY published_at DESC"
);
$stmt->execute([$category['id']]);
$articles = $stmt->fetchAll();

$pageTitle = $category['name'];
require 'header.php';
?>
<h2>Category: <?php echo e($category['name']); ?></h2>

<?php if (empty($articles)): ?>
    <p>No articles in this category yet.</p>
<?php else: ?>
    <?php foreach ($articles as $a): ?>
        <?php if (!empty($a['image'])): ?>
            <img src="uploads/<?php echo e($a['image']); ?>" width="250" alt=""><br>
        <?php endif; ?>
        <h3><?php echo e($a['title']); ?></h3>
        <p><?php echo e($a['summary']); ?></p>
        <p><a href="article.php?slug=<?php echo urlencode($a['slug']); ?>">Read more</a></p>
        <hr>
    <?php endforeach; ?>
<?php endif; ?>

<p><a href="index.php">Back to news</a></p>
<?php require 'footer.php'; ?>
