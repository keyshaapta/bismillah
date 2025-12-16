<?php
session_start();
include "koneksi.php";
  if(!isset($_SESSION['id_user'])) {
      header("location:login.php?Login dulu");
      exit;
 }
$id_user = $_SESSION['id_user'];
$category = mysqli_query($koneksi, "SELECT * FROM category");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="style.css">

    <title>tambah</title>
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
        <form action="P_tambah.php" method="post">
            <h3>Tambah Todolist</h3>

            <label for="">Judul</label><br>
            <input type="text" name="title" id=""><br>

            <label for="">Deskripsi</label><br>
            <input type="text" name="description" id=""><br>

            <label for="">Kategori</label><br>
            <select name="id_category" id="">
                
                <?php while($k = mysqli_fetch_assoc($category)) { ?>
                    <option value="<?= $k['id_category']; ?>"><?= $k['category']; ?></option>
                <?php } ?>
            </select><br>

            <label for="">Status</label><br>
            <select name="status" id="">
                <option value="pending">Pending</option>
                <option value="done">Done</option>
            </select><br>
            
            <label for="">Favorite</label><br>
            <select name="is_favorite" id="">
                <option value="0">No</option>
                <option value="1">Yes</option>
            </select>

            <input type="hidden" name="id_user" value="<?= $id_user ?>">
            <button type="submit">Tambah</button>
        </form>
    </div>
</body>
</html>