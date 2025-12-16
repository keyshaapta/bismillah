<?php
session_start();
include "koneksi.php";

$id_todo = $_POST['id_todo'];
$title = $_POST['title'];
$description = $_POST['description'];
$id_category = $_POST['id_category'];
$status = $_POST['status'];
$is_favorite = $_POST['is_favorite'];

$sql = "UPDATE todo SET title = '$title', description = '$description', id_category = '$id_category', status = '$status', is_favorite = '$is_favorite', updated_at=now() WHERE id_todo = '$id_todo' ";
$query = mysqli_query($koneksi, $sql);

if($query){
    header("location:index.php?Edit berhasil");
    exit;
} else {
    header("location:edit.php?id_todo=$id_todo&Edit gagal");
    exit;
}
?>