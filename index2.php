<!DOCTYPE html>
<html>
<head>
    <title>Buku Tamu Mini</title>
</head>
<body>

<h2>Isi Buku Tamu</h2>

<form action="proses.php" method="POST">
    Nama: <br>
    <input type="text" name="nama" required><br><br>

    Pesan: <br>
    <textarea name="pesan" required></textarea><br><br>

    <button type="submit">Kirim</button>
</form>

<hr>

<h3>Daftar Pesan:</h3>

<?php
if (file_exists("data.txt")) {
    $data = file("data.txt");
    foreach ($data as $d) {
        echo "<p>$d</p>";
    }
} else {
    echo "Belum ada pesan.";
}
?>

</body>
</html>