<?php

session_start();

// Read data from index.php

$nama = $_POST['nama'];
$ic = $_POST['ic'];
$matrik = $_POST['matrik'];
$kursus = $_POST['kursus'];
$kelas = $_POST['kelas'];
$telefon = $_POST['telefon'];
$alamat = $_POST['alamat'];

// Save data using SESSION

$_SESSION['nama'] = $nama;
$_SESSION['ic'] = $ic;
$_SESSION['matrik'] = $matrik;
$_SESSION['kursus'] = $kursus;
$_SESSION['kelas'] = $kelas;
$_SESSION['telefon'] = $telefon;
$_SESSION['alamat'] = $alamat;

// Go to papar.php

header("Location: papar.php");
exit();

?>