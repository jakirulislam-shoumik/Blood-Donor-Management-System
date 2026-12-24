<?php
require_once __DIR__ . '/includes/helpers.php';

$user  = current_user();
$id    = (int) ($_GET['id'] ?? 0);
$donor = $id > 0 ? find_donor($id) : null;

if ($donor === null) {
    abort(404, 'Donor record not found.');
}

[$label, $cls] = donor_status($donor);

$pageTitle = $donor['full_name'];
require __DIR__ . '/includes/header.php';
?>

<p class="crumbs"><a href="index.php">&larr; Back to donors</a></p>

<section class="card detail">
  <div class="detail-head">
    <span class="bg-badge xl"><?= e($donor['blood_group']) ?></span>
    <div>
      <h1><?= e($donor['full_name']) ?></h1>
      <p class="muted"><?= e($donor['city']) ?></p>
      <p><span class="status <?= e($cls) ?>"><?= e($label) ?></span></p>
    </div>
  </div>

  <dl class="detail-list">
    <div>
      <dt>Phone</dt>
      <dd>
        <?php if ($user): ?>
          <a href="tel:<?= e($donor['phone']) ?>"><?= e($donor['phone']) ?></a>
        <?php else: ?>
          <span class="masked"><?= e(mask_phone($donor['phone'])) ?></span>
          &middot; <a href="login.php?next=<?= e(urlencode('donor_view.php?id=' . $id)) ?>">Log in</a> to see the full number
        <?php endif; ?>
      </dd>
    </div>
    <div><dt>Last donated</dt><dd><?= e(fmt_date($donor['last_donation_date'])) ?></dd></div>
    <div><dt>Notes</dt><dd><?= $donor['notes'] ? nl2br(e($donor['notes'])) : '—' ?></dd></div>
    <div><dt>Added by</dt><dd><?= e($donor['owner_name']) ?> on <?= e(fmt_date(substr((string) $donor['created_at'], 0, 10))) ?></dd></div>
  </dl>

  <?php if (can_manage($donor, $user)): ?>
    <div class="actions">
      <a class="btn" href="donor_edit.php?id=<?= $id ?>">Edit</a>
      <form method="post" action="donor_delete.php" class="inline"
            data-confirm="<?= e('Delete the record for ' . $donor['full_name'] . '? This cannot be undone.') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <button class="btn btn-danger" type="submit">Delete</button>
      </form>
    </div>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
