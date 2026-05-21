<?php
require_once "user-layout.php";

$message = "";
$events = $pdo->query("SELECT id, title, price FROM events WHERE status = 'active' ORDER BY title")->fetchAll(PDO::FETCH_ASSOC);
$services = $pdo->query("SELECT id, name, price FROM services WHERE status = 'active' ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $eventId = $_POST["event_id"] ?: null;
    $serviceId = $_POST["service_id"] ?: null;
    $eventDate = $_POST["event_date"] ?? "";
    $location = trim($_POST["location"] ?? "");
    $guestCount = (int) ($_POST["guest_count"] ?? 1);
    $notes = trim($_POST["notes"] ?? "");
    $totalAmount = 0;

    if ($eventId) {
        $statement = $pdo->prepare("SELECT price FROM events WHERE id = ?");
        $statement->execute([$eventId]);
        $totalAmount += (float) $statement->fetchColumn();
    }

    if ($serviceId) {
        $statement = $pdo->prepare("SELECT price FROM services WHERE id = ?");
        $statement->execute([$serviceId]);
        $totalAmount += (float) $statement->fetchColumn();
    }

    if ($eventDate === "" || $location === "" || (!$eventId && !$serviceId)) {
        $message = "Please select an event or service, then complete the required details.";
    } else {
        $statement = $pdo->prepare(
            "INSERT INTO bookings (user_id, event_id, service_id, event_date, location, guest_count, total_amount, status, notes)
             VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', ?)"
        );
        $statement->execute([$_SESSION["user_id"], $eventId, $serviceId, $eventDate, $location, $guestCount, $totalAmount, $notes]);

        header("Location: my-bookings.php");
        exit;
    }
}

user_header("Book Event", "book");
?>
<header class="dashboard-topbar">
  <div><p class="eyebrow">Booking</p><h1>Book an Event or Request Services</h1></div>
</header>

<section class="panel">
  <h2>Booking Details</h2>
  <?php if ($message): ?><p class="alert-error"><?php echo e($message); ?></p><?php endif; ?>
  <form class="form crud-form" method="POST">
    <label>Event
      <select name="event_id">
        <option value="">No event selected</option>
        <?php foreach ($events as $event): ?>
          <option value="<?php echo e($event["id"]); ?>"><?php echo e($event["title"]); ?> - <?php echo money($event["price"]); ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Preferred Service
      <select name="service_id">
        <option value="">No service selected</option>
        <?php foreach ($services as $service): ?>
          <option value="<?php echo e($service["id"]); ?>"><?php echo e($service["name"]); ?> - <?php echo money($service["price"]); ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Event Date <input name="event_date" type="date" required></label>
    <label>Location <input name="location" required></label>
    <label>Number of Guests <input name="guest_count" type="number" min="1" value="1" required></label>
    <label class="span-2">Extra Service Requests <textarea name="notes" rows="4" placeholder="Add decoration style, catering notes, sound setup, ushering needs, or other preferences"></textarea></label>
    <button class="btn btn-primary" type="submit">Submit Booking</button>
  </form>
</section>
<?php user_footer(); ?>
