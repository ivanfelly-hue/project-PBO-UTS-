<?php
session_start();
require_once 'classes.php';

$d1 = $_SESSION['data_step1'] ?? [];
$d2 = $_POST;
if (empty($d1) || empty($d2)) { header("Location: index.php"); exit; }

$mhs = new Mahasiswa($d1['nim'], $d1['nama'], $d1['prodi'], $d1['dosen_wali']);
$mk1 = new MataKuliah("TIF-101", "Pemrograman Berorientasi Objek", 3);
$mk2 = new MataKuliah("TIF-102", "Interpersonal Skill", 2);
$mk3 = new MataKuliah("TIF-103", "Manajemen Pemasaran", 3);

$mhs->inputNilai($mk1, $d2['n1'], $d1['dosen_pbo']);
$mhs->inputNilai($mk2, $d2['n2'], $d1['dosen_is']);
$mhs->inputNilai($mk3, $d2['n3'], $d1['dosen_mp']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak KHS - SIAKAD</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <nav class="navbar no-print">
        <div class="nav-container">
            <a href="index.php" class="nav-logo">🌸 SIAKAD <span>POLIJE</span></a>
        </div>
    </nav>

    <div class="print-container">
        <?php echo $mhs->cetak(); ?>
        
        <div class="button-group no-print" style="margin-top: 30px;">
            <a href="index.php" class="btn btn-back">🔄 Buat KHS Baru</a>
            <button onclick="window.print()" class="btn btn-submit">🖨️ Cetak PDF</button>
        </div>
    </div>
</body>
</html>