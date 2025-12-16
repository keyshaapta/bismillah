<?php
session_start();
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM user WHERE username = '$username' AND password = md5('$password') LIMIT 1";
$query = mysqli_query($koneksi, $sql);

if(mysqli_num_rows($query) == 1){
    $user = mysqli_fetch_assoc($query);
    $_SESSION['id_user'] = $user['id_user'];
    header("location:index.php?Login berhasil");
    exit;
} else {
    header("location:login.php?Login gagal");
    exit;
}

?>