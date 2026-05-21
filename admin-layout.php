<?php
require_once __DIR__ . "/backend/config.php";
require_once __DIR__ . "/backend/auth.php";
require_admin();

function admin_header($title, $active)
{
    $links = [
        "dashboard" => ["Dashboard", "dashboard.php"],
        "events" => ["Events", "events.php"],
        "services" => ["Services", "services.php"],
        "bookings" => ["Bookings", "bookings.php"],
        "users" => ["Users", "users.php"],
        "reports" => ["Reports", "reports.php"],
        "activity" => ["Activity Logs", "activity-logs.php"],
    ];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo e($title); ?> | EventPro</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="app-body">
  <aside class="sidebar">
    <a class="brand" href="dashboard.php">EventPro</a>
    <nav>
      <?php foreach ($links as $key => $link): ?>
        <a class="<?php echo $active === $key ? "active" : ""; ?>" href="<?php echo $link[1]; ?>"><?php echo $link[0]; ?></a>
      <?php endforeach; ?>
      <a href="backend/logout.php">Logout</a>
    </nav>
  </aside>
  <main class="dashboard-main">
<?php
}

function admin_footer()
{
?>
  </main>
  <script src="assets/js/app.js?v=3"></script>
</body>
</html>
<?php
}
?>
