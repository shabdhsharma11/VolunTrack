<?php
$host = getenv('DB_HOST') ?: 'mysql-3648f161-shabdhbagda-4e24.h.aivencloud.com';
$user = getenv('DB_USER') ?: 'avnadmin';
$password = getenv('DB_PASS') ?: 'YOUR_AIVEN_PASSWORD'; // Put your actual Aiven password here for local testing
$database = getenv('DB_NAME') ?: 'defaultdb';
$port = getenv('DB_PORT') ?: 14668;

$conn = mysqli_init();
mysqli_options($conn, MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, false);

if (!mysqli_real_connect($conn, $host, $user, $password, $database, $port, NULL, MYSQLI_CLIENT_SSL)) {
    die("Connection failed: " . mysqli_connect_error());
}
?>