<?php
require 'db.php';
require_admin();

function category_name_error(PDO $pdo, string $name, int $excludeId = 0): string {
    if (strlen($name) < 2 || strlen($name) > 100) {
        return 'Category name must be 2 to 100 characters.';
    }
    $stmt = $pdo->prepare('SELECT id FROM categories WHERE name = ? AND id <> ?');
    $stmt->execute([$name, $excludeId]);
    return $stmt->fetch() ? 'A category with that name already exists.' : '';
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Invalid security token.';
    } elseif (isset($_POST['add_cat'])) {
        $name = trim((string)($_POST['name'] ?? ''));
        $error = category_name_error($pdo, $name);
        if ($error === '') {
            $slug = unique_slug($pdo, 'categories', $name);
            $pdo->prepare('INSERT INTO categories (name, slug) VALUES (?, ?)')->execute([$name, $slug]);
            set_flash('Category added.');
            header('Location: admin_categories.php');
            exit;
        }
    } elseif (isset($_POST['edit_cat'])) {
        $cid = (int)$_POST['edit_cat'];
        $name = trim((string)($_POST['name'] ?? ''));
        $error = category_name_error($pdo, $name, $cid);
        if ($error === '') {
            $slug = unique_slug($pdo, 'categories', $name, $cid);
            $pdo->prepare('UPDATE categories SET name = ?, slug = ? WHERE id = ?')->execute([$name, $slug, $cid]);
            set_flash('Category updated.');
            header('Location: admin_categories.php');
            exit;
        }
    } elseif (isset($_POST['del_cat'])) {
        $cid = (int)$_POST['del_cat'];
        $cnt = $pdo->prepare('SELECT COUNT(*) FROM articles WHERE category_id = ?');
        $cnt->execute([$cid]);
        if ((int)$cnt->fetchColumn() > 0) {
            set_flash('Cannot delete category that has articles.');
        } else {
            $pdo->prepare('DELETE FROM categories WHERE id = ?')->execute([$cid]);
            set_flash('Category deleted.');
        }
        header('Location: admin_categories.php');
        exit;
    }
}

$cats = $pdo->query(
    'SELECT c.*, COUNT(a.id) AS total FROM categories c LEFT JOIN articles a ON a.category_id = c.id GROUP BY c.id ORDER BY c.name'
)->fetchAll();

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Categories</title>
</head>
<body>

<h1>Admin Dashboard</h1>
<p><a href="admin.php">Back to admin</a> | <a href="index.php">View site</a> | <a href="logout.php">Logout</a></p>
<hr>

<h2>Categories</h2>
<?php if ($flash !== ''): ?><p><b><?php echo e($flash); ?></b></p><?php endif; ?>
<?php if ($error !== ''): ?><p><b><?php echo e($error); ?></b></p><?php endif; ?>

<form method="post">
    <?php echo csrf_field(); ?>
    New category:<br>
    <input type="text" name="name" required>
    <button type="submit" name="add_cat">Add</button>
</form>
<br>

<table border="1" cellpadding="5">
    <tr><th>Name</th><th>Slug</th><th>Articles</th><th>Delete</th></tr>
    <?php foreach ($cats as $c): ?>
        <tr>
            <td>
                <form method="post">
                    <?php echo csrf_field(); ?>
                    <input type="text" name="name" value="<?php echo e($c['name']); ?>" required>
                    <button type="submit" name="edit_cat" value="<?php echo (int)$c['id']; ?>">Save</button>
                </form>
            </td>
            <td><?php echo e($c['slug']); ?></td>
            <td><?php echo (int)$c['total']; ?></td>
            <td>
                <form method="post">
                    <?php echo csrf_field(); ?>
                    <button type="submit" name="del_cat" value="<?php echo (int)$c['id']; ?>" <?php echo (int)$c['total'] > 0 ? 'disabled' : ''; ?>>Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
