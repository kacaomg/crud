<!DOCTYPE html>
<html>
<head>
    <title>Vytvořit studenta</title>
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

<h2>Nový student</h2>

<form method="POST" action="store.php">

    <div class="mb-2">
        <input type="text" name="name" class="form-control" placeholder="Jméno" required>
    </div>

    <div class="mb-2">
        <input type="email" name="email" class="form-control" placeholder="Email" required>
    </div>

    <div class="mb-2">
        <input type="number" name="age" class="form-control" placeholder="Věk" required>
    </div>

    <button type="submit" class="btn btn-success">Uložit</button>
    <a href="index.php" class="btn btn-secondary">Zpět</a>

</form>

</body>
</html>