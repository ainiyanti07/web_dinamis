<?php
// includes/header.php
requireLogin();
$profil = null;
if (isLoggedIn()) {
    $uid = userId();
    $r   = $conn->query("SELECT nama_usaha FROM profil_umkm WHERE user_id=$uid");
    if ($r && $r->num_rows) $profil = $r->fetch_assoc();
}
$namaUsaha = $profil['nama_usaha'] ?? 'FinanceUMKM';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $pageTitle ?? 'Dashboard' ?> — FinanceUMKM</title>
<link rel="stylesheet" href="/financeumkm/assets/css/style.css">
</head>
<body>
<div class="wrapper">
<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="brand">
    <span class="brand-icon">💰</span>
    <span><?= htmlspecialchars($namaUsaha) ?></span>
  </div>
  <nav>
    <a href="/financeumkm/dashboard.php" <?= (basename($_SERVER['PHP_SELF'])=='dashboard.php'?'class="active"':'') ?>>
      🏠 Dashboard
    </a>
    <div class="nav-label">INVENTARIS</div>
    <a href="/financeumkm/pages/produk/index.php" <?= (strpos($_SERVER['PHP_SELF'],'produk')!==false?'class="active"':'') ?>>
      📦 Produk
    </a>
    <a href="/financeumkm/pages/stok/index.php" <?= (strpos($_SERVER['PHP_SELF'],'stok')!==false?'class="active"':'') ?>>
      🔄 Kelola Stok
    </a>
    <div class="nav-label">KEUANGAN</div>
    <a href="/financeumkm/pages/pendapatan/index.php" <?= (strpos($_SERVER['PHP_SELF'],'pendapatan')!==false?'class="active"':'') ?>>
      📈 Pendapatan
    </a>
    <a href="/financeumkm/pages/pengeluaran/index.php" <?= (strpos($_SERVER['PHP_SELF'],'pengeluaran')!==false?'class="active"':'') ?>>
      📉 Pengeluaran
    </a>
    <a href="/financeumkm/pages/invoice/index.php" <?= (strpos($_SERVER['PHP_SELF'],'invoice')!==false?'class="active"':'') ?>>
      🧾 Invoice
    </a>
    <div class="nav-label">LAPORAN</div>
    <a href="/financeumkm/pages/laporan/laba_rugi.php" <?= (strpos($_SERVER['PHP_SELF'],'laba_rugi')!==false?'class="active"':'') ?>>
      📊 Laba Rugi
    </a>
    <a href="/financeumkm/pages/laporan/arus_kas.php" <?= (strpos($_SERVER['PHP_SELF'],'arus_kas')!==false?'class="active"':'') ?>>
      💧 Arus Kas
    </a>
    <a href="/financeumkm/pages/laporan/ringkasan.php" <?= (strpos($_SERVER['PHP_SELF'],'ringkasan')!==false?'class="active"':'') ?>>
      📋 Ringkasan Akuntansi
    </a>
    <div class="nav-label">AKUN</div>
    <a href="/financeumkm/pages/profil.php" <?= (strpos($_SERVER['PHP_SELF'],'profil')!==false?'class="active"':'') ?>>
      🏢 Profil UMKM
    </a>
    <a href="/financeumkm/logout.php">🚪 Logout</a>
  </nav>
</aside>

<!-- MAIN CONTENT -->
<main class="content">
<div class="topbar">
  <h1 class="page-title"><?= $pageTitle ?? 'Dashboard' ?></h1>
  <div class="topbar-user">👤 <?= userName() ?></div>
</div>
<div class="inner">
<?= getFlash() ?>
