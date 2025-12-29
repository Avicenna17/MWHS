@extends('layouts.app')
{{-- Menggunakan layout utama aplikasi (biasanya berisi navbar, footer, dll) --}}

@section('title', 'Curhat - MWHS')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/curhat.css') }}">
@endpush

@section('content')
    <section id="curhat-section" class="curhat-section" style="padding-top: 100px;">
        <div class="container my-5">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="fw-bold mb-4" style="color: #185a9d; font-size: 2.2rem;">
                        Pingin Curhat atau Cerita Masalah Pribadi?
                    </h2>
                    <p class="fs-5 mb-4" style="color: #2e2e2e;">
                        Kami siap mendengarkan Anda kapan saja. Ceritakan apa yang Anda rasakan dalam lingkungan yang aman
                        dan terpercaya.
                    </p>
                </div>
            </div>

            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 col-md-10">
                    <div class="curhat-topics shadow-sm p-5 rounded-4 mb-5"
                        style="background: linear-gradient(135deg, #f8fffe 0%, #ffffff 100%);
                      border: 1px solid rgba(67, 206, 162, 0.2);
                      max-width: 700px; margin: 0 auto;">
                        <div class="text-center mb-4">
                            <div class="curhat-icon" aria-hidden="true">
                                <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" role="img">
                                    <path
                                        d="M32 6C19.215 6 9 15.82 9 27.5 9 33.18 11.55 38.26 15.5 41.56V50c0 .55.6.9 1.05.6L28 45h4.5C44.785 45 55 35.18 55 23.5 55 11.82 44.785 6 32 6z"
                                        fill="currentColor" />
                                </svg>
                            </div>
                            <h4 class="fw-bold mb-3" style="color: #185a9d; font-size: 1.5rem;">
                                Kamu Bisa Bahas Berbagai Masalah
                            </h4>
                            <p class="text-muted mb-4" style="font-size: 1.1rem;">
                                Kami menyediakan ruang aman untuk berbagi cerita dan mendapatkan dukungan
                            </p>
                        </div>

                        <div class="row justify-content-center">
                            <div class="col-md-6 mb-3">
                                <div class="topic-list">
                                    <div class="topic-item d-flex align-items-center mb-3"
                                        style="padding: 10px; background: rgba(67, 206, 162, 0.1); border-radius: 10px;">
                                        <span style="color: #2e2e2e; font-weight: 500;">Bullying</span>
                                    </div>
                                    <div class="topic-item d-flex align-items-center mb-3"
                                        style="padding: 10px; background: rgba(67, 206, 162, 0.1); border-radius: 10px;">
                                        <span style="color: #2e2e2e; font-weight: 500;">Work-life balance</span>
                                    </div>
                                    <div class="topic-item d-flex align-items-center mb-3"
                                        style="padding: 10px; background: rgba(67, 206, 162, 0.1); border-radius: 10px;">
                                        <span style="color: #2e2e2e; font-weight: 500;">Masalah emosional</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="topic-list">
                                    <div class="topic-item d-flex align-items-center mb-3"
                                        style="padding: 10px; background: rgba(67, 206, 162, 0.1); border-radius: 10px;">
                                        <span style="color: #2e2e2e; font-weight: 500;">Pencegahan bunuh diri</span>
                                    </div>
                                    <div class="topic-item d-flex align-items-center mb-3"
                                        style="padding: 10px; background: rgba(67, 206, 162, 0.1); border-radius: 10px;">
                                        <span style="color: #2e2e2e; font-weight: 500;">Masalah keluarga</span>
                                    </div>
                                    <div class="topic-item d-flex align-items-center mb-3"
                                        style="padding: 10px; background: rgba(67, 206, 162, 0.1); border-radius: 10px;">
                                        <span style="color: #2e2e2e; font-weight: 500;">Masalah kepribadian</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <p class="text-muted mb-0" style="font-style: italic;">
                                <svg class="topic-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                    aria-hidden="true" focusable="false" style="vertical-align:middle;">
                                    <title>Plus</title>
                                    <path fill="currentColor" d="M11 11V5h2v6h6v2h-6v6h-2v-6H5v-2z" />
                                </svg>
                                Dan masih banyak topik lainnya yang bisa kamu ceritakan
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center mb-4">
                <div class="col-lg-8 col-md-10">
                    <div class="p-3 rounded-3 shadow-sm"
                        style="background: #fff; border: 1px solid #eef8f6; border-radius: 20px; position:relative;">
                        <label for="search-kabupaten" class="mb-2 h6" style="color: #185a9d; font-weight:600;">
                            Pilih atau Ketik Kabupaten/Kota
                        </label>

                        <div id="kabupatenPicker" style="position:relative;">
                            <input type="text" id="search-kabupaten" class="form-control mb-2"
                                placeholder="Cari atau ketik kabupaten/kota..." autocomplete="off"
                                style="border: 1px solid #d7e2f2; border-radius: 8px; padding: 10px 14px;">

                            <div id="kabupatenDropdown" class="mwhs-location-dropdown"
                                style="display:none; max-height:260px; overflow:auto;"></div>
                        </div>

                        <p id="location-note" class="text-muted small mb-0">
                            Lokasi wajib dipilih. Tombol Telepon atau Chat akan aktif setelah memilih Kab/Kota.
                        </p>
                    </div>
                </div>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-md-5">
                    <div class="curhat-card text-center p-4 rounded-4 shadow-sm">
                        <h5 class="fw-bold mb-2">Konseling via Telepon</h5>
                        <p class="text-muted mb-4">
                            Hubungi sentra layanan terdekat untuk konsultasi langsung melalui telepon.
                        </p>
                        <a id="btn-telepon" href="#" class="btn btn-main-gradient btn-disabled w-100"
                            aria-disabled="true" tabindex="-1">
                            Telepon Petugas
                        </a>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="curhat-card text-center p-4 rounded-4 shadow-sm">
                        <h5 class="fw-bold mb-2">Konseling via Online Chat</h5>
                        <p class="text-muted mb-4">
                            Chat dengan Chatbot Sukma yang siap membantu Anda kapan saja.
                        </p>
                        <a id="btn-chat" href="#" class="btn btn-main-gradient btn-disabled w-100"
                            aria-disabled="true" tabindex="-1">
                            Mulai Chat
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function() {
            (function() {
                var css =
                    '\n.mwhs-location-dropdown{position:absolute;left:0;right:0;top:calc(100% + 8px);z-index:1050;background:#fff;border:1px solid #eaf8f2;border-radius:12px;box-shadow:0 18px 40px rgba(0,0,0,.08);max-height:260px;overflow:auto;}\n' +
                    '.mwhs-location-item{font-size:14px;color:#2e2e2e;padding:10px 14px;border-top:1px solid #f1f6f4;cursor:pointer;}\n' +
                    '.mwhs-location-item:hover{background:rgba(67,206,162,.06);}\n';
                var s = document.createElement('style');
                s.type = 'text/css';
                s.appendChild(document.createTextNode(css));
                document.head.appendChild(s);
            })();

            // =========================================================
            // BAGIAN 2: AMBIL ELEMEN DOM YANG DIPAKAI DI HALAMAN
            // =========================================================
            var searchInput = document.getElementById('search-kabupaten'); // input lokasi
            var picker = document.getElementById('kabupatenPicker'); // container input + dropdown
            var dd = document.getElementById('kabupatenDropdown'); // dropdown custom

            var btnTel = document.getElementById('btn-telepon'); // tombol telepon
            var btnChat = document.getElementById('btn-chat'); // tombol chat
            var note = document.getElementById('location-note'); // teks informasi validasi

            // =========================================================
            // BAGIAN 3: KONFIGURASI API
            // Endpoint untuk mengambil daftar lokasi aktif
            // =========================================================
            var API_LOKASIS_URL = "{{ url('/api/v1/lokasis/aktif') }}";

            // =========================================================
            // BAGIAN 4: STATE / CACHE
            // Menyimpan hasil lokasi dari API agar tidak fetch berulang
            // =========================================================
            var lokasiNames = []; // nama lokasi (asli)
            var lokasiNamesLower = []; // nama lokasi versi lowercase (untuk validasi cepat)
            var lokasiList = []; // list objek [{id, text}] untuk dropdown

            function normalize(str) {
                return String(str || '').trim().toLowerCase();
            }

            // Mengatur tombol agar disabled/enable
            function setDisabled(btn, disabled) {
                if (!btn) return;
                if (disabled) {
                    btn.classList.add('btn-disabled');
                    btn.setAttribute('aria-disabled', 'true');
                    btn.setAttribute('tabindex', '-1');
                } else {
                    btn.classList.remove('btn-disabled');
                    btn.setAttribute('aria-disabled', 'false');
                    btn.removeAttribute('tabindex');
                }
            }

            setDisabled(btnTel, true);
            setDisabled(btnChat, true);

            // =========================================================
            // BAGIAN 5: FETCH PAGINATION
            // =========================================================
            async function fetchAllPaginated(baseUrl) {
                let url = baseUrl;
                let all = [];
                while (url) {
                    const res = await fetch(url, {
                        headers: {
                            Accept: 'application/json'
                        }
                    });
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    const json = await res.json();

                    // Menentukan format data dari API
                    let pageData = [];
                    if (Array.isArray(json)) pageData = json;
                    else if (Array.isArray(json.data)) pageData = json.data;
                    else if (json.data && Array.isArray(json.data.data)) pageData = json.data.data;

                    all = all.concat(pageData);

                    // Menentukan url halaman selanjutnya
                    let nextUrl = null;
                    if (json.links && (json.links.next || json.links.next_page_url)) nextUrl = json.links.next ||
                        json.links.next_page_url;
                    else if (json.next_page_url) nextUrl = json.next_page_url;
                    else if (json.data && json.data.links && (json.data.links.next || json.data.links
                        .next_page_url)) nextUrl = json.data.links.next || json.data.links.next_page_url;
                    else if (json.data && json.data.next_page_url) nextUrl = json.data.next_page_url;

                    url = nextUrl || null;
                }
                return all;
            }

            // =========================================================
            // BAGIAN 6: VALIDASI LOKASI
            // =========================================================
            function getValidLocationName(raw) {
                if (!raw) return null;
                var idx = lokasiNamesLower.indexOf(raw.toLowerCase());
                return idx === -1 ? null : lokasiNames[idx];
            }

            // =========================================================
            // BAGIAN 7: APPLY SELECTION (lokasi valid dipilih)
            // - simpan ke sessionStorage
            // - aktifkan tombol telepon & chat
            // - set URL chat sesuai lokasi
            // =========================================================
            function applySelection(nama) {
                if (!nama) return;

                try {
                    sessionStorage.setItem('curhat_unit_sentra', nama);
                } catch (e) {}

                setDisabled(btnTel, false);
                setDisabled(btnChat, false);

                // Link menuju halaman create curhat dengan query parameter lokasi
                if (btnChat) {
                    btnChat.setAttribute('href', '{{ url('/curhat/create') }}?unit_sentra=' + encodeURIComponent(nama));
                }
                if (note) note.textContent = 'Lokasi dipilih: ' + nama;
            }

            function showDropdown() {
                if (dd) dd.style.display = 'block';
            }

            function hideDropdown() {
                if (dd) dd.style.display = 'none';
            }

            // =========================================================
            // BAGIAN 8: RENDER DROPDOWN
            // Membuat daftar lokasi (maks 60 item)
            // =========================================================
            function renderDropdown(items) {
                if (!dd) return;
                dd.innerHTML = '';

                if (!items || !items.length) {
                    hideDropdown();
                    return;
                }

                items.slice(0, 60).forEach(function(it) {
                    var row = document.createElement('div');
                    row.className = 'mwhs-location-item';
                    row.textContent = it.text;

                    row.addEventListener('mousedown', function(ev) {
                        ev.preventDefault();
                        if (searchInput) searchInput.value = it.text;
                        applySelection(it.text);
                        hideDropdown();
                    });

                    dd.appendChild(row);
                });

                showDropdown();
            }

            // =========================================================
            // BAGIAN 9: FILTER LIST
            // - prioritas yang "startsWith"
            // - lalu yang "includes"
            // =========================================================
            function filterList(query) {
                var q = normalize(query || '');
                if (!q) return lokasiList.slice();

                var starts = [],
                    includes = [];
                lokasiList.forEach(function(it) {
                    var t = normalize(it.text);
                    if (t.indexOf(q) === 0) starts.push(it);
                    else if (t.indexOf(q) !== -1) includes.push(it);
                });
                return starts.concat(includes);
            }

            // =========================================================
            // BAGIAN 10: LOAD LOKASI DARI API (sekali)
            // Mengisi cache lokasiNames & lokasiList
            // =========================================================
            async function loadLokasis() {
                if (!searchInput) return;

                try {
                    const allLokasis = await fetchAllPaginated(API_LOKASIS_URL);

                    lokasiNames = [];
                    lokasiNamesLower = [];
                    lokasiList = [];

                    allLokasis.forEach(function(item) {
                        if (!item) return;
                        var nama = item.formatted_nama || item.Nama || item.nama || item.name || null;
                        if (!nama) return;

                        nama = String(nama).trim();
                        lokasiNames.push(nama);
                        lokasiNamesLower.push(nama.toLowerCase());
                        lokasiList.push({
                            id: item.id,
                            text: nama
                        });
                    });

                    // Render awal dropdown full list (opsional)
                    renderDropdown(lokasiList);

                    if (!lokasiNames.length && note) {
                        note.textContent = 'Gagal memuat daftar lokasi. Silakan muat ulang halaman.';
                    }
                } catch (err) {
                    console.error('Gagal memuat lokasis:', err);
                    if (note) note.textContent = 'Gagal memuat daftar lokasi. Silakan muat ulang halaman.';
                }
            }

            loadLokasis();

            // =========================================================
            // BAGIAN 11: EVENT INPUT (typing)
            // - filter dropdown sesuai input
            // - jika input cocok persis => enable tombol
            // - jika tidak cocok => disable tombol + tampilkan pesan
            // =========================================================
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    var raw = this.value.trim();

                    // Update dropdown sesuai keyword
                    renderDropdown(filterList(raw));

                    // Jika cocok persis dengan lokasi valid
                    var valid = getValidLocationName(raw);
                    if (valid) {
                        applySelection(valid);
                    } else {
                        // Jika tidak valid => tombol tetap nonaktif
                        setDisabled(btnTel, true);
                        setDisabled(btnChat, true);
                        if (btnTel) btnTel.setAttribute('href', '#');
                        if (btnChat) btnChat.setAttribute('href', '#');

                        if (note) {
                            note.textContent = raw ?
                                'Lokasi "' + raw + '" tidak ditemukan. Pilih salah satu dari daftar.' :
                                'Lokasi wajib dipilih. Tombol Telepon atau Chat akan aktif setelah memilih Kab/Kota.';
                        }
                    }
                });

                searchInput.addEventListener('focus', function() {
                    renderDropdown(filterList(searchInput.value || ''));
                    showDropdown();
                });

                searchInput.addEventListener('blur', function() {
                    setTimeout(hideDropdown, 180);
                });

                searchInput.addEventListener('keydown', function(ev) {
                    if (ev.key === 'Enter') {
                        ev.preventDefault();
                        var valid = getValidLocationName((searchInput.value || '').trim());
                        if (valid) applySelection(valid);
                        hideDropdown();
                        return false;
                    }
                });
            }

            document.addEventListener('click', function(ev) {
                if (!dd || !picker) return;
                if (picker.contains(ev.target)) return;
                hideDropdown();
            });

            // =========================================================
            // BAGIAN 12: TELEPON PETUGAS
            // - validasi lokasi
            // - request ke /api/v1/telepon?kabupaten_kota=...
            // =========================================================
            async function teleponPetugas() {
                var raw = (searchInput ? searchInput.value : '').trim();
                if (!raw) {
                    alert('Silakan pilih atau ketik Kabupaten/Kota terlebih dahulu.');
                    return;
                }

                var valid = getValidLocationName(raw);
                if (!valid) {
                    alert('Lokasi tidak dikenali. Silakan pilih dari daftar yang tersedia.');
                    return;
                }

                try {
                    const res = await fetch(`/api/v1/telepon?kabupaten_kota=${encodeURIComponent(valid)}`);
                    const json = await res.json();

                    if (!json.success) {
                        alert(json.message || 'Gagal mengambil nomor petugas.');
                        return;
                    }

                    // Redirect ke WhatsApp link
                    window.location.href = json.data.wa_link;
                } catch (e) {
                    console.error(e);
                    alert('Terjadi kesalahan saat menghubungi server. Silakan coba lagi.');
                }
            }

            if (btnTel) {
                btnTel.addEventListener('click', function(e) {
                    if (btnTel.classList.contains('btn-disabled')) {
                        e.preventDefault();
                        btnTel.blur();
                        return;
                    }
                    e.preventDefault();
                    teleponPetugas();
                });
            }

            if (btnChat) {
                btnChat.addEventListener('click', function(e) {
                    if (btnChat.classList.contains('btn-disabled')) {
                        e.preventDefault();
                        btnChat.blur();
                        return;
                    }
                });
            }
        })();
    </script>
@endpush
