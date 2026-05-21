<?php
require_once "user-layout.php";

$services = $pdo->query("SELECT * FROM services WHERE status = 'active' ORDER BY category, name")->fetchAll(PDO::FETCH_ASSOC);

user_header("Services", "services");
?>
<header class="dashboard-topbar">
  <div><p class="eyebrow">Services</p><h1>Available Services</h1></div>
  <a class="btn btn-primary" href="book-event.php">Request Services</a>
</header>

<section class="catalog-grid">
  <?php foreach ($services as $service): ?>
    <article class="catalog-card">
      <?php if (!empty($service["image"])): ?><img src="<?php echo e($service["image"]); ?>" alt="<?php echo e($service["name"]); ?>"><?php endif; ?>
      <div>
        <span class="badge completed"><?php echo e($service["category"]); ?></span>
        <h2><?php echo e($service["name"]); ?></h2>
        <p><?php echo e($service["description"]); ?></p>
        <div class="catalog-meta"><span>Available</span><strong><?php echo money($service["price"]); ?></strong></div>
      </div>
    </article>
  <?php endforeach; ?>
</section>
<?php user_footer(); ?>
