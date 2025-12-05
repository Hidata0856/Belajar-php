<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = htmlspecialchars($_POST['nama']);
    $pesan = htmlspecialchars($_POST['pesan']);

    $tulis = "$nama: $pesan" . PHP_EOL;

    file_put_contents("data.txt", $tulis, FILE_APPEND);

    header("Location: index2.php");
    exit;
}
?>