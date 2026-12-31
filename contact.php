<?php
session_start();

if (!isset($_SESSION['contact_messages']) || !is_array($_SESSION['contact_messages'])) {
    $_SESSION['contact_messages'] = [];
}

$allowedTopics = [
    'landing-page' => 'Pembuatan Landing Page',
    'redesign' => 'Pembaruan Tampilan Situs',
    'sistem-php' => 'Pengembangan Sistem PHP',
    'lainnya' => 'Konsultasi Umum',
];

$values = [
    'name' => '',
    'email' => '',
    'topic' => 'landing-page',
    'message' => '',
];

$errors = [];
$formSuccess = false;
$clearedMessage = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'submit';

    if ($action === 'clear') {
        $_SESSION['contact_messages'] = [];
        $clearedMessage = true;
    } else {
        $values['name'] = trim((string) ($_POST['name'] ?? ''));
        $values['email'] = trim((string) ($_POST['email'] ?? ''));
        $values['topic'] = trim((string) ($_POST['topic'] ?? 'landing-page'));
        $values['message'] = trim((string) ($_POST['message'] ?? ''));

        if ($values['name'] === '' || mb_strlen($values['name']) < 2) {
            $errors['name'] = 'Nama lengkap wajib diisi minimal 2 karakter.';
        }

        if ($values['email'] === '' || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Masukkan alamat email yang valid.';
        }

        if (!array_key_exists($values['topic'], $allowedTopics)) {
            $errors['topic'] = 'Pilih topik kebutuhan yang tersedia.';
        }

        if ($values['message'] === '' || mb_strlen($values['message']) < 10) {
            $errors['message'] = 'Tuliskan pesan minimal 10 karakter agar kebutuhan Anda jelas.';
        }

        if (empty($errors)) {
            $_SESSION['contact_messages'][] = [
                'name' => $values['name'],
                'email' => $values['email'],
                'topic' => $allowedTopics[$values['topic']],
                'message' => $values['message'],
                'submitted_at' => date('d M Y, H:i'),
            ];
            $formSuccess = true;
            $values = [
                'name' => '',
                'email' => '',
                'topic' => 'landing-page',
                'message' => '',
            ];
        }
    }
}

$pageTitle = 'Kontak | MyServer';
$activePage = 'contact';
$metaDescription = 'Hubungi MyServer melalui informasi kontak langsung atau formulir pesan.';
require __DIR__ . '/includes/header.php';
?>

    <main id="main-content">
        <section class="page-header">
            <div class="container">
                <span class="eyebrow-label">Hubungi Kami</span>
                <h1>Mulai Diskusi Proyek</h1>
                <p>
                    Gunakan informasi kontak di bawah atau kirimkan detail singkat kebutuhan Anda melalui formulir.
                </p>
            </div>
        </section>

        <section class="contact-section">
            <div class="container">
                <div class="contact-layout">
                    <div>
                        <h2>Saluran Kontak Langsung</h2>
                        <p>
                            [CATATAN DATA: Ganti alamat email, nomor telepon, dan alamat kantor di bawah dengan kontak asli usaha Anda.]
                        </p>

                        <ul class="contact-info-list">
                            <li>
                                <span class="contact-info-label">Email Resmi</span>
                                <a href="mailto:halo@myserver.example" class="contact-info-value">halo@myserver.example</a>
                            </li>
                            <li>
                                <span class="contact-info-label">Telepon / WhatsApp</span>
                                <a href="tel:+6281200000000" class="contact-info-value">+62 812-0000-0000 (Placeholder)</a>
                            </li>
                            <li>
                                <span class="contact-info-label">Jam Operasional</span>
                                <span>Senin hingga Jumat, 09.00 - 17.00 WIB</span>
                            </li>
                            <li>
                                <span class="contact-info-label">Alamat Kantor</span>
                                <span>[ALAMAT LENGKAP KANTOR]</span>
                            </li>
                        </ul>
                    </div>

                    <div class="contact-card">
                        <h2>Formulir Pesan</h2>

                        <?php if ($formSuccess): ?>
                            <div class="status-banner status-success" role="status">
                                <strong>Pesan berhasil disimpan.</strong>
                                <p>Terima kasih, ringkasan pesan Anda sudah tercatat pada daftar riwayat sesi di bawah.</p>
                            </div>
                        <?php elseif ($clearedMessage): ?>
                            <div class="status-banner status-success" role="status">
                                <strong>Riwayat pesan sesi telah dibersihkan.</strong>
                                <p>Anda dapat mengirim pesan baru melalui formulir ini.</p>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($errors)): ?>
                            <div class="status-banner status-error" role="alert">
                                <strong>Periksa kembali isian formulir Anda.</strong>
                                <p>Terdapat kolom yang belum sesuai ketentuan di bawah ini.</p>
                            </div>
                        <?php endif; ?>

                        <div id="client-error-banner" class="status-banner status-error" role="alert" hidden>
                            <strong>Periksa kembali isian formulir Anda.</strong>
                            <p id="client-error-summary">Lengkapi kolom yang ditandai merah sebelum mengirim.</p>
                        </div>

                        <div id="form-loading" class="status-loading" aria-live="polite">
                            <span>Sedang mengirim dan memvalidasi pesan...</span>
                        </div>

                        <form id="contact-form" action="contact.php" method="post" novalidate>
                            <input type="hidden" name="action" value="submit">

                            <div class="form-group">
                                <label class="form-label" for="contact-name">Nama Lengkap</label>
                                <input
                                    type="text"
                                    id="contact-name"
                                    name="name"
                                    class="form-control"
                                    value="<?= htmlspecialchars($values['name'], ENT_QUOTES, 'UTF-8') ?>"
                                    required
                                    minlength="2"
                                    autocomplete="name"
                                    aria-invalid="<?= isset($errors['name']) ? 'true' : 'false' ?>"
                                    aria-describedby="contact-name-error"
                                >
                                <p id="contact-name-error" class="field-error"<?= isset($errors['name']) ? '' : ' hidden' ?>>
                                    <?= htmlspecialchars($errors['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="contact-email">Alamat Email</label>
                                <input
                                    type="email"
                                    id="contact-email"
                                    name="email"
                                    class="form-control"
                                    value="<?= htmlspecialchars($values['email'], ENT_QUOTES, 'UTF-8') ?>"
                                    required
                                    autocomplete="email"
                                    aria-invalid="<?= isset($errors['email']) ? 'true' : 'false' ?>"
                                    aria-describedby="contact-email-error"
                                >
                                <p id="contact-email-error" class="field-error"<?= isset($errors['email']) ? '' : ' hidden' ?>>
                                    <?= htmlspecialchars($errors['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="contact-topic">Topik Kebutuhan</label>
                                <select
                                    id="contact-topic"
                                    name="topic"
                                    class="form-control"
                                    aria-invalid="<?= isset($errors['topic']) ? 'true' : 'false' ?>"
                                    aria-describedby="contact-topic-error"
                                >
                                    <?php foreach ($allowedTopics as $key => $label): ?>
                                        <option value="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>"<?= $values['topic'] === $key ? ' selected' : '' ?>>
                                            <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <p id="contact-topic-error" class="field-error"<?= isset($errors['topic']) ? '' : ' hidden' ?>>
                                    <?= htmlspecialchars($errors['topic'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="contact-message">Ringkasan Pesan</label>
                                <textarea
                                    id="contact-message"
                                    name="message"
                                    class="form-control"
                                    required
                                    minlength="10"
                                    aria-invalid="<?= isset($errors['message']) ? 'true' : 'false' ?>"
                                    aria-describedby="contact-message-error"
                                ><?= htmlspecialchars($values['message'], ENT_QUOTES, 'UTF-8') ?></textarea>
                                <p id="contact-message-error" class="field-error"<?= isset($errors['message']) ? '' : ' hidden' ?>>
                                    <?= htmlspecialchars($errors['message'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </div>

                            <button type="submit" id="contact-submit" class="btn btn-primary">
                                Kirim Pesan Sekarang
                            </button>
                        </form>
                    </div>
                </div>

                <section class="inbox-section" aria-label="Riwayat pesan sesi">
                    <div class="inbox-header">
                        <h2>Riwayat Pesan Sesi Ini</h2>
                        <?php if (!empty($_SESSION['contact_messages'])): ?>
                            <form action="contact.php" method="post">
                                <input type="hidden" name="action" value="clear">
                                <button type="submit" class="btn btn-ghost">Hapus Riwayat Sesi</button>
                            </form>
                        <?php endif; ?>
                    </div>

                    <?php if (empty($_SESSION['contact_messages'])): ?>
                        <div class="empty-state">
                            <p>Belum ada pesan yang dikirim pada sesi ini. Gunakan formulir di atas untuk menguji pengiriman pesan.</p>
                        </div>
                    <?php else: ?>
                        <ul class="message-list">
                            <?php foreach (array_reverse($_SESSION['contact_messages']) as $entry): ?>
                                <li class="message-item">
                                    <div class="message-meta">
                                        <strong><?= htmlspecialchars($entry['name'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($entry['email'], ENT_QUOTES, 'UTF-8') ?>)</strong>
                                        <span><?= htmlspecialchars($entry['topic'], ENT_QUOTES, 'UTF-8') ?> | <?= htmlspecialchars($entry['submitted_at'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                    <p><?= nl2br(htmlspecialchars($entry['message'], ENT_QUOTES, 'UTF-8')) ?></p>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </section>
            </div>
        </section>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
