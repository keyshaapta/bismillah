<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['id_user'])){
    header("location:login.php?Login dulu");
    exit;
}

$id_user = $_SESSION['id_user'];
$sql = "SELECT * FROM user WHERE id_user = '$id_user' ";
$query = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <a href="index.php">Todolist</a>

        <div class="menu">
            <a href="profil.php">Profil</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <div class="card">
        <h3>PROFIL SAYA</h3>
        <?php while($user = mysqli_fetch_assoc($query)) { ?>
            <p><b>Nama : </b><?= $user['name'] ?></p>
            <p><b>Tanggal Lahir : </b><?= $user['birth_date'] ?></p>
            <p><b>Username : </b><?= $user['username'] ?></p>
            <p><b>Email : </b><?= $user['email'] ?></p>
            <p><b>Password : </b><?= str_repeat('*', 8) ?></p>
        <?php } ?>
        <br>
        <a href="index.php" style="display: inline-block; text-align: center; text-decoration: none; padding: 10px 20px; background-color: #3498db; color: white; border-radius: 4px;">Kembali</a>
    </div>
</body>
</html>