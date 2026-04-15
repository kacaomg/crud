<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Students CRUD</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background-color: #ffe6f0;
    }

    .btn-primary {
        background-color: #ff4da6;
        border-color: #ff4da6;
    }

    .btn-primary:hover {
        background-color: #e60073;
        border-color: #e60073;
    }

    .btn-success {
        background-color: #ff66b3;
        border-color: #ff66b3;
    }

    .btn-success:hover {
        background-color: #e60073;
        border-color: #e60073;
    }

    .btn-danger {
        background-color: #ff3385;
        border-color: #ff3385;
    }

    .btn-danger:hover {
        background-color: #cc0066;
        border-color: #cc0066;
    }

    h2 {
        color: #cc0066;
        font-weight: bold;
    }

    .table {
        background-color: white;
    }
</style>
</head>

<body class="container mt-4">

<h2 class="mb-3">Seznam studentů</h2>

<a href="create.php" class="btn btn-success mb-3">+ Přidat studenta</a>

<table class="table table-striped table-bordered">
    <tr>
        <th>ID</th>
        <th>Jméno</th>
        <th>Email</th>
        <th>Věk</th>
        <th>Akce</th>
    </tr>

<?php
$result = $conn->query("SELECT * FROM students WHERE deleted = 0");

while ($row = $result->fetch_assoc()) {
    echo "
    <tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['email']}</td>
        <td>{$row['age']}</td>
        <td>
            <a href='edit.php?id={$row['id']}' class='btn btn-primary btn-sm'>Upravit</a>
            <a href='delete.php?id={$row['id']}' class='btn btn-danger btn-sm'>Smazat</a>
        </td>
    </tr>";
}
?>

</table>

</body>
</html>