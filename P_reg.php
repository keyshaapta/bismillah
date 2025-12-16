<?php
include "koneksi.php";

$username = $_POST['username'];
$name = $_POST['name'];
$email = $_POST['email'];
$birth_date = $_POST['birth_date'];
$password = $_POST['password'];

$sql = "INSERT INTO user(username, name, email, birth_date, password)
        VALUES ('$username', '$name', '$email', '$birth_date', md5('$password'))";
$query = mysqli_query($koneksi, $sql);

if($query){
    header("location:login.php?Register berhasil");
    exit;
} else {
    header("location:register.php?Register gagal");
    exit;
}
?>