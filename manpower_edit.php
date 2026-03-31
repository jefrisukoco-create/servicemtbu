<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header('Location: login.php');
    exit;
}

include 'config.php';

/* =========================
   TAMBAH MANPOWER
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    $nama = trim($_POST['nama'] ?? '');
    $status = trim($_POST['status'] ?? '');
    $jabatan = trim($_POST['jabatan'] ?? '');
    $perusahaan = trim($_POST['perusahaan'] ?? '');

    if ($nama !== '') {
        $nama = mysqli_real_escape_string($conn, $nama);
        $status = mysqli_real_escape_string($conn, $status);
        $jabatan = mysqli_real_escape_string($conn, $jabatan);
        $perusahaan = mysqli_real_escape_string($conn, $perusahaan);

        $sqlAdd = "INSERT INTO manpower (nama, status, jabatan, perusahaan)
                   VALUES ('$nama', '$status', '$jabatan', '$perusahaan')";
        mysqli_query($conn, $sqlAdd) or die('Insert error: ' . mysqli_error($conn));
    }

    header('Location: manpower_edit.php');
    exit;
}

/* =========================
   UPDATE SEMUA MANPOWER
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'bulk_update') {
    $ids = $_POST['ids'] ?? [];
    $namaList = $_POST['nama'] ?? [];
    $jabatanList = $_POST['jabatan'] ?? [];
    $perusahaanList = $_POST['perusahaan'] ?? [];
    $statusList = $_POST['status'] ?? [];

    foreach ($ids as $id) {
        $id = (int)$id;

        $nama = trim($namaList[$id] ?? '');
        $jabatan = trim($jabatanList[$id] ?? '');
        $perusahaan = trim($perusahaanList[$id] ?? '');
        $status = trim($statusList[$id] ?? '');

        if ($id > 0 && $nama !== '') {
            $nama = mysqli_real_escape_string($conn, $nama);
            $jabatan = mysqli_real_escape_string($conn, $jabatan);
            $perusahaan = mysqli_real_escape_string($conn, $perusahaan);
            $status = mysqli_real_escape_string($conn, $status);

            $sqlUpdate = "
                UPDATE manpower
                SET
                    nama = '$nama',
                    jabatan = '$jabatan',
                    perusahaan = '$perusahaan',
                    status = '$status'
                WHERE id = $id
            ";

            mysqli_query($conn, $sqlUpdate) or die('Bulk update error: ' . mysqli_error($conn));
        }
    }

    header('Location: manpower_edit.php');
    exit;
}

/* =========================
   DELETE MANPOWER
========================= */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    if ($id > 0) {
        $sqlDelete = "DELETE FROM manpower WHERE id = $id";
        mysqli_query($conn, $sqlDelete) or die('Delete error: ' . mysqli_error($conn));
    }

    header('Location: manpower_edit.php');
    exit;
}

/* =========================
   AMBIL DATA
========================= */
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
$result = mysqli_query($conn, $query) or die('Select error: ' . mysqli_error($conn));

$page_title = 'Edit Manpower | Update Job UT Service';
$page_description = 'Kelola data manpower.';
include 'includes/layout-start.php';
include 'includes/header.php';

$jabatanList = ['Leader Mekanik', 'Mekanik', 'Supervisor', 'Scheduler', 'Driver', 'Tool Keeper'];
$perusahaanList = ['UT', 'Kamaju','ALPEN'];
$statusList = ['aktif', 'nonaktif'];
?>

<main class="px-4 py-8 sm:px-6">
    <div class="mx-auto max-w-6xl space-y-6">

        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">Edit Manpower</h1>
                <p class="mt-1 text-sm text-white/70">Tambah, ubah, dan hapus data manpower</p>
            </div>

            <div class="flex gap-3">
                <a href="manpower.php"
                   class="rounded-2xl border border-white/20 bg-white/10 px-5 py-3 font-semibold text-white backdrop-blur-md transition hover:bg-white/20">
                    View Page
                </a>
                <a href="logout.php"
                   class="rounded-2xl bg-red-500/20 px-5 py-3 font-semibold text-red-300 transition hover:bg-red-500/30">
                    Logout
                </a>
            </div>
        </div>

        <!-- FORM TAMBAH -->
        <div class="rounded-3xl border border-white/20 bg-white/10 p-6 shadow-2xl backdrop-blur-2xl">
            <h2 class="text-xl font-bold text-white">Tambah Manpower</h2>

            <form method="POST" class="mt-4 grid gap-4 md:grid-cols-5">
                <input type="hidden" name="action" value="add">

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm text-white/80">Nama</label>
                    <input
                        type="text"
                        name="nama"
                        class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md"
                        placeholder="Masukkan nama manpower"
                        required
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Jabatan</label>
                    <select
                        name="jabatan"
                        class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md"
                        required
                    >
                        <?php foreach ($jabatanList as $jabatan): ?>
                            <option value="<?= htmlspecialchars($jabatan) ?>"><?= htmlspecialchars($jabatan) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Perusahaan</label>
                    <select
                        name="perusahaan"
                        class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md"
                        required
                    >
                        <?php foreach ($perusahaanList as $perusahaan): ?>
                            <option value="<?= htmlspecialchars($perusahaan) ?>"><?= htmlspecialchars($perusahaan) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Status</label>
                    <select
                        name="status"
                        class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md"
                        required
                    >
                        <?php foreach ($statusList as $status): ?>
                            <option value="<?= htmlspecialchars($status) ?>"><?= htmlspecialchars($status) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="md:col-span-5">
                    <button
                        type="submit"
                        class="rounded-2xl bg-linear-to-r from-orange-400 to-orange-700 px-5 py-3 font-semibold text-white shadow-lg transition hover:scale-[1.02]">
                        Simpan Manpower
                    </button>
                </div>
            </form>
        </div>

        <!-- FORM EDIT SEMUA -->
        <div class="rounded-3xl border border-white/20 bg-white/10 p-6 shadow-2xl backdrop-blur-2xl">
            <h2 class="text-xl font-bold text-white">Data Manpower</h2>

            <form method="POST" class="mt-4 space-y-4">
                <input type="hidden" name="action" value="bulk_update">

                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php $no = 1; ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <?php $id = (int)$row['id']; ?>
                        <input type="hidden" name="ids[]" value="<?= $id ?>">

                        <div class="grid gap-4 rounded-2xl border border-white/10 bg-white/5 p-4 md:grid-cols-12">
                            <div class="md:col-span-1">
                                <label class="mb-2 block text-sm text-white/60">No</label>
                                <div class="rounded-xl bg-white/5 px-3 py-3 text-white"><?= $no++ ?></div>
                            </div>

                            <div class="md:col-span-3">
                                <label class="mb-2 block text-sm text-white/80">Nama</label>
                                <input
                                    type="text"
                                    name="nama[<?= $id ?>]"
                                    value="<?= htmlspecialchars($row['nama']) ?>"
                                    class="w-full rounded-xl border border-white/10 bg-white/10 px-3 py-3 text-white outline-none"
                                    required
                                >
                            </div>

                            <div class="md:col-span-2">
                                <label class="mb-2 block text-sm text-white/80">Jabatan</label>
                                <select
                                    name="jabatan[<?= $id ?>]"
                                    class="w-full rounded-xl border border-white/10 bg-white/10 px-3 py-3 text-white outline-none"
                                    required
                                >
                                    <?php foreach ($jabatanList as $jabatan): ?>
                                        <option value="<?= htmlspecialchars($jabatan) ?>" <?= ($row['jabatan'] === $jabatan ? 'selected' : '') ?>>
                                            <?= htmlspecialchars($jabatan) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="md:col-span-2">
                                <label class="mb-2 block text-sm text-white/80">Perusahaan</label>
                                <select
                                    name="perusahaan[<?= $id ?>]"
                                    class="w-full rounded-xl border border-white/10 bg-white/10 px-3 py-3 text-white outline-none"
                                    required
                                >
                                    <?php foreach ($perusahaanList as $perusahaan): ?>
                                        <option value="<?= htmlspecialchars($perusahaan) ?>" <?= ($row['perusahaan'] === $perusahaan ? 'selected' : '') ?>>
                                            <?= htmlspecialchars($perusahaan) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="md:col-span-2">
                                <label class="mb-2 block text-sm text-white/80">Status</label>
                                <select
                                    name="status[<?= $id ?>]"
                                    class="w-full rounded-xl border border-white/10 bg-white/10 px-3 py-3 text-white outline-none"
                                    required
                                >
                                    <?php foreach ($statusList as $status): ?>
                                        <option value="<?= htmlspecialchars($status) ?>" <?= ($row['status'] === $status ? 'selected' : '') ?>>
                                            <?= htmlspecialchars($status) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="md:col-span-2">
                                <label class="mb-2 block text-sm text-white/80">Hapus</label>
                                <a href="manpower_edit.php?delete=<?= $id ?>"
                                   onclick="return confirm('Yakin ingin menghapus data ini?')"
                                   class="inline-block rounded-lg bg-red-500/20 px-3 py-3 text-xs text-red-300 transition hover:bg-red-500/30">
                                    Delete
                                </a>
                            </div>
                        </div>
                    <?php endwhile; ?>

                    <div class="pt-2">
                        <button
                            type="submit"
                            class="rounded-2xl bg-blue-500/20 px-6 py-3 font-semibold text-blue-300 transition hover:bg-blue-500/30">
                            Update Semua
                        </button>
                    </div>
                <?php else: ?>
                    <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-6 text-center text-white/60">
                        Belum ada data manpower.
                    </div>
                <?php endif; ?>
            </form>
        </div>

    </div>
</main>

<?php
include 'includes/footer.php';
include 'includes/layout-end.php';
?>