<?php
require 'db.php';

$error = '';
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Invalid security token.';
    } else {
        $name = trim((string)($_POST['name'] ?? ''));
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $password = (string)($_POST['password'] ?? '');
        $confirm = (string)($_POST['confirm'] ?? '');

        $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please fill in all fields';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters';
        } elseif ($password !== $confirm) {
            $error = 'Passwords do not match';
        } elseif ($check->fetch()) {
            $error = 'This email is already registered';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'reader')")
                ->execute([$name, $email, $hash]);
            set_flash('Registration successful. Please sign in.');
            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sign up</title>
</head>
<body>

<h1>Tech News</h1>
<h2>Create an account</h2>

<?php if ($error !== ''): ?>
    <p><b><?php echo e($error); ?></b></p>
<?php endif; ?>

<form method="post">
    <?php echo csrf_field(); ?>
    Full name:<br>
    <input type="text" name="name" value="<?php echo e($name); ?>" required><br><br>

    Email:<br>
    <input type="email" name="email" value="<?php echo e($email); ?>" required><br><br>

    Password (at least 6 characters):<br>
    <input type="password" name="password" required><br><br>

    Confirm password:<br>
    <input type="password" name="confirm" required><br><br>

    <button type="submit">Sign up</button>
</form>

<p>Already have an account? <a href="login.php">Sign in</a></p>

</body>
</html>
