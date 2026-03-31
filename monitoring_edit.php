<?php
include 'config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    die('ID tidak valid.');
}

$query = "SELECT * FROM job_monitoring WHERE id = $id";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die('Data tidak ditemukan.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal'] ?? '');
    $kode_unit = mysqli_real_escape_string($conn, $_POST['kode_unit'] ?? '');
    $customer = mysqli_real_escape_string($conn, $_POST['customer'] ?? '');
    $problem = mysqli_real_escape_string($conn, $_POST['problem'] ?? '');
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi'] ?? '');
    $manpower = mysqli_real_escape_string($conn, $_POST['manpower'] ?? '');
    $estimasi = mysqli_real_escape_string($conn, $_POST['estimasi'] ?? '');
    $status = mysqli_real_escape_string($conn, $_POST['status'] ?? '');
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

    $sql = "UPDATE job_monitoring SET
        tanggal = '$tanggal',
        kode_unit = '$kode_unit',
        customer = '$customer',
        problem = '$problem',
        lokasi = '$lokasi',
        manpower = '$manpower',
        estimasi = '$estimasi',
        status = '$status',
        keterangan = '$keterangan',

        wo_ts = '$wo_ts',
        wo_ri = '$wo_ri',
        srd = '$srd',
        sri = '$sri',
        notif = '$notif',

        sa = '$sa',
        e = '$e',
        m = '$m',
        i = '$i',
        l = '$l',
        a = '$a',
        d = '$d',
        o = '$o',

        status_lanjutan = '$status_lanjutan',
        remark = '$remark'
        WHERE id = $id
    ";

    mysqli_query($conn, $sql) or die('Gagal update: ' . mysqli_error($conn));

    header('Location: monitoring.php');
    exit;
}

$page_title = 'Edit Monitoring Job';
$page_description = 'Edit data monitoring pembagian job.';
include 'includes/layout-start.php';
include 'includes/header.php';
?>

<main class="px-4 py-8 sm:px-6">
    <div class="mx-auto max-w-5xl rounded-3xl border border-white/20 bg-white/10 p-6 shadow-2xl backdrop-blur-2xl">
        <h1 class="text-2xl font-bold text-white">Edit Monitoring Job</h1>
        <p class="mt-1 text-sm text-white/70">Ubah data monitoring job dengan detail lengkap</p>

        <form method="POST" class="mt-6 space-y-6">

            <!-- DATA UTAMA -->
            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm text-white/80">Tanggal</label>
                    <input
                        type="date"
                        name="tanggal"
                        value="<?= htmlspecialchars($data['tanggal']) ?>"
                        class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none"
                        required
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Kode Unit</label>
                    <input
                        type="text"
                        name="kode_unit"
                        value="<?= htmlspecialchars($data['kode_unit']) ?>"
                        class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none"
                        required
                    >
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm text-white/80">Customer</label>
                    <input
                        type="text"
                        name="customer"
                        value="<?= htmlspecialchars($data['customer']) ?>"
                        class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none"
                        required
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Lokasi</label>
                    <input
                        type="text"
                        name="lokasi"
                        value="<?= htmlspecialchars($data['lokasi']) ?>"
                        class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none"
                        required
                    >
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm text-white/80">Problem</label>
                <textarea
                    name="problem"
                    rows="3"
                    class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none"
                    required><?= htmlspecialchars($data['problem']) ?></textarea>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm text-white/80">Manpower</label>
                    <textarea
                        name="manpower"
                        rows="2"
                        class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none"><?= htmlspecialchars($data['manpower']) ?></textarea>
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Estimasi</label>
                    <input
                        type="text"
                        name="estimasi"
                        value="<?= htmlspecialchars($data['estimasi']) ?>"
                        class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none"
                    >
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm text-white/80">Status Utama</label>
                    <select
                        name="status"
                        class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none">
                        <option value="Open" <?= $data['status'] === 'Open' ? 'selected' : '' ?>>Open</option>
                        <option value="On Progress" <?= $data['status'] === 'On Progress' ? 'selected' : '' ?>>On Progress</option>
                        <option value="Done" <?= $data['status'] === 'Done' ? 'selected' : '' ?>>Done</option>
                        <option value="Pending" <?= $data['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Status Lanjutan</label>
                    <select
                        name="status_lanjutan"
                        class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none">
                        <option value="">Pilih</option>
                        <option value="Pending Part" <?= $data['status_lanjutan'] === 'Pending Part' ? 'selected' : '' ?>>Pending Part</option>
                        <option value="Pending Manpower" <?= $data['status_lanjutan'] === 'Pending Manpower' ? 'selected' : '' ?>>Pending Manpower</option>
                        <option value="Waiting Approval" <?= $data['status_lanjutan'] === 'Waiting Approval' ? 'selected' : '' ?>>Waiting Approval</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm text-white/80">Keterangan</label>
                <textarea
                    name="keterangan"
                    rows="3"
                    class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none"><?= htmlspecialchars($data['keterangan']) ?></textarea>
            </div>

            <!-- DOKUMEN / WO -->
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <h2 class="text-lg font-semibold text-white">Dokumen & WO</h2>

                <div class="mt-4 grid gap-5 md:grid-cols-2 xl:grid-cols-5">
                    <div>
                        <label class="mb-2 block text-sm text-white/80">WO TS</label>
                        <input type="text" name="wo_ts" value="<?= htmlspecialchars($data['wo_ts']) ?>" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm text-white/80">WO RI</label>
                        <input type="text" name="wo_ri" value="<?= htmlspecialchars($data['wo_ri']) ?>" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm text-white/80">SRD</label>
                        <input type="text" name="srd" value="<?= htmlspecialchars($data['srd']) ?>" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm text-white/80">SRI</label>
                        <input type="text" name="sri" value="<?= htmlspecialchars($data['sri']) ?>" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm text-white/80">Notif</label>
                        <input type="text" name="notif" value="<?= htmlspecialchars($data['notif']) ?>" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none">
                    </div>
                </div>
            </div>

            <!-- DOCUMENT CHECK -->
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <h2 class="text-lg font-semibold text-white">Document Check</h2>

                <div class="mt-4 grid gap-4 md:grid-cols-4 xl:grid-cols-8">
                    <div>
                        <label class="mb-2 block text-sm uppercase text-white/80">SA</label>
                        <input type="text" name="sa" value="<?= htmlspecialchars($data['sa']) ?>" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm uppercase text-white/80">E</label>
                        <input type="text" name="e" value="<?= htmlspecialchars($data['e']) ?>" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm uppercase text-white/80">M</label>
                        <input type="text" name="m" value="<?= htmlspecialchars($data['m']) ?>" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm uppercase text-white/80">I</label>
                        <input type="text" name="i" value="<?= htmlspecialchars($data['i']) ?>" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm uppercase text-white/80">L</label>
                        <input type="text" name="l" value="<?= htmlspecialchars($data['l']) ?>" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm uppercase text-white/80">A</label>
                        <input type="text" name="a" value="<?= htmlspecialchars($data['a']) ?>" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm uppercase text-white/80">D</label>
                        <input type="text" name="d" value="<?= htmlspecialchars($data['d']) ?>" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm uppercase text-white/80">O</label>
                        <input type="text" name="o" value="<?= htmlspecialchars($data['o']) ?>" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none">
                    </div>
                </div>
            </div>

            <!-- REMARK -->
            <div>
                <label class="mb-2 block text-sm text-white/80">Remark</label>
                <textarea
                    name="remark"
                    rows="4"
                    class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none"><?= htmlspecialchars($data['remark']) ?></textarea>
            </div>

            <div class="flex gap-3">
                <a href="monitoring.php"
                   class="rounded-2xl border border-white/20 bg-white/10 px-5 py-3 font-semibold text-white transition hover:bg-white/20">
                    Kembali
                </a>

                <button
                    type="submit"
                    class="rounded-2xl bg-linear-to-r from-orange-400 to-orange-700 px-5 py-3 font-semibold text-white shadow-lg transition hover:scale-[1.02]">
                    Update
                </button>
            </div>

        </form>
    </div>
</main>

<?php
include 'includes/footer.php';
include 'includes/layout-end.php';
?>