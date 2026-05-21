<?php
require_once "admin-layout.php";

$edit = null;
if (isset($_GET["edit"])) {
    $statement = $pdo->prepare("SELECT * FROM bookings WHERE id = ?");
    $statement->execute([$_GET["edit"]]);
    $edit = $statement->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "save") {
        $previousStatus = "";
        if (!empty($_POST["id"])) {
            $statusCheck = $pdo->prepare("SELECT status FROM bookings WHERE id = ?");
            $statusCheck->execute([$_POST["id"]]);
            $previousStatus = (string) $statusCheck->fetchColumn();
        }

        $data = [
            $_POST["user_id"],
            $_POST["event_id"] ?: null,
            $_POST["service_id"] ?: null,
            $_POST["event_date"],
            trim($_POST["location"] ?? ""),
            (int) ($_POST["guest_count"] ?? 1),
            (float) ($_POST["total_amount"] ?? 0),
            $_POST["status"] ?? "pending",
            trim($_POST["notes"] ?? ""),
        ];

        if (!empty($_POST["id"])) {
            $data[] = $_POST["id"];
            $statement = $pdo->prepare(
                "UPDATE bookings SET user_id = ?, event_id = ?, service_id = ?, event_date = ?, location = ?, guest_count = ?, total_amount = ?, status = ?, notes = ? WHERE id = ?"
            );
            $statement->execute($data);
            log_activity($pdo, "Updated booking", "Updated booking ID: " . ($_POST["id"] ?? ""));
            if ($previousStatus !== "approved" && ($_POST["status"] ?? "") === "approved") {
                send_booking_approval_email($pdo, $_POST["id"]);
                log_activity($pdo, "Sent approval email", "Sent approval email for booking ID: " . ($_POST["id"] ?? ""));
            }
        } else {
            $statement = $pdo->prepare(
                "INSERT INTO bookings (user_id, event_id, service_id, event_date, location, guest_count, total_amount, status, notes)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $statement->execute($data);
            $newBookingId = $pdo->lastInsertId();
            log_activity($pdo, "Created booking", "Created booking for user ID: " . ($_POST["user_id"] ?? ""));
            if (($_POST["status"] ?? "") === "approved") {
                send_booking_approval_email($pdo, $newBookingId);
                log_activity($pdo, "Sent approval email", "Sent approval email for booking ID: " . $newBookingId);
            }
        }
    }

    if ($action === "delete") {
        $statement = $pdo->prepare("DELETE FROM bookings WHERE id = ?");
        $statement->execute([$_POST["id"]]);
        log_activity($pdo, "Deleted booking", "Deleted booking ID: " . ($_POST["id"] ?? ""));
    }

    if ($action === "status") {
        $status = $_POST["status"] ?? "pending";
        $statusCheck = $pdo->prepare("SELECT status FROM bookings WHERE id = ?");
        $statusCheck->execute([$_POST["id"]]);
        $previousStatus = (string) $statusCheck->fetchColumn();

        $statement = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $statement->execute([$status, $_POST["id"]]);
        log_activity($pdo, "Updated booking status", "Set booking ID " . ($_POST["id"] ?? "") . " to " . $status);
        if ($previousStatus !== "approved" && $status === "approved") {
            send_booking_approval_email($pdo, $_POST["id"]);
            log_activity($pdo, "Sent approval email", "Sent approval email for booking ID: " . ($_POST["id"] ?? ""));
        }
    }

    header("Location: bookings.php");
    exit;
}

$users = $pdo->query("SELECT id, full_name FROM users WHERE role = 'user' ORDER BY full_name")->fetchAll(PDO::FETCH_ASSOC);
$events = $pdo->query("SELECT id, title FROM events ORDER BY title")->fetchAll(PDO::FETCH_ASSOC);
$services = $pdo->query("SELECT id, name FROM services ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
$bookings = $pdo->query(
    "SELECT b.*, u.full_name, e.title AS event_title, s.name AS service_name
     FROM bookings b
     JOIN users u ON u.id = b.user_id
     LEFT JOIN events e ON e.id = b.event_id
     LEFT JOIN services s ON s.id = b.service_id
     ORDER BY b.created_at DESC"
)->fetchAll(PDO::FETCH_ASSOC);

admin_header("Manage Bookings", "bookings");
?>
<header class="dashboard-topbar">
  <div><p class="eyebrow">Management</p><h1>Bookings</h1></div>
</header>

<section class="panel">
  <h2><?php echo $edit ? "Edit Booking" : "Add Booking"; ?></h2>
  <form class="form crud-form" method="POST">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?php echo e($edit["id"] ?? ""); ?>">
    <label>Client
      <select name="user_id" required>
        <option value="">Select client</option>
        <?php foreach ($users as $user): ?>
          <option value="<?php echo e($user["id"]); ?>" <?php echo (($edit["user_id"] ?? "") == $user["id"]) ? "selected" : ""; ?>><?php echo e($user["full_name"]); ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Event
      <select name="event_id">
        <option value="">Custom event</option>
        <?php foreach ($events as $event): ?>
          <option value="<?php echo e($event["id"]); ?>" <?php echo (($edit["event_id"] ?? "") == $event["id"]) ? "selected" : ""; ?>><?php echo e($event["title"]); ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Service
      <select name="service_id">
        <option value="">No service selected</option>
        <?php foreach ($services as $service): ?>
          <option value="<?php echo e($service["id"]); ?>" <?php echo (($edit["service_id"] ?? "") == $service["id"]) ? "selected" : ""; ?>><?php echo e($service["name"]); ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Event Date <input name="event_date" type="date" value="<?php echo e($edit["event_date"] ?? ""); ?>" required></label>
    <label>Location <input name="location" value="<?php echo e($edit["location"] ?? ""); ?>" required></label>
    <label>Guests <input name="guest_count" type="number" min="1" value="<?php echo e($edit["guest_count"] ?? "1"); ?>" required></label>
    <label>Total Amount <input name="total_amount" type="number" step="0.01" value="<?php echo e($edit["total_amount"] ?? ""); ?>" required></label>
    <label>Status
      <select name="status">
        <?php foreach (["pending", "approved", "completed", "cancelled"] as $status): ?>
          <option value="<?php echo $status; ?>" <?php echo (($edit["status"] ?? "") === $status) ? "selected" : ""; ?>><?php echo ucfirst($status); ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label class="span-2">Notes <textarea name="notes" rows="3"><?php echo e($edit["notes"] ?? ""); ?></textarea></label>
    <button class="btn btn-primary" type="submit"><?php echo $edit ? "Update Booking" : "Save Booking"; ?></button>
    <?php if ($edit): ?><a class="btn btn-secondary" href="bookings.php">Cancel</a><?php endif; ?>
  </form>
</section>

<section class="panel">
  <div class="panel-header"><h2>Booking Requests</h2><input class="search-input" type="search" placeholder="Search bookings"></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Client</th><th>Event</th><th>Service</th><th>Date</th><th>Status</th><th>Amount</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($bookings as $booking): ?>
          <tr>
            <td><?php echo e($booking["full_name"]); ?></td>
            <td><?php echo e($booking["event_title"] ?? "Custom Event"); ?></td>
            <td><?php echo e($booking["service_name"] ?? "None"); ?></td>
            <td><?php echo e($booking["event_date"]); ?></td>
            <td><span class="badge <?php echo badge_class($booking["status"]); ?>"><?php echo e(ucfirst($booking["status"])); ?></span></td>
            <td><?php echo money($booking["total_amount"]); ?></td>
            <td class="actions">
              <a class="table-action" href="bookings.php?edit=<?php echo e($booking["id"]); ?>">Edit</a>
              <form method="POST">
                <input type="hidden" name="action" value="status">
                <input type="hidden" name="id" value="<?php echo e($booking["id"]); ?>">
                <input type="hidden" name="status" value="approved">
                <button class="link-button" type="submit">Approve</button>
              </form>
              <form method="POST">
                <input type="hidden" name="action" value="status">
                <input type="hidden" name="id" value="<?php echo e($booking["id"]); ?>">
                <input type="hidden" name="status" value="cancelled">
                <button class="link-button danger" type="submit">Reject</button>
              </form>
              <form method="POST" onsubmit="return confirm('Delete this booking?');">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?php echo e($booking["id"]); ?>">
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
