<?php
/*
File untuk konfigurasi koneksi database.
*/

// Detail koneksi database
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'ppdb2');

// Mencoba terhubung ke database
$mysqli = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Cek koneksi
if($mysqli === false){
    die("ERROR: Could not connect. " . $mysqli->connect_error);
}
?>