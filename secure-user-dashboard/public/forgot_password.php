<?php
require __DIR__ . '/../inc/db.php';
require __DIR__ . '/../inc/auth.php';
require __DIR__ . '/../inc/csrf.php';

$error = '';
$success = '';
$resetLink = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();

    $email = isset($_POST['email']) ? trim($_POST['email']) : '';

    if ($email === '') {
        $error = 'Please enter your email.';
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND status = 'active'");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', time() + 3600);

            $stmt = $pdo->prepare(
                "UPDATE users
                 SET reset_token = ?, reset_token_expires = ?
                 WHERE id = ?"
            );
            $stmt->execute([$token, $expires, $user['id']]);

            $resetLink = 'http://localhost/secure-user-dashboard/public/reset_password.php?token=' . $token;
            $success = 'Password reset link created. For local testing, use the link below.';
        } else {
            $success = 'If the email exists, a password reset link has been created.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Forgot Password</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body class="center">
  <main class="card">
    <h1>Forgot Password</h1>

    <?php if ($error !== ''): ?>
      <div class="alert"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
      <div class="alert"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <?php if ($resetLink !== ''): ?>
      <p class="muted">Reset link:</p>
      <p><a href="<?php echo htmlspecialchars($resetLink); ?>"><?php echo htmlspecialchars($resetLink); ?></a></p>
    <?php endif; ?>

    <form method="post">
      <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">

      <label>Email
        <input name="email" type="email" required>
      </label>

      <button class="btn" type="submit">Create reset link</button>
    </form>

    <p class="muted">
      Remember your password?
      <a href="index.php">Log in</a>
    </p>
  </main>
</body>
</html>