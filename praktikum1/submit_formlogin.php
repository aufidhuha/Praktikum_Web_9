<?php
/*
session_start();

if (isset($_GET['aksi']) && $_GET['aksi'] == "logout") {
    session_destroy();
    header("Location: proses_login.php");
    exit();
}
     */
?>

<?php
session_start();
if ((isset($_GET['aksi'])) and ($_GET['aksi'] == "logout")) {
    # code...
    session_destroy();
    header("refresh;3;proses;proses_radio.php");
}

if (isset($_SESSION['login'])) {
    # code...
    $nama = $_SESSION['username'];
    echo "<center>";
    echo "<p>Selamat Datang <b>" . $nama . "</b></p>";
    echo "<p>Berikut ini menu navigasi anda </p>";
    echo "<p><a href='menu/menu1.php'>Menu 1&nbsp</a><a href='menu/menu2.php'>Menu 2&nbsp</a><a href='menu/menu3.php'>Menu 3&nbsp</a></p>";
    ?>

    <a href="?aksi=logout">logout</a> </body>
    </center>
    <?php
} else {
    # code...
    header("location: proses_login.php");
}

?>