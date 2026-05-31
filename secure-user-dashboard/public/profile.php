<?php
require __DIR__ . '/../inc/db.php';
require __DIR__ . '/../inc/auth.php';
require __DIR__ . '/../inc/csrf.php';

require_login();

if (is_admin()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$success = '';

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([current_user_id()]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: logout.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();

    $first = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
    $last = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';

    if ($first === '' || $last === '' || $email === '') {
        $error = 'Please fill in all required fields.';
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email.';
    } else {
        try {
            $stmt = $pdo->prepare(
                "UPDATE users
                 SET first_name = ?, last_name = ?, email = ?, phone = ?
                 WHERE id = ?"
            );
            $stmt->execute([$first, $last, $email, $phone, current_user_id()]);

            $success = 'Profile updated.';

            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([current_user_id()]);
            $user = $stmt->fetch();
        } catch (Exception $e) {
            $error = 'Update failed. Email may already be used.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit Profile</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
  <header class="topbar">
    <div class="brand">Edit Profile</div>
    <div class="topbar-right">
      <a class="btn ghost" href="user_dashboard.php">Dashboard</a>
      <a class="btn ghost" href="logout.php">Logout</a>
    </div>
  </header>

  <main class="container">
    <section class="panel">
      <h1>Your Profile</h1>

      <?php if ($error !== ''): ?>
        <div class="alert"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <?php if ($success !== ''): ?>
        <div class="alert"><?php echo htmlspecialchars($success); ?></div>
      <?php endif; ?>

      <form method="post">
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">

        <label>First name
          <input name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
        </label>

        <label>Last name
          <input name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
        </label>

        <label>Email
          <input name="email" type="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </label>

        <label>Phone
          <input name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
        </label>

        <button class="btn" type="submit">Save changes</button>
      </form>
    </section>
  </main>
</body>
</html>