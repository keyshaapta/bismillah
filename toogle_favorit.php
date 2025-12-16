<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['id_user'])){
    header("location:login.php?Login dulu");
    exit;
}

$id_todo = $_GET['id_todo'];
$set = $_GET['set'];

$sql = "UPDATE todo SET is_favorite = '$set' WHERE id_todo = '$id_todo' ";
$query = mysqli_query($koneksi, $sql);

if($query){
    header("location:index.php?Favorite berhasil diubah");
    exit;
} else {
    header("location:index.php?Favorite gagal diubah");
    exit;
}
?>