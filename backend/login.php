<?php
session_start();
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.html");
    exit;
}

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$role = $_POST["role"] ?? "user";

$statement = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = ? AND status = 'active' LIMIT 1");
$statement->execute([$email, $role]);
$user = $statement->fetch(PDO::FETCH_ASSOC);

if ($user && ($password === $user["password"] || password_verify($password, $user["password"]))) {
    if ($password !== $user["password"]) {
        $updatePassword = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $updatePassword->execute([$password, $user["id"]]);
    }

    $_SESSION["user_id"] = $user["id"];
    $_SESSION["role"] = $user["role"];
    $_SESSION["full_name"] = $user["full_name"];

    if ($user["role"] === "admin") {
        header("Location: ../dashboard.php");
    } else {
        header("Location: ../user-dashboard.php");
    }
    exit;
}

echo "Invalid login details. Please go back and try again.";
?>
