<?php
$pageTitle = 'Tentang Kami | MyServer';
$activePage = 'about';
$metaDescription = 'Informasi profil, prinsip kerja, dan ruang lingkup layanan MyServer.';
require __DIR__ . '/includes/header.php';
?>

    <main id="main-content">
        <section class="page-header">
            <div class="container">
                <span class="eyebrow-label">Profil Singkat</span>
                <h1>Tentang MyServer</h1>
                <p>
                    Halaman ini merangkum pendekatan kerja dan dasar penyusunan layanan digital yang kami tawarkan.
                </p>
            </div>
        </section>

        <section class="about-section">
            <div class="container">
                <div class="about-split">
                    <div>
                        <h2>Fokus pada Kejelasan dan Keandalan</h2>
                        <p>
                            [PROFIL PERUSAHAAN: Ganti paragraf ini dengan deskripsi singkat mengenai latar belakang bisnis, domisili, dan fokus layanan Anda yang sebenarnya.]
                        </p>
                        <p>
                            Kami menyusun halaman web agar mudah dipahami oleh pengunjung pertama kali, ringan dibuka pada koneksi terbatas, dan mudah diperbarui oleh tim internal tanpa proses yang rumit.
                        </p>
                        <div class="action-group">
                            <a href="contact.php" class="btn btn-primary">Hubungi Tim untuk Diskusi</a>
                            <a href="index.php" class="btn btn-secondary">Kembali ke Beranda</a>
                        </div>
                    </div>

                    <div class="placeholder-frame" role="img" aria-label="Placeholder foto tim atau ruang kerja perusahaan">
                        <span class="placeholder-tag">[FOTO TIM / KANTOR]</span>
                        <p>Tempatkan foto asli tim atau ruang kerja di area ini.</p>
                    </div>
                </div>

                <div class="principles-block">
                    <h2>Prinsip Kerja Kami</h2>
                    <div class="principles-list">
                        <article class="principle-item">
                            <h3>Desain Mengikuti Konten</h3>
                            <p>
                                Tata letak disusun berdasarkan informasi nyata yang perlu dibaca pengunjung, bukan sekadar memenuhi pola hiasan.
                            </p>
                        </article>
                        <article class="principle-item">
                            <h3>Aksesibel di Semua Perangkat</h3>
                            <p>
                                Navigasi mendukung penggunaan keyboard, memiliki kontras warna yang terbaca jelas, dan menyesuaikan ukuran layar ponsel.
                            </p>
                        </article>
                        <article class="principle-item">
                            <h3>Transparan Soal Data</h3>
                            <p>
                                Informasi perusahaan, kontak, dan status proyek disajikan apa adanya sesuai data yang dapat diverifikasi.
                            </p>
                        </article>
                    </div>
                </div>
            </div>
        </section>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
