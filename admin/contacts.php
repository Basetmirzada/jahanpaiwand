<?php
session_start();
require_once '../includes/db.php';
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF protection
    csrf_verify();

    $action = $_POST['action'] ?? '';
    $id     = intval($_POST['id'] ?? 0);
    if ($action === 'delete' && $id) {
        $pdo->prepare("DELETE FROM contacts WHERE id=?")->execute([$id]);
        header('Location: ' . base_url('admin/contacts.php?deleted=1')); exit;
    }
    if ($action === 'read' && $id) {
        $pdo->prepare("UPDATE contacts SET is_read=1 WHERE id=?")->execute([$id]);
        header('Location: ' . base_url('admin/contacts.php#msg-' . $id)); exit;
    }
    if ($action === 'unread' && $id) {
        $pdo->prepare("UPDATE contacts SET is_read=0 WHERE id=?")->execute([$id]);
        header('Location: ' . base_url('admin/contacts.php#msg-' . $id)); exit;
    }
    header('Location: ' . base_url('admin/contacts.php')); exit;
}

$filter  = $_GET['filter'] ?? 'all';      // all | new | read
$where   = match($filter) {
    'new'  => 'WHERE is_read=0',
    'read' => 'WHERE is_read=1',
    default=> '',
};
$contacts  = $pdo->query("SELECT * FROM contacts $where ORDER BY created_at DESC")->fetchAll();
$totalNew  = $pdo->query("SELECT COUNT(*) FROM contacts WHERE is_read=0")->fetchColumn();
$totalAll  = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();

include 'includes/admin_header.php';
?>

<?php if (isset($_GET['deleted'])): ?>
<div class="alert alert-error" style="margin-bottom:16px">🗑️ Message deleted.</div>
<?php endif; ?>

<!-- Filter bar -->
<div style="display:flex;gap:10px;margin-bottom:24px;flex-wrap:wrap;align-items:center">
  <a href="?filter=all"  class="btn-sm <?= $filter==='all'  ? 'btn-save'   : 'btn-edit' ?>">All (<?= $totalAll ?>)</a>
  <a href="?filter=new"  class="btn-sm <?= $filter==='new'  ? 'btn-save'   : 'btn-edit' ?>">New / Unread (<?= $totalNew ?>)</a>
  <a href="?filter=read" class="btn-sm <?= $filter==='read' ? 'btn-save'   : 'btn-edit' ?>">Read</a>
</div>

<?php if (empty($contacts)): ?>
<div style="text-align:center;padding:80px;color:var(--slate)">
  <div style="font-size:3rem;margin-bottom:12px">📭</div>
  <p>No messages found.</p>
</div>
<?php else: ?>

<!-- Card-style messages — each is expandable -->
<div style="display:flex;flex-direction:column;gap:16px">
  <?php foreach ($contacts as $c): ?>
  <div id="msg-<?= $c['id'] ?>"
       style="background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow);border-left:4px solid <?= $c['is_read'] ? 'var(--border)' : 'var(--blue)' ?>;overflow:hidden">

    <!-- Message Header (always visible) -->
    <div style="display:grid;grid-template-columns:1fr auto;gap:16px;padding:18px 24px;align-items:start">
      <div>
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:6px">
          <?php if (!$c['is_read']): ?>
          <span class="badge badge-blue" style="background:rgba(5,48,140,.1);color:var(--blue)">● New</span>
          <?php else: ?>
          <span class="badge" style="background:var(--chalk);color:var(--slate-dark)">Read</span>
          <?php endif; ?>
          <strong style="color:var(--navy);font-size:.95rem"><?= htmlspecialchars($c['name']) ?></strong>
          <span style="color:var(--slate);font-size:.8rem"><?= htmlspecialchars($c['email']) ?></span>
          <?php if ($c['phone']): ?>
          <span style="color:var(--slate);font-size:.8rem">📞 <?= htmlspecialchars($c['phone']) ?></span>
          <?php endif; ?>
          <?php if ($c['country']): ?>
          <span style="background:var(--chalk);color:var(--slate-dark);padding:2px 8px;border-radius:4px;font-size:.75rem">🌍 <?= htmlspecialchars($c['country']) ?></span>
          <?php endif; ?>
        </div>
        <!-- Message preview (truncated) -->
        <p style="color:var(--slate-dark);font-size:.875rem;line-height:1.6;margin-bottom:0">
          <?= htmlspecialchars(mb_substr($c['message'], 0, 180)) ?><?= mb_strlen($c['message']) > 180 ? '…' : '' ?>
        </p>
      </div>
      <div style="text-align:right;min-width:130px">
        <div style="color:var(--slate);font-size:.75rem;margin-bottom:10px">
          <?= date('M d, Y', strtotime($c['created_at'])) ?><br>
          <?= date('H:i', strtotime($c['created_at'])) ?>
        </div>
      </div>
    </div>

    <!-- Full message (shown if long) -->
    <?php if (mb_strlen($c['message']) > 180): ?>
    <div style="padding:0 24px 16px">
      <details style="cursor:pointer">
        <summary style="font-size:.8rem;color:var(--blue);font-weight:600;list-style:none;display:inline-flex;align-items:center;gap:4px">
          ▼ Show full message
        </summary>
        <div style="margin-top:12px;padding:16px;background:var(--bg);border-radius:var(--radius);font-size:.875rem;color:var(--slate-dark);line-height:1.8;white-space:pre-wrap">
          <?= htmlspecialchars($c['message']) ?>
        </div>
      </details>
    </div>
    <?php endif; ?>

    <!-- Action buttons -->
    <div style="padding:12px 24px 16px;display:flex;gap:8px;flex-wrap:wrap;border-top:1px solid var(--border)">
      <!-- Reply by email -->
      <a href="mailto:<?= htmlspecialchars($c['email']) ?>?subject=Re: Your inquiry — JahanPaiwand&body=Dear <?= urlencode($c['name']) ?>,"
         class="btn-sm btn-edit">✉️ Reply</a>

      <!-- Mark read/unread toggle -->
      <form method="POST" style="margin:0">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="<?= $c['is_read'] ? 'unread' : 'read' ?>">
        <input type="hidden" name="id" value="<?= $c['id'] ?>">
        <button type="submit" class="btn-sm btn-edit">
          <?= $c['is_read'] ? '🔵 Mark Unread' : '✅ Mark Read' ?>
        </button>
      </form>

      <!-- Delete -->
      <form method="POST" style="margin:0">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="id" value="<?= $c['id'] ?>">
        <button type="submit" class="btn-sm btn-delete confirm-delete">🗑️ Delete</button>
      </form>
    </div>

  </div>
  <?php endforeach; ?>
</div>

<?php endif; ?>

<?php include 'includes/admin_footer.php'; ?>
