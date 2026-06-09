<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/db.php';
$pageTitle = 'Buat Invoice';
$uid = userId();

// Generate nomor invoice
$lastInv = $conn->query("SELECT nomor_invoice FROM invoice WHERE user_id=$uid ORDER BY id DESC LIMIT 1")->fetch_assoc();
$lastNum = 1;
if ($lastInv) {
    preg_match('/(\d+)$/', $lastInv['nomor_invoice'], $m);
    if ($m) $lastNum = (int)$m[1] + 1;
}
$nomorDefault = 'INV-' . date('Ym') . '-' . str_pad($lastNum, 3, '0', STR_PAD_LEFT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomor     = trim($_POST['nomor_invoice'] ?? '');
    $tanggal   = $_POST['tanggal'] ?? date('Y-m-d');
    $jatuh     = $_POST['jatuh_tempo'] ?? '';
    $klien     = trim($_POST['nama_klien'] ?? '');
    $alamatK   = trim($_POST['alamat_klien'] ?? '');
    $telp      = trim($_POST['telepon_klien'] ?? '');
    $catatan   = trim($_POST['catatan'] ?? '');
    $diskon    = (float)($_POST['diskon'] ?? 0);
    $pajak     = (float)($_POST['pajak'] ?? 0);
    $items     = $_POST['items'] ?? [];

    if (!$nomor || !$klien || empty($items)) {
        setFlash('danger','Nomor invoice, nama klien, dan minimal 1 item wajib diisi.');
    } else {
        $subtotal = 0;
        foreach ($items as $it) {
            $subtotal += (float)$it['qty'] * (float)$it['harga'];
        }
        $totalTax   = $subtotal * ($pajak / 100);
        $total      = $subtotal - $diskon + $totalTax;
        $stmt = $conn->prepare("INSERT INTO invoice (user_id,nomor_invoice,tanggal,jatuh_tempo,nama_klien,alamat_klien,telepon_klien,catatan,subtotal,diskon,pajak,total,status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,'draft')");
        $stmt->bind_param('isssssssdddd',$uid,$nomor,$tanggal,$jatuh,$klien,$alamatK,$telp,$catatan,$subtotal,$diskon,$pajak,$total);
        $stmt->execute();
        $invId = $conn->insert_id;

        foreach ($items as $it) {
            $nm  = trim($it['nama'] ?? '');
            $qty = (int)($it['qty'] ?? 1);
            $hrg = (float)($it['harga'] ?? 0);
            $sub = $qty * $hrg;
            if (!$nm) continue;
            $si = $conn->prepare("INSERT INTO invoice_item (invoice_id,nama_item,qty,harga,subtotal) VALUES (?,?,?,?,?)");
            $si->bind_param('iiddd',$invId,$nm,$qty,$hrg,$sub);
            $si->execute();
        }
        setFlash('success','Invoice berhasil dibuat.');
        header('Location: index.php'); exit;
    }
}
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="card" style="max-width:800px;">
  <div class="card-title">🧾 Buat Invoice Baru</div>
  <form method="POST" id="invForm">
    <div class="form-grid">
      <div class="form-group">
        <label>Nomor Invoice *</label>
        <input type="text" name="nomor_invoice" required value="<?= htmlspecialchars($nomorDefault) ?>">
      </div>
      <div class="form-group">
        <label>Tanggal *</label>
        <input type="date" name="tanggal" required value="<?= date('Y-m-d') ?>">
      </div>
      <div class="form-group">
        <label>Jatuh Tempo</label>
        <input type="date" name="jatuh_tempo" value="<?= date('Y-m-d', strtotime('+30 days')) ?>">
      </div>
      <div class="form-group">
        <label>Nama Klien *</label>
        <input type="text" name="nama_klien" required>
      </div>
      <div class="form-group">
        <label>Telepon Klien</label>
        <input type="text" name="telepon_klien">
      </div>
    </div>
    <div class="form-group" style="margin:.75rem 0;">
      <label>Alamat Klien</label>
      <textarea name="alamat_klien" rows="2"></textarea>
    </div>

    <!-- ITEMS -->
    <div style="margin:1rem 0;">
      <div style="font-weight:700;margin-bottom:.5rem;">Item / Produk</div>
      <div id="itemList">
        <div class="item-row" style="display:grid;grid-template-columns:3fr 1fr 2fr auto;gap:.5rem;margin-bottom:.5rem;align-items:center;">
          <input type="text" name="items[0][nama]" placeholder="Nama item" required style="padding:.4rem .65rem;border:1px solid var(--border);border-radius:6px;">
          <input type="number" name="items[0][qty]" placeholder="Qty" min="1" value="1" required style="padding:.4rem .65rem;border:1px solid var(--border);border-radius:6px;">
          <input type="number" name="items[0][harga]" placeholder="Harga satuan" min="0" required style="padding:.4rem .65rem;border:1px solid var(--border);border-radius:6px;">
          <button type="button" class="btn btn-danger btn-sm" onclick="removeItem(this)">✕</button>
        </div>
      </div>
      <button type="button" class="btn btn-secondary btn-sm" onclick="addItem()">➕ Tambah Item</button>
    </div>

    <div class="form-grid" style="max-width:400px;">
      <div class="form-group">
        <label>Diskon (Rp)</label>
        <input type="number" name="diskon" min="0" value="0">
      </div>
      <div class="form-group">
        <label>Pajak / PPN (%)</label>
        <input type="number" name="pajak" min="0" max="100" value="0" step="0.1">
      </div>
    </div>
    <div class="form-group" style="margin:.75rem 0;">
      <label>Catatan</label>
      <textarea name="catatan" rows="2" placeholder="Terima kasih atas kepercayaan Anda..."></textarea>
    </div>
    <div class="form-actions" style="margin-top:1rem;">
      <button type="submit" class="btn btn-primary">💾 Simpan Invoice</button>
      <a href="index.php" class="btn btn-secondary">Batal</a>
    </div>
  </form>
</div>
<script>
let idx = 1;
function addItem() {
  const d = document.getElementById('itemList');
  d.insertAdjacentHTML('beforeend', `
    <div class="item-row" style="display:grid;grid-template-columns:3fr 1fr 2fr auto;gap:.5rem;margin-bottom:.5rem;align-items:center;">
      <input type="text" name="items[${idx}][nama]" placeholder="Nama item" required style="padding:.4rem .65rem;border:1px solid var(--border);border-radius:6px;">
      <input type="number" name="items[${idx}][qty]" placeholder="Qty" min="1" value="1" required style="padding:.4rem .65rem;border:1px solid var(--border);border-radius:6px;">
      <input type="number" name="items[${idx}][harga]" placeholder="Harga satuan" min="0" required style="padding:.4rem .65rem;border:1px solid var(--border);border-radius:6px;">
      <button type="button" class="btn btn-danger btn-sm" onclick="removeItem(this)">✕</button>
    </div>`);
  idx++;
}
function removeItem(btn) {
  const rows = document.querySelectorAll('.item-row');
  if (rows.length > 1) btn.closest('.item-row').remove();
}
</script>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
