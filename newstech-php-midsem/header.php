<?php
$pageTitle = $pageTitle ?? 'Tech News';
$navCats = $pdo->query(
    "SELECT c.id, c.name, c.slug, COUNT(a.id) AS total
     FROM categories c
     LEFT JOIN articles a ON a.category_id = c.id AND a.status = 'published'
     GROUP BY c.id, c.name, c.slug
     ORDER BY c.name ASC"
)->fetchAll();
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo e($pageTitle); ?></title>
</head>
<body>

<h1>Tech News</h1>
<p>
    <a href="index.php">Home</a>
    <?php foreach ($navCats as $c): ?>
        | <a href="category.php?slug=<?php echo urlencode($c['slug']); ?>"><?php echo e($c['name']); ?> (<?php echo (int)$c['total']; ?>)</a>
    <?php endforeach; ?>
    |
    <?php if (is_admin()): ?>
        <a href="admin.php">Admin</a> |
    <?php endif; ?>
    <?php if (!empty($_SESSION['user_id'])): ?>
        Welcome, <?php echo e($_SESSION['user_name']); ?> | <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="login.php">Sign in</a> | <a href="register.php">Sign up</a>
    <?php endif; ?>
</p>
<hr>

<?php if ($flash !== ''): ?>
    <p><b><?php echo e($flash); ?></b></p>
<?php endif; ?>
