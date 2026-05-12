<?php 
$host = "localhost";
$username = "root";
$password = "";
$database = "praktikum_login";

$conn = mysqli_connect($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}