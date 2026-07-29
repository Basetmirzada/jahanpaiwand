<?php
session_start();
require_once '../includes/db.php';
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF protection
    csrf_verify();

    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = intval($_POST['id'] ?? 0);
        $fields = ['name_en','name_fa','visa_info_en','visa_info_fa','requirements_en','requirements_fa'];
        $data = array_map(fn($f) => trim($_POST[$f] ?? ''), $fields);
        $active = isset($_POST['active']) ? 1 : 0;
        if ($id) {
            $sql = "UPDATE countries SET name_en=?,name_fa=?,visa_info_en=?,visa_info_fa=?,requirements_en=?,requirements_fa=?,active=? WHERE id=?";
            $pdo->prepare($sql)->execute(array_merge($data, [$active, $id]));
        } else {
            $sql = "INSERT INTO countries (name_en,name_fa,visa_info_en,visa_info_fa,requirements_en,requirements_fa,active) VALUES (?,?,?,?,?,?,?)";
            $pdo->prepare($sql)->execute(array_merge($data, [$active]));
        }
        header('Location: '.base_url('admin/countries.php?saved=1')); exit;
    }
    if ($action === 'delete') {
        $pdo->prepare("DELETE FROM countries WHERE id=?")->execute([intval($_POST['id'])]);
        header('Location: '.base_url('admin/countries.php?deleted=1')); exit;
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $s = $pdo->prepare("SELECT * FROM countries WHERE id=?");
    $s->execute([intval($_GET['edit'])]);
    $edit = $s->fetch();
}
$countries = $pdo->query("SELECT * FROM countries ORDER BY name_en")->fetchAll();
include 'includes/admin_header.php';
?>
<?php if (isset($_GET['saved'])): ?><div class="alert alert-success" style="margin-bottom:16px">Saved.</div><?php endif; ?>

<div class="admin-form" style="margin-bottom:32px">
  <h3><?= $edit ? 'Edit Country' : 'Add Country' ?></h3>
  <form method="POST">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= $edit['id'] ?? 0 ?>">
    <div class="form-row">
      <div class="form-group"><label>Name (EN)</label><input type="text" name="name_en" value="<?= htmlspecialchars($edit['name_en']??'') ?>" required></div>
      <div class="form-group"><label>Name (FA)</label><input type="text" name="name_fa" value="<?= htmlspecialchars($edit['name_fa']??'') ?>" dir="rtl"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Visa Info (EN)</label><textarea name="visa_info_en"><?= htmlspecialchars($edit['visa_info_en']??'') ?></textarea></div>
      <div class="form-group"><label>Visa Info (FA)</label><textarea name="visa_info_fa" dir="rtl"><?= htmlspecialchars($edit['visa_info_fa']??'') ?></textarea></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Requirements (EN)</label><textarea name="requirements_en"><?= htmlspecialchars($edit['requirements_en']??'') ?></textarea></div>
      <div class="form-group"><label>Requirements (FA)</label><textarea name="requirements_fa" dir="rtl"><?= htmlspecialchars($edit['requirements_fa']??'') ?></textarea></div>
    </div>
    <div class="form-group"><label><input type="checkbox" name="active" value="1" <?= ($edit['active']??1)?'checked':'' ?>> Active</label></div>
    <div class="form-actions">
      <button type="submit" class="btn-save">Save</button>
      <?php if ($edit): ?><a href="<?= base_url('admin/countries.php') ?>" class="btn-cancel">Cancel</a><?php endif; ?>
    </div>
  </form>
</div>

<div class="table-wrap">
  <div class="table-header"><h3>All Countries</h3></div>
  <table>
    <thead><tr><th>Name (EN)</th><th>Name (FA)</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($countries as $c): ?>
      <tr>
        <td><?= htmlspecialchars($c['name_en']) ?></td>
        <td dir="rtl"><?= htmlspecialchars($c['name_fa']) ?></td>
        <td><span class="badge <?= $c['active']?'badge-green':'badge-red' ?>"><?= $c['active']?'Active':'Hidden' ?></span></td>
        <td>
          <a href="?edit=<?= $c['id'] ?>" class="btn-sm btn-edit">Edit</a>
          <form method="POST" style="display:inline">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= $c['id'] ?>">
            <button type="submit" class="btn-sm btn-delete confirm-delete">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include 'includes/admin_footer.php'; ?>
