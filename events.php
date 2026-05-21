<?php
require_once "admin-layout.php";

$edit = null;
if (isset($_GET["edit"])) {
    $statement = $pdo->prepare("SELECT * FROM events WHERE id = ?");
    $statement->execute([$_GET["edit"]]);
    $edit = $statement->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "save") {
        $image = upload_image("image", $_POST["current_image"] ?? "");
        $data = [
            trim($_POST["title"] ?? ""),
            trim($_POST["category"] ?? ""),
            trim($_POST["description"] ?? ""),
            trim($_POST["location"] ?? ""),
            (float) ($_POST["price"] ?? 0),
            $image,
            $_POST["status"] ?? "active",
        ];

        if (!empty($_POST["id"])) {
            $data[] = $_POST["id"];
            $statement = $pdo->prepare("UPDATE events SET title = ?, category = ?, description = ?, location = ?, price = ?, image = ?, status = ? WHERE id = ?");
            $statement->execute($data);
            log_activity($pdo, "Updated event", "Updated event: " . trim($_POST["title"] ?? ""));
        } else {
            $statement = $pdo->prepare("INSERT INTO events (title, category, description, location, price, image, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $statement->execute($data);
            log_activity($pdo, "Created event", "Created event: " . trim($_POST["title"] ?? ""));
        }
    }

    if ($action === "delete") {
        $statement = $pdo->prepare("DELETE FROM events WHERE id = ?");
        $statement->execute([$_POST["id"]]);
        log_activity($pdo, "Deleted event", "Deleted event ID: " . ($_POST["id"] ?? ""));
    }

    header("Location: events.php");
    exit;
}

$events = $pdo->query("SELECT * FROM events ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
admin_header("Manage Events", "events");
?>
<header class="dashboard-topbar">
  <div><p class="eyebrow">Management</p><h1>Events</h1></div>
</header>

<section class="panel">
  <h2><?php echo $edit ? "Edit Event" : "Add Event"; ?></h2>
  <form class="form crud-form" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?php echo e($edit["id"] ?? ""); ?>">
    <input type="hidden" name="current_image" value="<?php echo e($edit["image"] ?? ""); ?>">
    <label>Title <input name="title" value="<?php echo e($edit["title"] ?? ""); ?>" required></label>
    <label>Category <input name="category" value="<?php echo e($edit["category"] ?? ""); ?>" required></label>
    <label>Location <input name="location" value="<?php echo e($edit["location"] ?? ""); ?>"></label>
    <label>Price <input name="price" type="number" step="0.01" value="<?php echo e($edit["price"] ?? ""); ?>" required></label>
    <label>Status
      <select name="status">
        <option value="active" <?php echo (($edit["status"] ?? "") === "active") ? "selected" : ""; ?>>Active</option>
        <option value="inactive" <?php echo (($edit["status"] ?? "") === "inactive") ? "selected" : ""; ?>>Inactive</option>
      </select>
    </label>
    <label>Event Image <input name="image" type="file" accept="image/*"></label>
    <label class="span-2">Description <textarea name="description" rows="3"><?php echo e($edit["description"] ?? ""); ?></textarea></label>
    <?php if (!empty($edit["image"])): ?>
      <div class="span-2 image-preview"><img src="<?php echo e($edit["image"]); ?>" alt="<?php echo e($edit["title"]); ?>"></div>
    <?php endif; ?>
    <button class="btn btn-primary" type="submit"><?php echo $edit ? "Update Event" : "Save Event"; ?></button>
    <?php if ($edit): ?><a class="btn btn-secondary" href="events.php">Cancel</a><?php endif; ?>
  </form>
</section>

<section class="panel">
  <div class="panel-header"><h2>Event List</h2><input class="search-input" type="search" placeholder="Search events"></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Image</th><th>Title</th><th>Category</th><th>Location</th><th>Price</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($events as $event): ?>
          <tr>
            <td><?php if (!empty($event["image"])): ?><img class="table-image" src="<?php echo e($event["image"]); ?>" alt="<?php echo e($event["title"]); ?>"><?php else: ?>None<?php endif; ?></td>
            <td><?php echo e($event["title"]); ?></td>
            <td><?php echo e($event["category"]); ?></td>
            <td><?php echo e($event["location"]); ?></td>
            <td><?php echo money($event["price"]); ?></td>
            <td><span class="badge <?php echo badge_class($event["status"]); ?>"><?php echo e(ucfirst($event["status"])); ?></span></td>
            <td class="actions">
              <a class="table-action" href="events.php?edit=<?php echo e($event["id"]); ?>">Edit</a>
              <form method="POST" onsubmit="return confirm('Delete this event?');">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?php echo e($event["id"]); ?>">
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
