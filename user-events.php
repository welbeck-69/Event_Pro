<?php
require_once "user-layout.php";

$events = $pdo->query("SELECT * FROM events WHERE status = 'active' ORDER BY category, title")->fetchAll(PDO::FETCH_ASSOC);
$categories = $pdo->query("SELECT category, COUNT(*) AS total FROM events WHERE status = 'active' GROUP BY category ORDER BY category")->fetchAll(PDO::FETCH_ASSOC);

user_header("Events", "events");
?>
<header class="dashboard-topbar">
  <div><p class="eyebrow">Events</p><h1>Available Events and Categories</h1></div>
  <a class="btn btn-primary" href="book-event.php">Book an Event</a>
</header>

<section class="stats-grid">
  <?php foreach ($categories as $category): ?>
    <article class="stat-card"><span><?php echo e($category["category"]); ?></span><strong><?php echo e($category["total"]); ?></strong></article>
  <?php endforeach; ?>
</section>

<section class="catalog-grid">
  <?php foreach ($events as $event): ?>
    <article class="catalog-card">
      <?php if (!empty($event["image"])): ?><img src="<?php echo e($event["image"]); ?>" alt="<?php echo e($event["title"]); ?>"><?php endif; ?>
      <div>
        <span class="badge approved"><?php echo e($event["category"]); ?></span>
        <h2><?php echo e($event["title"]); ?></h2>
        <p><?php echo e($event["description"]); ?></p>
        <div class="catalog-meta"><span><?php echo e($event["location"]); ?></span><strong><?php echo money($event["price"]); ?></strong></div>
      </div>
    </article>
  <?php endforeach; ?>
</section>
<?php user_footer(); ?>
