<?php
include "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$age = $_POST['age'];

$conn->query("INSERT INTO students (name, email, age) VALUES ('$name', '$email', '$age')");

header("Location: index.php");
?>