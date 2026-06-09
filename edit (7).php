<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/db.php';
$uid = userId();
$id  = (int)($_GET['id'] ?? 0);

$r = $conn->query("SELECT i.*,p.nama_usaha,p.alamat AS alamat_usaha,p.telepon,p.email_usaha
    FROM invoice i
    LEFT JOIN profil_umkm p ON p.user_id=i.user_id
    WHERE i.id=$id AND i.user_id=$uid");
if (!$r->num_rows) die('Invoice tidak ditemukan.');
$inv = $r->fetch_assoc();
$items = $conn->query("SELECT * FROM invoice_item WHERE invoice_id=$id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Invoice <?= htmlspecialchars($inv['nomor_invoice']) ?></title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Segoe UI', sans-serif; font-size: 13px; color: #1e293b; padding: 2rem; }
  .inv-header { display: flex; justify-content: space-between; margin-bottom: 2rem; border-bottom: 2px solid #2563eb; padding-bottom: 1rem; }
  .inv-logo { font-size: 1.4rem; font-weight: 800; color: #2563eb; }
  .inv-meta { text-align: right; }
  .inv-no { font-size: 1.2rem; font-weight: 700; color: #2563eb; }
  .parties { display: flex; justify-content: space-between; margin-bottom: 1.5rem; }
  .party h4 { font-size: .7rem; text-transform: uppercase; letter-spacing: .06em; color: #64748b; margin-bottom: .35rem; }
  table { width: 100%; border-collapse: collapse; margin: 1rem 0; }
  th { background: #2563eb; color: #fff; padding: .5rem .75rem; font-size: .75rem; }
  td { padding: .5rem .75rem; border-bottom: 1px solid #e2e8f0; }
  .totals { width: 260px; margin-left: auto; }
  .totals tr td { border: none; }
  .totals .grand { font-weight: 800; font-size: 1rem; color: #2563eb; border-top: 2px solid #2563eb; }
  .footer-note { margin-top: 2rem; font-size: .8rem; color: #64748b; border-top: 1px solid #e2e8f0; padding-top: .75rem; }
  .status-badge { display: inline-block; padding: .2rem .7rem; border-radius: 999px; font-size: .75rem; font-weight: 700; }
  .status-lunas { background: #dcfce7; color: #166534; }
  .status-draft { background: #dbeafe; color: #1e40af; }
  .status-dikirim { background: #fef3c7; color: #92400e; }
  .print-btn { margin-bottom: 1rem; }
  @media print { .print-btn { display: none !important; } }
</style>
</head>
<body>
<div class="print-btn">
  <button onclick="window.print()" style="background:#2563eb;color:#fff;border:none;padding:.5rem 1.25rem;border-radius:6px;cursor:pointer;font-size:.85rem;">🖨️ Cetak Invoice</button>
  <a href="index.php" style="margin-left:.5rem;color:#64748b;font-size:.85rem;">← Kembali</a>
</div>

<div class="inv-header">
  <div>
    <div class="inv-logo">💰 <?= htmlspecialchars($inv['nama_usaha'] ?? 'FinanceUMKM') ?></div>
    <div style="color:#64748b;font-size:.82rem;margin-top:.3rem;"><?= nl2br(htmlspecialchars($inv['alamat_usaha'] ?? '')) ?></div>
    <div style="color:#64748b;font-size:.82rem;"><?= htmlspecialchars($inv['telepon'] ?? '') ?> | <?= htmlspecialchars($inv['email_usaha'] ?? '') ?></div>
  </div>
  <div class="inv-meta">
    <div class="inv-no"><?= htmlspecialchars($inv['nomor_invoice']) ?></div>
    <div style="color:#64748b;font-size:.82rem;margin-top:.35rem;">Tanggal: <?= $inv['tanggal'] ?></div>
    <?php if($inv['jatuh_tempo']): ?>
    <div style="color:#64748b;font-size:.82rem;">Jatuh Tempo: <?= $inv['jatuh_tempo'] ?></div>
    <?php endif; ?>
    <div style="margin-top:.5rem;">
      <span class="status-badge status-<?= $inv['status'] ?>"><?= ucfirst($inv['status']) ?></span>
    </div>
  </div>
</div>

<div class="parties">
  <div class="party">
    <h4>Kepada Yth.</h4>
    <div style="font-weight:700;"><?= htmlspecialchars($inv['nama_klien']) ?></div>
    <div style="color:#64748b;font-size:.82rem;"><?= nl2br(htmlspecialchars($inv['alamat_klien'])) ?></div>
    <div style="color:#64748b;font-size:.82rem;"><?= htmlspecialchars($inv['telepon_klien']) ?></div>
  </div>
</div>

<table>
  <thead>
    <tr><th style="text-align:left;">Deskripsi</th><th>Qty</th><th style="text-align:right;">Harga Satuan</th><th style="text-align:right;">Subtotal</th></tr>
  </thead>
  <tbody>
  <?php while($it=$items->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($it['nama_item']) ?></td>
      <td style="text-align:center;"><?= $it['qty'] ?></td>
      <td style="text-align:right;"><?= rupiah($it['harga']) ?></td>
      <td style="text-align:right;"><?= rupiah($it['subtotal']) ?></td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>

<table class="totals">
  <tr><td>Subtotal</td><td style="text-align:right;"><?= rupiah($inv['subtotal']) ?></td></tr>
  <?php if($inv['diskon'] > 0): ?>
  <tr><td>Diskon</td><td style="text-align:right;color:#dc2626;">- <?= rupiah($inv['diskon']) ?></td></tr>
  <?php endif; ?>
  <?php if($inv['pajak'] > 0): $taxAmt = $inv['subtotal'] * ($inv['pajak']/100); ?>
  <tr><td>PPN (<?= $inv['pajak'] ?>%)</td><td style="text-align:right;"><?= rupiah($taxAmt) ?></td></tr>
  <?php endif; ?>
  <tr class="grand"><td>TOTAL</td><td style="text-align:right;"><?= rupiah($inv['total']) ?></td></tr>
</table>

<?php if($inv['catatan']): ?>
<div class="footer-note">
  <strong>Catatan:</strong> <?= nl2br(htmlspecialchars($inv['catatan'])) ?>
</div>
<?php endif; ?>
</body>
</html>
