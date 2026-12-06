<?php
session_start();
require_once '../includes/db.php';
require_once 'includes/auth.php';

$uploadDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR;

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF protection
    csrf_verify();

    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id     = intval($_POST['id'] ?? 0);
        $fields = ['title_en','title_fa','description_en','description_fa','detail_en','detail_fa','icon'];
        $data   = array_map(fn($f) => trim($_POST[$f] ?? ''), $fields);
        $active = isset($_POST['active']) ? 1 : 0;
        $sort   = intval($_POST['sort_order'] ?? 0);

        $image = null;
        if (!empty($_FILES['image']['name'])) {
            $result = secure_upload($_FILES['image'], 'svc', $uploadDir);
            if (is_array($result) && isset($result['error'])) {
                $error = $result['error'];
            } else {
                $image = $result;
            }
        }

        if (!$error) {
            if ($id) {
                if ($image) {
                    $old = $pdo->prepare("SELECT image FROM services WHERE id=?");
                    $old->execute([$id]);
                    secure_delete_upload($old->fetchColumn(), $uploadDir);
                }
                $sql    = "UPDATE services SET title_en=?,title_fa=?,description_en=?,description_fa=?,detail_en=?,detail_fa=?,icon=?,active=?,sort_order=?" . ($image ? ",image=?" : "") . " WHERE id=?";
                $params = array_merge($data, [$active, $sort]);
                if ($image) $params[] = $image;
                $params[] = $id;
            } else {
                $sql    = "INSERT INTO services (title_en,title_fa,description_en,description_fa,detail_en,detail_fa,icon,active,sort_order,image) VALUES (?,?,?,?,?,?,?,?,?,?)";
                $params = array_merge($data, [$active, $sort, $image]);
            }
            $pdo->prepare($sql)->execute($params);
            header('Location: ' . base_url('admin/services.php?saved=1')); exit;
        }
    }

    if ($action === 'delete') {
        $id  = intval($_POST['id'] ?? 0);
        $old = $pdo->prepare("SELECT image FROM services WHERE id=?");
        $old->execute([$id]);
        secure_delete_upload($old->fetchColumn(), $uploadDir);
        $pdo->prepare("DELETE FROM services WHERE id=?")->execute([$id]);
        header('Location: ' . base_url('admin/services.php?deleted=1')); exit;
    }

    if ($action === 'delete_image') {
        $id  = intval($_POST['id'] ?? 0);
        $old = $pdo->prepare("SELECT image FROM services WHERE id=?");
        $old->execute([$id]);
        secure_delete_upload($old->fetchColumn(), $uploadDir);
        $pdo->prepare("UPDATE services SET image=NULL WHERE id=?")->execute([$id]);
        header('Location: ' . base_url('admin/services.php?edit=' . $id)); exit;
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

<?php if (isset($_GET['saved'])): ?><div class="alert alert-success" style="margin-bottom:16px">✅ Service saved.</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="alert alert-error" style="margin-bottom:16px">🗑️ Service deleted.</div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error" style="margin-bottom:16px"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="admin-form" style="margin-bottom:32px">
  <h3><?= $edit ? 'Edit Service' : 'Add New Service' ?></h3>
  <form method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= $edit['id'] ?? 0 ?>">

    <div class="form-row">
      <div class="form-group">
        <label>Title (English) *</label>
        <input type="text" name="title_en" value="<?= htmlspecialchars($edit['title_en'] ?? '') ?>" required>
      </div>
      <div class="form-group">
        <label>Title (Persian / فارسی)</label>
        <input type="text" name="title_fa" value="<?= htmlspecialchars($edit['title_fa'] ?? '') ?>" dir="rtl">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Short Description (English)</label>
        <textarea name="description_en"><?= htmlspecialchars($edit['description_en'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label>Short Description (Persian)</label>
        <textarea name="description_fa" dir="rtl"><?= htmlspecialchars($edit['description_fa'] ?? '') ?></textarea>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Full Detail (English)</label>
        <textarea name="detail_en" style="min-height:140px"><?= htmlspecialchars($edit['detail_en'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label>Full Detail (Persian)</label>
        <textarea name="detail_fa" dir="rtl" style="min-height:140px"><?= htmlspecialchars($edit['detail_fa'] ?? '') ?></textarea>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Icon (emoji or symbol)</label>
        <input type="text" name="icon" value="<?= htmlspecialchars($edit['icon'] ?? '') ?>" placeholder="✈️">
      </div>
      <div class="form-group">
        <label>Sort Order</label>
        <input type="number" name="sort_order" value="<?= $edit['sort_order'] ?? 0 ?>" min="0">
      </div>
    </div>

    <div class="form-group">
      <label>Service Image</label>
      <?php if (!empty($edit['image'])): ?>
      <div class="current-image" style="margin-bottom:10px">
        <img src="<?= base_url('uploads/' . htmlspecialchars($edit['image'])) ?>" alt="Current" style="max-height:70px;border-radius:6px;object-fit:cover">
        <span class="current-label"><?= htmlspecialchars($edit['image']) ?></span>
        <form method="POST" style="display:inline;margin:0">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="delete_image">
          <input type="hidden" name="id" value="<?= $edit['id'] ?>">
          <button type="submit" class="btn-sm btn-delete" onclick="return confirm('Remove image?')" style="margin-left:8px">Remove</button>
        </form>
      </div>
      <?php endif; ?>
      <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml" class="file-input">
      <span class="file-hint">JPG, PNG, WEBP, GIF, SVG — max 5 MB. Recommended: 800 × 600 px · 4:3.</span>
    </div>

    <div class="form-group">
      <label><input type="checkbox" name="active" value="1" <?= ($edit['active'] ?? 1) ? 'checked' : '' ?>> Active (visible on site)</label>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn-save">💾 Save Service</button>
      <?php if ($edit): ?>
      <a href="<?= base_url('admin/services.php') ?>" class="btn-cancel">Cancel</a>
      <a href="<?= base_url('services.php?id=' . $edit['id']) ?>" target="_blank" class="btn-sm btn-edit" style="margin-left:auto">👁 Preview</a>
      <?php endif; ?>
    </div>
  </form>
</div>

<div class="table-wrap">
  <div class="table-header"><h3>All Services (<?= count($services) ?>)</h3></div>
  <table>
    <thead><tr><th>Order</th><th>Icon</th><th>Title</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($services as $s): ?>
      <tr>
        <td style="text-align:center;color:var(--slate)"><?= $s['sort_order'] ?></td>
        <td style="font-size:1.4rem"><?= htmlspecialchars($s['icon'] ?? '') ?></td>
        <td style="font-weight:600"><?= htmlspecialchars($s['title_en']) ?></td>
        <td><span class="badge <?= $s['active'] ? 'badge-green' : 'badge-red' ?>"><?= $s['active'] ? 'Active' : 'Hidden' ?></span></td>
        <td style="white-space:nowrap">
          <a href="?edit=<?= $s['id'] ?>" class="btn-sm btn-edit">Edit</a>
          <form method="POST" style="display:inline">
            <?= csrf_field() ?>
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
