<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="bs">
<head>
    <title>User Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2>Upravljanje korisnicima</h2>
    <form action="create.php" method="POST" class="row g-3 mb-4">
        <div class="col"><input type="text" name="ime" class="form-control" placeholder="Ime" required></div>
        <div class="col"><input type="text" name="prezime" class="form-control" placeholder="Prezime" required></div>
        <div class="col"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
        <div class="col"><button type="submit" class="btn btn-primary">Dodaj</button></div>
    </form>

    <table class="table table-striped">
        <thead>
            <tr><th>ID</th><th>Ime</th><th>Prezime</th><th>Email</th><th>Akcije</th></tr>
        </thead>
        <tbody>
            <?php
            $result = $conn->query("SELECT * FROM users");
            while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['ime'] ?></td>
                <td><?= $row['prezime'] ?></td>
                <td><?= $row['email'] ?></td>
                <td>
                    <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Sigurno?')">Obriši</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>