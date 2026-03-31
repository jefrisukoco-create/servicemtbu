<?php
$page_title = 'Dashboard | MTBU / BTSJ Update Job';
$page_description = 'Dashboard monitoring pekerjaan tim service MTBU dan BTSJ.';
include 'includes/layout-start.php';
include 'includes/header.php';
?>

<main class="px-6 py-10">
    <div class="mx-auto max-w-7xl">
        <div class="rounded-3xl border border-white/20 bg-white/10 p-6 shadow-2xl backdrop-blur-2xl">
            <h2 class="text-3xl font-bold text-white">Dashboard</h2>
            <p class="mt-2 text-white/70">
                Halaman ini nanti bisa berisi ringkasan total pekerjaan, teknisi aktif, dan progress harian.
            </p>

            <div class="mt-8 grid gap-6 md:grid-cols-3">
                <div class="rounded-2xl border border-white/20 bg-white/10 p-5 backdrop-blur-xl">
                    <p class="text-sm text-white/60">Total Job Hari Ini</p>
                    <h3 class="mt-2 text-3xl font-bold text-white">12</h3>
                </div>

                <div class="rounded-2xl border border-white/20 bg-white/10 p-5 backdrop-blur-xl">
                    <p class="text-sm text-white/60">Teknisi Aktif</p>
                    <h3 class="mt-2 text-3xl font-bold text-white">5</h3>
                </div>

                <div class="rounded-2xl border border-white/20 bg-white/10 p-5 backdrop-blur-xl">
                    <p class="text-sm text-white/60">Pekerjaan Selesai</p>
                    <h3 class="mt-2 text-3xl font-bold text-white">9</h3>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
include 'includes/footer.php';
include 'includes/layout-end.php';
?>