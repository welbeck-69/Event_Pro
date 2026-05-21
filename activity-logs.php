<?php
require_once "admin-layout.php";

$logs = $pdo->query(
    "SELECT l.*, u.full_name
     FROM activity_logs l
     LEFT JOIN users u ON u.id = l.admin_id
     ORDER BY l.created_at DESC
     LIMIT 200"
)->fetchAll(PDO::FETCH_ASSOC);

admin_header("Activity Logs", "activity");
?>
<header class="dashboard-topbar">
  <div><p class="eyebrow">Audit Trail</p><h1>Activity Logs</h1></div>
</header>

<section class="panel">
  <div class="panel-header">
    <h2>Recent Admin Actions</h2>
    <input class="search-input" type="search" placeholder="Search logs">
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Admin</th><th>Action</th><th>Description</th><th>Date</th></tr></thead>
      <tbody>
        <?php foreach ($logs as $log): ?>
          <tr>
            <td><?php echo e($log["full_name"] ?? "System"); ?></td>
            <td><?php echo e($log["action"]); ?></td>
            <td><?php echo e($log["description"]); ?></td>
            <td><?php echo e($log["created_at"]); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php admin_footer(); ?>
