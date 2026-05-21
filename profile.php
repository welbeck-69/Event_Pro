<?php
require_once "user-layout.php";

$message = "";
$statement = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$statement->execute([$_SESSION["user_id"]]);
$user = $statement->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($fullName === "" || $email === "") {
        $message = "Full name and email are required.";
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id <> ? LIMIT 1");
        $check->execute([$email, $_SESSION["user_id"]]);

        if ($check->fetch()) {
            $message = "Another account already uses that email.";
        } else {
            if ($password !== "") {
                $statement = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, phone = ?, password = ? WHERE id = ?");
                $statement->execute([$fullName, $email, $phone, $password, $_SESSION["user_id"]]);
            } else {
                $statement = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, phone = ? WHERE id = ?");
                $statement->execute([$fullName, $email, $phone, $_SESSION["user_id"]]);
            }

            $_SESSION["full_name"] = $fullName;
            $message = "Profile updated successfully.";
            $user["full_name"] = $fullName;
            $user["email"] = $email;
            $user["phone"] = $phone;
        }
    }
}

user_header("Profile", "profile");
?>
<header class="dashboard-topbar">
  <div><p class="eyebrow">Account</p><h1>Update Profile Details</h1></div>
</header>

<section class="panel">
  <h2>Profile</h2>
  <?php if ($message): ?><p class="<?php echo $message === "Profile updated successfully." ? "alert-success" : "alert-error"; ?>"><?php echo e($message); ?></p><?php endif; ?>
  <form class="form crud-form" method="POST">
    <label>Full Name <input name="full_name" value="<?php echo e($user["full_name"] ?? ""); ?>" required></label>
    <label>Email Address <input type="email" name="email" value="<?php echo e($user["email"] ?? ""); ?>" required></label>
    <label>Phone <input name="phone" value="<?php echo e($user["phone"] ?? ""); ?>"></label>
    <label>New Password
      <span class="password-field">
        <input type="password" name="password" placeholder="Leave blank to keep current password">
        <button class="password-toggle" type="button" aria-label="Show password" onclick="event.stopPropagation(); togglePassword(this)"></button>
      </span>
    </label>
    <button class="btn btn-primary" type="submit">Update Profile</button>
  </form>
</section>
<?php user_footer(); ?>
