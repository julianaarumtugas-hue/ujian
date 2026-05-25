<?php
include "koneksi.php";
if (isset($_POST['sumbit'])) {

    $username = $_POST['username'];
    $email    =$_POST['email'];
    $paswword =$_POST['password'];

    $sql ="INSERT INTO tb_users (username, email, paswword)
           VALUES('$username', 'email', 'password')";
    $query = mysqli_query($koneksi, $sql);
    if($query) {
        echo "<stript><alert>('pendaftaran berhasil');</stript>";
    } else {
        echo "<stript><alert>('pendaftaran gagal');</stript>";
    }  
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Registrasi</title>
</head>
<body>

<div class="container">
    <center>

    <h2>Registrasi Akun</h2>

        <form method="POST">

        <label>Username</label><br>
        <input type="text" name="username"><br><br>

        <label>Email</label><br>
        <input type="email" name="email"><br><br>

        <label>Password</label><br>
        <input type="password" name="password"><br><br>

        <button type="submit" name="daftar">Daftar</button>

    </form>

</div>
</center>

</body>
</html>