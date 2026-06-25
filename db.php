<?php
// ── Database Configuration ──
// Place this file in your project ROOT (same level as index.php)
// Your admin/ folder sits inside the root

define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Change to your DB username
define('DB_PASS', '');           // Change to your DB password
define('DB_NAME', 'zoo'); // Change to your DB name

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die('<div style="font-family:sans-serif;padding:40px;color:#c62828;background:#fce4ec;border-radius:8px;margin:40px auto;max-width:500px">
        <h2>⚠ Database Connection Failed</h2>
        <p>' . mysqli_connect_error() . '</p>
        <p style="font-size:13px;color:#555">Check your credentials in <code>db.php</code></p>
    </div>');
}

mysqli_set_charset($conn, 'utf8mb4');