<?php
include 'config.php';


if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM users WHERE id=$id");
    $user = $result->fetch_assoc();
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $ime = $_POST['ime'];
    $prezime = $_POST['prezime'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("UPDATE users SET ime=?, prezime=?, email=? WHERE id=?");
    $stmt->bind_param("sssi", $ime, $prezime, $email, $id);

    if ($stmt->execute()) {
        header("Location: index.php"); 
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="bs">
<head>
    <title>Uredi korisnika</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <div class="card shadow mx-auto" style="max-width: 500px;">
        <div class="card-header bg-warning"><h4>Izmjena podataka</h4></div>
        <div class="card-body">
            <form action="update.php" method="POST">
                <input type="hidden" name="id" value="<?= $user['id'] ?>">
                
                <label>Ime:</label>
                <input type="text" name="ime" class="form-control mb-2" value="<?= $user['ime'] ?>" required>
                
                <label>Prezime:</label>
                <input type="text" name="prezime" class="form-control mb-2" value="<?= $user['prezime'] ?>" required>
                
                <label>Email:</label>
                <input type="email" name="email" class="form-control mb-2" value="<?= $user['email'] ?>" required>
                
                <button type="submit" class="btn btn-success w-100">Spasi izmjene</button>
                <a href="index.php" class="btn btn-link w-100 mt-2">Odustani</a>
            </form>
        </div>
    </div>
</body>
</html>