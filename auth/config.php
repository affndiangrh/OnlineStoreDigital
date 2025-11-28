<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "taka";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// config.php
if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/taka/');
}
