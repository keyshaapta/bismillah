<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['id_user'])){
    header("location:login.php?Login dulu");
    exit;
}

// Filter berdasarkan kategori, status, dan favorite
if(isset($_GET['category']) && $_GET['category'] != "") {
    $kategori_id = $_GET['category'];
    
    if(isset($_GET['status']) && $_GET['status'] != "") {
        $status = $_GET['status'];
        
        if(isset($_GET['favorite']) && $_GET['favorite'] == "1") {
            $sql = "SELECT t.*, c.category
                    FROM todo t
                    JOIN category c ON t.id_category = c.id_category
                    WHERE t.id_category = '$kategori_id' AND t.status = '$status' AND t.is_favorite = 1
                    ORDER BY t.id_todo DESC ";
        } else {
            $sql = "SELECT t.*, c.category
                    FROM todo t
                    JOIN category c ON t.id_category = c.id_category
                    WHERE t.id_category = '$kategori_id' AND t.status = '$status'
                    ORDER BY t.id_todo DESC ";
        }
    } else if(isset($_GET['favorite']) && $_GET['favorite'] == "1") {
        $sql = "SELECT t.*, c.category
                FROM todo t
                JOIN category c ON t.id_category = c.id_category
                WHERE t.id_category = '$kategori_id' AND t.is_favorite = 1
                ORDER BY t.id_todo DESC ";
    } else {
        $sql = "SELECT t.*, c.category
                FROM todo t
                JOIN category c ON t.id_category = c.id_category
                WHERE t.id_category = '$kategori_id'
                ORDER BY t.id_todo DESC ";
    }
    $query = mysqli_query($koneksi, $sql);
    
} else if(isset($_GET['status']) && $_GET['status'] != "") {
    $status = $_GET['status'];
    
    if(isset($_GET['favorite']) && $_GET['favorite'] == "1") {
        $sql = "SELECT t.*, c.category
                FROM todo t
                JOIN category c ON t.id_category = c.id_category
                WHERE t.status = '$status' AND t.is_favorite = 1
                ORDER BY t.id_todo DESC ";
    } else {
        $sql = "SELECT t.*, c.category
                FROM todo t
                JOIN category c ON t.id_category = c.id_category
                WHERE t.status = '$status'
                ORDER BY t.id_todo DESC ";
    }
    $query = mysqli_query($koneksi, $sql);
    
} else if(isset($_GET['favorite']) && $_GET['favorite'] == "1") {
    $sql = "SELECT t.*, c.category
            FROM todo t
            JOIN category c ON t.id_category = c.id_category
            WHERE t.is_favorite = 1
            ORDER BY t.id_todo DESC ";
    $query = mysqli_query($koneksi, $sql);
    
} else {
    $sql = "SELECT t.*, c.category
            FROM todo t
            JOIN category c ON t.id_category = c.id_category
            ORDER BY t.id_todo DESC";
    $query = mysqli_query($koneksi, $sql);
}

$s_kategori = "SELECT * FROM category";
$kategori = mysqli_query($koneksi, $s_kategori);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="style.css">

    <title>index</title>
</head>
<body>
    <nav>
        <a href="index.php">Todolist</a>

        <div class="menu">
            <a href="profil.php">Profil</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <div class="desin">
        <h3>Todolist Saya</h3>
        <form method="get">
            <label for="">Kategori :</label>
            <select name="category" onchange="this.form.submit()">
                <option value="">Semua</option>
                <?php while($k = mysqli_fetch_assoc($kategori)) { ?>
                    <option value="<?= $k['id_category']; ?>" <?= isset($_GET['category']) && $_GET['category'] == $k['id_category'] ? 'selected' : '' ?>>
                        <?= $k['category']; ?>
                    </option>
                <?php } ?>    
            </select>
            
            <label for="">Status :</label>
            <select name="status" onchange="this.form.submit()">
                <option value="">Semua</option>
                <option value="pending" <?= isset($_GET['status']) && $_GET['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="done" <?= isset($_GET['status']) && $_GET['status'] == 'done' ? 'selected' : '' ?>>Done</option>
            </select>
            
            <label for="">Favorite :</label>
            <select name="favorite" onchange="this.form.submit()">
                <option value="">Semua</option>
                <option value="1" <?= isset($_GET['favorite']) && $_GET['favorite'] == '1' ? 'selected' : '' ?>>Favorite</option>
            </select>
            
            <button onclick="window.print()">Print</button>
            <a href="tambah.php">(+) tambah</a>
        </form>
    </div>

    <div class="a">
        <div class="b">
            <?php while($todo = mysqli_fetch_assoc($query)) { ?>
                <div class="c">
                    <div class="todo_card" <?= $todo['status'] == 'done' ? 'dark' : 'light' ?> shadow>
                        <h5 <?= $todo['status'] == 'done' ? 'text-decoration-line-through' : 'light' ?>><?= $todo['title']; ?></h5>
                        <small <?= $todo['status'] == 'done' ? 'text-decoration-line-through' : 'light' ?>><?= $todo['description']; ?></small>
                        <p <?= $todo['status'] == 'done' ? 'text-decoration-line-through' : 'light' ?>><b>Kategori : </b><?= $todo['category']; ?></p>
                        <p><b>Status : </b><?= $todo['status']; ?></p>
                        <p><b>Favorite : </b><?= $todo['is_favorite'] ? 'Yes' : 'No'; ?></p>

                        <a href="edit.php?id_todo=<?= $todo['id_todo']; ?>">Edit</a>
                        <a href="hapus.php?id_todo=<?= $todo['id_todo']; ?>" onclick="return confirm('yakin mau dihapus?');">Hapus</a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>