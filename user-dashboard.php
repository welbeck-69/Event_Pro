<?php
require_once "user-layout.php";

$userId = $_SESSION["user_id"];

$counts = [
    "total" => 0,
    "pending" => 0,
    "approved" => 0,
    "completed" => 0,
];

$statement = $pdo->prepare("SELECT status, COUNT(*) AS total FROM bookings WHERE user_id = ? GROUP BY status");
$statement->execute([$userId]);
foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
    $counts[$row["status"]] = $row["total"];
    $counts["total"] += $row["total"];
}

$statement = $pdo->prepare(
    "SELECT b.*, e.title AS event_title, s.name AS service_name
     FROM bookings b
     LEFT JOIN events e ON e.id = b.event_id
     LEFT JOIN services s ON s.id = b.service_id
     WHERE b.user_id = ?
     ORDER BY b.created_at DESC
     LIMIT 6"
);
$statement->execute([$userId]);
$bookings = $statement->fetchAll(PDO::FETCH_ASSOC);
user_header("User Dashboard", "dashboard");
?>
    <header class="dashboard-topbar">
      <div>
        <p class="eyebrow">User Dashboard</p>
        <h1>Welcome, <?php echo e($_SESSION["full_name"] ?? "User"); ?></h1>
      </div>
      <a class="btn btn-primary" href="book-event.php">Book an Event</a>
    </header>

    <section class="stats-grid">
      <article class="stat-card"><span>Total Bookings</span><strong><?php echo e($counts["total"]); ?></strong></article>
      <article class="stat-card"><span>Pending</span><strong><?php echo e($counts["pending"]); ?></strong></article>
      <article class="stat-card"><span>Approved</span><strong><?php echo e($counts["approved"]); ?></strong></article>
      <article class="stat-card"><span>Completed</span><strong><?php echo e($counts["completed"]); ?></strong></article>
    </section>

    <section class="panel user-panel">
      <div class="panel-header">
        <h2>Recent Bookings</h2>
        <input class="search-input" type="search" placeholder="Search bookings">
      </div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Event</th><th>Service</th><th>Date</th><th>Status</th><th>Amount</th></tr></thead>
          <tbody>
            <?php foreach ($bookings as $booking): ?>
              <tr>
                <td><?php echo e($booking["event_title"] ?? "Custom Event"); ?></td>
                <td><?php echo e($booking["service_name"] ?? "None"); ?></td>
                <td><?php echo e($booking["event_date"]); ?></td>
                <td><span class="badge <?php echo badge_class($booking["status"]); ?>"><?php echo e(ucfirst($booking["status"])); ?></span></td>
                <td><?php echo money($booking["total_amount"]); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
<?php user_footer(); ?>
