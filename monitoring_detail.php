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

$page_title = 'Detail Monitoring Job';
$page_description = 'Detail monitoring job.';
include 'includes/layout-start.php';
include 'includes/header.php';
?>

<main class="px-4 py-8 sm:px-6">
    <div class="mx-auto max-w-4xl rounded-3xl border border-white/20 bg-white/10 p-6 shadow-2xl backdrop-blur-2xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">Detail Monitoring Job</h1>
                <p class="mt-1 text-sm text-white/70">Informasi lengkap job</p>
            </div>

            <div class="flex gap-3">
                <a href="monitoring_edit.php?id=<?= $data['id'] ?>"
                   class="rounded-2xl bg-blue-500/20 px-5 py-3 font-semibold text-blue-300 transition hover:bg-blue-500/30">
                    Edit
                </a>
                <a href="monitoring.php"
                   class="rounded-2xl border border-white/20 bg-white/10 px-5 py-3 font-semibold text-white transition hover:bg-white/20">
                    Kembali
                </a>
            </div>
        </div>

        <div class="mt-6 grid gap-5 md:grid-cols-2">
            <div>
                <p class="text-xs uppercase tracking-wide text-white/50">Tanggal</p>
                <p class="mt-1 text-white"><?= htmlspecialchars(date('d-m-Y', strtotime($data['tanggal']))) ?></p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wide text-white/50">Kode Unit</p>
                <p class="mt-1 text-white"><?= htmlspecialchars($data['kode_unit']) ?></p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wide text-white/50">Customer</p>
                <p class="mt-1 text-white"><?= htmlspecialchars($data['customer']) ?></p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wide text-white/50">Lokasi</p>
                <p class="mt-1 text-white"><?= htmlspecialchars($data['lokasi']) ?></p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wide text-white/50">Manpower</p>
                <p class="mt-1 text-white"><?= htmlspecialchars($data['manpower'] ?: '-') ?></p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wide text-white/50">Estimasi</p>
                <p class="mt-1 text-white"><?= htmlspecialchars($data['estimasi'] ?: '-') ?></p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wide text-white/50">Status</p>
                <p class="mt-1 text-white"><?= htmlspecialchars($data['status']) ?></p>
            </div>
        </div>

        <div class="mt-6">
            <p class="text-xs uppercase tracking-wide text-white/50">Problem</p>
            <div class="mt-2 rounded-2xl bg-white/5 p-4 text-white/90">
                <?= nl2br(htmlspecialchars($data['problem'])) ?>
            </div>
        </div>

        <div class="mt-6">
            <p class="text-xs uppercase tracking-wide text-white/50">Keterangan</p>
            <div class="mt-2 rounded-2xl bg-white/5 p-4 text-white/90">
                <?= nl2br(htmlspecialchars($data['keterangan'] ?: '-')) ?>
            </div>
        </div>
    </div>
</main>

<?php
include 'includes/footer.php';
include 'includes/layout-end.php';
?>