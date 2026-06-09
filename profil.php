<?php
session_start();
require_once 'config/db.php';

if (isset($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login    = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$login || !$password) {
        $error = 'Username/Email dan password wajib diisi.';
    } else {
        $stmt = $conn->prepare("SELECT id,username,password FROM users WHERE username=? OR email=? LIMIT 1");
        $stmt->bind_param('ss', $login, $login);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        if ($row && password_verify($password, $row['password'])) {
            $_SESSION['user_id']  = $row['id'];
            $_SESSION['username'] = $row['username'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Username/email atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login — FinanceUMKM</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-page">
  <div class="auth-box">
    <div class="auth-logo">💰</div>
    <div class="auth-title">Masuk ke FinanceUMKM</div>
    <?php if ($error): ?><div style="background:#fee2e2;color:#991b1b;padding:.65rem 1rem;border-radius:6px;margin-bottom:1rem;"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST">
      <div class="form-group" style="margin-bottom:.85rem;">
        <label>Username atau Email</label>
        <input type="text" name="login" required autofocus value="<?= htmlspecialchars($_POST['login']??'') ?>">
      </div>
      <div class="form-group" style="margin-bottom:1.25rem;">
        <label>Password</label>
        <input type="password" name="password" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:.65rem;">Login</button>
    </form>
    <div class="auth-link">Belum punya akun? <a href="register.php">Daftar</a></div>
  </div>
</div>
</body>
</html>
