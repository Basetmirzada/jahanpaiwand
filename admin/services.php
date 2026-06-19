<?php
session_start();
require_once '../includes/db.php';
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = intval($_POST['id'] ?? 0);
        $fields = ['title_en','title_fa','description_en','description_fa','detail_en','detail_fa','icon'];
        $data = array_map(fn($f) => trim($_POST[$f] ?? ''), $fields);
        $active = isset($_POST['active']) ? 1 : 0;
        $sort   = intval($_POST['sort_order'] ?? 0);
        $image  = null;
        if (!empty($_FILES['image']['name'])) {
            $ext   = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image = 'svc_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], "../../uploads/$image");
        }
        if ($id) {
            $sql = "UPDATE services SET title_en=?,title_fa=?,description_en=?,description_fa=?,detail_en=?,detail_fa=?,icon=?,active=?,sort_order=?" . ($image?",image=?":"") . " WHERE id=?";
            $params = array_merge($data, [$active, $sort]);
            if ($image) $params[] = $image;
            $params[] = $id;
        } else {
            $sql = "INSERT INTO services (title_en,title_fa,description_en,description_fa,detail_en,detail_fa,icon,active,sort_order,image) VALUES (?,?,?,?,?,?,?,?,?,?)";
            $params = array_merge($data, [$active, $sort, $image]);
        }
        $pdo->prepare($sql)->execute($params);
        header('Location: '.base_url('admin/services.php?saved=1')); exit;
    }
    if ($action === 'delete') {
        $pdo->prepare("DELETE FROM services WHERE id=?")->execute([intval($_POST['id'])]);
        header('Location: '.base_url('admin/services.php?deleted=1')); exit;
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $s = $pdo->prepare("SELECT * FROM services WHERE id=?");
    $s->execute([intval($_GET['edit'])]);
    $edit = $s->fetch();
}
$services = $pdo->query("SELECT * FROM services ORDER BY sort_order")->fetchAll();
include 'includes/admin_header.php';
?>
<?php if (isset($_GET['saved'])): ?><div class="alert alert-success" style="margin-bottom:16px">Saved.</div><?php endif; ?>

<div class="admin-form" style="margin-bottom:32px">
  <h3><?= $edit ? 'Edit Service' : 'Add Service' ?></h3>
  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= $edit['id'] ?? 0 ?>">
    <div class="form-row">
      <div class="form-group"><label>Title (EN)</label><input type="text" name="title_en" value="<?= htmlspecialchars($edit['title_en']??'') ?>" required></div>
      <div class="form-group"><label>Title (FA)</label><input type="text" name="title_fa" value="<?= htmlspecialchars($edit['title_fa']??'') ?>" dir="rtl"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Description (EN)</label><textarea name="description_en"><?= htmlspecialchars($edit['description_en']??'') ?></textarea></div>
      <div class="form-group"><label>Description (FA)</label><textarea name="description_fa" dir="rtl"><?= htmlspecialchars($edit['description_fa']??'') ?></textarea></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Detail (EN)</label><textarea name="detail_en" style="min-height:120px"><?= htmlspecialchars($edit['detail_en']??'') ?></textarea></div>
      <div class="form-group"><label>Detail (FA)</label><textarea name="detail_fa" dir="rtl" style="min-height:120px"><?= htmlspecialchars($edit['detail_fa']??'') ?></textarea></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Icon (emoji)</label><input type="text" name="icon" value="<?= htmlspecialchars($edit['icon']??'') ?>"></div>
      <div class="form-group"><label>Sort Order</label><input type="number" name="sort_order" value="<?= $edit['sort_order']??0 ?>"></div>
    </div>
    <div class="form-group"><label>Image</label><input type="file" name="image" accept="image/*"></div>
    <div class="form-group"><label><input type="checkbox" name="active" value="1" <?= ($edit['active']??1)?'checked':'' ?>> Active</label></div>
    <div class="form-actions">
      <button type="submit" class="btn-save">Save</button>
      <?php if ($edit): ?><a href="<?= base_url('admin/services.php') ?>" class="btn-cancel">Cancel</a><?php endif; ?>
    </div>
  </form>
</div>

<div class="table-wrap">
  <div class="table-header"><h3>All Services</h3></div>
  <table>
    <thead><tr><th>Icon</th><th>Title</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($services as $s): ?>
      <tr>
        <td><?= htmlspecialchars($s['icon']??'') ?></td>
        <td><?= htmlspecialchars($s['title_en']) ?></td>
        <td><span class="badge <?= $s['active']?'badge-green':'badge-red' ?>"><?= $s['active']?'Active':'Hidden' ?></span></td>
        <td>
          <a href="?edit=<?= $s['id'] ?>" class="btn-sm btn-edit">Edit</a>
          <form method="POST" style="display:inline">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= $s['id'] ?>">
            <button type="submit" class="btn-sm btn-delete confirm-delete">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include 'includes/admin_footer.php'; ?>
