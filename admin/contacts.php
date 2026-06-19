<?php
session_start();
require_once '../includes/db.php';
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $pdo->prepare("DELETE FROM contacts WHERE id=?")->execute([intval($_POST['id'])]);
    }
    if ($action === 'read') {
        $pdo->prepare("UPDATE contacts SET is_read=1 WHERE id=?")->execute([intval($_POST['id'])]);
    }
    header('Location: '.base_url('admin/contacts.php')); exit;
}

$contacts = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC")->fetchAll();
include 'includes/admin_header.php';
?>
<div class="table-wrap">
  <div class="table-header"><h3>Contact Submissions (<?= count($contacts) ?>)</h3></div>
  <table>
    <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Country</th><th>Message</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($contacts as $c): ?>
      <tr>
        <td><?= htmlspecialchars($c['name']) ?></td>
        <td><?= htmlspecialchars($c['email']) ?></td>
        <td><?= htmlspecialchars($c['phone']) ?></td>
        <td><?= htmlspecialchars($c['country']) ?></td>
        <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="<?= htmlspecialchars($c['message']) ?>"><?= htmlspecialchars(mb_substr($c['message'],0,60)) ?>...</td>
        <td><?= date('M d, Y', strtotime($c['created_at'])) ?></td>
        <td><span class="badge <?= $c['is_read']?'badge-green':'badge-red' ?>"><?= $c['is_read']?'Read':'New' ?></span></td>
        <td>
          <?php if (!$c['is_read']): ?>
          <form method="POST" style="display:inline">
            <input type="hidden" name="action" value="read">
            <input type="hidden" name="id" value="<?= $c['id'] ?>">
            <button type="submit" class="btn-sm btn-edit">Mark Read</button>
          </form>
          <?php endif; ?>
          <form method="POST" style="display:inline">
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
