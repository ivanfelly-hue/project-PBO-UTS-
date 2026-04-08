<?php 
session_start(); 
if ($_SERVER['REQUEST_METHOD'] == 'POST') { $_SESSION['data_step1'] = $_POST; }
if (!isset($_SESSION['data_step1'])) { header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIAKAD - Input Nilai</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-logo">🌸 SIAKAD <span>POLIJE</span></a>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Input Data</a></li>
                <li><a href="profil_dosen.php">Profil Dosen</a></li>
            </ul>
        </div>
    </nav>

    <div class="form-container">
        <div style="text-align: center; margin-bottom: 20px;">
            <img src="https://daftarulang.polije.ac.id/assets/images/brand-logos/desktop-logo.png" alt="Logo Polije" style="max-width: 250px; height: auto; display: block; margin: 0 auto 15px auto;">
            <h2 class="cute-title" style="border:none; margin-bottom:0; padding-bottom:0;">Input Nilai Mahasiswa</h2>
        </div>
        
        <form action="cetak.php" method="POST">
            <div class="section-title">Nilai Mata Kuliah (0 - 100)</div>
            
            <label>Nilai PBO</label>
            <input type="number" name="n1" min="0" max="100" required>
            
            <label>Nilai Interpersonal Skill</label>
            <input type="number" name="n2" min="0" max="100" required>
            
            <label>Nilai Manajemen Pemasaran</label>
            <input type="number" name="n3" min="0" max="100" required>

            <div class="button-group">
                <button type="button" onclick="window.history.back()" class="btn btn-back">⬅️ Kembali</button>
                <button type="submit" class="btn btn-print">Proses & Cetak 📄</button>
            </div>
        </form>
    </div>
</body>
</html>