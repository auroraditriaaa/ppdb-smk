document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('formPendaftaran');
  if (!form) return;

  const nama = document.getElementById('nama_lengkap');
  const nisn = document.getElementById('nisn');
  const hp = document.getElementById('no_hp');
  const jurusan = document.getElementById('jurusan');
  const modalElement = document.getElementById('modalKonfirmasi');
  const modal = new bootstrap.Modal(modalElement);

  // oninput: umpan balik langsung pada nama.
  nama.addEventListener('input', function () {
    const feedback = document.getElementById('namaFeedback');
    feedback.textContent = nama.value.trim() ? 'Nama sudah diisi.' : 'Nama lengkap wajib diisi.';
    feedback.className = 'form-text ' + (nama.value.trim() ? 'text-success' : 'text-danger');
  });

  // onkeyup: respons saat tombol keyboard dilepas.
  nisn.addEventListener('keyup', function () {
    nisn.value = nisn.value.replace(/\D/g, '').slice(0, 10);
    const feedback = document.getElementById('nisnFeedback');
    feedback.textContent = nisn.value.length + '/10 digit NISN';
    feedback.className = 'form-text ' + (nisn.value.length === 10 ? 'text-success' : 'text-danger');
  });

  // onchange: respons saat pilihan jurusan berubah.
  jurusan.addEventListener('change', function () {
    document.getElementById('jurusanFeedback').textContent =
      jurusan.value ? 'Jurusan dipilih: ' + jurusan.value : 'Pilih salah satu jurusan.';
    tampilkanLogoJurusan();
  });

  function tampilkanLogoJurusan() {
    const selectedOption = jurusan.options[jurusan.selectedIndex];
    const logoId = selectedOption ? selectedOption.dataset.logo : '';
    const photoUrl = selectedOption ? selectedOption.dataset.photo : '';
    const majorName = selectedOption ? selectedOption.dataset.majorName : '';
    const photo = document.getElementById('jurusanPhoto');
    const logo = document.getElementById('jurusanLogo');
    const logoSymbol = document.getElementById('jurusanLogoSymbol');
    const logoCopy = document.getElementById('jurusanLogoCopy');
    const emptyState = document.getElementById('jurusanLogoEmpty');

    if (photoUrl && photo) {
      photo.src = photoUrl;
      photo.alt = 'Foto ' + majorName;
      photo.hidden = false;
      logo.setAttribute('hidden', '');
      document.getElementById('jurusanLogoCode').textContent = jurusan.value;
      document.getElementById('jurusanLogoName').textContent = majorName;
      logoCopy.hidden = false;
      emptyState.hidden = true;
      return;
    }

    if (photo) {
      photo.hidden = true;
      photo.removeAttribute('src');
    }

    if (logoId) {
      logoSymbol.setAttribute('href', 'assets/images/jurusan-logos.svg#' + logoId);
      logo.setAttribute('aria-label', 'Logo ' + majorName);
      document.getElementById('jurusanLogoCode').textContent = jurusan.value;
      document.getElementById('jurusanLogoName').textContent = majorName;
      logo.removeAttribute('hidden');
      logoCopy.hidden = false;
      emptyState.hidden = true;
      return;
    }

    logo.setAttribute('hidden', '');
    logoCopy.hidden = true;
    emptyState.hidden = false;
  }

  tampilkanLogoJurusan();

  hp.addEventListener('input', function () {
    hp.value = hp.value.replace(/\D/g, '').slice(0, 15);
  });

  // onsubmit: validasi sisi klien dan tampilkan modal konfirmasi.
  form.addEventListener('submit', function (event) {
    event.preventDefault();
    event.stopPropagation();
    form.classList.add('was-validated');

    if (!form.checkValidity()) {
      const firstInvalid = form.querySelector(':invalid');
      if (firstInvalid) firstInvalid.focus();
      return;
    }
    if (!/^\d{10}$/.test(nisn.value)) {
      nisn.setCustomValidity('NISN harus tepat 10 digit.');
      nisn.reportValidity();
      nisn.setCustomValidity('');
      return;
    }
    if (!/^\d{10,15}$/.test(hp.value)) {
      hp.setCustomValidity('Nomor HP harus 10 sampai 15 digit.');
      hp.reportValidity();
      hp.setCustomValidity('');
      return;
    }
    tampilkanRingkasan();
    modal.show();
  });

  function tampilkanRingkasan() {
    const data = [
      ['Nama Lengkap', nama.value],
      ['NISN', nisn.value],
      ['Tempat Lahir', document.getElementById('tempat_lahir').value],
      ['Tanggal Lahir', document.getElementById('tanggal_lahir').value],
      ['Jenis Kelamin', form.querySelector('input[name="jenis_kelamin"]:checked')?.value || '-'],
      ['Alamat', document.getElementById('alamat').value],
      ['Asal Sekolah', document.getElementById('asal_sekolah').value],
      ['Nomor HP', hp.value],
      ['Pilihan Jurusan', jurusan.value]
    ];
    const container = document.getElementById('ringkasanData');
    container.replaceChildren();
    data.forEach(([label, value]) => {
      const item = document.createElement('div');
      item.className = 'summary-item';
      const title = document.createElement('span');
      title.textContent = label;
      const content = document.createElement('strong');
      content.textContent = value;
      item.append(title, content);
      container.append(item);
    });
  }

  // onclick: pengguna menyetujui pengiriman dari tombol modal.
  document.getElementById('btnKirim').addEventListener('click', function () {
    this.disabled = true;
    this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengirim...';
    form.submit();
  });
});
