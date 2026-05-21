<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/mailer.php";
require_admin();

$to = $_GET["to"] ?? ($_SESSION["email"] ?? "");

if ($to === "") {
    echo "Add an email address like this: test_mail.php?to=you@example.com";
    exit;
}

$sent = send_smtp_mail(
    $to,
    "EventPro email test",
    "This is a test email from your EventPro notification system."
);

echo $sent ? "Test email sent successfully." : "Test email could not be sent. Reason: " . e(smtp_last_error());
?>
