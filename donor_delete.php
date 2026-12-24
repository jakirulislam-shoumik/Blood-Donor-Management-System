<?php
require_once __DIR__ . '/includes/helpers.php';

$user = require_login();

// ---- DELETE: শুধু POST + CSRF (লিংকে ক্লিক করে ডিলিট করা যাবে না) ----
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dashboard.php');
}
csrf_check();

$id    = (int) ($_POST['id'] ?? 0);
$donor = $id > 0 ? find_donor($id) : null;

if ($donor === null) {
    abort(404, 'Donor record not found.');
}
if (!can_manage($donor, $user)) {
    abort(403, 'You can only delete records that you added yourself.');
}

$st = db()->prepare('DELETE FROM donors WHERE id = ?');
$st->execute([$id]);

flash('success', 'Donor "' . $donor['full_name'] . '" was deleted.');
redirect('dashboard.php');
