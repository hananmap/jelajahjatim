<<<<<<< HEAD
var menuToggle = document.getElementById('menuToggle');
var menuNav = document.getElementById('menuNav');

if (menuToggle && menuNav) {
    menuToggle.addEventListener('click', function () {
        menuNav.classList.toggle('terbuka');
    });
}

var tombolKonfirmasi = document.querySelectorAll('[data-konfirmasi]');
for (var i = 0; i < tombolKonfirmasi.length; i++) {
    tombolKonfirmasi[i].addEventListener('click', function (event) {
        var pesan = this.getAttribute('data-konfirmasi');
        if (!confirm(pesan)) {
            event.preventDefault();
        }
    });
}

var formRegister = document.getElementById('formRegister');
if (formRegister) {
    formRegister.addEventListener('submit', function (event) {
        var password = document.getElementById('password').value;
        var konfirmasi = document.getElementById('konfirmasi').value;
        if (password.length < 6) {
            alert('Password minimal 6 karakter');
            event.preventDefault();
            return;
        }
        if (password !== konfirmasi) {
            alert('Konfirmasi password tidak sama');
            event.preventDefault();
        }
    });
}

var formLogin = document.getElementById('formLogin');
if (formLogin) {
    formLogin.addEventListener('submit', function (event) {
        var username = document.getElementById('username').value.trim();
        var password = document.getElementById('password').value;
        if (username === '' || password === '') {
            alert('Username dan password wajib diisi');
            event.preventDefault();
        }
    });
}

var formTiket = document.getElementById('formTiket');
if (formTiket) {
    var harga = parseInt(formTiket.getAttribute('data-harga'));
    var hargaLibur = parseInt(formTiket.getAttribute('data-harga-libur'));
    var inputJumlah = document.getElementById('jumlah');
    var inputTanggal = document.getElementById('tanggal');
    var teksTotal = document.getElementById('totalHarga');

    function hargaSatuan() {
        if (hargaLibur > 0 && inputTanggal.value !== '') {
            var hari = new Date(inputTanggal.value + 'T00:00:00').getDay();
            if (hari === 0 || hari === 6) {
                return hargaLibur;
            }
        }
        return harga;
    }

    function hitungTotal() {
        var jumlah = parseInt(inputJumlah.value);
        if (isNaN(jumlah) || jumlah < 1) {
            jumlah = 0;
        }
        var total = hargaSatuan() * jumlah;
        if (total === 0) {
            teksTotal.innerText = hargaSatuan() === 0 ? 'Gratis' : 'Rp 0';
        } else {
            teksTotal.innerText = 'Rp ' + total.toLocaleString('id-ID');
        }
    }

    inputJumlah.addEventListener('input', hitungTotal);
    inputTanggal.addEventListener('change', hitungTotal);
    hitungTotal();
}
||||||| empty tree
=======
var menuToggle = document.getElementById('menuToggle');
var menuNav = document.getElementById('menuNav');

if (menuToggle && menuNav) {
    menuToggle.addEventListener('click', function () {
        menuNav.classList.toggle('terbuka');
    });
}

var tombolKonfirmasi = document.querySelectorAll('[data-konfirmasi]');
for (var i = 0; i < tombolKonfirmasi.length; i++) {
    tombolKonfirmasi[i].addEventListener('click', function (event) {
        var pesan = this.getAttribute('data-konfirmasi');
        if (!confirm(pesan)) {
            event.preventDefault();
        }
    });
}

var formRegister = document.getElementById('formRegister');
if (formRegister) {
    formRegister.addEventListener('submit', function (event) {
        var password = document.getElementById('password').value;
        var konfirmasi = document.getElementById('konfirmasi').value;
        if (password.length < 6) {
            alert('Password minimal 6 karakter');
            event.preventDefault();
            return;
        }
        if (password !== konfirmasi) {
            alert('Konfirmasi password tidak sama');
            event.preventDefault();
        }
    });
}

var formLogin = document.getElementById('formLogin');
if (formLogin) {
    formLogin.addEventListener('submit', function (event) {
        var username = document.getElementById('username').value.trim();
        var password = document.getElementById('password').value;
        if (username === '' || password === '') {
            alert('Username dan password wajib diisi');
            event.preventDefault();
        }
    });
}

var formTiket = document.getElementById('formTiket');
if (formTiket) {
    var harga = parseInt(formTiket.getAttribute('data-harga'));
    var inputJumlah = document.getElementById('jumlah');
    var teksTotal = document.getElementById('totalHarga');

    function hitungTotal() {
        var jumlah = parseInt(inputJumlah.value);
        if (isNaN(jumlah) || jumlah < 1) {
            jumlah = 0;
        }
        var total = harga * jumlah;
        if (total === 0) {
            teksTotal.innerText = harga === 0 ? 'Gratis' : 'Rp 0';
        } else {
            teksTotal.innerText = 'Rp ' + total.toLocaleString('id-ID');
        }
    }

    inputJumlah.addEventListener('input', hitungTotal);
    hitungTotal();
}
>>>>>>> bff2327c8f9a12ee9e6ed9b54f6c12454683f5ea
