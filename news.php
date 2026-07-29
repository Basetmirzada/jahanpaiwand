<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/lang.php';

/* ── DETAIL VIEW ── */
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM news WHERE id=? AND active=1");
    $stmt->execute([intval($_GET['id'])]);
    $article = $stmt->fetch();
    if (!$article) { header('Location: ' . base_url('news.php')); exit; }

    $rel = $pdo->prepare("SELECT * FROM news WHERE active=1 AND id!=? ORDER BY created_at DESC LIMIT 3");
    $rel->execute([$article['id']]);
    $related = $rel->fetchAll();

    include 'includes/header.php';
?>

<section class="page-hero" style="position:relative;overflow:hidden">
  <!-- Document deco for news detail -->
  <div class="imm-float imm-boarding"  style="position:absolute;top:22%;right:6%;opacity:.16" aria-hidden="true"></div>
  <div class="page-hero-inner">
    <div class="news-meta" style="justify-content:center;margin-bottom:14px">
      <span class="news-cat"><?= htmlspecialchars($article['category'] ?: 'news') ?></span>
      <span style="color:var(--slate)"><?= date('F d, Y', strtotime($article['created_at'])) ?></span>
    </div>
    <h1 style="max-width:820px;margin:0 auto"><?= htmlspecialchars(t($article, 'title')) ?></h1>
  </div>
</section>

<section class="section">
  <div class="container-sm">
    <a href="<?= base_url('news.php') ?>" class="back-link">
      <?= $lang==='fa' ? '← بازگشت به اخبار' : '← Back to News' ?>
    </a>

    <?php if ($article['image']): ?>
    <div style="border-radius:var(--radius-xl);overflow:hidden;margin-bottom:40px;max-height:480px" class="reveal">
      <img src="<?= base_url('uploads/' . htmlspecialchars($article['image'])) ?>"
           alt="<?= htmlspecialchars(t($article, 'title')) ?>"
           style="width:100%;height:480px;object-fit:cover;display:block"
           loading="lazy"
           data-parallax="0.08">
    </div>
    <?php endif; ?>

    <!-- Summary callout -->
    <?php if (t($article, 'summary')): ?>
    <div style="background:var(--accent-blue);border-left:4px solid var(--blue);border-radius:0 var(--radius) var(--radius) 0;padding:20px 24px;margin-bottom:36px;font-size:1.05rem;color:var(--slate-dark);line-height:1.85;font-style:italic" class="reveal">
      <?= htmlspecialchars(t($article, 'summary')) ?>
    </div>
    <?php endif; ?>

    <div class="detail-body reveal">
      <?= nl2br(htmlspecialchars(t($article, 'body') ?: t($article, 'summary'))) ?>
    </div>

    <!-- Share strip -->
    <div style="margin-top:48px;padding-top:32px;border-top:1px solid var(--border);display:flex;align-items:center;gap:16px;flex-wrap:wrap" class="reveal">
      <span style="font-size:.875rem;font-weight:700;color:var(--navy)"><?= $lang==='fa' ? 'اشتراک‌گذاری:' : 'Share:' ?></span>
      <a href="https://t.me/share/url?url=<?= urlencode(base_url('news.php?id=' . $article['id'])) ?>&text=<?= urlencode(t($article,'title')) ?>"
         target="_blank" rel="noopener"
         class="btn btn-outline btn-sm">Telegram</a>
      <a href="https://wa.me/?text=<?= urlencode(t($article,'title') . ' ' . base_url('news.php?id=' . $article['id'])) ?>"
         target="_blank" rel="noopener"
         class="btn btn-outline btn-sm">WhatsApp</a>
    </div>
  </div>
</section>

<?php if ($related): ?>
<section class="section section-light">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-tag"><?= $lang==='fa' ? 'مقالات مرتبط' : 'Related Articles' ?></span>
      <h2><?= $lang==='fa' ? 'مطالب بیشتر' : 'Read More' ?></h2>
    </div>
    <div class="cards-grid">
      <?php foreach ($related as $i => $r): ?>
      <article class="news-card reveal delay-<?= $i + 1 ?>">
        <div class="news-card-img">
          <?php if ($r['image']): ?>
          <img src="<?= base_url('uploads/' . htmlspecialchars($r['image'])) ?>"
               alt="<?= htmlspecialchars(t($r, 'title')) ?>" loading="lazy">
          <?php else: ?>
          <div class="placeholder" aria-hidden="true">📰</div>
          <?php endif; ?>
        </div>
        <div class="news-card-body">
          <div class="news-meta">
            <span class="news-cat"><?= htmlspecialchars($r['category'] ?: 'news') ?></span>
            <span><?= date('M d, Y', strtotime($r['created_at'])) ?></span>
          </div>
          <h3><?= htmlspecialchars(t($r, 'title')) ?></h3>
          <a href="<?= base_url('news.php?id=' . $r['id']) ?>" class="card-link" style="margin-top:12px">
            <?= $lang==='fa' ? 'ادامه مطلب' : 'Read More' ?> →
          </a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; exit; }

/* ── LIST VIEW ── */
$search = trim($_GET['q']   ?? '');
$cat    = trim($_GET['cat'] ?? '');
$where  = ['active=1'];
$params = [];
if ($search) {
    $where[]  = "(title_en LIKE ? OR title_fa LIKE ? OR summary_en LIKE ? OR summary_fa LIKE ?)";
    $s        = '%' . $search . '%';
    $params   = array_merge($params, [$s, $s, $s, $s]);
}
if ($cat) { $where[] = 'category=?'; $params[] = $cat; }

$sql      = 'SELECT * FROM news WHERE ' . implode(' AND ', $where) . ' ORDER BY created_at DESC';
$stmt     = $pdo->prepare($sql);
$stmt->execute($params);
$articles = $stmt->fetchAll();
$cats     = $pdo->query("SELECT DISTINCT category FROM news WHERE active=1 AND category != '' ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);

include 'includes/header.php';
?>

<section class="page-hero" style="position:relative;overflow:hidden">
  <div class="imm-float imm-boarding" style="position:absolute;top:20%;right:5%;opacity:.18" aria-hidden="true"></div>
  <div class="imm-float imm-passport" style="position:absolute;bottom:22%;left:5%;opacity:.14" aria-hidden="true"></div>
  <div class="page-hero-inner">
    <div class="hero-eyebrow"><?= $lang==='fa' ? 'اخبار' : 'News' ?></div>
    <h1><?= $lang==='fa' ? 'اخبار و مقالات' : 'News & Articles' ?></h1>
    <p><?= $lang==='fa' ? 'آخرین اخبار مهاجرتی و راهنماهای کاربردی' : 'Latest immigration news and practical guides' ?></p>
  </div>
</section>

<section class="section">
  <div class="container">

    <!-- Search + Filter bar -->
    <div style="display:flex;gap:14px;align-items:flex-start;flex-wrap:wrap;margin-bottom:48px;justify-content:center">
      <form method="GET" style="flex:1;min-width:260px;max-width:420px;margin:0" role="search">
        <div class="search-bar">
          <input type="text"
                 id="newsSearch"
                 name="q"
                 placeholder="<?= $lang==='fa' ? 'جستجو در مقالات...' : 'Search articles...' ?>"
                 value="<?= htmlspecialchars($search) ?>"
                 aria-label="<?= $lang==='fa' ? 'جستجو' : 'Search articles' ?>">
          <?php if ($cat): ?>
          <input type="hidden" name="cat" value="<?= htmlspecialchars($cat) ?>">
          <?php endif; ?>
          <button type="submit"><?= $lang==='fa' ? 'جستجو' : 'Search' ?></button>
        </div>
      </form>
      <?php if ($cats): ?>
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <a href="<?= base_url('news.php') ?>"
           class="btn <?= !$cat ? 'btn-primary' : 'btn-outline' ?> btn-sm">
          <?= $lang==='fa' ? 'همه' : 'All' ?>
        </a>
        <?php foreach ($cats as $c): ?>
        <a href="?cat=<?= urlencode($c) ?><?= $search ? '&q=' . urlencode($search) : '' ?>"
           class="btn <?= $cat === $c ? 'btn-primary' : 'btn-outline' ?> btn-sm">
          <?= htmlspecialchars($c) ?>
        </a>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

    <?php if (empty($articles)): ?>
    <div style="text-align:center;padding:80px 20px;color:var(--slate-dark)">
      <div style="font-size:4rem;margin-bottom:16px" aria-hidden="true">🔍</div>
      <h3 style="color:var(--navy);margin-bottom:12px">
        <?= $lang==='fa' ? 'مقاله‌ای یافت نشد' : 'No articles found' ?>
      </h3>
      <p style="margin-bottom:28px">
        <?= $lang==='fa' ? 'عبارت جستجو را تغییر دهید' : 'Try a different search term' ?>
      </p>
      <a href="<?= base_url('news.php') ?>" class="btn btn-primary">
        <?= $lang==='fa' ? 'همه مقالات' : 'All Articles' ?>
      </a>
    </div>
    <?php else: ?>
    <div class="cards-grid">
      <?php foreach ($articles as $i => $n): ?>
      <article class="news-card reveal delay-<?= ($i % 3) + 1 ?>">
        <div class="news-card-img">
          <?php if ($n['image']): ?>
          <img src="<?= base_url('uploads/' . htmlspecialchars($n['image'])) ?>"
               alt="<?= htmlspecialchars(t($n, 'title')) ?>" loading="lazy">
          <?php else: ?>
          <div class="placeholder" aria-hidden="true">📰</div>
          <?php endif; ?>
        </div>
        <div class="news-card-body">
          <div class="news-meta">
            <span class="news-cat"><?= htmlspecialchars($n['category'] ?: 'news') ?></span>
            <span><?= date('M d, Y', strtotime($n['created_at'])) ?></span>
          </div>
          <h3><?= htmlspecialchars(t($n, 'title')) ?></h3>
          <p><?= htmlspecialchars(mb_substr(t($n, 'summary'), 0, 120)) ?>…</p>
          <a href="<?= base_url('news.php?id=' . $n['id']) ?>" class="card-link" style="margin-top:14px">
            <?= $lang==='fa' ? 'ادامه مطلب' : 'Read More' ?> →
          </a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
