<?php
require_once __DIR__ . '/includes/helpers.php';

$user    = require_login();
$isAdmin = $user['role'] === 'admin';

// admin সব রেকর্ড দেখে; সাধারণ ইউজার শুধু নিজের
$scope  = $isAdmin ? '' : 'WHERE d.user_id = ?';
$params = $isAdmin ? [] : [$user['id']];

$st = db()->prepare(
    "SELECT d.*, g.name AS blood_group, u.name AS owner_name
       FROM donors d
       JOIN blood_groups g ON g.id = d.blood_group_id
       JOIN users u        ON u.id = d.user_id
       $scope
   ORDER BY d.created_at DESC, d.id DESC"
);
$st->execute($params);
$donors = $st->fetchAll();

$total     = count($donors);
$available = count(array_filter($donors, static fn(array $d): bool => donor_status($d)[1] === 'ok'));

// গ্রুপ অনুযায়ী গণনা (LEFT JOIN: ডোনার না থাকলেও গ্রুপটি দেখাবে)
$st = db()->prepare(
    'SELECT g.name, COUNT(d.id) AS total
       FROM blood_groups g
       LEFT JOIN donors d ON d.blood_group_id = g.id' . ($isAdmin ? '' : ' AND d.user_id = ?') . '
   GROUP BY g.id, g.name
   ORDER BY g.id'
);
$st->execute($params);
$byGroup = $st->fetchAll();

$usersCount = $isAdmin ? (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn() : 0;

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>

<div class="page-head">
  <div>
    <h1>Dashboard</h1>
    <p class="muted">
      <?= $isAdmin ? 'You are an administrator and can manage every record.' : 'Records you have added.' ?>
    </p>
  </div>
  <a class="btn" href="donor_add.php">+ Add donor</a>
</div>

<section class="stat-row">
  <div class="stat"><span class="num"><?= $total ?></span><span class="lbl"><?= $isAdmin ? 'All donor records' : 'My donor records' ?></span></div>
  <div class="stat"><span class="num"><?= $available ?></span><span class="lbl">Ready to donate now</span></div>
  <?php if ($isAdmin): ?>
    <div class="stat"><span class="num"><?= $usersCount ?></span><span class="lbl">Registered users</span></div>
  <?php endif; ?>
</section>

<section class="card">
  <h2>By blood group</h2>
  <ul class="chips">
    <?php foreach ($byGroup as $row): ?>
      <li class="<?= (int) $row['total'] === 0 ? 'zero' : '' ?>"><strong><?= e($row['name']) ?></strong> <?= (int) $row['total'] ?></li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="card">
  <h2><?= $isAdmin ? 'All donor records' : 'My donor records' ?></h2>

  <?php if (!$donors): ?>
    <div class="empty">
      <p>You haven't added any donors yet.</p>
      <a class="btn" href="donor_add.php">Add your first donor</a>
    </div>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Name</th><th>Group</th><th>City</th><th>Phone</th><th>Last donated</th><th>Status</th>
            <?php if ($isAdmin): ?><th>Added by</th><?php endif; ?>
            <th class="right">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($donors as $d): [$label, $cls] = donor_status($d); ?>
            <tr>
              <td data-label="Name"><a href="donor_view.php?id=<?= (int) $d['id'] ?>"><?= e($d['full_name']) ?></a></td>
              <td data-label="Group"><span class="bg-pill"><?= e($d['blood_group']) ?></span></td>
              <td data-label="City"><?= e($d['city']) ?></td>
              <td data-label="Phone"><?= e($d['phone']) ?></td>
              <td data-label="Last donated"><?= e(fmt_date($d['last_donation_date'])) ?></td>
              <td data-label="Status"><span class="status <?= e($cls) ?>"><?= e($label) ?></span></td>
              <?php if ($isAdmin): ?><td data-label="Added by"><?= e($d['owner_name']) ?></td><?php endif; ?>
              <td class="right row-actions">
                <a class="btn btn-outline btn-sm" href="donor_edit.php?id=<?= (int) $d['id'] ?>">Edit</a>
                <form method="post" action="donor_delete.php" class="inline"
                      data-confirm="<?= e('Delete the record for ' . $d['full_name'] . '? This cannot be undone.') ?>">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= (int) $d['id'] ?>">
                  <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
