<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['login'] != 1) {
    header("location: ../proses_login.php");
    exit();
}

$nama = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Menu 1</title>
</head>
<body>
    <center>
        <h2>Ini halaman Pertama</h2>

        <p>Anda login sebagai <b><?php echo $nama; ?></b></p>

        <p>Berikut ini menu navigasi anda</p>

        <p>
            <a href="menu1.php">Menu 1</a> |
            <a href="menu2.php">Menu 2</a> |
            <a href="menu3.php">Menu 3</a>
        </p>

        <p>
            <a href="../logout.php">Logout</a>
        </p>
    </center>
</body>
</html>