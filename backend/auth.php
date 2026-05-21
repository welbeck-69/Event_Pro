<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_admin()
{
    if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "admin") {
        header("Location: admin-login.html");
        exit;
    }
}

function require_user()
{
    if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "user") {
        header("Location: login.html");
        exit;
    }
}

function log_activity($pdo, $action, $description = "")
{
    $adminId = ($_SESSION["role"] ?? "") === "admin" ? ($_SESSION["user_id"] ?? null) : null;
    $statement = $pdo->prepare("INSERT INTO activity_logs (admin_id, action, description) VALUES (?, ?, ?)");
    $statement->execute([$adminId, $action, $description]);
}

function send_booking_approval_email($pdo, $bookingId)
{
    require_once __DIR__ . "/mailer.php";

    $statement = $pdo->prepare(
        "SELECT b.*, u.full_name, u.email, e.title AS event_title, s.name AS service_name
         FROM bookings b
         JOIN users u ON u.id = b.user_id
         LEFT JOIN events e ON e.id = b.event_id
         LEFT JOIN services s ON s.id = b.service_id
         WHERE b.id = ?
         LIMIT 1"
    );
    $statement->execute([$bookingId]);
    $booking = $statement->fetch(PDO::FETCH_ASSOC);

    if (!$booking || empty($booking["email"])) {
        return false;
    }

    $eventName = $booking["event_title"] ?: "your event";
    $serviceName = $booking["service_name"] ?: "No extra service selected";
    $subject = "Your EventPro booking has been approved";
    $message = "Hello " . $booking["full_name"] . ",\n\n";
    $message .= "Good news! Your booking for " . $eventName . " has been approved by the admin.\n\n";
    $message .= "Booking details:\n";
    $message .= "Event: " . $eventName . "\n";
    $message .= "Service: " . $serviceName . "\n";
    $message .= "Date: " . $booking["event_date"] . "\n";
    $message .= "Location: " . $booking["location"] . "\n";
    $message .= "Guests: " . $booking["guest_count"] . "\n";
    $message .= "Status: Approved\n\n";
    $message .= "Thank you for choosing EventPro.";

    return send_smtp_mail($booking["email"], $subject, $message);
}

function upload_image($fieldName, $currentImage = "")
{
    if (empty($_FILES[$fieldName]["name"]) || ($_FILES[$fieldName]["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return $currentImage;
    }

    if ($_FILES[$fieldName]["error"] !== UPLOAD_ERR_OK) {
        return $currentImage;
    }

    $allowedTypes = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/gif" => "gif",
        "image/webp" => "webp",
    ];

    $mimeType = mime_content_type($_FILES[$fieldName]["tmp_name"]);
    if (!isset($allowedTypes[$mimeType])) {
        return $currentImage;
    }

    $uploadDir = __DIR__ . "/../uploads";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileName = uniqid($fieldName . "_", true) . "." . $allowedTypes[$mimeType];
    $targetPath = $uploadDir . "/" . $fileName;

    if (move_uploaded_file($_FILES[$fieldName]["tmp_name"], $targetPath)) {
        return "uploads/" . $fileName;
    }

    return $currentImage;
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function money($value)
{
    return "₦" . number_format((float) $value, 2);
}

function badge_class($status)
{
    $status = strtolower((string) $status);
    if ($status === "pending" || $status === "inactive") {
        return "pending";
    }
    if ($status === "approved") {
        return "approved";
    }
    if ($status === "cancelled") {
        return "cancelled";
    }
    return "completed";
}
?>
