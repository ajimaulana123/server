<?php
$pageTitle = 'Beranda | MyServer';
$activePage = 'home';
$metaDescription = 'Halaman utama MyServer: struktur layanan digital yang terukur, aman, dan mudah dirawat.';
require __DIR__ . '/includes/header.php';
?>

    <main id="main-content">
        <section class="hero-section">
            <div class="container hero-grid">
                <div>
                    <span class="eyebrow-label">Pengembangan Web dan Sistem</span>
                    <h1>Solusi digital yang rapi, cepat diakses, dan siap dipakai tim Anda.</h1>
                    <p class="hero-lead">
                        MyServer membantu bisnis menyusun situs web dan sistem informasi dengan struktur kode yang jelas, tampilan mudah dibaca di semua layar, serta proses pemeliharaan yang ringan.
                    </p>
                    <div class="action-group">
                        <a href="contact.php" class="btn btn-primary">Konsultasi Proyek</a>
                        <a href="about.php" class="btn btn-secondary">Lihat Profil Layanan</a>
                    </div>
                </div>

                <aside class="overview-panel" aria-label="Ringkasan cakupan kerja">
                    <h2 class="overview-panel-title">Cakupan Layanan Utama</h2>
                    <ul class="overview-list">
                        <li class="overview-item">
                            <span class="overview-num">01</span>
                            <div>
                                <span class="overview-item-title">Situs Profil dan Landing Page</span>
                                <p class="overview-item-desc">Penyusunan halaman ringkas yang langsung menjawab kebutuhan pengunjung.</p>
                            </div>
                        </li>
                        <li class="overview-item">
                            <span class="overview-num">02</span>
                            <div>
                                <span class="overview-item-title">Antarmuka Responsif</span>
                                <p class="overview-item-desc">Tata letak yang konsisten di ponsel maupun desktop tanpa elemen bertumpuk.</p>
                            </div>
                        </li>
                        <li class="overview-item">
                            <span class="overview-num">03</span>
                            <div>
                                <span class="overview-item-title">Integrasi Formulir dan Backend</span>
                                <p class="overview-item-desc">Pengolahan data berbasis PHP dengan validasi input di sisi server dan klien.</p>
                            </div>
                        </li>
                    </ul>
                </aside>
            </div>
        </section>

        <section class="capabilities-section">
            <div class="container">
                <div class="section-header-split">
                    <div>
                        <h2>Fokus Pengerjaan</h2>
                    </div>
                    <p>Setiap proyek dimulai dari kejelasan fungsi sebelum memilih detail visual.</p>
                </div>

                <div class="capabilities-layout">
                    <article class="capability-primary">
                        <div>
                            <h3>Arsitektur Ringan Tanpa Beban Berlebih</h3>
                            <p>
                                Halaman dibangun memakai HTML semantik, CSS terstruktur, dan PHP murni tanpa ketergantungan skrip eksternal yang memperlambat muatan awal. Pengunjung dapat langsung membaca informasi penting di perangkat apa pun.
                            </p>
                        </div>
                        <p class="capability-note">
                            Standar dasar: navigasi keyboard aktif, kontras teks terukur, dan tata letak bebas scroll horizontal.
                        </p>
                    </article>

                    <div class="capability-stack">
                        <article class="capability-row">
                            <h3>Validasi dan Keamanan Input</h3>
                            <p>
                                Setiap formulir dilengkapi pemeriksaan data di browser serta sanitasi output di sisi server agar pesan yang masuk tetap bersih.
                            </p>
                        </article>
                        <article class="capability-row">
                            <h3>Struktur Kode Mudah Diteruskan</h3>
                            <p>
                                Pemisahan header, footer, dan stylesheet memudahkan penambahan halaman baru di kemudian hari tanpa menyalin kode berulang.
                            </p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="workflow-section">
            <div class="container">
                <div class="workflow-grid">
                    <div>
                        <h2>Alur Pengerjaan Singkat</h2>
                        <p>Dua tahap kerja untuk memastikan ruang lingkup sesuai kebutuhan sebelum peluncuran.</p>
                    </div>

                    <ol class="workflow-steps">
                        <li class="workflow-step">
                            <span class="workflow-phase">Tahap Awal</span>
                            <div>
                                <h3>Pemetaan Kebutuhan dan Konten</h3>
                                <p>Menentukan jumlah halaman, pesan utama, serta jalur aksi yang dibutuhkan pengguna Anda.</p>
                            </div>
                        </li>
                        <li class="workflow-step">
                            <span class="workflow-phase">Implementasi</span>
                            <div>
                                <h3>Penyusunan Antarmuka dan Uji Coba</h3>
                                <p>Membangun halaman, menguji formulir, serta memastikan tampilan berjalan baik di layar kecil dan besar.</p>
                            </div>
                        </li>
                    </ol>
                </div>

                <div class="cta-band">
                    <div>
                        <h2>Siap merapikan kehadiran digital bisnis Anda?</h2>
                        <p>Kirim gambaran singkat kebutuhan Anda melalui halaman kontak untuk memulai diskusi.</p>
                    </div>
                    <a href="contact.php" class="btn btn-primary">Jadwalkan Diskusi Awal</a>
                </div>
            </div>
        </section>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
