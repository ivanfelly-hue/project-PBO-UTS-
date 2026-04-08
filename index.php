<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD - Input Data</title>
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
            <h2 class="cute-title" style="border:none; margin-bottom:0; padding-bottom:0;">Input Data KHS</h2>
        </div>
        
        <form action="step2.php" method="POST">
            <div class="section-title">Data Mahasiswa</div>
            <label>NIM Mahasiswa</label>
            <input type="number" name="nim" placeholder="Contoh: 43250007" required>
            
            <label>Nama Lengkap</label>
            <input type="text" name="nama" placeholder="Masukkan Nama Lengkap" required>
            
            <label>Program Studi</label>
            <select name="prodi" required>
                <option value="BISNIS DIGITAL">BISNIS DIGITAL</option>
                <option value="MANAJEMEN AGRIBISNIS">MANAJEMEN AGRIBISNIS</option>
                <option value="PRODUKSI MEDIA">PRODUKSI MEDIA</option>
            </select>

            <div class="section-title">Data Pengampu Akademik</div>
            <label>Dosen Wali</label>
            <input type="text" name="dosen_wali" placeholder="Nama Dosen Wali" required>
            
            <label>Dosen PBO</label>
            <input type="text" name="dosen_pbo" placeholder="Nama Dosen PBO" required>
            
            <label>Dosen Interpersonal Skill</label>
            <input type="text" name="dosen_is" placeholder="Nama Dosen Interpersonal" required>
            
            <label>Dosen Manajemen Pemasaran</label>
            <input type="text" name="dosen_mp" placeholder="Nama Dosen Pemasaran" required>

            <div class="button-group">
                <button type="submit" class="btn btn-submit">Lanjut Input Nilai ➡️</button>
            </div>
        </form>
    </div>
</body>
</html>