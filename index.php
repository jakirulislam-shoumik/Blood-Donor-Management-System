<?php
require_once __DIR__ . '/includes/helpers.php';

$user   = current_user();
$groups = blood_groups();

// ---- ফিল্টার (GET) ----
$q             = trim((string) ($_GET['q'] ?? ''));
$bg            = (int) ($_GET['bg'] ?? 0);
$onlyAvailable = isset($_GET['available']);
$page          = max(1, (int) ($_GET['page'] ?? 1));
$perPage       = 9;

$where  = [];
$params = [];
if ($q !== '') {
    $where[]  = '(d.full_name LIKE ? OR d.city LIKE ?)';
    $params[] = '%' . $q . '%';
    $params[] = '%' . $q . '%';
}
if ($bg > 0) {
    $where[]  = 'd.blood_group_id = ?';
    $params[] = $bg;
}
if ($onlyAvailable) {
    $where[] = 'd.is_available = 1';
}
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// ---- মোট রেকর্ড + পেজিনেশন ----
$st = db()->prepare("SELECT COUNT(*) FROM donors d $whereSql");
$st->execute($params);
$total  = (int) $st->fetchColumn();
$pages  = max(1, (int) ceil($total / $perPage));
$page   = min($page, $pages);
$offset = ($page - 1) * $perPage;

// ---- READ: ডোনার তালিকা ----
$st = db()->prepare(
    "SELECT d.*, g.name AS blood_group
       FROM donors d
       JOIN blood_groups g ON g.id = d.blood_group_id
       $whereSql
   ORDER BY d.created_at DESC, d.id DESC
      LIMIT $perPage OFFSET $offset"
);
$st->execute($params);
$donors = $st->fetchAll();

// ---- হিরো সেকশনের পরিসংখ্যান ----
$stats = db()->query(
    'SELECT COUNT(*) AS total,
            SUM(CASE WHEN is_available = 1 THEN 1 ELSE 0 END) AS available,
            COUNT(DISTINCT city) AS cities
       FROM donors'
)->fetch();

function page_url(int $p): string
{
    $query = $_GET;
    $query['page'] = $p;
    return 'index.php?' . http_build_query($query);
}

$pageTitle = 'Find blood donors';
require __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div>
    <p class="eyebrow">Community blood directory</p>
    <h1>Find a blood donor,<br>when every minute counts.</h1>
    <p class="lead">Search donors by blood group and city. Register to add donors, keep your records up to date, and see contact numbers.</p>
    <?php if (!$user): ?>
      <p class="hero-actions">
        <a class="btn" href="register.php">Create free account</a>
        <a class="btn btn-outline" href="login.php">Log in</a>
      </p>
    <?php else: ?>
      <p class="hero-actions"><a class="btn" href="donor_add.php">+ Add a donor</a></p>
    <?php endif; ?>
  </div>
  <dl class="hero-stats">
    <div><dt>Registered donors</dt><dd><?= (int) $stats['total'] ?></dd></div>
    <div><dt>Marked available</dt><dd><?= (int) $stats['available'] ?></dd></div>
    <div><dt>Cities covered</dt><dd><?= (int) $stats['cities'] ?></dd></div>
  </dl>
</section>

<form class="filters card" method="get" action="index.php">
  <div class="field">
    <label for="q">Name or city</label>
    <input type="search" id="q" name="q" value="<?= e($q) ?>" placeholder="e.g. Dhaka">
  </div>
  <div class="field">
    <label for="bg">Blood group</label>
    <select id="bg" name="bg">
      <option value="0">All groups</option>
      <?php foreach ($groups as $g): ?>
        <option value="<?= (int) $g['id'] ?>"<?= $bg === (int) $g['id'] ? ' selected' : '' ?>><?= e($g['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <label class="checkbox">
    <input type="checkbox" name="available" value="1"<?= $onlyAvailable ? ' checked' : '' ?>>
    <span>Available only</span>
  </label>
  <div class="filter-actions">
    <button class="btn" type="submit">Search</button>
    <?php if ($q !== '' || $bg > 0 || $onlyAvailable): ?>
      <a class="btn btn-outline" href="index.php">Reset</a>
    <?php endif; ?>
  </div>
</form>

<p class="result-count"><?= $total ?> donor<?= $total === 1 ? '' : 's' ?> found</p>

<?php if (!$donors): ?>
  <div class="card empty">
    <p>No donors match your search.</p>
    <a class="btn btn-outline" href="index.php">Clear filters</a>
  </div>
<?php else: ?>
  <div class="grid">
    <?php foreach ($donors as $d): [$label, $cls] = donor_status($d); ?>
      <article class="donor-card">
        <div class="donor-top">
          <span class="bg-badge" aria-label="Blood group <?= e($d['blood_group']) ?>"><?= e($d['blood_group']) ?></span>
          <div>
            <h3><a href="donor_view.php?id=<?= (int) $d['id'] ?>"><?= e($d['full_name']) ?></a></h3>
            <p class="muted"><?= e($d['city']) ?></p>
          </div>
        </div>
        <p><span class="status <?= e($cls) ?>"><?= e($label) ?></span></p>
        <dl class="meta">
          <div><dt>Last donated</dt><dd><?= e(fmt_date($d['last_donation_date'])) ?></dd></div>
          <div>
            <dt>Phone</dt>
            <dd>
              <?php if ($user): ?>
                <a href="tel:<?= e($d['phone']) ?>"><?= e($d['phone']) ?></a>
              <?php else: ?>
                <span class="masked" title="Log in to see phone numbers"><?= e(mask_phone($d['phone'])) ?></span>
              <?php endif; ?>
            </dd>
          </div>
        </dl>
        <div class="card-actions">
          <a class="btn btn-outline btn-sm" href="donor_view.php?id=<?= (int) $d['id'] ?>">Details</a>
          <?php if (can_manage($d, $user)): ?>
            <a class="btn btn-outline btn-sm" href="donor_edit.php?id=<?= (int) $d['id'] ?>">Edit</a>
          <?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>

  <?php if ($pages > 1): ?>
    <nav class="pagination" aria-label="Pagination">
      <?php if ($page > 1): ?><a class="btn btn-outline btn-sm" href="<?= e(page_url($page - 1)) ?>">&larr; Prev</a><?php endif; ?>
      <span>Page <?= $page ?> of <?= $pages ?></span>
      <?php if ($page < $pages): ?><a class="btn btn-outline btn-sm" href="<?= e(page_url($page + 1)) ?>">Next &rarr;</a><?php endif; ?>
    </nav>
  <?php endif; ?>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
