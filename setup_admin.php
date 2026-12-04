<?php
/*
  setup_admin.php - run ONCE locally, then DELETE this file.
  Creates the marker's account (admin / admin) with a hashed password.
  Run it before exporting the final SQL so the admin row is included.
*/
require_once 'settings.php';   // defines $host, $user, $password, $database
$conn = @mysqli_connect($host, $user, $password, $database);
if (!$conn) {
    exit('Database connection failed.');
}
mysqli_set_charset($conn, 'utf8mb4');

$username = 'admin';
$hash     = password_hash('admin', PASSWORD_DEFAULT);

$stmt = mysqli_prepare($conn, 'SELECT user_id FROM users WHERE username = ?');
mysqli_stmt_bind_param($stmt, 's', $username);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    echo 'Admin account already exists. Delete this file.';
} else {
    $ins = mysqli_prepare($conn, 'INSERT INTO users (username, password_hash) VALUES (?, ?)');
    mysqli_stmt_bind_param($ins, 'ss', $username, $hash);
    echo mysqli_stmt_execute($ins)
        ? 'Admin account created. Now DELETE this file.'
        : 'Could not create the admin account. Check that the users table exists.';
    mysqli_stmt_close($ins);
}
mysqli_stmt_close($stmt);
mysqli_close($conn);
