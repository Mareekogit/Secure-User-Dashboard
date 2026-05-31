<?php
require __DIR__ . '/../inc/db.php';
require __DIR__ . '/../inc/auth.php';

require_login();

if (is_admin()) {
    header('Location: dashboard.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([current_user_id()]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: logout.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>User Dashboard</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
  <header class="topbar">
    <div class="brand">User Dashboard</div>
    <div class="topbar-right">
      <span class="chip">Logged in: <?php echo htmlspecialchars($user['alias']); ?></span>
      <a class="btn ghost" href="logout.php">Logout</a>
    </div>
  </header>

  <main class="container">
    <section class="panel">
      <h1>Welcome, <?php echo htmlspecialchars($user['first_name']); ?></h1>
      <p class="muted">This is your personal dashboard.</p>

      <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
      <p><strong>Status:</strong> <?php echo htmlspecialchars($user['status']); ?></p>
      <p><strong>Account created:</strong> <?php echo htmlspecialchars($user['created_at']); ?></p>

      <a class="btn" href="profile.php">Edit Profile</a>
    </section>
  </main>
</body>
</html>