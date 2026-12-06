<?php
session_start();
require_once '../includes/db.php';
require_once 'includes/auth.php';

$counts = [
    'news'     => $pdo->query("SELECT COUNT(*) FROM news")->fetchColumn(),
    'services' => $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn(),
    'countries'=> $pdo->query("SELECT COUNT(*) FROM countries")->fetchColumn(),
    'contacts' => $pdo->query("SELECT COUNT(*) FROM contacts WHERE is_read=0")->fetchColumn(),
];
$counts['ai_usage'] = 0;
try {
    $counts['ai_usage'] = (int)$pdo->query("SELECT COUNT(*) FROM ai_usage")->fetchColumn();
} catch (Throwable) {}
$recentContacts = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5")->fetchAll();
include 'includes/admin_header.php';
?>
<div class="stats-grid">
  <div class="stat-card"><div class="stat-card-icon blue">📰</div><div class="stat-card-info"><h3><?= $counts['news'] ?></h3><p>News Articles</p></div></div>
  <div class="stat-card"><div class="stat-card-icon green">⚙️</div><div class="stat-card-info"><h3><?= $counts['services'] ?></h3><p>Services</p></div></div>
  <div class="stat-card"><div class="stat-card-icon gold">🌍</div><div class="stat-card-info"><h3><?= $counts['countries'] ?></h3><p>Countries</p></div></div>
  <div class="stat-card"><div class="stat-card-icon red">📬</div><div class="stat-card-info"><h3><?= $counts['contacts'] ?></h3><p>Unread Messages</p></div></div>
  <div class="stat-card"><div class="stat-card-icon blue">AI</div><div class="stat-card-info"><h3><?= $counts['ai_usage'] ?></h3><p>AI Requests</p></div></div>
</div>

<div class="table-wrap">
  <div class="table-header">
    <h3>Recent Contact Submissions</h3>
    <a href="<?= base_url('admin/contacts.php') ?>" class="btn-add">View All</a>
  </div>
  <table>
    <thead><tr><th>Name</th><th>Email</th><th>Country</th><th>Date</th><th>Status</th></tr></thead>
    <tbody>
      <?php foreach ($recentContacts as $c): ?>
      <tr>
        <td><?= htmlspecialchars($c['name']) ?></td>
        <td><?= htmlspecialchars($c['email']) ?></td>
        <td><?= htmlspecialchars($c['country']) ?></td>
        <td><?= date('M d, Y', strtotime($c['created_at'])) ?></td>
        <td><span class="badge <?= $c['is_read']?'badge-green':'badge-red' ?>"><?= $c['is_read']?'Read':'New' ?></span></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include 'includes/admin_footer.php'; ?>
