<?php
include 'config.php';

$page_title = 'List Job | Update Job UT Service';
$page_description = 'Daftar pekerjaan yang telah diinput.';

$search       = trim($_GET['search'] ?? '');
$tanggal_dari = trim($_GET['tanggal_dari'] ?? '');
$tanggal_sampai = trim($_GET['tanggal_sampai'] ?? '');
$status       = trim($_GET['status'] ?? '');

$where = [];

if ($search !== '') {
    $search_esc = mysqli_real_escape_string($conn, $search);
    $where[] = "(
        kode_unit LIKE '%$search_esc%' OR
        judul_pekerjaan LIKE '%$search_esc%' OR
        lokasi_kerja LIKE '%$search_esc%' OR
        manpower LIKE '%$search_esc%' OR
        job_description LIKE '%$search_esc%' OR
        problem_log LIKE '%$search_esc%'
    )";
}

if ($tanggal_dari !== '') {
    $tanggal_dari_esc = mysqli_real_escape_string($conn, $tanggal_dari);
    $where[] = "tgl_input >= '$tanggal_dari_esc'";
}

if ($tanggal_sampai !== '') {
    $tanggal_sampai_esc = mysqli_real_escape_string($conn, $tanggal_sampai);
    $where[] = "tgl_input <= '$tanggal_sampai_esc'";
}

if ($status !== '') {
    $status_esc = mysqli_real_escape_string($conn, $status);
    $where[] = "job_status = '$status_esc'";
}

$sql = "SELECT * FROM jobs";

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

include 'includes/layout-start.php';
include 'includes/header.php';
?>

<main class="px-4 py-8 sm:px-6">
    <div class="mx-auto max-w-7xl">

        <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">📋 List Pekerjaan</h1>
                <p class="mt-1 text-sm text-white/70">Daftar pekerjaan yang sudah terinput</p>
            </div>

            <a href="updatejob.php"
               class="inline-flex rounded-2xl bg-linear-to-r from-orange-400 to-orange-700 px-4 py-2 text-sm font-semibold text-white shadow-lg transition hover:scale-[1.02]">
                + Tambah Job
            </a>
        </div>

        <div class="mb-6 rounded-3xl border border-white/20 bg-white/10 p-5 shadow-2xl backdrop-blur-2xl">
            <form method="GET" class="grid gap-4 md:grid-cols-2 lg:grid-cols-5">
                
                <div class="lg:col-span-2">
                    <label class="mb-2 block text-sm text-white/80">Search</label>
                    <input
                        type="text"
                        name="search"
                        value="<?= htmlspecialchars($search) ?>"
                        placeholder="Cari unit, pekerjaan, lokasi, manpower..."
                        class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white placeholder:text-white/40 outline-none backdrop-blur-md"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Tanggal Dari</label>
                    <input
                        type="date"
                        name="tanggal_dari"
                        value="<?= htmlspecialchars($tanggal_dari) ?>"
                        class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Tanggal Sampai</label>
                    <input
                        type="date"
                        name="tanggal_sampai"
                        value="<?= htmlspecialchars($tanggal_sampai) ?>"
                        class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Status</label>
                    <select
                        name="status"
                        class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md"
                    >
                        <option value="">Semua Status</option>
                        <option value="Ready (RFU)" <?= $status === 'Ready (RFU)' ? 'selected' : '' ?>>Ready (RFU)</option>
                        <option value="Not Completed" <?= $status === 'Not Completed' ? 'selected' : '' ?>>Not Completed / Continue</option>
                        <option value="Monitoring" <?= $status === 'Monitoring' ? 'selected' : '' ?>>Monitoring</option>
                    </select>
                </div>

                <div class="md:col-span-2 lg:col-span-5 flex flex-wrap gap-3 pt-2">
                    <button type="submit"
                            class="rounded-2xl bg-linear-to-r from-orange-400 to-orange-700 px-5 py-3 font-semibold text-white shadow-lg transition hover:scale-[1.02]">
                        Filter
                    </button>

                    <a href="listjob.php"
                       class="rounded-2xl border border-white/20 bg-white/10 px-5 py-3 font-semibold text-white backdrop-blur-md transition hover:bg-white/20">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto rounded-2xl border border-white/20 bg-white/10 backdrop-blur-xl">
            <table class="min-w-full text-sm text-white">
                <thead class="bg-white/10 text-white/80">
                    <tr>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                        <th class="px-4 py-3 text-left">Unit</th>
                        <th class="px-4 py-3 text-left">Pekerjaan</th>
                        <th class="px-4 py-3 text-left">Lokasi</th>
                        <th class="px-4 py-3 text-left">Manpower</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr class="border-t border-white/10 transition hover:bg-white/10">
                                <td class="px-4 py-3" style="white-space: nowrap;">
                                    <?= htmlspecialchars(date('d M Y', strtotime($row['tgl_input']))) ?>
                                </td>

                                <td class="px-4 py-3">
                                    <?= htmlspecialchars($row['kode_unit']) ?>
                                </td>

                                <td class="px-4 py-3">
                                    <?= htmlspecialchars($row['judul_pekerjaan']) ?>
                                </td>

                                <td class="px-4 py-3" style="white-space: nowrap;">
                                    <?= htmlspecialchars($row['lokasi_kerja']) ?>
                                </td>

                                <td class="px-4 py-3">
                                    <?= htmlspecialchars($row['manpower']) ?>
                                </td>

                                <td class="px-4 py-3">
                                    <span class="rounded-xl px-3 py-1 text-xs 
                                        <?php
                                            if ($row['job_status'] === 'Ready (RFU)') {
                                                echo 'bg-green-500/20 text-green-300 font-semibold';
                                            } elseif ($row['job_status'] === 'Monitoring') {
                                                echo 'bg-yellow-500/20 text-yellow-300 font-semibold';
                                            } else {
                                                echo 'bg-red-500/20 text-red-300 font-semibold';
                                            }
                                        ?>" style="white-space: nowrap;">
                                        <?= htmlspecialchars($row['job_status']) ?>
                                    </span>
                                </td>

                                <td class="px-4 py-3">
                                    <div class="flex gap-2">
                                        <a href="editjob.php?id=<?= $row['id'] ?>"
                                           class="rounded-lg bg-blue-500/20 px-3 py-1 text-xs text-blue-300 transition hover:bg-blue-500/30">
                                            Edit
                                        </a>

                                        <a href="delete.php?id=<?= $row['id'] ?>"
                                           class="rounded-lg bg-red-500/20 px-3 py-1 text-xs text-red-300 transition hover:bg-red-500/30"
                                           onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="py-6 text-center text-white/60">
                                Tidak ada data yang cocok dengan filter.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</main>

<?php
include 'includes/footer.php';
include 'includes/layout-end.php';
?>