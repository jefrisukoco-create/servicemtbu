<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal'] ?? '');
    $kode_unit = mysqli_real_escape_string($conn, $_POST['kode_unit'] ?? '');
    $customer = mysqli_real_escape_string($conn, $_POST['customer'] ?? '');
    $problem = mysqli_real_escape_string($conn, $_POST['problem'] ?? '');
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi'] ?? '');
    $manpower = mysqli_real_escape_string($conn, $_POST['manpower'] ?? '');
    $estimasi = mysqli_real_escape_string($conn, $_POST['estimasi'] ?? '');
    $status = mysqli_real_escape_string($conn, $_POST['status'] ?? 'Open');
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan'] ?? '');
    $wo_ts = mysqli_real_escape_string($conn, $_POST['wo_ts'] ?? '');
    $wo_ri = mysqli_real_escape_string($conn, $_POST['wo_ri'] ?? '');
    $srd = mysqli_real_escape_string($conn, $_POST['srd'] ?? '');
    $sri = mysqli_real_escape_string($conn, $_POST['sri'] ?? '');
    $notif = mysqli_real_escape_string($conn, $_POST['notif'] ?? '');
    $sa = mysqli_real_escape_string($conn, $_POST['sa'] ?? '');
    $e = mysqli_real_escape_string($conn, $_POST['e'] ?? '');
    $m = mysqli_real_escape_string($conn, $_POST['m'] ?? '');
    $i = mysqli_real_escape_string($conn, $_POST['i'] ?? '');
    $l = mysqli_real_escape_string($conn, $_POST['l'] ?? '');
    $a = mysqli_real_escape_string($conn, $_POST['a'] ?? '');
    $d = mysqli_real_escape_string($conn, $_POST['d'] ?? '');
    $o = mysqli_real_escape_string($conn, $_POST['o'] ?? '');
    $status_lanjutan = mysqli_real_escape_string($conn, $_POST['status_lanjutan'] ?? '');
    $remark = mysqli_real_escape_string($conn, $_POST['remark'] ?? '');

    $sql = "INSERT INTO job_monitoring (
    tanggal, kode_unit, customer, problem, lokasi, manpower, estimasi, status, keterangan,
    wo_ts, wo_ri, srd, sri, notif, sa, e, m, i, l, a, d, o, status_lanjutan, remark
    ) VALUES (
        '$tanggal', '$kode_unit', '$customer', '$problem', '$lokasi', '$manpower', '$estimasi', '$status', '$keterangan',
        '$wo_ts', '$wo_ri', '$srd', '$sri', '$notif', '$sa', '$e', '$m', '$i', '$l', '$a', '$d', '$o', '$status_lanjutan', '$remark'
    )";

    mysqli_query($conn, $sql) or die('Gagal simpan: ' . mysqli_error($conn));

    header('Location: monitoring.php');
    exit;
}

$page_title = 'Tambah Monitoring Job';
$page_description = 'Tambah data monitoring pembagian job.';
include 'includes/layout-start.php';
include 'includes/header.php';
?>

<main class="px-4 py-8 sm:px-6">
    <div class="mx-auto max-w-4xl rounded-3xl border border-white/20 bg-white/10 p-6 shadow-2xl backdrop-blur-2xl">
        <h1 class="text-2xl font-bold text-white">Tambah Monitoring Job</h1>
        <p class="mt-1 text-sm text-white/70">Input job baru untuk scheduler / P5M</p>

        <form method="POST" class="mt-6 space-y-5">
            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm text-white/80">Tanggal</label>
                    <input type="date" name="tanggal" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none" required>
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Kode Unit</label>
                    <input type="text" name="kode_unit" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none" required>
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm text-white/80">Customer</label>
                    <input type="text" name="customer" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none" required>
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Lokasi</label>
                    <input type="text" name="lokasi" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none" required>
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm text-white/80">Problem</label>
                <textarea name="problem" rows="3" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none" required></textarea>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm text-white/80">Manpower</label>
                    <textarea name="manpower" rows="2" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none"></textarea>
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Estimasi</label>
                    <input type="text" name="estimasi" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none" placeholder="Contoh: 2 hari">
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm text-white/80">Status</label>
                    <select name="status" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none">
                        <option value="Open">Open</option>
                        <option value="On Progress">On Progress</option>
                        <option value="Done">Done</option>
                        <option value="Pending">Pending</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm text-white/80">Keterangan</label>
                <textarea name="keterangan" rows="3" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none"></textarea>
            </div>
            <!-- mulai sini -->
            
            <!-- < class="grid gap-5 md:grid-cols-2 xl:grid-cols-3"> -->
            <div>
                <label class="mb-2 block text-sm text-white/80">WO TS</label>
                <input type="text" name="wo_ts" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm text-white/80">WO RI</label>
                <input type="text" name="wo_ri" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm text-white/80">SRD</label>
                <input type="text" name="srd" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm text-white/80">SRI</label>
                <input type="text" name="sri" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm text-white/80">Notif</label>
                <input type="text" name="notif" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm text-white/80">Status Lanjutan</label>
                <select name="status_lanjutan" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none">
                    <option value="">Pilih</option>
                    <option value="Pending Part">Pending Part</option>
                    <option value="Pending Manpower">Pending Manpower</option>
                    <option value="Waiting Approval">Waiting Approval</option>
                </select>
            </div>
            <!-- sampek sini -->
             <div class="grid gap-4 md:grid-cols-4 xl:grid-cols-8">
                <?php foreach (['sa','e','m','i','l','a','d','o'] as $doc): ?>
                    <div>
                        <label class="mb-2 block text-sm uppercase text-white/80"><?= strtoupper($doc) ?></label>
                        <input type="text" name="<?= $doc ?>" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none">
                    </div>
                <?php endforeach; ?>
            </div>
            <div>
                <label class="mb-2 block text-sm text-white/80">Remark</label>
                <textarea name="remark" rows="3" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none"></textarea>
            </div>

            <div class="flex gap-3">
                <a href="monitoring.php"
                   class="rounded-2xl border border-white/20 bg-white/10 px-5 py-3 font-semibold text-white transition hover:bg-white/20">
                    Kembali
                </a>
                <button type="submit"
                        class="rounded-2xl bg-linear-to-r from-orange-400 to-orange-700 px-5 py-3 font-semibold text-white shadow-lg transition hover:scale-[1.02]">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</main>

<?php
include 'includes/footer.php';
include 'includes/layout-end.php';
?>