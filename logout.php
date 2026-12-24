<?php
require_once __DIR__ . '/includes/helpers.php';

// লগআউট শুধু POST + CSRF টোকেনসহ (অন্য সাইট থেকে জোর করে লগআউট করানো ঠেকাতে)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $_SESSION = [];
    session_regenerate_id(true);
    flash('success', 'You have been logged out.');
    redirect('login.php');
}

redirect('index.php');
