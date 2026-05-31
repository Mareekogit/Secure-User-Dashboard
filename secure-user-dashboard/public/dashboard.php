<?php
require __DIR__ . '/../inc/auth.php';
require __DIR__ . '/../inc/csrf.php';
require_admin();

$username = 'admin';
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
} else {
    $username = 'admin';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="assets/styles.css">
  <title>User Management Dashboard</title>
</head>
<body>
  <header class="topbar">
    <div class="brand">Admin Dashboard</div>
    <div class="topbar-right">
      <span class="chip">Logged in: <?php echo htmlspecialchars($username); ?></span>
      <a class="btn ghost" href="logout.php">Logout</a>
    </div>
  </header>

  <main class="container">
    <section class="panel">
      <div class="panel-head">
        <h1>Users</h1>
        <div class="actions">
          <input id="search" placeholder="Search by alias/name/email…">
          <button id="btnAdd" class="btn">+ Add user</button>
        </div>
      </div>

      <div class="table-wrap">
        <table id="usersTable">
          <thead>
            <tr>
              <th>Alias</th>
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Status</th>
              <th style="width: 170px;">Actions</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
    </section>

    <section class="panel">
      <h2>Change admin password</h2>
      <form id="pwdForm">
        <input type="hidden" id="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
        <label>Current password <input type="password" name="current_password" required></label>
        <label>New password <input type="password" name="new_password" minlength="8" required></label>
        <button class="btn" type="submit">Change password</button>
        <div id="pwdMsg" class="muted"></div>
      </form>
    </section>
  </main>

  <dialog id="userModal" class="modal">
    <form method="dialog" id="userForm">
      <h2 id="modalTitle">Add user</h2>

      <input type="hidden" id="userId">

      <div class="grid">
        <label>Alias <input id="alias" required></label>
        <label>Status
          <select id="status">
            <option value="active">active</option>
            <option value="disabled">disabled</option>
          </select>
        </label>

        <label>First name <input id="first_name" required></label>
        <label>Last name <input id="last_name" required></label>

        <label>Email <input id="email" type="email" required></label>
        <label>Password <input id="password" type="password"></label>

        <label>Role
          <select id="role">
            <option value="user">user</option>
            <option value="admin">admin</option>
          </select>
        </label>

        <label>Phone <input id="phone"></label>

        <label>Address line 1 <input id="address_line1"></label>
        <label>Address line 2 <input id="address_line2"></label>

        <label>City <input id="city"></label>
        <label>Postal code <input id="postal_code"></label>

        <label>Country <input id="country"></label>
        <label>Notes <input id="notes"></label>
      </div>

      <menu class="modal-actions">
        <button class="btn ghost" value="cancel">Cancel</button>
        <button class="btn" id="saveBtn" value="default">Save</button>
      </menu>

      <div id="formMsg" class="muted"></div>
    </form>
  </dialog>

  <script>
  var BASE_URL = "<?php
    $config = require __DIR__ . '/../inc/config.php';
    echo $config['base_url'];
  ?>";
  var API_URL = BASE_URL.replace("/public", "") + "/api";
</script>

  <script src="assets/app.js"></script>
</body>
</html>
