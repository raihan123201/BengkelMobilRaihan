<?php
require_once '../config/koneksi.php';
require_once '../config/auth.php';
require_permission('transaksi_crud');
$page_title = "Input Transaksi Servis";

$today = date('Ymd');
$q_count = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM transaksi_servis WHERE DATE(created_at) = CURDATE()");
$urut = mysqli_fetch_assoc($q_count)['jml'] + 1;
$no_faktur_auto = "INV-" . $today . "-" . str_pad($urut, 3, '0', STR_PAD_LEFT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $no_faktur      = mysqli_real_escape_string($conn, $_POST['no_faktur']);
    $tanggal_servis = mysqli_real_escape_string($conn, $_POST['tanggal_servis']);
    $id_kendaraan   = (int)$_POST['id_kendaraan'];
    $nama_mekanik   = mysqli_real_escape_string($conn, $_POST['nama_mekanik']);
    $keluhan        = mysqli_real_escape_string($conn, $_POST['keluhan']);
    $metode_bayar   = mysqli_real_escape_string($conn, $_POST['metode_bayar']);
    $status_servis  = mysqli_real_escape_string($conn, $_POST['status_servis']);

    $items = $_POST['id_item'] ?? [];
    $qtys  = $_POST['qty'] ?? [];
    $total_biaya = 0;
    $detail_rows = [];

    for ($i = 0; $i < count($items); $i++) {
        $id_item = (int)$items[$i];
        $qty     = (int)$qtys[$i];
        if ($id_item > 0 && $qty > 0) {
            $q_item = mysqli_query($conn, "SELECT harga, kategori FROM layanan_sparepart WHERE id_item=$id_item");
            if ($d_item = mysqli_fetch_assoc($q_item)) {
                $harga = (float)$d_item['harga'];
                $subtotal = $harga * $qty;
                $total_biaya += $subtotal;
                $detail_rows[] = ['id_item'=>$id_item, 'qty'=>$qty, 'harga'=>$harga, 'subtotal'=>$subtotal, 'kategori'=>$d_item['kategori']];
            }
        }
    }

    if (count($detail_rows) > 0) {
        $sql_trx = "INSERT INTO transaksi_servis (no_faktur, tanggal_servis, id_kendaraan, nama_mekanik, keluhan, total_biaya, metode_bayar, status_servis)
                    VALUES ('$no_faktur', '$tanggal_servis', $id_kendaraan, '$nama_mekanik', '$keluhan', $total_biaya, '$metode_bayar', '$status_servis')";
        if (mysqli_query($conn, $sql_trx)) {
            $id_transaksi = mysqli_insert_id($conn);
            foreach ($detail_rows as $dr) {
                mysqli_query($conn, "INSERT INTO detail_transaksi (id_transaksi, id_item, qty, harga_satuan, subtotal) VALUES ($id_transaksi, {$dr['id_item']}, {$dr['qty']}, {$dr['harga']}, {$dr['subtotal']})");
                if ($dr['kategori'] === 'Sparepart') {
                    mysqli_query($conn, "UPDATE layanan_sparepart SET stok = GREATEST(0, stok - {$dr['qty']}) WHERE id_item = {$dr['id_item']}");
                }
            }
            header("Location: detail.php?id=$id_transaksi");
            exit;
        }
    } else {
        $error = "Pilih minimal 1 item jasa servis atau sparepart!";
    }
}

$kendaraan_list = mysqli_query($conn, "SELECT k.*, p.nama_pelanggan FROM kendaraan k JOIN pelanggan p ON k.id_pelanggan = p.id_pelanggan ORDER BY k.no_polisi ASC");
$item_list = mysqli_query($conn, "SELECT * FROM layanan_sparepart ORDER BY kategori ASC, nama_item ASC");
$items_json = [];
while ($it = mysqli_fetch_assoc($item_list)) $items_json[] = $it;

include '../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center pb-2 mb-4 border-bottom">
    <h3 class="fw-bold mb-0">Input Transaksi Servis Mobil</h3>
    <a href="index.php" class="btn btn-outline-secondary">Kembali</a>
</div>
<?php if (!empty($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
<form method="POST">
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold">Informasi Kendaraan & Servis</div>
                <div class="card-body">
                    <div class="mb-3"><label class="form-label">No. Faktur</label><input type="text" name="no_faktur" class="form-control bg-light fw-bold" value="<?= $no_faktur_auto ?>" readonly></div>
                    <div class="mb-3"><label class="form-label">Tanggal Servis</label><input type="date" name="tanggal_servis" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
                    <div class="mb-3"><label class="form-label">Pilih Kendaraan</label><select name="id_kendaraan" class="form-select" required><option value="">-- Pilih No. Polisi --</option><?php while ($k = mysqli_fetch_assoc($kendaraan_list)): ?><option value="<?= $k['id_kendaraan'] ?>"><?= htmlspecialchars($k['no_polisi'] . ' - ' . $k['merk'] . ' ' . $k['tipe_mobil'] . ' (' . $k['nama_pelanggan'] . ')') ?></option><?php endwhile; ?></select></div>
                    <div class="mb-3"><label class="form-label">Nama Mekanik</label><input type="text" name="nama_mekanik" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Keluhan</label><textarea name="keluhan" class="form-control" rows="2"></textarea></div>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="form-label">Metode Bayar</label><select name="metode_bayar" class="form-select"><option value="Tunai">Tunai</option><option value="Transfer Bank">Transfer Bank</option><option value="QRIS">QRIS</option><option value="Kartu Debit">Kartu Debit</option></select></div>
                        <div class="col-md-6 mb-3"><label class="form-label">Status</label><select name="status_servis" class="form-select"><option value="Lunas">Lunas</option><option value="Selesai">Selesai</option><option value="Proses">Proses</option></select></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center"><span class="fw-bold">Rincian Jasa & Sparepart</span><button type="button" class="btn btn-sm btn-success" onclick="tambahBaris()"><i class="bi bi-plus-circle me-1"></i> Tambah Baris</button></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead><tr><th>Jasa / Sparepart</th><th width="90">Qty</th><th width="140">Subtotal</th><th width="50"></th></tr></thead>
                            <tbody id="bodyItem"></tbody>
                            <tfoot><tr><th colspan="2" class="text-end">TOTAL BIAYA:</th><th colspan="2" class="fs-5 text-primary" id="grandTotal">Rp 0</th></tr></tfoot>
                        </table>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold mt-3"><i class="bi bi-save me-1"></i> Simpan Transaksi & Cetak Nota</button>
                </div>
            </div>
        </div>
    </div>
</form>
<script>
const masterItems = <?= json_encode($items_json) ?>;
function formatRupiah(a) { return 'Rp ' + Number(a).toLocaleString('id-ID'); }
function tambahBaris() {
    const tbody = document.getElementById('bodyItem');
    const tr = document.createElement('tr');
    let options = '<option value="" data-harga="0">-- Pilih Item --</option>';
    masterItems.forEach(item => { options += `<option value="${item.id_item}" data-harga="${item.harga}">[${item.kategori}] ${item.nama_item} - ${formatRupiah(item.harga)}</option>`; });
    tr.innerHTML = `<td><select name="id_item[]" class="form-select form-select-sm item-select" onchange="hitungTotal()" required>${options}</select></td><td><input type="number" name="qty[]" class="form-control form-control-sm qty-input" value="1" min="1" oninput="hitungTotal()" required></td><td class="subtotal-cell fw-semibold">Rp 0</td><td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusBaris(this)"><i class="bi bi-x"></i></button></td>`;
    tbody.appendChild(tr);
}
function hapusBaris(btn) { if (document.getElementById('bodyItem').children.length > 1) { btn.closest('tr').remove(); hitungTotal(); } }
function hitungTotal() {
    let total = 0;
    document.querySelectorAll('#bodyItem tr').forEach(tr => {
        const select = tr.querySelector('.item-select');
        const qty = parseInt(tr.querySelector('.qty-input').value) || 0;
        const harga = parseFloat(select.options[select.selectedIndex]?.dataset.harga || 0);
        const sub = harga * qty;
        tr.querySelector('.subtotal-cell').textContent = formatRupiah(sub);
        total += sub;
    });
    document.getElementById('grandTotal').textContent = formatRupiah(total);
}
tambahBaris();
</script>
<?php include '../includes/footer.php'; ?>
