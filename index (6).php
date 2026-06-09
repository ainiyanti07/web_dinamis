<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/db.php';
$pageTitle = 'Invoice';
$uid = userId();

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $conn->query("DELETE FROM invoice WHERE id=$id AND user_id=$uid");
    setFlash('success','Invoice dihapus.');
    header('Location: index.php'); exit;
}
if (isset($_GET['lunas'])) {
    $id = (int)$_GET['lunas'];
    $conn->query("UPDATE invoice SET status='lunas' WHERE id=$id AND user_id=$uid");
    setFlash('success','Invoice ditandai lunas.');
    header('Location: index.php'); exit;
}

$rows = $conn->query("SELECT * FROM invoice WHERE user_id=$uid ORDER BY tanggal DESC");
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="card">
  <div style="display:flex;justify-content:flex-end;margin-bottom:1rem;">
    <a href="tambah.php" class="btn btn-primary">🧾 Buat Invoice</a>
  </div>
  <div class="table-wrap">
  <table>
    <thead>
      <tr><th>No. Invoice</th><th>Tanggal</th><th>Klien</th><th>Jatuh Tempo</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php if (!$rows->num_rows): ?>
      <tr><td colspan="7" style="color:var(--muted);text-align:center;padding:2rem;">Belum ada invoice</td></tr>
    <?php endif;
    while($r=$rows->fetch_assoc()):
        $badge = ['draft'=>'badge-info','dikirim'=>'badge-warn','lunas'=>'badge-success'][$r['status']];
    ?>
      <tr>
        <td><strong><?= htmlspecialchars($r['nomor_invoice']) ?></strong></td>
        <td><?= $r['tanggal'] ?></td>
        <td><?= htmlspecialchars($r['nama_klien']) ?></td>
        <td><?= $r['jatuh_tempo'] ?></td>
        <td style="font-weight:700;"><?= rupiah($r['total']) ?></td>
        <td><span class="badge <?= $badge ?>"><?= ucfirst($r['status']) ?></span></td>
        <td style="white-space:nowrap;">
          <a href="cetak.php?id=<?= $r['id'] ?>" class="btn btn-secondary btn-sm" target="_blank">🖨️</a>
          <?php if($r['status']!=='lunas'): ?>
          <a href="?lunas=<?= $r['id'] ?>" class="btn btn-success btn-sm btn-confirm" data-msg="Tandai sebagai lunas?">✅</a>
          <?php endif; ?>
          <a href="?hapus=<?= $r['id'] ?>" class="btn btn-danger btn-sm btn-confirm" data-msg="Hapus invoice ini?">🗑️</a>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
