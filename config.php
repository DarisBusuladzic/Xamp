<?php
$conn = new mysqli("localhost", "root", "", "php_mysql_backend");

if ($conn->connect_error) {
    die("Konekcija neuspješna: " . $conn->connect_error);
}
?>