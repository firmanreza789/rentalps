<?php
// load config heula meh session_start() jalan samemeh aya HTML nu kaluar
require_once __DIR__ . '/config.php';

// lamun geus login, langsung asupkeun ka halaman utama
if (($_SESSION['status'] ?? '') === 'login') {
    header("Location: index.php");
    exit;
}

$username = '';
$err = '';
$info = '';

// tangkep pesen status tina redirect (belum_login, logout, atawa beres daftar)
$pesan = $_GET['pesan'] ?? '';
if ($pesan === 'belum_login') {
    $err = "Silakan login terlebih dahulu untuk mengakses aplikasi.";
} elseif ($pesan === 'logout') {
    $info = "Anda berhasil logout.";
} elseif ($pesan === 'daftar_sukses') {
    $info = "Akun berhasil didaftarkan. Silakan login memakai akun baru Anda.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';

    // bates percobaan login, lamun salah 5 kali dikunci heula 60 detik meh teu di-spam
    $kunciSampai = $_SESSION['kunci_sampai'] ?? 0;
    if (time() < $kunciSampai) {
        $sisa = $kunciSampai - time();
        $err = "Terlalu banyak percobaan gagal. Coba lagi dalam {$sisa} detik.";
    } elseif ($username === '' || $pass === '') {
        $err = "Username dan password wajib diisi!";
    } else {
        $pdo = get_db();
        if ($pdo) {
            try {
                // pake prepared statement meh aman tina SQL injection, ulah langsung digabung string kana SQL
                $stmt = $pdo->prepare("SELECT id, username, password, role FROM users WHERE username = :username LIMIT 1");
                $stmt->execute([':username' => $username]);
                $user = $stmt->fetch();

                // pariksa password make password_verify() ka hash bcrypt ti databse (teu make plain-text)
                if ($user && password_verify($pass, $user['password'])) {
                    // reset hitungan gagal terus ganti session ID anyar meh lewih aman
                    unset($_SESSION['gagal_login'], $_SESSION['kunci_sampai']);
                    session_regenerate_id(true);

                    // simpen data login jeung role user kana session server
                    $_SESSION['user_id']  = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role']     = $user['role'];
                    $_SESSION['status']   = 'login';

                    header("Location: index.php");
                    exit;
                }

                // lamun salah, tambah hitungan gagal login
                $_SESSION['gagal_login'] = ($_SESSION['gagal_login'] ?? 0) + 1;
                if ($_SESSION['gagal_login'] >= 5) {
                    $_SESSION['kunci_sampai'] = time() + 60;
                    $_SESSION['gagal_login'] = 0;
                    $err = "Salah password 5 kali. Login dikunci sementara selama 60 detik.";
                } else {
                    $err = "Username atau password salah!";
                }
            } catch (PDOException $e) {
                error_log("Login Error: " . $e->getMessage());
                $err = "Terjadi kendala saat proses login.";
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
    <title>Login - Rental PS</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <div class="kotak-auth">
        <h2>Login Rental PS</h2>

        <?php if ($info !== ''): ?>
            <div class="pesan-sukses"><?= e($info); ?></div>
        <?php endif; ?>

        <?php if ($err !== ''): ?>
            <div class="pesan-error"><?= e($err); ?></div>
        <?php endif; ?>

        <!-- login wajib make metode POST meh password teu kaluar di URL -->
        <form method="POST" action="login.php">
            <div class="form-grup">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required autofocus value="<?= e($username); ?>">
            </div>

            <div class="form-grup">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-biru" style="width: 100%;">Masuk</button>
        </form>

        <p style="margin-top: 12px; margin-bottom: 0; font-size: 13px;">
            Belum punya akun? <a href="register.php">Daftar di sini</a>
        </p>
    </div>

</body>
</html>
