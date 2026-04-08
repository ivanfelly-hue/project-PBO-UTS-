<?php
require_once 'classes.php';
$dosen1 = new Dosen("04123456", "Eka Yuniar, S.Kom., MMSI.", "Bisnis Digital");
$dosen2 = new Dosen("04889900", "Budi Santoso, S.P., M.Agb.", "Manajemen Agribisnis");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Dosen - POLIJE</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-logo">🌸 SIAKAD <span>POLIJE</span></a>
            <ul class="nav-links">
                <li><a href="index.php">Input Data</a></li>
                <li><a href="profil_dosen.php" class="active">Profil Dosen</a></li>
            </ul>
        </div>
    </nav>

    <div style="text-align: center; margin-top: 40px; margin-bottom: 30px;">
        <img src="https://daftarulang.polije.ac.id/assets/images/brand-logos/desktop-logo.png" alt="Logo Polije" style="max-width: 250px; height: auto; display: block; margin: 0 auto 15px auto;">
        <h2 class="cute-title" style="border:none; margin-bottom: 0; padding-bottom: 0;">👩‍🏫 Profil Dosen Pengajar</h2>
        <p style="color: #666; margin-top: 10px;">Politeknik Negeri Jember Kampus 2 Bondowoso</p>
    </div>

    <div class="dosen-grid" id="containerDosen">
        <?php 
        echo $dosen1->cetak(); 
        echo $dosen2->cetak(); 
        ?>
    </div>

    <div style="text-align: center; margin-top: 40px;">
        <button onclick="tambahDosen()" class="btn btn-print" style="width: auto; padding: 15px 40px; border-radius: 30px;">➕ Tambah Dosen Baru</button>
    </div>

    <script>
        function tambahDosen() {
            let nama = prompt("Masukkan Nama Lengkap & Gelar:");
            if(!nama) return;
            let nidn = prompt("Masukkan NIDN:");
            let prodi = prompt("Program Studi / Mata Kuliah:");
            
            let card = `
            <div class="card-dosen">
                <div class="avatar">👨‍🏫</div>
                <div>
                    <h4 style="color:#2d1b2e;">${nama}</h4>
                    <p style="font-size:0.85rem; color:#888; margin-bottom:10px;">NIDN: ${nidn}</p>
                    <span class="badge">${prodi}</span>
                </div>
            </div>`;
            document.getElementById("containerDosen").innerHTML += card;
        }
    </script>
</body>
</html>