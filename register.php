<?php
session_start();
require_once __DIR__ . "/backend/config.php";
require_once __DIR__ . "/backend/auth.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if ($fullName === "" || $email === "" || $password === "") {
        $error = "Please fill in all required fields.";
    } elseif ($password !== $confirmPassword) {
        $error = "Passwords do not match.";
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $check->execute([$email]);

        if ($check->fetch()) {
            $error = "An account with this email already exists.";
        } else {
            $statement = $pdo->prepare("INSERT INTO users (full_name, email, phone, password, role, status) VALUES (?, ?, ?, ?, 'user', 'active')");
            $statement->execute([$fullName, $email, $phone, $password]);

            $_SESSION["user_id"] = $pdo->lastInsertId();
            $_SESSION["role"] = "user";
            $_SESSION["full_name"] = $fullName;

            header("Location: user-dashboard.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register | EventPro</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-body">
  <main class="auth-shell">
    <section class="auth-info">
      <a class="brand" href="index.html">EventPro</a>
      <h1>Create Account</h1>
      <p>Register to request event services and track your bookings from your user dashboard.</p>
    </section>
    <section class="auth-card">
      <h2>User Registration</h2>
      <?php if ($error): ?><p class="alert-error"><?php echo e($error); ?></p><?php endif; ?>
      <form method="POST" class="form">
        <label>Full Name <input name="full_name" value="<?php echo e($_POST["full_name"] ?? ""); ?>" required></label>
        <label>Email Address <input type="email" name="email" value="<?php echo e($_POST["email"] ?? ""); ?>" required></label>
        <label>Phone <input name="phone" value="<?php echo e($_POST["phone"] ?? ""); ?>"></label>
        <label>Password
          <span class="password-field">
            <input type="password" name="password" required>
            <button class="password-toggle" type="button" aria-label="Show password" onclick="event.stopPropagation(); togglePassword(this)"></button>
          </span>
        </label>
        <label>Confirm Password
          <span class="password-field">
            <input type="password" name="confirm_password" required>
            <button class="password-toggle" type="button" aria-label="Show password" onclick="event.stopPropagation(); togglePassword(this)"></button>
          </span>
        </label>
        <button class="btn btn-primary full-width" type="submit">Create Account</button>
      </form>
      <p class="form-note">Already registered? <a class="text-link" href="login.html">Login here</a>.</p>
    </section>
  </main>
  <script src="assets/js/app.js?v=3"></script>
</body>
</html>
