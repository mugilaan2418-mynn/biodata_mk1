<?php
session_start();

if (!isset($_SESSION['nama'])) {
    echo "Tiada data dijumpai.";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Papar Biodata</title>
</head>
<body>

    <h2>BIODATA PELAJAR</h2>

    <table border="1" cellpadding="10">

        <tr>
            <td>Nama Pelajar</td>
            <td><?php echo htmlspecialchars($_SESSION['nama']); ?></td>
        </tr>

        <tr>
            <td>No Kad Pengenalan</td>
            <td><?php echo htmlspecialchars($_SESSION['ic']); ?></td>
        </tr>

        <tr>
            <td>No Matrik</td>
            <td><?php echo htmlspecialchars($_SESSION['matrik']); ?></td>
        </tr>

        <tr>
            <td>Kursus</td>
            <td><?php echo htmlspecialchars($_SESSION['kursus']); ?></td>
        </tr>

        <tr>
            <td>Kelas</td>
            <td><?php echo htmlspecialchars($_SESSION['kelas']); ?></td>
        </tr>

        <tr>
            <td>No Telefon</td>
            <td><?php echo htmlspecialchars($_SESSION['telefon']); ?></td>
        </tr>

        <tr>
            <td>Alamat</td>
            <td><?php echo htmlspecialchars($_SESSION['alamat']); ?></td>
        </tr>

    </table>

    <br>

    <a href="index.php">Kembali</a>

</body>
</html>