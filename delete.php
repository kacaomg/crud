<?php
include "db.php";

$id = $_GET['id'];

$conn->query("UPDATE students SET deleted = 1 WHERE id=$id");

header("Location: index.php");
?>