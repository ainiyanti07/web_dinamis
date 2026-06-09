<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/db.php';
$pageTitle = 'Kelola Stok';
$uid = userId();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produk_id  = (int)($_POST['produk_id'] ?? 0);
    $jenis      = $_POST['jenis'] ?? '';
    $jumlah     = (int)($_POST['jumlah'] ?? 0);
    $keterangan = trim($_POST['keterangan'] ?? '');
    $tanggal    = $_POST['tanggal'] ?? date('Y-m-d');
    if (!$produk_id || !in_array($jenis,['masuk','keluar']) || $jumlah <= 0) {
        setFlash('danger','Data tidak lengkap atau jumlah tidak valid.');
    } else {
        $stmt = $conn->prepare("INSERT INTO stok_transaksi (user_id,produk_id,jenis,jumlah,keterangan,tanggal) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param('iiisss',$uid,$produk_id,$jenis,$jumlah,$keterangan,$tanggal);
        $stmt->execute();
        $op = $jenis === 'masuk' ? '+' : '-';
        $conn->query("UPDATE produk SET stok=stok$op$jumlah WHERE id=$produk_id AND user_id=$uid");
        setFlash('success','Stok berhasil dicatat.');
        header('Location: index.php'); exit;
    }
}

$produkList = $conn->query("SELECT id,nama_produk,stok,satuan FROM produk WHERE user_id=$uid ORDER BY nama_produk");
$riwayat = $conn->query("SELECT s.*,p.nama_produk FROM stok_transaksi s JOIN produk p ON s.produk_id=p.id WHERE s.user_id=$uid ORDER BY s.tanggal DESC, s.id DESC LIMIT 30");
require_once __DIR__ . '/../../includes/header.php';
?>

<div style="display:grid;grid-template-columns:340px 1fr;gap:1.25rem;align-items:start;flex-wrap:wrap;">

<div class="card">
  <div class="card-title">📥 Catat Stok Masuk / Keluar</div>
  <form method="POST">
    <div class="form-group" style="margin-bottom:.75rem;">
      <label>Produk *</label>
      <select name="produk_id" required>
        <option value="">— Pilih Produk —</option>
        <?php while($p=$produkList->fetch_assoc()): ?>
        <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nama_produk']) ?> (Stok: <?= $p['stok'] ?> <?= $p['satuan'] ?>)</option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="form-group" style="margin-bottom:.75rem;">
      <label>Jenis *</label>
      <select name="jenis" required>
        <option value="masuk">📥 Stok Masuk</option>
        <option value="keluar">📤 Stok Keluar</option>
      </select>
    </div>
    <div class="form-group" style="margin-bottom:.75rem;">
      <label>Jumlah *</label>
      <input type="number" name="jumlah" min="1" required value="1">
    </div>
    <div class="form-group" style="margin-bottom:.75rem;">
      <label>Tanggal *</label>
      <input type="date" name="tanggal" required value="<?= date('Y-m-d') ?>">
    </div>
    <div class="form-group" style="margin-bottom:1rem;">
      <label>Keterangan</label>
      <input type="text" name="keterangan" placeholder="Pembelian dari supplier, penjualan, dll">
    </div>
    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">💾 Simpan</button>
  </form>
</div>

<div class="card">
  <div class="card-title">📋 Riwayat Stok (30 terakhir)</div>
  <div class="table-wrap">
  <table>
    <thead><tr><th>Tanggal</th><th>Produk</th><th>Jenis</th><th>Jumlah</th><th>Keterangan</th></tr></thead>
    <tbody>
    <?php if (!$riwayat->num_rows): ?>
      <tr><td colspan="5" style="color:var(--muted);text-align:center;padding:2rem;">Belum ada riwayat stok</td></tr>
    <?php endif;
    while($r=$riwayat->fetch_assoc()): ?>
      <tr>
        <td><?= $r['tanggal'] ?></td>
        <td><?= htmlspecialchars($r['nama_produk']) ?></td>
        <td>
          <?php if($r['jenis']==='masuk'): ?>
            <span class="badge badge-success">📥 Masuk</span>
          <?php else: ?>
            <span class="badge badge-danger">📤 Keluar</span>
          <?php endif; ?>
        </td>
        <td><?= $r['jumlah'] ?></td>
        <td><?= htmlspecialchars($r['keterangan']) ?></td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
  </div>
</div>

</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
