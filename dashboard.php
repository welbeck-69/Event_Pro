<?php
require_once "admin-layout.php";

$counts = [
    "users" => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    "events" => $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn(),
    "services" => $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn(),
    "bookings" => $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn(),
    "pending" => $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetchColumn(),
    "approved" => $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'approved'")->fetchColumn(),
    "completed" => $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'completed'")->fetchColumn(),
    "cancelled" => $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'cancelled'")->fetchColumn(),
];

$recent = $pdo->query(
    "SELECT b.*, u.full_name, e.title AS event_title
     FROM bookings b
     JOIN users u ON u.id = b.user_id
     LEFT JOIN events e ON e.id = b.event_id
     ORDER BY b.created_at DESC
     LIMIT 8"
)->fetchAll(PDO::FETCH_ASSOC);

admin_header("Dashboard", "dashboard");
?>
<header class="dashboard-topbar">
  <div>
    <p class="eyebrow">Admin Dashboard</p>
    <h1>Event Management Overview</h1>
  </div>
  <a class="btn btn-primary" href="reports.php">Generate Report</a>
</header>

<section class="stats-grid">
  <article class="stat-card"><span>Total Users</span><strong><?php echo e($counts["users"]); ?></strong></article>
  <article class="stat-card"><span>Total Events</span><strong><?php echo e($counts["events"]); ?></strong></article>
  <article class="stat-card"><span>Total Services</span><strong><?php echo e($counts["services"]); ?></strong></article>
  <article class="stat-card"><span>Total Bookings</span><strong><?php echo e($counts["bookings"]); ?></strong></article>
</section>

<section class="dashboard-grid">
  <article class="panel">
    <div class="panel-header">
      <h2>Recent Bookings</h2>
      <input class="search-input" type="search" placeholder="Search bookings">
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Client</th><th>Event</th><th>Date</th><th>Status</th><th>Amount</th></tr></thead>
        <tbody>
          <?php foreach ($recent as $booking): ?>
            <tr>
              <td><?php echo e($booking["full_name"]); ?></td>
              <td><?php echo e($booking["event_title"] ?? "Custom Event"); ?></td>
              <td><?php echo e($booking["event_date"]); ?></td>
              <td><span class="badge <?php echo badge_class($booking["status"]); ?>"><?php echo e(ucfirst($booking["status"])); ?></span></td>
              <td><?php echo money($booking["total_amount"]); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </article>

  <article class="panel">
    <h2>Booking Status</h2>
    <div class="status-stack">
      <div><span>Pending</span><strong><?php echo e($counts["pending"]); ?></strong></div>
      <div><span>Approved</span><strong><?php echo e($counts["approved"]); ?></strong></div>
      <div><span>Completed</span><strong><?php echo e($counts["completed"]); ?></strong></div>
      <div><span>Cancelled</span><strong><?php echo e($counts["cancelled"]); ?></strong></div>
    </div>
  </article>
</section>
<?php admin_footer(); ?>
