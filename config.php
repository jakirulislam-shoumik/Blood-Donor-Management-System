<?php
/**
 * অ্যাপ কনফিগারেশন।
 * XAMPP/WAMP ব্যবহার করলে সাধারণত কিছু বদলাতে হয় না (user = root, password খালি)।
 */
return [
    'app_name'           => 'LifeDrop',
    'debug'              => true,   // সাবমিশনের আগে false করে দিও: তখন ডাটাবেস এররের বিস্তারিত দেখাবে না
    'donation_gap_days'  => 120,    // রক্তদানের পর পরবর্তী দানের আগে বিশ্রামের দিন

    'db' => [
        // 'mysql' = XAMPP/WAMP (প্রধান)   |   'sqlite' = শুধু দ্রুত টেস্ট (কোনো সার্ভার লাগে না)
        'driver'      => getenv('LIFEDROP_DB_DRIVER') ?: 'mysql',
        'host'        => '127.0.0.1',
        'port'        => 3306,
        'name'        => 'blood_donor_db',
        'user'        => 'root',
        'pass'        => '',
        'sqlite_path' => getenv('LIFEDROP_SQLITE_PATH') ?: __DIR__ . '/database/app.sqlite',
    ],
];
