<?php
$conn = new mysqli("127.0.0.1", "root", "", "crud_app", 3307);

if ($conn->connect_error) {
    die("Chyba připojení: " . $conn->connect_error);
}
?>