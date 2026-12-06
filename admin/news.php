<?php
session_start();
require_once '../includes/db.php';
require_once 'includes/auth.php';

$uploadDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR;

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF protection for POST operations
    csrf_verify();

    $action = $_POST['action'] ?? '';

    /* ── SAVE (create / update) ── */
    if ($action === 'save') {
        $id     = intval($_POST['id'] ?? 0);
        $fields = ['title_en','title_fa','summary_en','summary_fa','body_en','body_fa','category'];
        $data   = array_map(fn($f) => trim($_POST[$f] ?? ''), $fields);
        $active = isset($_POST['active']) ? 1 : 0;

        $image = null;
        if (!empty($_FILES['image']['name'])) {
            $result = secure_upload($_FILES['image'], 'news', $uploadDir);
            if (is_array($result) && isset($result['error'])) {
                $error = $result['error'];
            } else {
                $image = $result;
            }
        }

        if (!$error) {
            if ($id) {
                // If new image uploaded, delete old one
                if ($image) {
                    $old = $pdo->prepare("SELECT image FROM news WHERE id=?");
                    $old->execute([$id]);
                    secure_delete_upload($old->fetchColumn(), $uploadDir);
                }
                $sql    = "UPDATE news SET title_en=?,title_fa=?,summary_en=?,summary_fa=?,body_en=?,body_fa=?,category=?,active=?" . ($image ? ",image=?" : "") . " WHERE id=?";
                $params = array_merge($data, [$active]);
                if ($image) $params[] = $image;
                $params[] = $id;
            } else {
                $sql    = "INSERT INTO news (title_en,title_fa,summary_en,summary_fa,body_en,body_fa,category,active,image) VALUES (?,?,?,?,?,?,?,?,?)";
                $params = array_merge($data, [$active, $image]);
            }
            $pdo->prepare($sql)->execute($params);
            header('Location: ' . base_url('admin/news.php?saved=1')); exit;
        }
    }

    /* ── DELETE ── */
    if ($action === 'delete') {
        $id  = intval($_POST['id'] ?? 0);
        $old = $pdo->prepare("SELECT image FROM news WHERE id=?");
        $old->execute([$id]);
        secure_delete_upload($old->fetchColumn(), $uploadDir);
        $pdo->prepare("DELETE FROM news WHERE id=?")->execute([$id]);
        header('Location: ' . base_url('admin/news.php?deleted=1')); exit;
    }

    /* ── DELETE IMAGE ONLY ── */
    if ($action === 'delete_image') {
        $id  = intval($_POST['id'] ?? 0);
        $old = $pdo->prepare("SELECT image FROM news WHERE id=?");
        $old->execute([$id]);
        secure_delete_upload($old->fetchColumn(), $uploadDir);
        $pdo->prepare("UPDATE news SET image=NULL WHERE id=?")->execute([$id]);
        header('Location: ' . base_url('admin/news.php?edit=' . $id)); exit;
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM news WHERE id=?");
    $stmt->execute([intval($_GET['edit'])]);
    $edit = $stmt->fetch();
}
$articles = $pdo->query("SELECT * FROM news ORDER BY created_at DESC")->fetchAll();
include 'includes/admin_header.php';
?>

<?php if (isset($_GET['saved'])): ?><div class="alert alert-success" style="margin-bottom:16px">✅ Article saved successfully.</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="alert alert-error" style="margin-bottom:16px">🗑️ Article deleted.</div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error" style="margin-bottom:16px"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="admin-form" style="margin-bottom:32px">
  <h3><?= $edit ? 'Edit Article' : 'Add New Article' ?></h3>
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
        <label>Summary (English)</label>
        <textarea name="summary_en"><?= htmlspecialchars($edit['summary_en'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label>Summary (Persian)</label>
        <textarea name="summary_fa" dir="rtl"><?= htmlspecialchars($edit['summary_fa'] ?? '') ?></textarea>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Body Content (English)</label>
        <textarea name="body_en" style="min-height:160px"><?= htmlspecialchars($edit['body_en'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label>Body Content (Persian)</label>
        <textarea name="body_fa" dir="rtl" style="min-height:160px"><?= htmlspecialchars($edit['body_fa'] ?? '') ?></textarea>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Category</label>
        <input type="text" name="category" value="<?= htmlspecialchars($edit['category'] ?? '') ?>" placeholder="news / guide / announcement">
      </div>
      <div class="form-group">
        <label>Featured Image</label>
        <?php if (!empty($edit['image'])): ?>
        <div class="current-image" style="margin-bottom:10px">
          <img src="<?= base_url('uploads/' . htmlspecialchars($edit['image'])) ?>" alt="Current image" style="max-height:70px;border-radius:6px;object-fit:cover">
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
        <span class="file-hint">JPG, PNG, WEBP, GIF, SVG — max 5 MB. Recommended: 900 × 600 px · 3:2. Use 1200 × 630 px for social-sharing images.</span>
      </div>
    </div>

    <div class="form-group">
      <label><input type="checkbox" name="active" value="1" <?= ($edit['active'] ?? 1) ? 'checked' : '' ?>> Published (Active)</label>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn-save">💾 Save Article</button>
      <?php if ($edit): ?>
      <a href="<?= base_url('admin/news.php') ?>" class="btn-cancel">Cancel</a>
      <a href="<?= base_url('news.php?id=' . $edit['id']) ?>" target="_blank" class="btn-sm btn-edit" style="margin-left:auto">👁 Preview</a>
      <?php endif; ?>
    </div>
  </form>
</div>

<div class="table-wrap">
  <div class="table-header">
    <h3>All Articles (<?= count($articles) ?>)</h3>
  </div>
  <table>
    <thead>
      <tr>
        <th>Image</th>
        <th>Title</th>
        <th>Category</th>
        <th>Status</th>
        <th>Date</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($articles as $a): ?>
      <tr>
        <td>
          <?php if ($a['image']): ?>
          <img src="<?= base_url('uploads/' . htmlspecialchars($a['image'])) ?>" alt="" style="height:40px;width:64px;object-fit:cover;border-radius:4px">
          <?php else: ?>
          <span style="color:var(--slate);font-size:.75rem">No image</span>
          <?php endif; ?>
        </td>
        <td style="font-weight:600"><?= htmlspecialchars($a['title_en']) ?></td>
        <td><?= htmlspecialchars($a['category']) ?></td>
        <td><span class="badge <?= $a['active'] ? 'badge-green' : 'badge-red' ?>"><?= $a['active'] ? 'Active' : 'Hidden' ?></span></td>
        <td><?= date('M d, Y', strtotime($a['created_at'])) ?></td>
        <td style="white-space:nowrap">
          <a href="?edit=<?= $a['id'] ?>" class="btn-sm btn-edit">Edit</a>
          <form method="POST" style="display:inline">
            <?= csrf_field() ?>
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
