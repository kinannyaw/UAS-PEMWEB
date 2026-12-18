
document.addEventListener("DOMContentLoaded", function () {

    // ==========================================
    // 1. TOGGLE SIDEBAR UNTUK TAMPILAN MOBILE
    // ==========================================

    const sidebar = document.querySelector(".sidebar");
    const menuToggle = document.querySelector(".menu-toggle");

    if (menuToggle && sidebar) {
        menuToggle.addEventListener("click", function () {
            sidebar.classList.toggle("active");
        });
    }


    // ==========================================
    // 2. DROPDOWN SUBKATEGORI DINAMIS
    // ==========================================

    const kategori = document.getElementById("kategori");
    const subkategori = document.getElementById("subkategori");

    const daftarSubkategori = {
        "Akademik": [
            "Penelitian",
            "Karya Tulis Ilmiah",
            "Kompetisi Akademik",
            "Seminar"
        ],

        "Non-akademik": [
            "Olahraga",
            "Seni",
            "Organisasi",
            "Pengabdian Masyarakat"
        ]
    };

    if (kategori && subkategori) {

        kategori.addEventListener("change", function () {

            const pilihanKategori = kategori.value;

            subkategori.innerHTML =
                '<option value="">Pilih Subkategori</option>';

            if (daftarSubkategori[pilihanKategori]) {

                daftarSubkategori[pilihanKategori].forEach(function (item) {

                    const option = document.createElement("option");

                    option.value = item;
                    option.textContent = item;

                    subkategori.appendChild(option);

                });

            }

        });

    }


    // ==========================================
    // 3. KONFIRMASI HAPUS DATA
    // ==========================================

    const tombolHapus = document.querySelectorAll("[data-confirm-delete]");

    tombolHapus.forEach(function (tombol) {

        tombol.addEventListener("click", function (event) {

            const konfirmasi = confirm(
                "Apakah kamu yakin ingin menghapus data ini?"
            );

            if (!konfirmasi) {
                event.preventDefault();
            }

        });

    });


    // ==========================================
    // 4. KONFIRMASI LOGOUT
    // ==========================================

    const tombolLogout = document.querySelectorAll("[data-confirm-logout]");

    tombolLogout.forEach(function (tombol) {

        tombol.addEventListener("click", function (event) {

            const konfirmasi = confirm(
                "Apakah kamu yakin ingin keluar dari akun?"
            );

            if (!konfirmasi) {
                event.preventDefault();
            }

        });

    });


    // ==========================================
    // 5. NOTIFIKASI ALERT OTOMATIS
    // ==========================================

    const alerts = document.querySelectorAll(".alert");

    alerts.forEach(function (alert) {

        const tombolTutup = alert.querySelector(".alert-close");

        if (tombolTutup) {
            tombolTutup.addEventListener("click", function () {
                alert.remove();
            });
        }

    });


    // ==========================================
    // 6. PREVIEW NAMA FILE YANG DIUPLOAD
    // ==========================================

    const inputFile = document.querySelectorAll('input[type="file"]');

    inputFile.forEach(function (input) {

        input.addEventListener("change", function () {

            const fileName = this.files.length > 0
                ? this.files[0].name
                : "Belum ada file dipilih";

            const preview = document.getElementById(
                this.dataset.preview || "file-name"
            );

            if (preview) {
                preview.textContent = fileName;
            }

        });

    });


    // ==========================================
    // 7. VALIDASI FORM SEDERHANA
    // ==========================================

    const forms = document.querySelectorAll("[data-validate]");

    forms.forEach(function (form) {

        form.addEventListener("submit", function (event) {

            const inputWajib = form.querySelectorAll("[required]");

            let formValid = true;

            inputWajib.forEach(function (input) {

                if (!input.value.trim()) {
                    formValid = false;
                    input.classList.add("input-error");
                } else {
                    input.classList.remove("input-error");
                }

            });

            if (!formValid) {
                event.preventDefault();

                alert("Mohon lengkapi semua kolom yang wajib diisi.");

            }

        });

    });


    // ==========================================
    // 8. TOMBOL LIHAT / SEMBUNYIKAN PASSWORD
    // ==========================================

    const tombolPassword = document.querySelectorAll("[data-toggle-password]");

    tombolPassword.forEach(function (tombol) {

        tombol.addEventListener("click", function () {

            const targetId = tombol.dataset.togglePassword;
            const passwordInput = document.getElementById(targetId);

            if (!passwordInput) return;

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                tombol.textContent = "Sembunyikan";
            } else {
                passwordInput.type = "password";
                tombol.textContent = "Lihat";
            }

        });

    });


    // ==========================================
    // 9. TUTUP SIDEBAR SAAT AREA LUAR DIKLIK
    // ==========================================

    document.addEventListener("click", function (event) {

        if (!sidebar || !menuToggle) return;

        const klikSidebar = sidebar.contains(event.target);
        const klikTombol = menuToggle.contains(event.target);

        if (
            window.innerWidth <= 768 &&
            sidebar.classList.contains("active") &&
            !klikSidebar &&
            !klikTombol
        ) {
            sidebar.classList.remove("active");
        }

    });

});
