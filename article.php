<?php
require 'db.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$stmt = $pdo->prepare(
    "SELECT a.*, c.name AS category_name, u.name AS author_name
     FROM articles a
     JOIN categories c ON c.id = a.category_id
     LEFT JOIN users u ON u.id = a.author_id
     WHERE a.slug = ?"
);
$stmt->execute([$slug]);
$article = $stmt->fetch();

if (!$article || ($article['status'] !== 'published' && !is_admin())) {
    http_response_code(404);
    $pageTitle = 'Article';
    require 'header.php';
    echo '<p>News article not found.</p><p><a href="index.php">Back to news</a></p>';
    require 'footer.php';
    exit;
}

$commentError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_comment'])) {
    $body = trim((string)($_POST['body'] ?? ''));
    if (!verify_csrf()) {
        $commentError = 'Invalid security token.';
    } elseif (empty($_SESSION['user_id'])) {
        set_flash('Please sign in to post a comment.');
        header('Location: login.php');
        exit;
    } elseif ($body === '') {
        $commentError = 'Comment cannot be empty.';
    } else {
        $pdo->prepare('INSERT INTO comments (article_id, user_id, author_name, body) VALUES (?, ?, ?, ?)')
            ->execute([$article['id'], $_SESSION['user_id'], $_SESSION['user_name'], $body]);
        set_flash('Comment added.');
        header('Location: article.php?slug=' . urlencode($article['slug']) . '#comments');
        exit;
    }
}

$cStmt = $pdo->prepare('SELECT * FROM comments WHERE article_id = ? ORDER BY created_at DESC');
$cStmt->execute([$article['id']]);
$comments = $cStmt->fetchAll();

$pageTitle = $article['title'];
require 'header.php';
?>
<p><i><?php echo e($article['category_name']); ?></i></p>
<h2><?php echo e($article['title']); ?></h2>
<p>Published: <?php echo e($article['published_at'] ?? 'Draft'); ?></p>

<?php if (!empty($article['image'])): ?>
    <img src="uploads/<?php echo e($article['image']); ?>" width="400" alt=""><br><br>
<?php endif; ?>

<p><b><?php echo e($article['summary']); ?></b></p>
<p><?php echo nl2br(e($article['body'])); ?></p>
<p><a href="index.php">Back to news</a></p>

<hr>
<h3 id="comments">Comments (<?php echo count($comments); ?>)</h3>
<?php if ($commentError !== ''): ?>
    <p><b><?php echo e($commentError); ?></b></p>
<?php endif; ?>

<?php if (!empty($_SESSION['user_id'])): ?>
    <form method="post">
        <?php echo csrf_field(); ?>
        Add a comment as <?php echo e($_SESSION['user_name']); ?>:<br>
        <textarea name="body" rows="3" cols="50" required></textarea><br><br>
        <button type="submit" name="add_comment">Post comment</button>
    </form>
<?php else: ?>
    <p><a href="login.php">Sign in</a> to post a comment.</p>
<?php endif; ?>

<?php foreach ($comments as $c): ?>
    <p>
        <b><?php echo e($c['author_name']); ?></b> (<?php echo e($c['created_at']); ?>):<br>
        <?php echo nl2br(e($c['body'])); ?>
    </p>
<?php endforeach; ?>

<hr>
<?php require 'footer.php'; ?>
