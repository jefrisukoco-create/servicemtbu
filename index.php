<?php
$page_title = 'Beranda | MTBU / BTSJ Update Job';
$page_description = 'Halaman beranda sistem update pekerjaan harian tim service MTBU dan BTSJ.';
include 'includes/layout-start.php';
include 'includes/header.php';
?>

<main class="px-6 py-10">
    <div class="mx-auto grid max-w-7xl items-center gap-8 lg:grid-cols-2">

        <section>
            <p class="mb-4 inline-block rounded-full border border-cyan-300/30 bg-cyan-300/10 px-4 py-2 text-sm text-cyan-100 backdrop-blur-md">
                United Tractors Site Tanjung Enim - MTBU / BTSJ
            </p>

            <h2 class="mb-6 text-4xl font-bold leading-tight sm:text-5xl">
                Selamat Datang di
                <span class="bg-linear-to-r from-orange-400 to-orange-700 bg-clip-text text-transparent">
                    Service MTBU / BTSJ
                </span>
            </h2>

            <p class="mb-8 max-w-xl text-base leading-relaxed text-white/75 sm:text-lg">
                Kelola laporan pekerjaan tim service dengan tampilan yang elegan, modern, dan nyaman dilihat.
                Cocok untuk sistem internal yang ingin terlihat profesional dan premium.
            </p>

            <div class="flex flex-wrap gap-4">
                <a href="dashboard.php" class="rounded-2xl bg-white px-6 py-3 font-semibold text-slate-900 shadow-lg transition hover:scale-105">
                    Dashboard
                </a>
                <a href="updatejob.php" class="rounded-2xl border border-white/20 bg-white/10 px-6 py-3 font-semibold text-white backdrop-blur-md transition hover:bg-white/20">
                    Update Job
                </a>
            </div>
        </section>

        <section class="rounded-3xl border border-white/20 bg-white/10 p-6 shadow-2xl backdrop-blur-2xl">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-semibold text-white">Update Job</h3>
                    <p class="text-sm text-white/60">Form pekerjaan harian</p>
                </div>
                <span class="rounded-full border border-emerald-300/30 bg-emerald-300/10 px-3 py-1 text-xs text-emerald-200">
                    Active
                </span>
            </div>

            <form class="space-y-4">
                <div>
                    <label class="mb-2 block text-sm text-white/80">Nama Teknisi</label>
                    <input type="text" placeholder="Masukkan nama" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white placeholder:text-white/40 outline-none backdrop-blur-md focus:border-cyan-300/50">
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Tanggal</label>
                    <input type="date" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md focus:border-cyan-300/50">
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Deskripsi Pekerjaan</label>
                    <textarea rows="4" placeholder="Tuliskan pekerjaan hari ini..." class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white placeholder:text-white/40 outline-none backdrop-blur-md focus:border-cyan-300/50"></textarea>
                </div>

                <button type="submit" class="w-full rounded-2xl bg-linear-to-r from-orange-400 to-orange-700 px-4 py-3 font-semibold text-white shadow-lg transition hover:scale-[1.02]">
                    Simpan Update
                </button>
            </form>
        </section>

    </div>
</main>

<?php
include 'includes/footer.php';
include 'includes/layout-end.php';
?>