<?php
session_start();
require_once 'config/db.php';

if (isset($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if (!$username || !$email || !$password) {
        $error = 'Semua field wajib diisi.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak cocok.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows) {
            $error = 'Username atau email sudah terdaftar.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins  = $conn->prepare("INSERT INTO users (username,email,password) VALUES (?,?,?)");
            $ins->bind_param('sss', $username, $email, $hash);
            if ($ins->execute()) {
                $_SESSION['user_id']  = $conn->insert_id;
                $_SESSION['username'] = $username;
                header('Location: pages/profil.php?first=1');
                exit;
            } else {
                $error = 'Gagal mendaftar. Coba lagi.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Daftar — FinanceUMKM</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-page">
  <div class="auth-box">
    <div class="auth-logo">💰</div>
    <div class="auth-title">Buat Akun FinanceUMKM</div>
    <?php if ($error): ?><div style="background:#fee2e2;color:#991b1b;padding:.65rem 1rem;border-radius:6px;margin-bottom:1rem;"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST">
      <div class="form-group" style="margin-bottom:.85rem;">
        <label>Username</label>
        <input type="text" name="username" required placeholder="contoh: tokobudi" value="<?= htmlspecialchars($_POST['username']??'') ?>">
      </div>
      <div class="form-group" style="margin-bottom:.85rem;">
        <label>Email</label>
        <input type="email" name="email" required placeholder="email@usaha.com" value="<?= htmlspecialchars($_POST['email']??'') ?>">
      </div>
      <div class="form-group" style="margin-bottom:.85rem;">
        <label>Password</label>
        <input type="password" name="password" required placeholder="Min 6 karakter">
      </div>
      <div class="form-group" style="margin-bottom:1.25rem;">
        <label>Konfirmasi Password</label>
        <input type="password" name="confirm" required placeholder="Ulangi password">
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:.65rem;">Daftar Sekarang</button>
    </form>
    <div class="auth-link">Sudah punya akun? <a href="login.php">Login</a></div>
  </div>
</div>
</body>
</html>
