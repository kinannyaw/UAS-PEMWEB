document.addEventListener('DOMContentLoaded', function () {

    // KONFIRMASI TINDAKAN
    const elemenKonfirmasi = document.querySelectorAll(
        '[data-konfirmasi]'
    );

    elemenKonfirmasi.forEach(function (elemen) {

        elemen.addEventListener('click', function (event) {

            const pesan = elemen.getAttribute('data-konfirmasi')
                || 'Apakah kamu yakin ingin melanjutkan?';

            if (!confirm(pesan)) {
                event.preventDefault();
            }

        });

    });


    // KONFIRMASI FORM
    const formKonfirmasi = document.querySelectorAll(
        'form[data-konfirmasi-form]'
    );

    formKonfirmasi.forEach(function (form) {

        form.addEventListener('submit', function (event) {

            const pesan = form.getAttribute('data-konfirmasi-form')
                || 'Apakah data sudah benar?';

            if (!confirm(pesan)) {
                event.preventDefault();
            }

        });

    });


    // MENUTUP ALERT
    const daftarAlert = document.querySelectorAll('.alert');

    daftarAlert.forEach(function (alert) {

        alert.style.position = 'relative';

        const tombolTutup = document.createElement('button');

        tombolTutup.type = 'button';
        tombolTutup.innerHTML = '&times;';
        tombolTutup.setAttribute('aria-label', 'Tutup notifikasi');

        tombolTutup.style.cssText = `
            position: absolute;
            right: 12px;
            top: 8px;
            border: none;
            background: transparent;
            font-size: 22px;
            cursor: pointer;
            color: inherit;
        `;

        tombolTutup.addEventListener('click', function () {
            alert.remove();
        });

        alert.appendChild(tombolTutup);

    });


    // MENAMPILKAN / MENYEMBUNYIKAN PASSWORD
    const inputPassword = document.querySelectorAll(
        'input[type="password"]'
    );

    inputPassword.forEach(function (input) {

        const tombol = document.createElement('button');

        tombol.type = 'button';
        tombol.textContent = 'Lihat';
        tombol.className = 'tombol tombol-outline tombol-kecil';

        tombol.style.marginTop = '8px';

        tombol.addEventListener('click', function () {

            if (input.type === 'password') {
                input.type = 'text';
                tombol.textContent = 'Sembunyikan';
            } else {
                input.type = 'password';
                tombol.textContent = 'Lihat';
            }

        });

        input.insertAdjacentElement('afterend', tombol);

    });


    // MENCEGAH KLIK SUBMIT BERULANG
    const semuaForm = document.querySelectorAll('form');

    semuaForm.forEach(function (form) {

        form.addEventListener('submit', function () {

            const tombolSubmit = form.querySelector(
                'button[type="submit"], input[type="submit"]'
            );

            if (tombolSubmit && form.checkValidity()) {

                tombolSubmit.disabled = true;

                if (tombolSubmit.tagName === 'BUTTON') {
                    tombolSubmit.textContent = 'Memproses...';
                }

            }

        });

    });

});
