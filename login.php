<?php
require 'db.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: ' . (is_admin() ? 'admin.php' : 'index.php'));
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Invalid security token.';
    } else {
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $password = (string)($_POST['password'] ?? '');

        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            header('Location: ' . ($user['role'] === 'admin' ? 'admin.php' : 'index.php'));
            exit;
        }
        $error = 'Wrong email or password';
    }
}

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sign in</title>
</head>
<body>

<h1>Tech News</h1>
<h2>Sign in</h2>

<?php if ($flash !== ''): ?>
    <p><b><?php echo e($flash); ?></b></p>
<?php endif; ?>

<?php if ($error !== ''): ?>
    <p><b><?php echo e($error); ?></b></p>
<?php endif; ?>

<form method="post">
    <?php echo csrf_field(); ?>
    Email:<br>
    <input type="email" name="email" value="<?php echo e($email); ?>" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Sign in</button>
</form>

<p>New user? <a href="register.php">Sign up</a></p>
<p><a href="index.php">Back to news</a></p>

</body>
</html>
