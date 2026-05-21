<?php
require_once "admin-layout.php";

$edit = null;
if (isset($_GET["edit"])) {
    $statement = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $statement->execute([$_GET["edit"]]);
    $edit = $statement->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "save") {
        $image = upload_image("image", $_POST["current_image"] ?? "");
        $data = [
            trim($_POST["name"] ?? ""),
            trim($_POST["category"] ?? ""),
            trim($_POST["description"] ?? ""),
            (float) ($_POST["price"] ?? 0),
            $image,
            $_POST["status"] ?? "active",
        ];

        if (!empty($_POST["id"])) {
            $data[] = $_POST["id"];
            $statement = $pdo->prepare("UPDATE services SET name = ?, category = ?, description = ?, price = ?, image = ?, status = ? WHERE id = ?");
            $statement->execute($data);
            log_activity($pdo, "Updated service", "Updated service: " . trim($_POST["name"] ?? ""));
        } else {
            $statement = $pdo->prepare("INSERT INTO services (name, category, description, price, image, status) VALUES (?, ?, ?, ?, ?, ?)");
            $statement->execute($data);
            log_activity($pdo, "Created service", "Created service: " . trim($_POST["name"] ?? ""));
        }
    }

    if ($action === "delete") {
        $statement = $pdo->prepare("DELETE FROM services WHERE id = ?");
        $statement->execute([$_POST["id"]]);
        log_activity($pdo, "Deleted service", "Deleted service ID: " . ($_POST["id"] ?? ""));
    }

    header("Location: services.php");
    exit;
}

$services = $pdo->query("SELECT * FROM services ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
admin_header("Manage Services", "services");
?>
<header class="dashboard-topbar">
  <div><p class="eyebrow">Management</p><h1>Services</h1></div>
</header>

<section class="panel">
  <h2><?php echo $edit ? "Edit Service" : "Add Service"; ?></h2>
  <form class="form crud-form" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?php echo e($edit["id"] ?? ""); ?>">
    <input type="hidden" name="current_image" value="<?php echo e($edit["image"] ?? ""); ?>">
    <label>Name <input name="name" value="<?php echo e($edit["name"] ?? ""); ?>" required></label>
    <label>Category <input name="category" value="<?php echo e($edit["category"] ?? ""); ?>" required></label>
    <label>Price <input name="price" type="number" step="0.01" value="<?php echo e($edit["price"] ?? ""); ?>" required></label>
    <label>Status
      <select name="status">
        <option value="active" <?php echo (($edit["status"] ?? "") === "active") ? "selected" : ""; ?>>Active</option>
        <option value="inactive" <?php echo (($edit["status"] ?? "") === "inactive") ? "selected" : ""; ?>>Inactive</option>
      </select>
    </label>
    <label>Service Image <input name="image" type="file" accept="image/*"></label>
    <label class="span-2">Description <textarea name="description" rows="3"><?php echo e($edit["description"] ?? ""); ?></textarea></label>
    <?php if (!empty($edit["image"])): ?>
      <div class="span-2 image-preview"><img src="<?php echo e($edit["image"]); ?>" alt="<?php echo e($edit["name"]); ?>"></div>
    <?php endif; ?>
    <button class="btn btn-primary" type="submit"><?php echo $edit ? "Update Service" : "Save Service"; ?></button>
    <?php if ($edit): ?><a class="btn btn-secondary" href="services.php">Cancel</a><?php endif; ?>
  </form>
</section>

<section class="panel">
  <div class="panel-header"><h2>Service List</h2><input class="search-input" type="search" placeholder="Search services"></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($services as $service): ?>
          <tr>
            <td><?php if (!empty($service["image"])): ?><img class="table-image" src="<?php echo e($service["image"]); ?>" alt="<?php echo e($service["name"]); ?>"><?php else: ?>None<?php endif; ?></td>
            <td><?php echo e($service["name"]); ?></td>
            <td><?php echo e($service["category"]); ?></td>
            <td><?php echo money($service["price"]); ?></td>
            <td><span class="badge <?php echo badge_class($service["status"]); ?>"><?php echo e(ucfirst($service["status"])); ?></span></td>
            <td class="actions">
              <a class="table-action" href="services.php?edit=<?php echo e($service["id"]); ?>">Edit</a>
              <form method="POST" onsubmit="return confirm('Delete this service?');">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?php echo e($service["id"]); ?>">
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
