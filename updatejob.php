<?php
include 'config.php';

$page_title = 'Update Job | Update Job UT Service';
$page_description = 'Form update pekerjaan harian tim service MTBU dan BTSJ.';

$queryManpower = "SELECT id, nama FROM manpower WHERE status = 'aktif' ORDER BY nama ASC";
$resultManpower = mysqli_query($conn, $queryManpower);

include 'includes/layout-start.php';
include 'includes/header.php';
?>

<main class="px-4 py-8 sm:px-6">
    <div class="mx-auto max-w-5xl">
        <div class="rounded-3xl border border-white/20 bg-white/10 p-6 shadow-2xl backdrop-blur-2xl sm:p-8">
            
            <div class="mb-8 text-center">
                <!-- <img src="assets/img/logo_ut.svg" class="mx-auto mb-4 h-16 w-auto object-contain" alt="Logo"> -->
                <h2 class="text-3xl font-bold text-white">UPDATE NEW JOB</h2>
                <p class="mt-2 text-sm text-white/70">Silakan Isi Detail Pekerjaan</p>
            </div>

            <form class="space-y-6">
                
                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm text-white/80">Tanggal</label>
                        <input
                            type="date"
                            name="tanggal"
                            id="tgl_input"
                            class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md"
                            required
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-sm text-white/80">Kode Unit</label>
                        <input
                            type="text"
                            name="kode_unit"
                            id="kode_unit"
                            class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white placeholder:text-white/40 outline-none backdrop-blur-md"
                            placeholder="Contoh: EX1889"
                            required
                        >
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Judul Pekerjaan</label>
                    <textarea
                        name="judul_pekerjaan"
                        id="judul_pekerjaan"
                        class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white placeholder:text-white/40 outline-none backdrop-blur-md"
                        placeholder="Judul Pekerjaan"
                        required
                    ></textarea>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm text-white/80">Lokasi Kerja</label>
                        <select
                            id="lokasi_kerja"
                            class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md"
                            required
                        >
                            <option value="" disabled selected>Pilih Lokasi Kerja</option>
                        </select>

                        <input
                            type="text"
                            id="lokasi_lainnya"
                            class="mt-3 hidden w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white placeholder:text-white/40 outline-none backdrop-blur-md"
                            placeholder="Isi lokasi lainnya..."
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-sm text-white/80">Sub Pekerjaan</label>
                        <select
                            id="sub_pekerjaan"
                            name="sub_pekerjaan"
                            class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md"
                            required
                        >
                            <option value="" disabled selected>Pilih Sub Pekerjaan</option>
                        </select>
                    </div>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm text-white/80">SMR (h)</label>
                        <input
                            type="number"
                            id="service_meter"
                            name="service_meter"
                            class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md"
                            required
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-sm text-white/80">Odometer (KM)</label>
                        <input
                            type="number"
                            id="odometer"
                            name="odometer"
                            class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md"
                        >
                    </div>
                </div>

                <div>
                    <label class="mb-3 block text-sm text-white/80">Manpower</label>
                    <div class="grid max-h-64 grid-cols-1 gap-3 overflow-y-auto rounded-2xl border border-white/20 bg-white/5 p-4 sm:grid-cols-2 lg:grid-cols-3">
                        <?php if ($resultManpower && mysqli_num_rows($resultManpower) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($resultManpower)): ?>
                                <label class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm text-white/80">
                                    <input
                                        type="checkbox"
                                        name="manpower[]"
                                        value="<?= htmlspecialchars($row['nama']) ?>"
                                        class="h-4 w-4"
                                    >
                                    <span><?= htmlspecialchars($row['nama']) ?></span>
                                </label>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="text-sm text-white/60">Belum ada data manpower.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Job Status</label>
                    <select
                        id="job_status"
                        name="job_status"
                        class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md"
                        required
                    >
                        <option value="" disabled selected>Pilih Job Status</option>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Job Description</label>
                    <textarea
                        name="job_description"
                        id="job_description"
                        class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white placeholder:text-white/40 outline-none backdrop-blur-md"
                        placeholder="Job Description"
                        required
                    ></textarea>
                </div>

                <div>
                    <label class="mb-2 block text-sm text-white/80">Problem Log</label>
                    <textarea
                        name="problem_log"
                        id="problem_log"
                        class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white placeholder:text-white/40 outline-none backdrop-blur-md"
                        placeholder="Problem Log"
                    ></textarea>
                </div>

                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <label class="mb-2 block text-sm text-white/80">Mulai Traveling</label>
                        <input type="time" id="mulai_traveling" name="mulai_traveling" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm text-white/80">Tiba Lokasi</label>
                        <input type="time" id="tiba_lokasi" name="tiba_lokasi" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm text-white/80">Mulai Kerja</label>
                        <input type="time" id="mulai_kerja" name="mulai_kerja" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md" required>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm text-white/80">Selesai Kerja</label>
                        <input type="time" id="selesai_kerja" name="selesai_kerja" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-white outline-none backdrop-blur-md" required>
                    </div>
                </div>

                <div class="flex flex-col gap-4 pt-4 sm:flex-row">
                    <button type="button" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 font-semibold text-white backdrop-blur-md transition hover:bg-white/20 sm:w-1/2" onclick="history.back()">
                        ⬅ Back
                    </button>

                    <button
                        id="btnSave"
                        type="button"
                        class="w-full rounded-2xl bg-linear-to-r from-orange-400 to-orange-700 px-4 py-3 font-semibold text-white shadow-lg transition hover:scale-[1.02] sm:w-1/2"
                        onclick="simpan()">
                        💾 Save
                    </button>
                </div>

            </form>

            <!-- <div class="mt-8 text-center">
                <img src="assets/img/logo_tea.svg" class="mx-auto mb-3 h-10 w-auto object-contain" alt="Logo">
                <small class="text-white/60">© 2026 • SERVICE MTBU / BTSJ</small>
            </div> -->
        </div>
    </div>

    <div id="toast" class="fixed right-5 top-5 z-50 hidden rounded-xl border border-white/20 bg-white/10 px-4 py-3 text-sm text-white shadow-xl backdrop-blur-xl"></div>

    <div id="overlay" class="fixed inset-0 z-40 hidden items-center justify-center bg-black/50 backdrop-blur-sm">
        <div class="rounded-2xl border border-white/20 bg-white/10 px-6 py-4 text-white shadow-2xl backdrop-blur-xl">
            ⏳ Saving...
        </div>
    </div>
</main>

<script>
document.addEventListener("DOMContentLoaded", () => {
    document.getElementById("tgl_input").valueAsDate = new Date();
    document.getElementById("selesai_kerja").value = new Date().toTimeString().slice(0,5);
});

const lokasiKerja = [
    { value: "MTBU", label: "MTBU - Muara Tiga Besar Utara" },
    { value: "BTSJ", label: "BTSJ - Bangko Tengah Suban Jeriji" },
    { value: "TJE",  label: "TJE - Tanjung Enim" },
    { value: "Others", label: "Lainnya" }
];

const selectLokasi = document.getElementById("lokasi_kerja");
const inputOther = document.getElementById("lokasi_lainnya");

lokasiKerja.forEach(item => {
    const option = document.createElement("option");
    option.value = item.value;
    option.textContent = item.label;
    selectLokasi.appendChild(option);
});

selectLokasi.addEventListener("change", function () {
    if (this.value === "Others") {
        inputOther.classList.remove("hidden");
        inputOther.required = true;
    } else {
        inputOther.classList.add("hidden");
        inputOther.value = "";
        inputOther.required = false;
    }
});

function getLokasiKerja() {
    if (selectLokasi.value === "Others") {
        return inputOther.value.trim();
    }
    return selectLokasi.value;
}

const subPekerjaan = [
    { value: "Delivery", label: "Delivery" },
    { value: "PI", label: "Periodical Inspection (PI / Daily)" },
    { value: "PS", label: "Periodical Maintenance (PS)" },
    { value: "R&I", label: "Remove and Install" },
    { value: "Overhaul", label: "Overhaul" }
];

const selectSub = document.getElementById("sub_pekerjaan");
subPekerjaan.forEach(item => {
    const option = document.createElement("option");
    option.value = item.value;
    option.textContent = item.label;
    selectSub.appendChild(option);
});

const jobStatus = [
    { value: "Completed", label: "Completed" },
    { value: "Not Completed", label: "Not Completed / Continue" },
    { value: "Monitoring", label: "Monitoring" }
];

const selectJobStatus = document.getElementById("job_status");
jobStatus.forEach(item => {
    const option = document.createElement("option");
    option.value = item.value;
    option.textContent = item.label;
    selectJobStatus.appendChild(option);
});

const URL = "save_job.php";
let isLocked = false;

function toast(msg) {
    const t = document.getElementById("toast");
    t.textContent = msg;
    t.classList.remove("hidden");
    setTimeout(() => t.classList.add("hidden"), 2500);
}

function simpan() {
    if (isLocked) return;
    isLocked = true;

    const wajib = [
        "tgl_input",
        "kode_unit",
        "judul_pekerjaan",
        "lokasi_kerja",
        "sub_pekerjaan",
        "service_meter",
        "job_status",
        "job_description",
        "mulai_kerja",
        "selesai_kerja"
    ];

    for (let id of wajib) {
        const el = document.getElementById(id);
        if (!el.value) {
            toast("⚠️ Lengkapi semua data wajib");
            el.focus();
            isLocked = false;
            return;
        }
    }

    const manpower = [...document.querySelectorAll('input[name="manpower[]"]:checked')];
    if (manpower.length === 0) {
        toast("⚠️ Pilih minimal 1 manpower");
        isLocked = false;
        return;
    }

    const selectLokasi = document.getElementById("lokasi_kerja");
    const inputOther = document.getElementById("lokasi_lainnya");

    if (selectLokasi.value === "Others" && !inputOther.value) {
        toast("⚠️ Isi lokasi lainnya");
        inputOther.focus();
        isLocked = false;
        return;
    }

    const btn = document.getElementById("btnSave");
    const overlay = document.getElementById("overlay");

    btn.disabled = true;
    btn.innerText = "⏳ Saving...";
    overlay.classList.remove("hidden");
    overlay.classList.add("flex");

    const data = {
        tgl_input: document.getElementById("tgl_input").value,
        kode_unit: document.getElementById("kode_unit").value,
        judul_pekerjaan: document.getElementById("judul_pekerjaan").value,
        lokasi_kerja: selectLokasi.value === "Others" ? inputOther.value.trim() : selectLokasi.value,
        sub_pekerjaan: document.getElementById("sub_pekerjaan").value,
        service_meter: document.getElementById("service_meter").value,
        odometer: document.getElementById("odometer").value,
        manpower: manpower.map(x => x.value),
        job_status: document.getElementById("job_status").value,
        job_description: document.getElementById("job_description").value,
        problem_log: document.getElementById("problem_log").value,
        mulai_traveling: document.getElementById("mulai_traveling").value,
        tiba_lokasi: document.getElementById("tiba_lokasi").value,
        mulai_kerja: document.getElementById("mulai_kerja").value,
        selesai_kerja: document.getElementById("selesai_kerja").value
    };

    fetch(URL, {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(data)
    })
    .then(r => r.json())
    .then(res => {
        if (res.status === "success") {
            toast("✅ Data berhasil disimpan");

            document.querySelectorAll("input, textarea, select").forEach(el => {
                if (el.type === "checkbox") {
                    el.checked = false;
                } else {
                    el.value = "";
                }
            });

            document.getElementById("tgl_input").valueAsDate = new Date();
            document.getElementById("selesai_kerja").value = new Date().toTimeString().slice(0, 5);
            inputOther.classList.add("hidden");

            window.scrollTo({ top: 0, behavior: "smooth" });
        } else {
            toast("❌ " + (res.message || "Gagal simpan"));
        }
    })
    .catch(err => {
        console.error(err);
        toast("❌ Gagal simpan");
    })
    .finally(() => {
        overlay.classList.add("hidden");
        overlay.classList.remove("flex");
        btn.disabled = false;
        btn.innerText = "💾 Save";
        isLocked = false;
    });
}
</script>


<?php
include 'includes/footer.php';
include 'includes/layout-end.php';
?>