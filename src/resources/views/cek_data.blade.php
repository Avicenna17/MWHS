@extends('layouts.app')

@section('title', 'Cek Data - MWHS')

@push('styles')
    <link href="{{ asset('css/cek_data.css') }}" rel="stylesheet">
    <style>
        .open-registrasi {
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(24, 90, 157, 0.2);
        }
        .open-registrasi:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(24, 90, 157, 0.35);
            filter: brightness(1.1);
        }
        .open-registrasi:active {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(24, 90, 157, 0.3);
        }
    </style>
@endpush

<div style="margin-top: -40px;"></div>

@section('content')
    <div class="page-offset"></div>

    <section class="section" id="registrasi-nakes">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <div class="section-title text-center mb-4">
                        <h2>Registrasi Nakes & Fasyankes</h2>
                    </div>

                    {{-- BUTTON REGISTRASI CEPAT --}}
                    <div class="mb-5">
                        <div class="bg-light p-4 rounded-form border border-info">
                            <h5 class="mb-2 text-center" style="color:#185a9d; font-weight:600;">Pendaftaran Baru</h5>
                            <p class="text-center text-muted mb-4" style="font-size:0.95rem;">Jika Anda belum terdaftar, silakan daftar langsung menggunakan tombol di bawah:</p>
                            <div class="row g-3 justify-content-center">
                                <div class="col-12 col-sm-6 col-lg-4">
                                    <button type="button" class="btn w-100 open-registrasi" data-jenis="tenaga_medis" style="background:linear-gradient(135deg,#43cea2,#185a9d); color:#fff; padding:0.6rem 1rem; border-radius:1.5rem; border:none; font-weight:500; font-size:0.95rem; font-weight:bold;">
                                        <i class="icofont-plus"></i>&nbsp;Tenaga Medis
                                    </button>
                                </div>
                                <div class="col-12 col-sm-6 col-lg-4">
                                    <button type="button" class="btn w-100 open-registrasi" data-jenis="tenaga_kesehatan" style="background:linear-gradient(135deg,#43cea2,#185a9d); color:#fff; padding:0.6rem 1rem; border-radius:1.5rem; border:none; font-weight:500; font-size:0.95rem; font-weight:bold;">
                                        <i class="icofont-plus"></i>&nbsp;Tenaga Kesehatan
                                    </button>
                                </div>
                                <div class="col-12 col-sm-6 col-lg-4">
                                    <button type="button" class="btn w-100 open-registrasi" data-jenis="fasyankes" style="background:linear-gradient(135deg,#43cea2,#185a9d); color:#fff; padding:0.6rem 1rem; border-radius:1.5rem; border:none; font-weight:500; font-size:0.95rem; font-weight:bold;">
                                        <i class="icofont-plus"></i>&nbsp;Fasyankes
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- SEPARATOR --}}
                    <div class="text-center mb-5">
                        <p class="text-muted" style="font-weight:500;">atau</p>
                    </div>

                    {{-- FORM PENCARIAN DATA --}}
                    <form id="nakes-search-form" class="bg-white p-4 shadow-sm rounded-form">
                        <div class="mb-3">
                            <label class="form-label">Pilih Jenis Pendaftaran</label>
                            <select class="form-control" id="jenis-pendaftaran">
                                <option value="">-- Pilih Jenis Pendaftaran --</option>
                                <option value="tenaga_medis">Tenaga Medis</option>
                                <option value="tenaga_kesehatan">Tenaga Kesehatan</option>
                                <option value="fasyankes">Fasyankes</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pilih Tipe Pencarian</label>
                            <select class="form-control" id="tipe-pencarian" disabled>
                                <option value="">-- Pilih Tipe Pencarian --</option>
                                <option value="nama">Cari menggunakan Nama</option>
                                <option value="str">Cari menggunakan STR</option>
                                <option value="reg">Cari menggunakan ID Pendaftaran Fasyankes</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Masukan kata kunci pencarian</label>
                            <input type="text" id="keyword" class="form-control"
                                placeholder="Masukan kata kunci pencarian" />
                        </div>

                        <div class="text-center">
                            <button class="btn btn-main btn-round-full" id="search-button" type="button">
                                <i class="icofont-search-1"></i>&nbsp;Cari Data
                            </button>
                        </div>

                        <p class="mt-3 text-muted small">
                            Informasi: Silakan lengkapi form di atas untuk mencari atau mendaftarkan data Nakes/Fasyankes.
                            Jika tidak ditemukan, Anda akan diarahkan untuk mengisi form registrasi baru.
                        </p>
                    </form>

                    {{-- Container hasil --}}
                    <div id="search-results" class="mt-4" aria-live="polite"></div>

                    {{-- MODAL FORM REGISTRASI --}}
                    <div class="modal fade" id="registrasiModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Form Pendaftaran Nakes / Fasyankes</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>

                                <div class="modal-body">
                                    <form id="registrasi-form" class="container-fluid p-3">
                                        <div class="row g-3 mb-3">
                                            <div class="col-12">
                                                <p class="mb-0 text-muted small">Isi form pendaftaran berikut.</p>
                                            </div>
                                        </div>

                                        <input type="hidden" id="registrasi-jenis" name="jenis" value="">
                                        {{-- tambahan: mode + id untuk EDIT --}}
                                        <input type="hidden" id="registrasi-mode" value="create">
                                        <input type="hidden" id="registrasi-id" value="">

                                        {{-- TENAGA MEDIS --}}
                                        <div class="reg-section" data-jenis="tenaga_medis" style="display:none;">
                                            <h6 class="mb-3">Pendaftaran Tenaga Medis</h6>
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label" for="tm-name">
                                                        Nama lengkap & gelar <span class="text-danger">*</span>
                                                    </label>
                                                    <input class="form-control" id="tm-name" name="tm-name"
                                                        placeholder="Contoh: dr. Siti Aminah, Sp.KJ" required>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label" for="tm-kab">Domisili</label>
                                                    <select class="form-control" id="tm-kab" name="tm-kab">
                                                        <option value="">-- Pilih Domisili --</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label" for="tm-str">Status STR</label>
                                                    <select class="form-control" id="tm-str" name="tm-str">
                                                        <option value="">-- Pilih Status STR --</option>
                                                        <option value="Seumur Hidup">Seumur Hidup</option>
                                                        <option value="Definitif">Definitif</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label" for="tm-sip">SIP</label>
                                                    <select class="form-control" id="tm-sip" name="tm-sip">
                                                        <option value="">-- Pilih Status SIP --</option>
                                                        <option value="Aktif">Aktif</option>
                                                        <option value="Tidak Aktif">Tidak Aktif</option>
                                                    </select>
                                                </div>

                                                <div class="col-12">
                                                    <label class="form-label" for="tm-tempat">Tempat Praktik</label>
                                                    <input class="form-control" id="tm-tempat" name="tm-tempat"
                                                        placeholder="Nama fasilitas / tempat praktik">
                                                </div>

                                                <div class="col-12">
                                                    <label class="form-label" for="tm-alamat">Alamat dan Kontak</label>
                                                    <input class="form-control" id="tm-alamat" name="tm-alamat"
                                                        placeholder="Alamat lengkap dan kontak">
                                                </div>
                                            </div>
                                        </div>

                                        {{-- TENAGA KESEHATAN --}}
                                        <div class="reg-section" data-jenis="tenaga_kesehatan" style="display:none;">
                                            <h6 class="mb-3">Pendaftaran Tenaga Kesehatan</h6>
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label" for="tk-name">
                                                        Nama lengkap & gelar <span class="text-danger">*</span>
                                                    </label>
                                                    <input class="form-control" id="tk-name" name="tk-name"
                                                        placeholder="Nama lengkap" required>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label" for="tk-kab">Domisili</label>
                                                    <select class="form-control" id="tk-kab" name="tk-kab">
                                                        <option value="">-- Pilih Domisili --</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label" for="tk-str">Status STR</label>
                                                    <select class="form-control" id="tk-str" name="tk-str">
                                                        <option value="">-- Pilih Status STR --</option>
                                                        <option value="Seumur Hidup">Seumur Hidup</option>
                                                        <option value="Definitif">Definitif</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label" for="tk-sip">Status SIP</label>
                                                    <select class="form-control" id="tk-sip" name="tk-sip">
                                                        <option value="">-- Pilih Status SIP --</option>
                                                        <option value="Aktif">Aktif</option>
                                                        <option value="Tidak Aktif">Tidak Aktif</option>
                                                    </select>
                                                </div>

                                                <div class="col-12">
                                                    <label class="form-label" for="tk-tempat">Tempat Praktik</label>
                                                    <input class="form-control" id="tk-tempat" name="tk-tempat"
                                                        placeholder="Nama fasilitas / tempat praktik">
                                                </div>

                                                <div class="col-12">
                                                    <label class="form-label" for="tk-alamat">Alamat dan Kontak</label>
                                                    <input class="form-control" id="tk-alamat" name="tk-alamat"
                                                        placeholder="Alamat lengkap dan kontak">
                                                </div>
                                            </div>
                                        </div>

                                        {{-- FASYANKES --}}
                                        <div class="reg-section" data-jenis="fasyankes" style="display:none;">
                                            <h6 class="mb-3">Pendaftaran Fasyankes</h6>
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label" for="fa-name">
                                                        Nama Fasyankes <span class="text-danger">*</span>
                                                    </label>
                                                    <input class="form-control" id="fa-name" name="fa-name"
                                                        placeholder="Nama fasilitas" required>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label" for="fa-kab">Lokasi Fasyankes</label>
                                                    <select class="form-control" id="fa-kab" name="fa-kab">
                                                        <option value="">-- Pilih Lokasi Fasyankes --</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label" for="fa-jenis">Jenis Fasyankes</label>
                                                    <input class="form-control" id="fa-jenis" name="fa-jenis"
                                                        placeholder="RS Umum, Psikologi Klinis, RSIA, dll">
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label" for="fa-reg">No. Registrasi
                                                        Fasyankes</label>
                                                    <input class="form-control" id="fa-reg" name="fa-reg"
                                                        placeholder="(otomatis dari ID server)" disabled>
                                                </div>

                                                <div class="col-12">
                                                    <label class="form-label" for="fa-alamat">Alamat</label>
                                                    <input class="form-control" id="fa-alamat" name="fa-alamat"
                                                        placeholder="Alamat lengkap">
                                                </div>
                                            </div>
                                            <p class="mt-2 text-muted small mb-0">
                                                Catatan: No. Registrasi Fasyankes akan otomatis menjadi <b>ID</b> dari
                                                server setelah berhasil daftar.
                                            </p>
                                        </div>

                                    </form>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                                        onclick="window.location.href='{{ url()->current() }}'"
                                        style="padding:.45rem .9rem;font-size:.95rem;border-radius:.35rem;">
                                        Batal
                                    </button>
                                    <button type="button" id="registrasi-submit" class="btn btn-primary"
                                        style="padding:.45rem .9rem;font-size:.95rem;border-radius:.35rem;">
                                        Kirim
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>

                    @push('scripts')
                        <script>
                            (function() {
                                function q(sel, ctx) {
                                    return (ctx || document).querySelector(sel);
                                }

                                function qa(sel, ctx) {
                                    return Array.from((ctx || document).querySelectorAll(sel));
                                }

                                const API_BASE = "{{ url('/api/v1') }}";
                                const apiListUrl = API_BASE + "/tenaga-kesehatan-jiwas";
                                const apiLokasisUrl = "http://localhost:8001/api/v1/lokasis";
                                const apiBaseUrl = apiListUrl;

                                function esc(str) {
                                    return String(str ?? '')
                                        .replace(/&/g, '&amp;')
                                        .replace(/</g, '&lt;')
                                        .replace(/>/g, '&gt;')
                                        .replace(/"/g, '&quot;')
                                        .replace(/'/g, '&#39;');
                                }

                                async function searchServer(jenis, tipe, keyword, page = 1, perPage = 20) {
                                    const params = new URLSearchParams();
                                    params.set('jenis', jenis);
                                    params.set('tipe', tipe);
                                    params.set('q', keyword);
                                    params.set('page', String(page));
                                    params.set('per_page', String(perPage));

                                    const res = await fetch(apiListUrl + "?" + params.toString(), {
                                        headers: {
                                            'Accept': 'application/json'
                                        }
                                    });
                                    if (!res.ok) throw new Error('HTTP ' + res.status);
                                    return await res.json();
                                }

                                // Modal
                                var registrasiModalEl = document.getElementById('registrasiModal');
                                var bsModal = null;
                                if (registrasiModalEl && window.bootstrap && bootstrap.Modal) {
                                    bsModal = new bootstrap.Modal(registrasiModalEl, {
                                        backdrop: 'static'
                                    });
                                }

                                function showOnlySection(jenisVal) {
                                    qa('.reg-section').forEach(s => s.style.display = 'none');
                                    const section = q('.reg-section[data-jenis="' + jenisVal + '"]');
                                    if (section) section.style.display = '';
                                }

                                function resetFormInputs(jenisVal) {
                                    let ids = [];
                                    if (jenisVal === 'tenaga_medis') {
                                        ids = ['tm-name', 'tm-kab', 'tm-str', 'tm-sip', 'tm-tempat', 'tm-alamat'];
                                    } else if (jenisVal === 'tenaga_kesehatan') {
                                        ids = ['tk-name', 'tk-kab', 'tk-str', 'tk-sip', 'tk-tempat', 'tk-alamat'];
                                    } else if (jenisVal === 'fasyankes') {
                                        ids = ['fa-name', 'fa-kab', 'fa-jenis', 'fa-reg', 'fa-alamat', 'fa-kontak', 'fa-jam', 'fa-desc'];
                                    }
                                    ids.forEach(id => {
                                        const el = q('#' + id);
                                        if (el) el.value = '';
                                    });
                                }

                                function setModeCreate(jenisVal) {
                                    if (q('#registrasi-jenis')) q('#registrasi-jenis').value = jenisVal;
                                    if (q('#registrasi-mode')) q('#registrasi-mode').value = 'create';
                                    if (q('#registrasi-id')) q('#registrasi-id').value = '';
                                    resetFormInputs(jenisVal);
                                    showOnlySection(jenisVal);
                                    if (jenisVal === 'fasyankes' && q('#fa-reg')) q('#fa-reg').value = '';
                                }

                                document.addEventListener('click', function(e) {
                                    const btn = e.target.closest('.open-registrasi');
                                    if (!btn) return;
                                    e.preventDefault();

                                    const jenisVal = btn.getAttribute('data-jenis') || '';
                                    setModeCreate(jenisVal);

                                    if (bsModal) bsModal.show();
                                });

                                async function loadLokasis() {
                                    try {
                                        console.log('Fetching semua lokasi from:', apiLokasisUrl);

                                        let allLokasis = [];
                                        let page = 1;
                                        let hasMoreData = true;

                                        // Loop untuk mengambil semua data dengan pagination
                                        while (hasMoreData) {
                                            const urlWithParams = apiLokasisUrl + '?page=' + page + '&per_page=100';
                                            console.log('Fetching page', page, ':', urlWithParams);

                                            const res = await fetch(urlWithParams, {
                                                method: 'GET',
                                                headers: {
                                                    'Accept': 'application/json',
                                                    'Content-Type': 'application/json'
                                                },
                                                mode: 'cors'
                                            });

                                            console.log('Page', page, 'Response status:', res.status);

                                            if (!res.ok) {
                                                throw new Error('HTTP ' + res.status + ' - ' + res.statusText);
                                            }

                                            const data = await res.json();
                                            console.log('Page', page, 'Response:', data);

                                            // Handle berbagai format response
                                            let lokasis = [];
                                            if (Array.isArray(data)) {
                                                lokasis = data;
                                            } else if (data.data && Array.isArray(data.data)) {
                                                lokasis = data.data;
                                            } else if (data.lokasis && Array.isArray(data.lokasis)) {
                                                lokasis = data.lokasis;
                                            }

                                            console.log('Page', page, '- Found', lokasis.length, 'items');

                                            if (lokasis.length === 0) {
                                                hasMoreData = false;
                                                break;
                                            }

                                            allLokasis = allLokasis.concat(lokasis);
                                            console.log('Total collected so far:', allLokasis.length);

                                            // Cek apakah ada halaman berikutnya
                                            if (data.meta) {
                                                const currentPage = data.meta.current_page || page;
                                                const lastPage = data.meta.last_page || page;
                                                console.log('Meta info - current_page:', currentPage, 'last_page:', lastPage);

                                                if (currentPage >= lastPage) {
                                                    hasMoreData = false;
                                                } else {
                                                    page++;
                                                }
                                            } else {
                                                // Jika tidak ada meta, asumsikan data kurang dari per_page berarti halaman terakhir
                                                if (lokasis.length < 100) {
                                                    hasMoreData = false;
                                                } else {
                                                    page++;
                                                }
                                            }
                                        }

                                        console.log('Total lokasis collected:', allLokasis.length);
                                        console.log('All lokasis:', allLokasis);

                                        if (allLokasis.length === 0) {
                                            console.warn('No lokasi data found in response');
                                            alert('Tidak ada data lokasi yang ditemukan');
                                            return;
                                        }

                                        const selectFields = ['tm-kab', 'tk-kab', 'fa-kab'];
                                        selectFields.forEach(fieldId => {
                                            const select = q('#' + fieldId);
                                            console.log('Processing select field:', fieldId, select);

                                            if (select) {
                                                // Clear existing options except the first one (placeholder)
                                                while (select.options.length > 1) {
                                                    select.remove(1);
                                                }

                                                let addedCount = 0;
                                                allLokasis.forEach(lokasi => {
                                                    const option = document.createElement('option');
                                                    // Try different property names
                                                    const id = lokasi.id || lokasi.kode || lokasi.code || lokasi.uuid || '';
                                                    const name = lokasi.name || lokasi.nama || lokasi.nama_lokasi || lokasi.lokasi || lokasi.nama_kab || '';

                                                    if (name) {
                                                        option.value = id;
                                                        option.textContent = name;
                                                        select.appendChild(option);
                                                        addedCount++;
                                                    }
                                                });
                                                console.log('Added', addedCount, 'total options to', fieldId);
                                            } else {
                                                console.error('Select element not found:', fieldId);
                                            }
                                        });
                                    } catch (err) {
                                        console.error('Error loading lokasis:', err);
                                        console.error('Error details:', err.message);
                                        alert('Gagal memuat data lokasi. Detail: ' + err.message);
                                    }
                                }

                                function bindSubmit() {
                                    const submitBtn = q('#registrasi-submit');
                                    if (!submitBtn) return;

                                    submitBtn.addEventListener('click', async function() {
                                        const jenisVal = q('#registrasi-jenis')?.value || '';
                                        let payload = {};

                                        if (jenisVal === 'tenaga_medis') {
                                            const name = (q('#tm-name')?.value || '').trim();
                                            if (!name) return alert('Mohon isi Nama lengkap & gelar.');
                                            payload = {
                                                kategori_sdmk: "TENAGA MEDIS",
                                                nama_lengkap: name,
                                                nama_kab: (q('#tm-kab')?.value || '').trim() || null,
                                                nama_fasyankes: (q('#tm-tempat')?.value || '').trim() || null,
                                                alamat: (q('#tm-alamat')?.value || '').trim() || null,
                                                status_str: (q('#tm-str')?.value || '').trim() || null,
                                                status_sip: (q('#tm-sip')?.value || '').trim() || null,
                                            };
                                        } else if (jenisVal === 'tenaga_kesehatan') {
                                            const name2 = (q('#tk-name')?.value || '').trim();
                                            if (!name2) return alert('Mohon isi Nama lengkap & gelar.');
                                            payload = {
                                                kategori_sdmk: "TENAGA KESEHATAN",
                                                nama_lengkap: name2,
                                                nama_kab: (q('#tk-kab')?.value || '').trim() || null,
                                                nama_fasyankes: (q('#tk-tempat')?.value || '').trim() || null,
                                                alamat: (q('#tk-alamat')?.value || '').trim() || null,
                                                status_str: (q('#tk-str')?.value || '').trim() || null,
                                                status_sip: (q('#tk-sip')?.value || '').trim() || null,
                                            };
                                        } else if (jenisVal === 'fasyankes') {
                                            const namaF = (q('#fa-name')?.value || '').trim();
                                            if (!namaF) return alert('Mohon isi Nama Fasyankes.');
                                            payload = {
                                                kategori_sdmk: "FASYANKES",
                                                nama_fasyankes: namaF,
                                                nama_kab: (q('#fa-kab')?.value || '').trim() || null,
                                                jenis_fasyankes: (q('#fa-jenis')?.value || '').trim() || null,
                                                alamat: (q('#fa-alamat')?.value || '').trim() || null,
                                                nama_lengkap: namaF, // biar lolos validasi required
                                            };
                                        } else {
                                            return alert('Jenis pendaftaran tidak dikenali.');
                                        }

                                        const oldText = submitBtn.innerHTML;
                                        submitBtn.disabled = true;
                                        submitBtn.innerHTML = 'Mengirim...';

                                        try {
                                            const res = await fetch(apiBaseUrl, {
                                                method: 'POST',
                                                headers: {
                                                    'Content-Type': 'application/json',
                                                    'Accept': 'application/json',
                                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                                },
                                                body: JSON.stringify(payload)
                                            });

                                            const data = await res.json().catch(() => ({}));
                                            if (!res.ok) {
                                                let msg = data?.message || 'Gagal menyimpan pendaftaran ke server.';
                                                if (data?.errors) {
                                                    const firstKey = Object.keys(data.errors)[0];
                                                    if (firstKey) msg = data.errors[firstKey][0] || msg;
                                                }
                                                alert(msg);
                                                return;
                                            }

                                            const saved = data.data || data;
                                            if (bsModal) bsModal.hide();
                                            const container = q('#search-results');
                                            const idPendaftaran = saved.id || saved.uuid || '-';
                                            if (container) {
                                                container.innerHTML =
                                                    '<div class="alert alert-success d-flex align-items-start" role="alert">' +
                                                    '<div style="width:64px;height:64px;flex:0 0 64px;margin-right:12px;display:flex;align-items:center;justify-content:center;background:#e9f9ee;border-radius:8px">' +
                                                    '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">' +
                                                    '<path d="M20 6L9 17L4 12" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>' +
                                                    '</svg>' +
                                                    '</div>' +
                                                    '<div>' +
                                                    '<h5 class="mb-1">Pendaftaran Berhasil</h5>' +
                                                    '<div>Menunggu validasi Dinkes Kab/Kota</div>' +
                                                    '<div class="mt-2 text-muted" style="font-size:0.9rem">ID Pendaftaran: ' +
                                                    esc(idPendaftaran) + '</div>' +
                                                    '</div>' +
                                                    '</div>';
                                            }

                                        } catch (err) {
                                            console.error(err);
                                            alert('Terjadi kesalahan jaringan saat mengirim data. Silakan coba lagi.');
                                        } finally {
                                            submitBtn.disabled = false;
                                            submitBtn.innerHTML = oldText;
                                        }
                                    });
                                }

                                function bindSearch() {
                                    const jenis = q('#jenis-pendaftaran');
                                    const tipe = q('#tipe-pencarian');
                                    const btn = q('#search-button');
                                    const resultsBox = q('#search-results');

                                    let currentPage = 1;
                                    let lastPage = 1;

                                    if (jenis && tipe) {
                                        jenis.addEventListener('change', function() {
                                            if (this.value) {
                                                tipe.removeAttribute('disabled');
                                                tipe.value = '';
                                            } else {
                                                tipe.setAttribute('disabled', 'disabled');
                                                tipe.value = '';
                                            }
                                        });
                                    }

                                    async function doSearch(page = 1) {
                                        const j = jenis?.value || '';
                                        const t = tipe?.value || '';
                                        const qv = (q('#keyword')?.value || '').trim();

                                        if (!j) return alert('Silakan pilih Jenis Pendaftaran terlebih dahulu.');
                                        if (!t) return alert('Silakan pilih Tipe Pencarian.');
                                        if (!qv) return alert('Silakan masukan kata kunci pencarian.');

                                        if ((j === 'tenaga_medis' || j === 'tenaga_kesehatan') && t === 'reg') {
                                            return alert('Tipe pencarian "ID Pendaftaran Fasyankes" hanya untuk Fasyankes.');
                                        }
                                        if (j === 'fasyankes' && t === 'str') {
                                            return alert('Tipe pencarian "STR" hanya untuk Tenaga Medis / Tenaga Kesehatan.');
                                        }

                                        if (!resultsBox) return;
                                        resultsBox.innerHTML = '<div class="alert alert-info">Mencari data...</div>';

                                        let json;
                                        try {
                                            json = await searchServer(j, t, qv, page, 20);
                                        } catch (err) {
                                            console.error(err);
                                            resultsBox.innerHTML =
                                                '<div class="alert alert-danger">Gagal memuat data dari server.</div>';
                                            return;
                                        }

                                        const items = Array.isArray(json.data) ? json.data : [];
                                        const meta = json.meta || {};
                                        currentPage = meta.current_page || page;
                                        lastPage = meta.last_page || 1;

                                        if (!items.length) {
                                            resultsBox.innerHTML =
                                                '<div class="card shadow-sm border-0">' +
                                                '<div class="card-body d-flex flex-column flex-md-row align-items-center justify-content-between">' +
                                                '<h5 class="mb-2 mb-md-0" style="font-weight:700; font-size:1.05rem; color:#333;">Data Tidak Ditemukan, Mohon Melakukan Pendaftaran Terlebih Dahulu</h5>' +
                                                '<div class="mt-2 mt-md-0">' +
                                                '<a href="#" class="btn open-registrasi btn-success" data-jenis="' + esc(j) +
                                                '" style="background:linear-gradient(135deg,#43cea2,#185a9d); color:#fff; padding:.5rem 1rem; border-radius:999px;">Daftar</a>' +
                                                '</div>' +
                                                '</div>' +
                                                '</div>';
                                            return;
                                        }

                                        resultsBox.innerHTML = '';

                                        items.forEach(function(it) {
                                            const idVal = it.id || it.uuid || '';

                                            // ambil label kab/kota dari server (hasil JOIN)
                                            const kabText = it.nama_kab_label || it.nama_kab || '-';

                                            const namaFasy = it.nama_fasyankes || '-';
                                            const namaOrang = it.nama_lengkap || it.nama || it.name || '-';

                                            const alamat = it.alamat || '-';
                                            const jenisF = it.jenis_fasyankes || '-';

                                            const strV = it.status_str || '-';
                                            const sipV = it.status_sip || '-';

                                            const card = document.createElement('div');
                                            card.className = 'p-3 mb-3 shadow-sm rounded-3 bg-white';

                                            let html = '';

                                            if (j === 'fasyankes') {
                                                html += '<h5 style="color:#185a9d;">' + esc(namaFasy) + '</h5>';
                                                if (namaOrang && namaOrang !== '-' && namaOrang !== namaFasy) {
                                                    html += '<p class="mb-2"><strong>PIC / Nama :</strong> ' + esc(namaOrang) +
                                                        '</p>';
                                                }
                                                html += '<p class="mb-1"><strong>ID (No. Registrasi) :</strong> ' + esc(idVal ||
                                                    '-') + '</p>';
                                                html += '<p class="mb-1"><strong>Nama Fasyankes :</strong> ' + esc(namaFasy) +
                                                    '</p>';
                                                html += '<p class="mb-1"><strong>Kab./Kota :</strong> ' + esc(kabText) + '</p>';
                                                html += '<p class="mb-1"><strong>Jenis :</strong> ' + esc(jenisF) + '</p>';
                                                html += '<p class="mb-0"><strong>Alamat :</strong> ' + esc(alamat) + '</p>';
                                            } else {
                                                html += '<h5 style="color:#185a9d;">' + esc(namaOrang) + '</h5>';
                                                html += '<p class="mb-1"><strong>Kab./Kota Domisili :</strong> ' + esc(
                                                    kabText) + '</p>';
                                                html += '<p class="mb-1"><strong>STR :</strong> ' + esc(strV) + '</p>';
                                                html += '<p class="mb-1"><strong>SIP :</strong> ' + esc(sipV) + '</p>';
                                                html += '<p class="mb-1"><strong>Tempat Praktik :</strong> ' + esc(namaFasy) +
                                                    '</p>';
                                                html += '<p class="mb-0"><strong>Alamat & Kontak :</strong> ' + esc(alamat) +
                                                    '</p>';
                                            }

                                            card.innerHTML = html;
                                            resultsBox.appendChild(card);
                                        });

                                        if (lastPage > 1) {
                                            const pager = document.createElement('div');
                                            pager.className = 'd-flex justify-content-between align-items-center mt-3';
                                            pager.innerHTML =
                                                '<button class="btn btn-outline-primary btn-sm" ' + (currentPage <= 1 ? 'disabled' :
                                                '') + ' id="prevSearch">Prev</button>' +
                                                '<div class="text-muted small">Page ' + esc(currentPage) + ' / ' + esc(lastPage) +
                                                '</div>' +
                                                '<button class="btn btn-outline-primary btn-sm" ' + (currentPage >= lastPage ?
                                                    'disabled' : '') + ' id="nextSearch">Next</button>';

                                            resultsBox.appendChild(pager);

                                            q('#prevSearch')?.addEventListener('click', () => doSearch(currentPage - 1));
                                            q('#nextSearch')?.addEventListener('click', () => doSearch(currentPage + 1));
                                        }
                                    }

                                    if (btn) {
                                        btn.addEventListener('click', function() {
                                            currentPage = 1;
                                            doSearch(1);
                                        });
                                    }
                                }

                                document.addEventListener('DOMContentLoaded', function() {
                                    loadLokasis();
                                    bindSubmit();
                                    bindSearch();
                                });

                            })();
                        </script>
                    @endpush

                </div>
            </div>
        </div>
    </section>
@endsection
