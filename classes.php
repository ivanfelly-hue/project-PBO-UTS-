<?php
interface CetakLaporan { public function cetak(); }

abstract class User {
    protected $id; protected $nama;
    public function __construct($id, $nama) { $this->id = $id; $this->nama = $nama; }
    public function getId() { return $this->id; }
    public function getNama() { return $this->nama; }
}

class MataKuliah {
    private $kode; private $namaMk; private $sks;
    public function __construct($kode, $namaMk, $sks) { $this->kode = $kode; $this->namaMk = $namaMk; $this->sks = $sks; }
    public function getKode() { return $this->kode; }
    public function getNamaMk() { return $this->namaMk; }
    public function getSks() { return $this->sks; }
}

class Mahasiswa extends User implements CetakLaporan {
    private $jurusan; private $daftarNilai = []; private $dosenWali;

    public function __construct($nim, $nama, $jurusan, $dosenWali) {
        parent::__construct($nim, $nama);
        $this->jurusan = $jurusan; $this->dosenWali = $dosenWali;
    }

    public function inputNilai($mataKuliah, $nilaiAngka, $pengampu) {
        $this->daftarNilai[] = ['mk' => $mataKuliah, 'nilai' => $nilaiAngka, 'dosen' => $pengampu];
    }

    private function konversiHuruf($n) {
        if ($n >= 85) return 'A'; if ($n >= 70) return 'B';
        if ($n >= 55) return 'C'; if ($n >= 40) return 'D'; return 'E';
    }

    public function hitungIPK() {
        $totalSks = 0; $totalBobot = 0;
        foreach ($this->daftarNilai as $i) {
            $sks = $i['mk']->getSks();
            $bobot = ($i['nilai'] >= 85) ? 4 : (($i['nilai'] >= 70) ? 3 : (($i['nilai'] >= 55) ? 2 : (($i['nilai'] >= 40) ? 1 : 0)));
            $totalSks += $sks; $totalBobot += ($bobot * $sks);
        }
        return $totalSks > 0 ? round($totalBobot / $totalSks, 2) : 0;
    }

    public function cetak() {
        $logoUrl = "https://daftarulang.polije.ac.id/assets/images/brand-logos/desktop-logo.png";
        
        $html = "<div class='print-area'>";
        
        // --- LOGO KHS DIKUNCI UKURANNYA DI SINI ---
        $html .= "<div style='text-align: center; border-bottom: 3px solid #2d1b2e; margin-bottom: 30px; padding-bottom: 15px;'>";
        $html .= "<img src='{$logoUrl}' alt='Logo Polije' class='no-print' style='max-width: 250px; height: auto; display: block; margin: 0 auto 15px auto;'>"; 
        $html .= "<h2 style='color: #2d1b2e; font-size: 1.8rem; margin-bottom: 5px;'>KARTU HASIL STUDI (KHS)</h2>";
        $html .= "<p>POLITEKNIK NEGERI JEMBER - KAMPUS BONDOWOSO</p>";
        $html .= "</div>";
        
        $html .= "<div class='info-mhs'>
                    <table class='tb-info'>
                        <tr><td width='100'><strong>NAMA</strong></td><td width='10'>:</td><td>{$this->nama}</td>
                            <td width='120'><strong>PRODI</strong></td><td width='10'>:</td><td>{$this->jurusan}</td></tr>
                        <tr><td><strong>NIM</strong></td><td>:</td><td>{$this->id}</td>
                            <td><strong>DOSEN WALI</strong></td><td>:</td><td>{$this->dosenWali}</td></tr>
                    </table>
                  </div>";
        $html .= "<table class='table-hasil'>
                    <thead><tr><th>MATA KULIAH</th><th>SKS</th><th>DOSEN PENGAMPU</th><th>NILAI</th><th>HURUF</th></tr></thead><tbody>";
        foreach ($this->daftarNilai as $i) {
            $html .= "<tr>
                        <td><strong>{$i['mk']->getNamaMk()}</strong><br><small>{$i['mk']->getKode()}</small></td>
                        <td class='center'>{$i['mk']->getSks()}</td>
                        <td>👨‍🏫 {$i['dosen']}</td>
                        <td class='center'>{$i['nilai']}</td>
                        <td class='center'><span class='badge'>".$this->konversiHuruf($i['nilai'])."</span></td>
                      </tr>";
        }
        $html .= "</tbody></table>";
        $html .= "<div class='ipk-final'>Total IPK: <span class='highlight-ipk'>".$this->hitungIPK()."</span></div>";
        $html .= "<div class='ttd-area' style='display: flex; justify-content: space-between; text-align: center;'>
                    <div style='width: 250px;'><p>Mahasiswa</p><br><br><br><p><strong>( {$this->nama} )</strong><br>NIM. {$this->id}</p></div>
                    <div style='width: 250px;'><p>Bondowoso, ".date('d F Y')."<br>Dosen Wali</p><br><br><br><p><strong>( {$this->dosenWali} )</strong></p></div>
                  </div>";
        $html .= "</div>";
        return $html;
    }
}

class Dosen extends User implements CetakLaporan {
    private $prodi;
    public function __construct($nidn, $nama, $prodi) { parent::__construct($nidn, $nama); $this->prodi = $prodi; }
    public function cetak() {
        $html = "<div class='card-dosen'>";
        $html .= "<div class='avatar'>👨‍🏫</div>";
        $html .= "<div>";
        $html .= "<h4 style='color:#2d1b2e;'>{$this->getNama()}</h4>";
        $html .= "<p style='font-size:0.85rem; color:#888; margin-bottom:10px;'>NIDN: {$this->getId()}</p>";
        $html .= "<span class='badge'>{$this->prodi}</span>";
        $html .= "</div></div>";
        return $html;
    }
}
?>