<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['id_user'])){
    header("location:login.php?Login dulu");
    exit;
}

$id_todo = $_GET['id_todo'];

$sql = "SELECT * FROM todo WHERE id_todo = '$id_todo' ";
$query = mysqli_query($koneksi, $sql);

$todo = mysqli_fetch_assoc($query);

$s_kategori = "SELECT * FROM category";
$q_kategori = mysqli_query($koneksi, $s_kategori);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>edit</title>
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
        <form action="P_edit.php" method="post">
            <h3>Edit Todolist</h3>
            <input type="hidden" name="id_todo" value="<?= $id_todo ?>">


            <label for="">Judul</label><br>
            <input type="text" name="title" id="" value="<?= $todo['title']; ?>"><br>

            <label for="">Deskripsi</label><br>
            <input type="text" name="description" id="" value="<?= $todo['description']; ?>"><br>

            <label for="">Kategori</label><br>
            <select name="id_category" id="">
                <?php while($k = mysqli_fetch_assoc($q_kategori)) { ?>
                    <option value="<?= $k['id_category']; ?>"
                        <?= $todo['id_category'] == $k['id_category'] ? 'selected' : '' ?>>
                        <?= $k['category']; ?>
                    </option>
                <?php } ?>
            </select><br>

            <label for="">Status</label><br>
            <select name="status" id="">
                <option value="pending" <?= $todo['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="done" <?= $todo['status'] == 'done' ? 'selected' : '' ?>>Done</option>
            </select><br>
            
            <label for="">Favorite</label><br>
            <select name="is_favorite" id="">
                <option value="0" <?= $todo['is_favorite'] == 0 ? 'selected' : '' ?>>No</option>
                <option value="1" <?= $todo['is_favorite'] == 1 ? 'selected' : '' ?>>Yes</option>
            </select>

            <button type="submit">Edit</button>
        </form>
    </div>
</body>
</html>