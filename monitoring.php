<?php
include 'config.php';

$page_title = 'Monitoring Scheduler / P5M';
$page_description = 'Monitoring pembagian job untuk scheduler dan P5M.';

$search = trim($_GET['search'] ?? '');
$where = '';

if ($search !== '') {
    $search_esc = mysqli_real_escape_string($conn, $search);
    $where = "WHERE 
        kode_unit LIKE '%$search_esc%' OR
        customer LIKE '%$search_esc%' OR
        problem LIKE '%$search_esc%' OR
        lokasi LIKE '%$search_esc%' OR
        manpower LIKE '%$search_esc%' OR
        status LIKE '%$search_esc%'
    ";
}

$query = "SELECT * FROM job_monitoring $where ORDER BY tanggal DESC, id DESC";
$result = mysqli_query($conn, $query);

include 'includes/layout-start.php';
include 'includes/header.php';
?>

<main class="px-4 py-8 sm:px-6">
    <div class="mx-auto max-w-7xl space-y-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">Monitoring Scheduler / P5M</h1>
                <p class="mt-1 text-sm text-white/70">
                    Tampilan ringkas untuk pembagian job dan monitoring harian
                </p>
            </div>

            <a href="monitoring_tambah.php"
               class="inline-flex rounded-2xl bg-linear-to-r from-orange-400 to-orange-700 px-5 py-3 font-semibold text-white shadow-lg transition hover:scale-[1.02]">
                + Tambah Job
            </a>
        </div>

        <div class="rounded-3xl border border-white/20 bg-white/10 p-5 shadow-2xl backdrop-blur-2xl">
            <form method="GET" class="flex flex-col gap-3 md:flex-row">
                <input
                    type="text"
                    name="search"
                    value="<?= htmlspecialchars($search) ?>"
                    placeholder="Cari unit, customer, problem, lokasi, manpower, status..."
                    class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white placeholder:text-white/40 outline-none backdrop-blur-md"
                >

                <div class="flex gap-3">
                    <button type="submit"
                            class="rounded-2xl bg-linear-to-r from-orange-400 to-orange-700 px-5 py-3 font-semibold text-white shadow-lg transition hover:scale-[1.02]">
                        Search
                    </button>

                    <a href="monitoring.php"
                       class="rounded-2xl border border-white/20 bg-white/10 px-5 py-3 font-semibold text-white transition hover:bg-white/20">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <div class="space-y-4">
            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    
                    <div class="rounded-3xl border border-white/20 bg-white/10 p-5 shadow-xl backdrop-blur-2xl">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        
        <div class="grid flex-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div>
                <p class="text-xs uppercase tracking-wide text-white/50">Tanggal</p>
                <p class="mt-1 whitespace-nowrap text-sm font-semibold text-white">
                    <?= htmlspecialchars(date('d-m-Y', strtotime($row['tanggal']))) ?>
                </p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wide text-white/50">Kode Unit</p>
                <p class="mt-1 text-sm font-semibold text-white">
                    <?= htmlspecialchars($row['kode_unit']) ?>
                </p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wide text-white/50">Customer</p>
                <p class="mt-1 text-sm text-white/90">
                    <?= htmlspecialchars($row['customer']) ?>
                </p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wide text-white/50">Lokasi</p>
                <p class="mt-1 text-sm text-white/90">
                    <?= htmlspecialchars($row['lokasi']) ?>
                </p>
            </div>

            <div class="md:col-span-2 xl:col-span-2">
                <p class="text-xs uppercase tracking-wide text-white/50">Problem</p>
                <p class="mt-1 text-sm text-white/90">
                    <?= htmlspecialchars($row['problem']) ?>
                </p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wide text-white/50">Manpower</p>
                <p class="mt-1 text-sm text-white/90">
                    <?= htmlspecialchars($row['manpower'] ?: '-') ?>
                </p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wide text-white/50">Estimasi</p>
                <p class="mt-1 text-sm text-white/90">
                    <?= htmlspecialchars($row['estimasi'] ?: '-') ?>
                </p>
            </div>
        </div>

        <div class="flex min-w-[220px] flex-col gap-3">
            <div>
                <p class="text-xs uppercase tracking-wide text-white/50">Status</p>
                <span class="mt-1 inline-block rounded-xl px-3 py-2 text-xs font-semibold
                    <?php
                        if ($row['status'] === 'Open') {
                            echo 'bg-blue-500/20 text-blue-300';
                        } elseif ($row['status'] === 'On Progress') {
                            echo 'bg-yellow-500/20 text-yellow-300';
                        } elseif ($row['status'] === 'Done') {
                            echo 'bg-green-500/20 text-green-300';
                        } else {
                            echo 'bg-white/10 text-white/80';
                        }
                    ?>">
                    <?= htmlspecialchars($row['status']) ?>
                </span>
            </div>

            <div class="flex flex-wrap gap-2 pt-1">
                <button type="button"
                        onclick="toggleDetail('detail-<?= $row['id'] ?>', this)"
                        class="rounded-xl bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/20">
                    Lihat Detail
                </button>

                <a href="monitoring_edit.php?id=<?= $row['id'] ?>"
                   class="rounded-xl bg-blue-500/20 px-4 py-2 text-sm font-semibold text-blue-300 transition hover:bg-blue-500/30">
                    Edit
                </a>
            </div>
        </div>
    </div>

    <!-- DETAIL HIDDEN -->
    <div id="detail-<?= $row['id'] ?>" class="mt-5 hidden border-t border-white/10 pt-5">
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">

            <div>
                <p class="text-xs uppercase tracking-wide text-white/50">WO TS</p>
                <p class="mt-1 text-sm text-white/90"><?= htmlspecialchars($row['wo_ts'] ?: '-') ?></p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wide text-white/50">WO RI</p>
                <p class="mt-1 text-sm text-white/90"><?= htmlspecialchars($row['wo_ri'] ?: '-') ?></p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wide text-white/50">SRD</p>
                <p class="mt-1 text-sm text-white/90"><?= htmlspecialchars($row['srd'] ?: '-') ?></p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wide text-white/50">SRI</p>
                <p class="mt-1 text-sm text-white/90"><?= htmlspecialchars($row['sri'] ?: '-') ?></p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wide text-white/50">Notif</p>
                <p class="mt-1 text-sm text-white/90"><?= htmlspecialchars($row['notif'] ?: '-') ?></p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wide text-white/50">Status Lanjutan</p>
                <p class="mt-1 text-sm text-white/90"><?= htmlspecialchars($row['status_lanjutan'] ?: '-') ?></p>
            </div>

            <div class="xl:col-span-2">
                <p class="text-xs uppercase tracking-wide text-white/50">Document Check</p>
                <div class="mt-2 flex flex-wrap gap-2 text-xs">
                    <span class="rounded-lg bg-white/10 px-3 py-1 text-white/80">SA: <?= htmlspecialchars($row['sa'] ?: '-') ?></span>
                    <span class="rounded-lg bg-white/10 px-3 py-1 text-white/80">E: <?= htmlspecialchars($row['e'] ?: '-') ?></span>
                    <span class="rounded-lg bg-white/10 px-3 py-1 text-white/80">M: <?= htmlspecialchars($row['m'] ?: '-') ?></span>
                    <span class="rounded-lg bg-white/10 px-3 py-1 text-white/80">I: <?= htmlspecialchars($row['i'] ?: '-') ?></span>
                    <span class="rounded-lg bg-white/10 px-3 py-1 text-white/80">L: <?= htmlspecialchars($row['l'] ?: '-') ?></span>
                    <span class="rounded-lg bg-white/10 px-3 py-1 text-white/80">A: <?= htmlspecialchars($row['a'] ?: '-') ?></span>
                    <span class="rounded-lg bg-white/10 px-3 py-1 text-white/80">D: <?= htmlspecialchars($row['d'] ?: '-') ?></span>
                    <span class="rounded-lg bg-white/10 px-3 py-1 text-white/80">O: <?= htmlspecialchars($row['o'] ?: '-') ?></span>
                </div>
            </div>

            <div class="md:col-span-2 xl:col-span-4">
                <p class="text-xs uppercase tracking-wide text-white/50">Remark</p>
                <div class="mt-2 rounded-2xl bg-white/5 p-4 text-sm text-white/90">
                    <?= nl2br(htmlspecialchars($row['remark'] ?: '-')) ?>
                </div>
            </div>
        </div>
    </div>
</div>

                <?php endwhile; ?>
            <?php else: ?>
                <div class="rounded-3xl border border-white/20 bg-white/10 px-6 py-10 text-center text-white/60 shadow-xl backdrop-blur-2xl">
                    Belum ada data monitoring job.
                </div>
            <?php endif; ?>
        </div>

    </div>

    
<script>
function toggleDetail(id, btn) {
    const el = document.getElementById(id);

    if (el.classList.contains('hidden')) {
        el.classList.remove('hidden');
        btn.textContent = 'Sembunyikan Detail';
    } else {
        el.classList.add('hidden');
        btn.textContent = 'Lihat Detail';
    }
}
</script>

</main>

<?php
include 'includes/footer.php';
include 'includes/layout-end.php';
?>