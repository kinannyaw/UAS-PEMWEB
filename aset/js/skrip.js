/* aset/js/skrip.js - Subkategori dinamis & interaksi UI dasar */

document.addEventListener('DOMContentLoaded', () => {
  const selectKategori = document.querySelector('[data-subkategori-source], #kategori');
  const selectSubkategori = document.querySelector('[data-subkategori-target], #subkategori');
  const grupSubkategori = document.querySelector('.subkategori-group');

  // Opsional: peta subkategori default jika opsi belum di-render dari PHP/database
  const petaSubkategori = {
    berita: ['Kampus', 'Prestasi', 'Kegiatan'],
    opini: ['Sosial', 'Teknologi', 'Budaya'],
    dokumentasi: ['Foto', 'Video', 'Poster']
  };

  function perbaruiSubkategori() {
    if (!selectKategori || !selectSubkategori) return;

    const nilaiKategori = selectKategori.value.trim().toLowerCase();
    const nilaiTerpilihSebelumnya = selectSubkategori.dataset.selected || selectSubkategori.value;

    // Jika opsi di <select> subkategori memiliki atribut data-kategori, filter berdasarkan itu
    const semuaOpsi = Array.from(selectSubkategori.options);
    const punyaAtributKategori = semuaOpsi.some((opt) => opt.dataset.kategori);

    if (punyaAtributKategori) {
      let adaCocok = false;
      semuaOpsi.forEach((opt) => {
        if (!opt.value) {
          opt.hidden = false;
          return;
        }
        const cocok = opt.dataset.kategori.toLowerCase() === nilaiKategori;
        opt.hidden = !cocok;
        if (cocok) adaCocok = true;
      });
      if (!adaCocok) {
        selectSubkategori.value = '';
      }
      if (grupSubkategori) {
        grupSubkategori.classList.toggle('is-hidden', !nilaiKategori);
      }
      return;
    }

    // Fallback menggunakan petaSubkategori jika opsi belum diisi
    const daftar = petaSubkategori[nilaiKategori] || [];
    selectSubkategori.innerHTML = '<option value="">-- Pilih Subkategori --</option>';

    daftar.forEach((item) => {
      const opsi = document.createElement('option');
      opsi.value = item.toLowerCase();
      opsi.textContent = item;
      if (item.toLowerCase() === nilaiTerpilihSebelumnya.toLowerCase()) {
        opsi.selected = true;
      }
      selectSubkategori.appendChild(opsi);
    });

    if (grupSubkategori) {
      grupSubkategori.classList.toggle('is-hidden', daftar.length === 0);
    }
  }

  if (selectKategori) {
    selectKategori.addEventListener('change', perbaruiSubkategori);
    perbaruiSubkategori();
  }

  // Konfirmasi hapus pada elemen dengan data-konfirmasi
  document.querySelectorAll('[data-konfirmasi]').forEach((el) => {
    el.addEventListener('click', (event) => {
      const pesan = el.getAttribute('data-konfirmasi') || 'Yakin ingin melanjutkan tindakan ini?';
      if (!window.confirm(pesan)) {
        event.preventDefault();
      }
    });
  });
});