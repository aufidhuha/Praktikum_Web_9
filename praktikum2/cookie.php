<?php

$expire = time() + 10;

setcookie('netter', 1, $expire);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    if (isset($_COOKIE['netter'])) {
        # code...
        echo "Selamat datang kembali";
    } else {
        # code...
        echo "Selamat datang, ini kunjungan anda pertama kalinya";
    }
    
    ?>
</body>
</html>