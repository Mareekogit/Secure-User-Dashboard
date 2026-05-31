<?php
require __DIR__ . '/../inc/db.php';
require __DIR__ . '/../inc/auth.php';
require __DIR__ . '/../inc/csrf.php';

if (is_logged_in()) {
    if ($_SESSION['role'] === 'admin') {
        header('Location: dashboard.php');
        exit;
    } else {
        header('Location: user_dashboard.php');
        exit;
    }
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();

    $alias = isset($_POST['alias']) ? trim($_POST['alias']) : '';
    $first = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
    $last = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($alias === '' || $first === '' || $last === '' || $email === '' || $password === '') {
        $error = 'Please fill in all required fields.';
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email.';
    } else if (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare(
                "INSERT INTO users
                (alias, first_name, last_name, email, password_hash, role, status)
                VALUES (?, ?, ?, ?, ?, 'user', 'active')"
            );
            $stmt->execute([$alias, $first, $last, $email, $hash]);

            $success = 'Account created. You can now log in.';
        } catch (Exception $e) {
            $error = 'Registration failed. Alias or email may already exist.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Register</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body class="center">
  <main class="card">
    <h1>Create account</h1>

    <?php if ($error !== ''): ?>
      <div class="alert"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
      <div class="alert"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <form method="post">
      <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">

      <label>Alias
        <input name="alias" required>
      </label>

      <label>First name
        <input name="first_name" required>
      </label>

      <label>Last name
        <input name="last_name" required>
      </label>

      <label>Email
        <input name="email" type="email" required>
      </label>

      <label>Password
        <input name="password" type="password" minlength="8" required>
      </label>

      <button class="btn" type="submit">Register</button>
    </form>

    <p class="muted">
      Already have an account?
      <a href="index.php">Log in</a>
    </p>
  </main>
</body>
</html>