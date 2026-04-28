<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "lspr-parfum";

$conn = new mysqli($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . $conn->connect_error());
}
?>