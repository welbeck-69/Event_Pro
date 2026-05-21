<?php
require_once "admin-layout.php";

$edit = null;
if (isset($_GET["edit"])) {
    $statement = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $statement->execute([$_GET["edit"]]);
    $edit = $statement->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "save") {
        $fullName = trim($_POST["full_name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $role = $_POST["role"] ?? "user";
        $status = $_POST["status"] ?? "active";
        $password = $_POST["password"] ?? "";

        if (!empty($_POST["id"])) {
            if ($password !== "") {
                $statement = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, phone = ?, role = ?, status = ?, password = ? WHERE id = ?");
                $statement->execute([$fullName, $email, $phone, $role, $status, $password, $_POST["id"]]);
            } else {
                $statement = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, phone = ?, role = ?, status = ? WHERE id = ?");
                $statement->execute([$fullName, $email, $phone, $role, $status, $_POST["id"]]);
            }
            log_activity($pdo, "Updated user", "Updated user: " . $fullName);
        } else {
            $statement = $pdo->prepare("INSERT INTO users (full_name, email, phone, password, role, status) VALUES (?, ?, ?, ?, ?, ?)");
            $statement->execute([$fullName, $email, $phone, $password ?: "password123", $role, $status]);
            log_activity($pdo, "Created user", "Created user: " . $fullName);
        }
    }

    if ($action === "delete") {
        $statement = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $statement->execute([$_POST["id"]]);
        log_activity($pdo, "Deleted user", "Deleted user ID: " . ($_POST["id"] ?? ""));
    }

    header("Location: users.php");
    exit;
}

$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
admin_header("Manage Users", "users");
?>
<header class="dashboard-topbar">
  <div><p class="eyebrow">Management</p><h1>Users</h1></div>
</header>

<section class="panel">
  <h2><?php echo $edit ? "Edit User" : "Add User"; ?></h2>
  <form class="form crud-form" method="POST">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?php echo e($edit["id"] ?? ""); ?>">
    <label>Full Name <input name="full_name" value="<?php echo e($edit["full_name"] ?? ""); ?>" required></label>
    <label>Email <input name="email" type="email" value="<?php echo e($edit["email"] ?? ""); ?>" required></label>
    <label>Phone <input name="phone" value="<?php echo e($edit["phone"] ?? ""); ?>"></label>
    <label>Password
      <span class="password-field">
        <input name="password" type="password" placeholder="<?php echo $edit ? "Leave blank to keep current password" : "Default: password123"; ?>">
        <button class="password-toggle" type="button" aria-label="Show password" onclick="event.stopPropagation(); togglePassword(this)"></button>
      </span>
    </label>
    <label>Role
      <select name="role">
        <option value="user" <?php echo (($edit["role"] ?? "") === "user") ? "selected" : ""; ?>>User</option>
        <option value="admin" <?php echo (($edit["role"] ?? "") === "admin") ? "selected" : ""; ?>>Admin</option>
      </select>
    </label>
    <label>Status
      <select name="status">
        <option value="active" <?php echo (($edit["status"] ?? "") === "active") ? "selected" : ""; ?>>Active</option>
        <option value="inactive" <?php echo (($edit["status"] ?? "") === "inactive") ? "selected" : ""; ?>>Inactive</option>
      </select>
    </label>
    <button class="btn btn-primary" type="submit"><?php echo $edit ? "Update User" : "Save User"; ?></button>
    <?php if ($edit): ?><a class="btn btn-secondary" href="users.php">Cancel</a><?php endif; ?>
  </form>
</section>

<section class="panel">
  <div class="panel-header"><h2>Registered Users</h2><input class="search-input" type="search" placeholder="Search users"></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($users as $user): ?>
          <tr>
            <td><?php echo e($user["full_name"]); ?></td>
            <td><?php echo e($user["email"]); ?></td>
            <td><?php echo e($user["phone"]); ?></td>
            <td><?php echo e(ucfirst($user["role"])); ?></td>
            <td><span class="badge <?php echo badge_class($user["status"]); ?>"><?php echo e(ucfirst($user["status"])); ?></span></td>
            <td class="actions">
              <a class="table-action" href="users.php?edit=<?php echo e($user["id"]); ?>">Edit</a>
              <form method="POST" onsubmit="return confirm('Delete this user?');">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?php echo e($user["id"]); ?>">
                <button class="link-button danger" type="submit">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php admin_footer(); ?>
