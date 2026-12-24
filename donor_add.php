<?php
require_once __DIR__ . '/includes/helpers.php';

$user     = require_login();
$groups   = blood_groups();
$groupIds = array_map('intval', array_column($groups, 'id'));

$errors = [];
$data   = [
    'full_name' => '', 'blood_group_id' => 0, 'phone' => '', 'city' => '',
    'last_donation_date' => '', 'is_available' => 1, 'notes' => '',
];

// ---- CREATE ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    [$data, $errors] = validate_donor($_POST, $groupIds);

    if (!$errors) {
        $st = db()->prepare(
            'INSERT INTO donors (user_id, blood_group_id, full_name, phone, city, last_donation_date, is_available, notes)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $st->execute([
            $user['id'],
            $data['blood_group_id'],
            $data['full_name'],
            $data['phone'],
            $data['city'],
            $data['last_donation_date'] !== '' ? $data['last_donation_date'] : null,
            $data['is_available'],
            $data['notes'] !== '' ? $data['notes'] : null,
        ]);
        flash('success', 'Donor "' . $data['full_name'] . '" was added.');
        redirect('dashboard.php');
    }
}

$pageTitle    = 'Add donor';
$heading      = 'Add a new donor';
$formAction   = 'donor_add.php';
$submitLabel  = 'Save donor';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/donor_form.php';
require __DIR__ . '/includes/footer.php';
