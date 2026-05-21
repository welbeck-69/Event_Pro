<?php
require_once __DIR__ . "/backend/config.php";
require_once __DIR__ . "/backend/auth.php";
require_user();

function user_header($title, $active)
{
    $links = [
        "dashboard" => ["Dashboard", "user-dashboard.php"],
        "events" => ["Events", "user-events.php"],
        "services" => ["Services", "user-services.php"],
        "book" => ["Book Event", "book-event.php"],
        "bookings" => ["My Bookings", "my-bookings.php"],
        "profile" => ["Profile", "profile.php"],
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
<body>
  <header class="site-header">
    <nav class="nav">
      <a class="brand" href="user-dashboard.php">EventPro</a>
      <div class="nav-links">
        <?php foreach ($links as $key => $link): ?>
          <a class="<?php echo $active === $key ? "active-link" : ""; ?>" href="<?php echo $link[1]; ?>"><?php echo $link[0]; ?></a>
        <?php endforeach; ?>
        <a href="backend/logout.php">Logout</a>
      </div>
    </nav>
  </header>
  <main class="user-main">
<?php
}

function user_footer()
{
?>
  </main>
  <script src="assets/js/app.js?v=3"></script>
</body>
</html>
<?php
}
?>
