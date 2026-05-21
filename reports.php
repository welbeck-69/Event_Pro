<?php
require_once "admin-layout.php";

$status = $_GET["status"] ?? "";
$from = $_GET["from"] ?? "";
$to = $_GET["to"] ?? "";
$eventCategory = $_GET["event_category"] ?? "";
$serviceCategory = $_GET["service_category"] ?? "";
$revenue = $_GET["revenue"] ?? "";

$conditions = [];
$params = [];

if ($status !== "") {
    $conditions[] = "b.status = ?";
    $params[] = $status;
}
if ($from !== "") {
    $conditions[] = "b.event_date >= ?";
    $params[] = $from;
}
if ($to !== "") {
    $conditions[] = "b.event_date <= ?";
    $params[] = $to;
}
if ($eventCategory !== "") {
    $conditions[] = "e.category = ?";
    $params[] = $eventCategory;
}
if ($serviceCategory !== "") {
    $conditions[] = "s.category = ?";
    $params[] = $serviceCategory;
}
if ($revenue === "paid") {
    $conditions[] = "b.total_amount > 0";
}
if ($revenue === "unpaid") {
    $conditions[] = "b.total_amount = 0";
}

$where = $conditions ? "WHERE " . implode(" AND ", $conditions) : "";

$statement = $pdo->prepare(
    "SELECT b.*, u.full_name, e.title AS event_title, s.name AS service_name
     FROM bookings b
     JOIN users u ON u.id = b.user_id
     LEFT JOIN events e ON e.id = b.event_id
     LEFT JOIN services s ON s.id = b.service_id
     $where
     ORDER BY b.event_date DESC"
);
$statement->execute($params);
$bookings = $statement->fetchAll(PDO::FETCH_ASSOC);

$eventCategories = $pdo->query("SELECT DISTINCT category FROM events ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
$serviceCategories = $pdo->query("SELECT DISTINCT category FROM services ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);

$totalBookings = count($bookings);
$totalRevenue = array_sum(array_column($bookings, "total_amount"));
$completed = 0;
$pending = 0;
foreach ($bookings as $booking) {
    if ($booking["status"] === "completed") {
        $completed++;
    }
    if ($booking["status"] === "pending") {
        $pending++;
    }
}

admin_header("Reports", "reports");
?>
<header class="dashboard-topbar">
  <div><p class="eyebrow">Reports</p><h1>Generate Report</h1></div>
  <button class="btn btn-primary" type="button" onclick="window.print()">Print Report</button>
</header>

<section class="panel no-print">
  <h2>Report Filters</h2>
  <form class="form report-form wide-report-form" method="GET">
    <label>Status
      <select name="status">
        <option value="">All Statuses</option>
        <?php foreach (["pending", "approved", "completed", "cancelled"] as $item): ?>
          <option value="<?php echo $item; ?>" <?php echo $status === $item ? "selected" : ""; ?>><?php echo ucfirst($item); ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Event Type
      <select name="event_category">
        <option value="">All Event Types</option>
        <?php foreach ($eventCategories as $category): ?>
          <option value="<?php echo e($category); ?>" <?php echo $eventCategory === $category ? "selected" : ""; ?>><?php echo e($category); ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Service Type
      <select name="service_category">
        <option value="">All Service Types</option>
        <?php foreach ($serviceCategories as $category): ?>
          <option value="<?php echo e($category); ?>" <?php echo $serviceCategory === $category ? "selected" : ""; ?>><?php echo e($category); ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Revenue
      <select name="revenue">
        <option value="">All Revenue</option>
        <option value="paid" <?php echo $revenue === "paid" ? "selected" : ""; ?>>With Revenue</option>
        <option value="unpaid" <?php echo $revenue === "unpaid" ? "selected" : ""; ?>>No Revenue</option>
      </select>
    </label>
    <label>From <input type="date" name="from" value="<?php echo e($from); ?>"></label>
    <label>To <input type="date" name="to" value="<?php echo e($to); ?>"></label>
    <button class="btn btn-secondary" type="submit">Preview</button>
  </form>
</section>

<section class="stats-grid report-summary">
  <article class="stat-card"><span>Total Bookings</span><strong><?php echo e($totalBookings); ?></strong></article>
  <article class="stat-card"><span>Revenue</span><strong><?php echo money($totalRevenue); ?></strong></article>
  <article class="stat-card"><span>Completed</span><strong><?php echo e($completed); ?></strong></article>
  <article class="stat-card"><span>Pending</span><strong><?php echo e($pending); ?></strong></article>
</section>

<section class="panel">
  <div class="panel-header">
    <h2>Booking Report</h2>
    <input class="search-input no-print" type="search" placeholder="Search report">
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Client</th><th>Event</th><th>Service</th><th>Date</th><th>Status</th><th>Amount</th></tr></thead>
      <tbody>
        <?php foreach ($bookings as $booking): ?>
          <tr>
            <td><?php echo e($booking["full_name"]); ?></td>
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
<?php admin_footer(); ?>
