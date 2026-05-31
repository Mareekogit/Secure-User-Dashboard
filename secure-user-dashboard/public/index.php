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
$username = '';
$password = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();

    $username = '';
    $password = '';

    if (isset($_POST['username'])) {
        $username = trim($_POST['username']);
    } else {
        $username = '';
    }

    if (isset($_POST['password'])) {
        $password = $_POST['password'];
    } else {
        $password = '';
    }
}
    $stmt = $pdo->prepare(
      'SELECT id, alias, email, password_hash, role, status
      FROM users
      WHERE email = ? OR alias = ?
      LIMIT 1'
);
$stmt->execute([$username, $username]);
$user = $stmt->fetch();

if ($user) {
    if ($user['status'] !== 'active') {
        $error = 'This account is disabled.';
    } else if (password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);

        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['username'] = $user['alias'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header('Location: dashboard.php');
            exit;
        } else {
            header('Location: user_dashboard.php');
            exit;
        }
    } else {
        $error = 'Invalid login.';
    }
} else {
    $error = 'Invalid login.';
}

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="assets/styles.css">
  <title>Login</title>
</head>
<body class="center">
  <main class="card">
    <h1>Login</h1>

  <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && $error !== ''): ?>
    <div class="alert"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

    <form method="post" autocomplete="off">
      <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
      <label>Username
        <input name="username" required>
      </label>
      <label>Password
        <input name="password" type="password" required>
      </label>
      <button class="btn" type="submit">Log in</button>
    </form>
    <p class="muted">
  No account yet?
  <a href="register.php">Create one</a>
</p>

<p class="muted">
  Forgot your password?
  <a href="forgot_password.php">Reset password</a>
</p>
  </main>
</body>
</html>
