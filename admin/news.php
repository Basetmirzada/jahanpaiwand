<?php
session_start();
require_once '../includes/db.php';
require_once 'includes/auth.php';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id       = intval($_POST['id'] ?? 0);
        $fields   = ['title_en','title_fa','summary_en','summary_fa','body_en','body_fa','category'];
        $data     = array_map(fn($f) => trim($_POST[$f] ?? ''), $fields);
        $active   = isset($_POST['active']) ? 1 : 0;
        $image    = null;
        if (!empty($_FILES['image']['name'])) {
            $ext   = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image = 'news_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], "../../uploads/$image");
        }
        if ($id) {
            $sql = "UPDATE news SET title_en=?,title_fa=?,summary_en=?,summary_fa=?,body_en=?,body_fa=?,category=?,active=?" . ($image ? ",image=?" : "") . " WHERE id=?";
            $params = array_merge($data, [$active]);
            if ($image) $params[] = $image;
            $params[] = $id;
        } else {
            $sql = "INSERT INTO news (title_en,title_fa,summary_en,summary_fa,body_en,body_fa,category,active,image) VALUES (?,?,?,?,?,?,?,?,?)";
            $params = array_merge($data, [$active, $image]);
        }
        $pdo->prepare($sql)->execute($params);
        header('Location: '.base_url('admin/news.php?saved=1')); exit;
    }
    if ($action === 'delete') {
        $pdo->prepare("DELETE FROM news WHERE id=?")->execute([intval($_POST['id'])]);
        header('Location: '.base_url('admin/news.php?deleted=1')); exit;
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $edit = $pdo->prepare("SELECT * FROM news WHERE id=?");
    $edit->execute([intval($_GET['edit'])]);
    $edit = $edit->fetch();
}
$articles = $pdo->query("SELECT * FROM news ORDER BY created_at DESC")->fetchAll();
include 'includes/admin_header.php';
?>
<?php if (isset($_GET['saved'])): ?><div class="alert alert-success" style="margin-bottom:16px">Saved successfully.</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="alert alert-error" style="margin-bottom:16px">Deleted.</div><?php endif; ?>

<div class="admin-form" style="margin-bottom:32px">
  <h3><?= $edit ? 'Edit Article' : 'Add New Article' ?></h3>
  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= $edit['id'] ?? 0 ?>">
    <div class="form-row">
      <div class="form-group"><label>Title (English)</label><input type="text" name="title_en" value="<?= htmlspecialchars($edit['title_en']??'') ?>" required></div>
      <div class="form-group"><label>Title (Persian)</label><input type="text" name="title_fa" value="<?= htmlspecialchars($edit['title_fa']??'') ?>" dir="rtl"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Summary (EN)</label><textarea name="summary_en"><?= htmlspecialchars($edit['summary_en']??'') ?></textarea></div>
      <div class="form-group"><label>Summary (FA)</label><textarea name="summary_fa" dir="rtl"><?= htmlspecialchars($edit['summary_fa']??'') ?></textarea></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Body (EN)</label><textarea name="body_en" style="min-height:150px"><?= htmlspecialchars($edit['body_en']??'') ?></textarea></div>
      <div class="form-group"><label>Body (FA)</label><textarea name="body_fa" dir="rtl" style="min-height:150px"><?= htmlspecialchars($edit['body_fa']??'') ?></textarea></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Category</label><input type="text" name="category" value="<?= htmlspecialchars($edit['category']??'') ?>"></div>
      <div class="form-group"><label>Image</label><input type="file" name="image" accept="image/*"></div>
    </div>
    <div class="form-group"><label><input type="checkbox" name="active" value="1" <?= ($edit['active']??1)?'checked':'' ?>> Active</label></div>
    <div class="form-actions">
      <button type="submit" class="btn-save">Save</button>
      <?php if ($edit): ?><a href="<?= base_url('admin/news.php') ?>" class="btn-cancel">Cancel</a><?php endif; ?>
    </div>
  </form>
</div>

<div class="table-wrap">
  <div class="table-header"><h3>All Articles (<?= count($articles) ?>)</h3></div>
  <table>
    <thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($articles as $a): ?>
      <tr>
        <td><?= htmlspecialchars($a['title_en']) ?></td>
        <td><?= htmlspecialchars($a['category']) ?></td>
        <td><span class="badge <?= $a['active']?'badge-green':'badge-red' ?>"><?= $a['active']?'Active':'Hidden' ?></span></td>
        <td><?= date('M d, Y', strtotime($a['created_at'])) ?></td>
        <td>
          <a href="?edit=<?= $a['id'] ?>" class="btn-sm btn-edit">Edit</a>          <form method="POST" style="display:inline">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= $a['id'] ?>">
            <button type="submit" class="btn-sm btn-delete confirm-delete">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include 'includes/admin_footer.php'; ?>
