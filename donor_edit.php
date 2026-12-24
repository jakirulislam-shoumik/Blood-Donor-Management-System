<?php
require_once __DIR__ . '/includes/helpers.php';

$user  = require_login();
$id    = (int) ($_GET['id'] ?? 0);
$donor = $id > 0 ? find_donor($id) : null;

if ($donor === null) {
    abort(404, 'Donor record not found.');
}
if (!can_manage($donor, $user)) {
    abort(403, 'You can only edit records that you added yourself.');
}

$groups   = blood_groups();
$groupIds = array_map('intval', array_column($groups, 'id'));
$errors   = [];
$data     = [
    'full_name'          => $donor['full_name'],
    'blood_group_id'     => (int) $donor['blood_group_id'],
    'phone'              => $donor['phone'],
    'city'               => $donor['city'],
    'last_donation_date' => $donor['last_donation_date'] ?? '',
    'is_available'       => (int) $donor['is_available'],
    'notes'              => $donor['notes'] ?? '',
];

// ---- UPDATE ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    [$data, $errors] = validate_donor($_POST, $groupIds);

    if (!$errors) {
        $st = db()->prepare(
            'UPDATE donors
                SET blood_group_id = ?, full_name = ?, phone = ?, city = ?,
                    last_donation_date = ?, is_available = ?, notes = ?, updated_at = CURRENT_TIMESTAMP
              WHERE id = ?'
        );
        $st->execute([
            $data['blood_group_id'],
            $data['full_name'],
            $data['phone'],
            $data['city'],
            $data['last_donation_date'] !== '' ? $data['last_donation_date'] : null,
            $data['is_available'],
            $data['notes'] !== '' ? $data['notes'] : null,
            $id,
        ]);
        flash('success', 'Donor record updated.');
        redirect('dashboard.php');
    }
}

$pageTitle   = 'Edit donor';
$heading     = 'Edit donor';
$formAction  = 'donor_edit.php?id=' . $id;
$submitLabel = 'Update donor';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/donor_form.php';
require __DIR__ . '/includes/footer.php';
