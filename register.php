<?php
// load config ti awal meh session aktif samemeh output HTML
require_once __DIR__ . '/config.php';

if (($_SESSION['status'] ?? '') === 'login') {
    header("Location: index.php");
    exit;
}

$username = '';
$email = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $pass     = $_POST['password'] ?? '';
    $konfirm  = $_POST['konfirmasi'] ?? '';

    // validasi input di server, cek format email bener atawa henteu make filter_var()
    if ($username === '' || $email === '' || $pass === '') {
        $err = "Semua kolom wajib diisi!";
    } elseif (strlen($username) < 3) {
        $err = "Username minimal 3 karakter!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err = "Format email tidak valid!";
    } elseif (strlen($pass) < 6) {
        $err = "Password minimal 6 karakter!";
    } elseif ($pass !== $konfirm) {
        $err = "Konfirmasi password tidak cocok!";
    } else {
        $pdo = get_db();
        if ($pdo) {
            try {
                // cek bisi username atawa email geus aya nu make
                $cek = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = :u OR email = :e");
                $cek->execute([':u' => $username, ':e' => $email]);

                if ($cek->fetchColumn() > 0) {
                    $err = "Username atau email sudah terdaftar!";
                } else {
                    // hash passwordna heula make password_hash() samemeh disimpen ka databse
                    $hashPass = password_hash($pass, PASSWORD_DEFAULT);

                    // akun anyar otomatis jadi role 'user', teu meunang milih admin sorangan
                    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (:u, :e, :p, 'user')");
                    $stmt->execute([
                        ':u' => $username,
                        ':e' => $email,
                        ':p' => $hashPass,
                    ]);

                    header("Location: login.php?pesan=daftar_sukses");
                    exit;
                }
            } catch (PDOException $e) {
                error_log("Register Error: " . $e->getMessage());
                $err = "Gagal mendaftarkan akun baru.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Rental PS</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <div class="kotak-auth">
        <h2>Daftar Akun Baru</h2>

        <?php if ($err !== ''): ?>
            <div class="pesan-error"><?= e($err); ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <div class="form-grup">
                <label for="username">Username *</label>
                <input type="text" id="username" name="username" required value="<?= e($username); ?>">
            </div>

            <div class="form-grup">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" placeholder="contoh@email.com" required value="<?= e($email); ?>">
            </div>

            <div class="form-grup">
                <label for="password">Password * (min. 6 karakter)</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-grup">
                <label for="konfirmasi">Ulangi Password *</label>
                <input type="password" id="konfirmasi" name="konfirmasi" required>
            </div>

            <button type="submit" class="btn btn-biru" style="width: 100%;">Daftar</button>
        </form>

        <p style="margin-top: 12px; margin-bottom: 0; font-size: 13px;">
            Sudah punya akun? <a href="login.php">Kembali ke Login</a>
        </p>
    </div>

</body>
</html>
