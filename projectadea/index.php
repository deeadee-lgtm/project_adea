<?php
require_once 'config/database.php';

$query = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Kerja</title>
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body>

<header>
    <h2 class="logo">MY PERSONAL PORTOFOLIO<span>.</span></h2>

    <nav>
        <button onclick="pindah('home')">Home</button>
        <button onclick="pindah('profil')">Profil</button>
        <button onclick="pindah('pengalaman')">Pengalaman</button>
        <button onclick="pindah('keahlian')">Keahlian</button>
        <button onclick="pindah('pendidikan')">Pendidikan</button>
        <button onclick="pindah('kontak')">Kontak</button>
    </nav>
</header>

<!-- HALAMAN HOME -->
<section id="home" class="halaman aktif">
    <div class="teks">
        <p class="label">PORTOFOLIO PROFESIONAL</p>

        <h1>Halo, Saya <span>ADEA FRISCILLA</span></h1>

        <h1>siswi smk yang siap belajar dan berkembang</h1>

        <p>
            Selamat datang di portofolio saya.
            Saya adalah siswi yang antusias, disiplin, dan siap untuk terus belajar. Saya
            mencari kesempatan untuk mengaplikasikan keterampilan yang saya pelajari
            di sekolah ke dunia kerja nyata.
        </p>

        <button class="tombol" onclick="pindah('profil')">
            Kenali Saya →
        </button>
    </div>

    <div class="foto">
        <img src="dea.jpeg" alt="Foto profil">
    </div>
</section>

<!-- HALAMAN PROFIL -->
<section id="profil" class="halaman">
    <div class="kotak">
        <h1>Tentang <span>Saya</span></h1>

        <p>
            Perkenalkan, saya adea friscilla, siswi jurusan Rekayasa Perangkat Lunak
            di Smk Negri 1 tanjung pura. Saya memiliki minat besar di bidang pengembangan
            website dan desain antarmuka.
        </p>

        <p>
            Saya adalah peibadi yang disiplin, beertanggung jawab, dan mampu bekerja 
            sama dalam tim. Saya terbiasa mengerjakan proyek website dari tahap desain 
            hingga coding, serta terus mengembangkan kemampuan bidang pemrograman dan 
            database untuk mempersiapkan diri untuk masuk ke dunia kerja IT.
   
        </p>    

        <button class="tombol" onclick="pindah('pengalaman')">
            Selanjutnya →
        </button>
    </div>
</section>

<!-- HALAMAN PENGALAMAN -->
<section id="pengalaman" class="halaman">
    <div class="kotak">
        <h1>Pengalaman <span>Saya</span></h1>

        <div class="kartu">
            <h3>Anggota Aktif Kegiatan Sekolah</h3>
            <p>
                Berperan aktif dalam kegiatan kelompok dan kepanitiaan sekolah.
                Melatih kemampuan komunikasi, kerja sama tim, kepemimpinan, dan 
                tanggung jawab dalam menyelesaikan tugas bersama.
            </p>
        </div>

        <div class="kartu">
            <h3>Proyek Website Portofolio & Sistem Sederhana</h3>
            <p>
                Mengerjakan proyek pembuatan website portofolio pribadi
                dan sistem sederhana berbasis PHP & MySQL, seperti form login,
                CRUD data siswa/barang. Mengerjakan proyek mulai dari perancangan desain,
                coding front-end (HTML,CSS), hingga back-end dan database.
            </p>
        </div>

        <p class="catatan">
        
        </p>

        <button class="tombol" onclick="pindah('keahlian')">
            Lihat Keahlian →
        </button>
    </div>
</section>

<!-- HALAMAN KEAHLIAN -->
<section id="keahlian" class="halaman">
    <div class="kotak">
        <h1>Keahlian <span>Saya</span></h1>

        <div class="kartu-container">
            <div class="kartu">
                <h3>Pemrograman web</h3>
                <p>Menguasai HTML, CSS, PHP, dan MySQL untuk pembuatan
                    website dinamis. Terbiasa menggunakan Visual Studio Code dan XAMPP .</p>
            </div>

            <div class="kartu">
                <h3>Kerja Sama & Desain</h3>
                <p>Mampu bekerja sama dalam tim, memiliki kemampuan dasar desain UI menggunakan
                   Canva, dan mampu membuat tampilan website yang rapi dan responsif.</p>
            </div>

            <div class="kartu">
                <h3>Etika kerja</h3>
                <p>Disiplin, jujur, bertanggung jawab mudah beradaptasi dengan teknologi baru,
                    dan mampu menyelesaikan proyek tepat waktu.
                </p>
            </div>
        </div>

        <button class="tombol" onclick="pindah('pendidikan')">
            Pendidikan →
        </button>
    </div>
</section>

<!-- HALAMAN PENDIDIKAN -->
<section id="pendidikan" class="halaman">
    <div class="kotak">
        <h1><span>Pendidikan</span></h1>

        <div class="kartu">
            <h3>SMK NEGRI 1 TANJUNG PURA.</h3>
            <p>Jurusan Rekayasa Perangkat Lunak (RPL) | 2024-Sekarang</p>
            <p>Mempelajari dasar-dasar pemrograman, perkembangan website, basis data, dan 
                perancangan perangkat lunak.
            </p>
        </div>

        <button class="tombol" onclick="pindah('kontak')">
            Hubungi Saya →
        </button>
    </div>
</section>

<!-- HALAMAN KONTAK -->
<section id="kontak" class="halaman">
    <div class="kotak">
        <h1>Hubungi <span>Saya</span></h1>

        <p>
            Terima kasih telah mengunjungi portofolio saya.
            Saya sangat terbuka untuk kesempatan magang, kolaborasi proyek IT, 
            dan belajar lebih banyak di dunia perkembangan perangkat lunak.
            Mari Terhubung dan Berkolaborasi!
        </p>

        <p>Email: adeafriscilla@gmail.com<br>
            No Wa : 083176143356
        </p>
        <button class="tombol" onclick="pindah('home')">
            ← Kembali ke Home
        </button>
    </div>
</section>

<footer>
    <p>© 2026 | Portofolio Kerja</p>
</footer>

<script>
    function pindah(id) {
        document.querySelectorAll('.halaman').forEach(function(halaman) {
            halaman.classList.remove('aktif');
        });

        document.getElementById(id).classList.add('aktif');

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }
</script>

</body>
</html>