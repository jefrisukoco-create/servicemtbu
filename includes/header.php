<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<header class="px-6 py-5">
    <div class="mx-auto flex max-w-7xl items-center justify-between rounded-2xl border border-transparent bg-white/10 px-6 py-4 shadow-2xl backdrop-blur-xl">
        
        <div class="flex items-center gap-4">
            <img src="assets/faviconut.png" alt="Logo" class="h-12 w-12 rounded-full border border-transparent object-cover">
            <div>
                <h1 class="text-sm font-semibold tracking-wide text-white sm:text-base">
                    Service Tanjung Enim MTBU / BTSJ
                </h1>
                <p class="text-xs text-white/70 sm:text-sm">
                    United Tractors Site Tanjung Enim - MTBU / BTSJ
                </p>
            </div>
        </div>

        <nav class="hidden items-center gap-6 md:flex">
            <a href="index.php"
               class="text-sm font-medium transition hover:text-white <?= $current_page === 'index.php' ? 'text-white' : 'text-white/80' ?>">
                Beranda
            </a>

            <a href="dashboard.php"
               class="text-sm font-medium transition hover:text-white <?= $current_page === 'dashboard.php' ? 'text-white' : 'text-white/80' ?>">
                Dashboard
            </a>

            <a href="updatejob.php"
               class="text-sm font-medium transition hover:text-white <?= $current_page === 'updatejob.php' ? 'text-white' : 'text-white/80' ?>">
                Update Job
            </a>
            <a href="manpower.php" class="<?= $current_page === 'manpower.php' ? 'text-white' : 'text-white/75' ?> text-sm font-medium transition hover:text-white">
                Manpower
            </a>
            <a href="listjob.php" class="<?= $current_page === 'listjob.php' ? 'text-white' : 'text-white/75' ?> text-sm font-medium transition hover:text-white">
                List Job
            </a>
            <a href="monitoring.php" class="<?= $current_page === 'monitoring.php' ? 'text-white' : 'text-white/75' ?> text-sm font-medium transition hover:text-white">
                Monitoring
            </a>
        </nav>

        <button class="rounded-xl border border-white/20 bg-white/10 px-3 py-2 text-white backdrop-blur-md md:hidden" aria-label="Toggle Menu">
            ☰
        </button>
    </div>
</header>