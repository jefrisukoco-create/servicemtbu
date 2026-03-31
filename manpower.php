<?php
include 'config.php';

$page_title = 'Manpower | Update Job UT Service';
$page_description = 'Daftar manpower tim service.';

$query = "
    SELECT * FROM manpower
    ORDER BY
        CASE
            WHEN jabatan = 'Leader Mekanik' THEN 1
            WHEN jabatan = 'Supervisor' THEN 2
            WHEN jabatan = 'Scheduler' THEN 3
            WHEN jabatan = 'Mekanik' THEN 4
            WHEN jabatan = 'Driver' THEN 5
            WHEN jabatan = 'Tool Keeper' THEN 6
            ELSE 7
        END,
        CASE
            WHEN perusahaan = 'UT' THEN 1
            WHEN perusahaan = 'Kamaju' THEN 2
            ELSE 3
        END,
        nama ASC
";
$result = mysqli_query($conn, $query);

include 'includes/layout-start.php';
include 'includes/header.php';
?>

<main class="px-4 py-8 sm:px-6">
    <div class="mx-auto max-w-6xl space-y-6">

        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">Daftar Manpower</h1>
                <p class="mt-1 text-sm text-white/70">Data manpower yang sudah final</p>
            </div>

            <a href="login.php"
               class="rounded-2xl bg-linear-to-r from-orange-400 to-orange-700 px-5 py-3 font-semibold text-white shadow-lg transition hover:scale-[1.02]">
                🔐 Edit Manpower
            </a>
        </div>

        <div class="rounded-3xl border border-white/20 bg-white/10 p-6 shadow-2xl backdrop-blur-2xl">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-white/80">
                    <thead>
                        <tr class="border-b border-white/10 text-white/70">
                            <th class="px-4 py-3 text-left">No</th>
                            <th class="px-4 py-3 text-left">Nama</th>
                            <th class="px-4 py-3 text-left">Jabatan</th>
                            <th class="px-4 py-3 text-left">Perusahaan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && mysqli_num_rows($result) > 0): ?>
                            <?php $no = 1; ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr class="border-b border-white/5">
                                    <td class="px-4 py-3"><?= $no++ ?></td>
                                    <td class="px-4 py-3"><?= htmlspecialchars($row['nama']) ?></td>
                                    <td class="px-4 py-3"><?= htmlspecialchars($row['jabatan']) ?></td>
                                    <td class="px-4 py-3"><?= htmlspecialchars($row['perusahaan']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-white/60">
                                    Belum ada data manpower.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</main>

<?php
include 'includes/footer.php';
include 'includes/layout-end.php';
?>