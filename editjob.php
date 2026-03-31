<?php
include 'config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    die('ID tidak valid.');
}

$query = "SELECT * FROM jobs WHERE id = $id";
$result = mysqli_query($conn, $query);
$job = mysqli_fetch_assoc($result);

if (!$job) {
    die('Data pekerjaan tidak ditemukan.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tgl_input        = mysqli_real_escape_string($conn, $_POST['tgl_input']);
    $kode_unit        = mysqli_real_escape_string($conn, $_POST['kode_unit']);
    $judul_pekerjaan  = mysqli_real_escape_string($conn, $_POST['judul_pekerjaan']);
    $lokasi_kerja     = mysqli_real_escape_string($conn, $_POST['lokasi_kerja']);
    $sub_pekerjaan    = mysqli_real_escape_string($conn, $_POST['sub_pekerjaan']);
    $service_meter    = (int) $_POST['service_meter'];
    $odometer         = $_POST['odometer'] === '' ? 0 : (int) $_POST['odometer'];
    $manpower         = mysqli_real_escape_string($conn, $_POST['manpower']);
    $job_status       = mysqli_real_escape_string($conn, $_POST['job_status']);
    $job_description  = mysqli_real_escape_string($conn, $_POST['job_description']);
    $problem_log      = mysqli_real_escape_string($conn, $_POST['problem_log']);
    $mulai_traveling  = $_POST['mulai_traveling'] !== '' ? "'" . mysqli_real_escape_string($conn, $_POST['mulai_traveling']) . "'" : "NULL";
    $tiba_lokasi      = $_POST['tiba_lokasi'] !== '' ? "'" . mysqli_real_escape_string($conn, $_POST['tiba_lokasi']) . "'" : "NULL";
    $mulai_kerja      = mysqli_real_escape_string($conn, $_POST['mulai_kerja']);
    $selesai_kerja    = mysqli_real_escape_string($conn, $_POST['selesai_kerja']);

    $update = "UPDATE jobs SET
        tgl_input = '$tgl_input',
        kode_unit = '$kode_unit',
        judul_pekerjaan = '$judul_pekerjaan',
        lokasi_kerja = '$lokasi_kerja',
        sub_pekerjaan = '$sub_pekerjaan',
        service_meter = $service_meter,
        odometer = $odometer,
        manpower = '$manpower',
        job_status = '$job_status',
        job_description = '$job_description',
        problem_log = '$problem_log',
        mulai_traveling = $mulai_traveling,
        tiba_lokasi = $tiba_lokasi,
        mulai_kerja = '$mulai_kerja',
        selesai_kerja = '$selesai_kerja'
        WHERE id = $id";

    if (mysqli_query($conn, $update)) {
        header('Location: listjob.php');
        exit;
    } else {
        $error = 'Gagal update data: ' . mysqli_error($conn);
    }
}

$page_title = 'Edit Job | Update Job UT Service';
$page_description = 'Edit data pekerjaan.';
include 'includes/layout-start.php';
include 'includes/header.php';
?>

<main class="px-4 py-8 sm:px-6">
    <div class="mx-auto max-w-4xl rounded-3xl border border-white/20 bg-white/10 p-6 shadow-2xl backdrop-blur-2xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-white">✏️ Edit Pekerjaan</h1>
            <p class="mt-1 text-sm text-white/70">Perbarui data pekerjaan yang sudah diinput</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="mb-4 rounded-2xl border border-red-400/20 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-6">
            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm text-white/80">Tanggal</label>
                    <input type="date" name="tgl_input" value="<?= htmlspecialchars($job['tgl_input']) ?>"
                           class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md" required>
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Kode Unit</label>
                    <input type="text" name="kode_unit" value="<?= htmlspecialchars($job['kode_unit']) ?>"
                           class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md" required>
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm text-white/80">Judul Pekerjaan</label>
                <textarea name="judul_pekerjaan" rows="3"
                          class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md"
                          required><?= htmlspecialchars($job['judul_pekerjaan']) ?></textarea>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm text-white/80">Lokasi Kerja</label>
                    <input type="text" name="lokasi_kerja" value="<?= htmlspecialchars($job['lokasi_kerja']) ?>"
                           class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md" required>
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Sub Pekerjaan</label>
                    <input type="text" name="sub_pekerjaan" value="<?= htmlspecialchars($job['sub_pekerjaan']) ?>"
                           class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md" required>
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm text-white/80">SMR (h)</label>
                    <input type="number" name="service_meter" value="<?= htmlspecialchars($job['service_meter']) ?>"
                           class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md" required>
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Odometer (KM)</label>
                    <input type="number" name="odometer" value="<?= htmlspecialchars($job['odometer']) ?>"
                           class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md">
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm text-white/80">Manpower</label>
                <textarea name="manpower" rows="3"
                          class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md"
                          required><?= htmlspecialchars($job['manpower']) ?></textarea>
            </div>

            <div>
                <label class="mb-2 block text-sm text-white/80">Job Status</label>
                <select name="job_status"
                        class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md"
                        required>
                    <option value="Completed" <?= $job['job_status'] === 'Completed' ? 'selected' : '' ?>>Completed</option>
                    <option value="Not Completed" <?= $job['job_status'] === 'Not Completed' ? 'selected' : '' ?>>Not Completed / Continue</option>
                    <option value="Monitoring" <?= $job['job_status'] === 'Monitoring' ? 'selected' : '' ?>>Monitoring</option>
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm text-white/80">Job Description</label>
                <textarea name="job_description" rows="4"
                          class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md"
                          required><?= htmlspecialchars($job['job_description']) ?></textarea>
            </div>

            <div>
                <label class="mb-2 block text-sm text-white/80">Problem Log</label>
                <textarea name="problem_log" rows="3"
                          class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md"><?= htmlspecialchars($job['problem_log']) ?></textarea>
            </div>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label class="mb-2 block text-sm text-white/80">Mulai Traveling</label>
                    <input type="time" name="mulai_traveling" value="<?= htmlspecialchars($job['mulai_traveling']) ?>"
                           class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md">
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Tiba Lokasi</label>
                    <input type="time" name="tiba_lokasi" value="<?= htmlspecialchars($job['tiba_lokasi']) ?>"
                           class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md">
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Mulai Kerja</label>
                    <input type="time" name="mulai_kerja" value="<?= htmlspecialchars($job['mulai_kerja']) ?>"
                           class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md" required>
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Selesai Kerja</label>
                    <input type="time" name="selesai_kerja" value="<?= htmlspecialchars($job['selesai_kerja']) ?>"
                           class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md" required>
                </div>
            </div>

            <div class="flex gap-4 pt-4">
                <a href="listjob.php"
                   class="rounded-2xl border border-white/20 bg-white/10 px-5 py-3 font-semibold text-white backdrop-blur-md transition hover:bg-white/20">
                    Kembali
                </a>

                <button type="submit"
                        class="rounded-2xl bg-linear-to-r from-orange-400 to-orange-700 px-5 py-3 font-semibold text-white shadow-lg transition hover:scale-[1.02]">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</main>

<?php
include 'includes/footer.php';
include 'includes/layout-end.php';
?>