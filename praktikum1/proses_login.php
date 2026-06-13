<?php
session_start();
if (isset($_POST['login'])) {
    # code...
    if (($_POST['nama'] == "") && ($_POST['pass'] == "")) {
        # code...
        echo "Username dan password masih kosong";
        session_destroy();
    } else {
        # code...
        if (($_POST['nama'] == "naufal") and ($_POST['pass'] == "chocolatos3")) {
            # code...
            $_SESSION['login'] = 1;
            $_SESSION['username'] = $_POST['nama'];
        }
        if ((isset($_SESSION['login'])) and ($_SESSION['login'] == 1)) {
            # code...
            header("location: submit_formlogin.php");
            exit();
        }
    }
    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" name="session" method="post">
        <p>Form Login</p>
        <p>Username <input type="text" name="nama"></p>
        <p>Password <input type="password" name="pass"></p>
        <input type="submit" name="login" value="Login">
    </form>
</body>
</html>