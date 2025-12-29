@extends('layouts.app')

@section('title', 'Mulai Chat - Curhat')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/curhat.css') }}">
@endpush

@section('content')
    <section class="curhat-create-section" style="padding-top:100px;">
        <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="p-4 rounded-4 shadow-sm" style="background:#fff; border:1px solid #eef8f6;">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h4 class="fw-bold mb-0" style="color:#185a9d;">Mulai Chat</h4>
                                @if (request('unit_sentra'))
                                    <small class="text-muted d-block mt-1">
                                        Lokasi yang dipilih: <strong>{{ request('unit_sentra') }}</strong>
                                    </small>
                                @endif
                            </div>
                            <a href="{{ url('/curhat') }}" class="btn btn-sm btn-outline-secondary"
                                style="padding:.2rem .45rem; font-size:.8rem; min-width:64px; border-radius:.35rem;">
                                Kembali
                            </a>
                        </div>

                        <form id="chat-init-form" novalidate>
                            {{-- hidden: unit_sentra & kabupaten_kota --}}
                            <input type="hidden" id="chat-unit-sentra" name="unit_sentra" value="">
                            <input type="hidden" id="chat-kabupaten" name="kabupaten_kota" value="">

                            <div class="mb-3">
                                <label class="form-label">Nama <span class="text-danger">*</span></label>
                                <input id="chat-name" class="form-control" required>
                                <div class="invalid-feedback">Nama wajib diisi.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email (opsional)</label>
                                <input id="chat-email" class="form-control">
                                <div class="invalid-feedback">Format email tidak valid.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nomor HP <span class="text-danger">*</span></label>
                                <input id="chat-phone" class="form-control" required inputmode="numeric"
                                    pattern="62[0-9]{7,}" placeholder="Contoh: 6281234567890">
                                <div class="invalid-feedback">Nomor HP wajib diisi dan diawali dengan 62.</div>
                                <small class="text-muted d-block mt-2">
                                    <strong>Nomor HP Anda digunakan untuk keperluan tindak lanjut oleh pendamping
                                        MWHS.</strong><br>
                                    Tidak akan disebarkan &amp; hanya digunakan untuk layanan konseling.
                                </small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Topik Curhat <span class="text-danger">*</span></label>
                                <select id="chat-category" class="form-control" required>
                                    <option value="">-- Pilih Topik --</option>
                                    <option value="Sesi Curhat - Kecemasan (Anxiety)">Sesi Curhat - Kecemasan (Anxiety)
                                    </option>
                                    <option value="Sesi Curhat - Depresi dan Kesedihan Mendalam">Sesi Curhat - Depresi dan
                                        Kesedihan
                                        Mendalam</option>
                                    <option value="Sesi Curhat - Stres dan Tekanan Hidup">Sesi Curhat - Stres dan Tekanan
                                        Hidup</option>
                                    <option value="Sesi Curhat - Hubungan Sosial &amp; Percintaan">Sesi Curhat - Hubungan
                                        Sosial &amp;
                                        Percintaan</option>
                                    <option value="Sesi Curhat - Permasalahan Keluarga">Sesi Curhat - Permasalahan Keluarga
                                    </option>
                                    <option value="Sesi Curhat - Bullying dan Perundungan">Sesi Curhat - Bullying dan
                                        Perundungan</option>
                                    <option value="Sesi Curhat - Tekanan Akademik atau Pekerjaan">Sesi Curhat - Tekanan
                                        Akademik atau
                                        Pekerjaan</option>
                                    <option value="Sesi Curhat - Pengendalian Emosi dan Perilaku">Sesi Curhat - Pengendalian
                                        Emosi dan
                                        Perilaku</option>
                                    <option value="Sesi Curhat - Kehilangan dan Duka Mendalam">Sesi Curhat - Kehilangan dan
                                        Duka Mendalam
                                    </option>
                                    <option value="Sesi Curhat - Pikiran Bunuh Diri &amp; Pencegahannya">Sesi Curhat -
                                        Pikiran Bunuh Diri
                                        &amp; Pencegahannya</option>
                                    <option value="Sesi Curhat - Lainnya">Sesi Curhat - Lainnya</option>
                                </select>
                                <div class="invalid-feedback">Topik curhat wajib dipilih.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Keluhan <span class="text-danger">*</span></label>
                                <textarea id="chat-message" class="form-control" rows="4" required></textarea>
                                <div class="invalid-feedback">Keluhan wajib diisi.</div>
                            </div>

                            {{-- menampilkan pesan sukses / error dari JS --}}
                            <div id="chat-alert" class="alert d-none" role="alert"></div>

                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" id="chat-init-cancel" class="btn btn-sm"
                                    style="padding:.2rem .45rem; font-size:.8rem; min-width:64px; border-radius:.35rem;
                     color:#fff; background:linear-gradient(90deg,#6c757d 0%,#adb5bd 100%);
                     border:0; box-shadow:0 2px 6px rgba(0,0,0,0.08); transition:filter .15s ease;">
                                    Batal
                                </button>
                                <button type="submit" id="chat-init-start" class="btn btn-sm"
                                    style="padding:.25rem .5rem; font-size:.85rem; min-width:96px; border-radius:.35rem;
                     color:#fff; background:linear-gradient(90deg,#185a9d 0%,#43cea2 100%);
                     border:0; box-shadow:0 4px 12px rgba(24,90,157,0.2); transition:transform .08s ease, filter .15s ease;">
                                    Mulai Chat
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            var form = document.getElementById('chat-init-form');
            var cancelBtn = document.getElementById('chat-init-cancel');
            var submitBtn = document.getElementById('chat-init-start');
            var alertBox = document.getElementById('chat-alert');

            if (cancelBtn) {
                cancelBtn.addEventListener('click', function() {
                    try {
                        form.reset();
                    } catch (e) {}
                    window.location.href = '{{ url('/curhat') }}';
                });
            }
            if (!form) return;

            /**
             * Fungsi untuk mengambil nilai "unit_sentra".
             * Di sini dibiarkan seperti sebelumnya (ambil dari query string ?unit_sentra
             * atau dari sessionStorage 'curhat_unit_sentra').
             */
            function getUnitSentra() {
                var params = new URLSearchParams(window.location.search);
                var u = params.get('unit_sentra');
                if (u && u.trim() !== '') {
                    return u;
                }
                try {
                    var s = sessionStorage.getItem('curhat_unit_sentra');
                    if (s && s.trim() !== '') {
                        return s;
                    }
                } catch (e) {}
                return '';
            }

            /**
             * Fungsi baru untuk mengambil "kabupaten_kota".
             * - Coba dari query string (?kabupaten_kota=...)
             * - Jika tidak ada, pakai nilai yang sama dengan curhat_unit_sentra di sessionStorage
             *   karena di halaman /curhat kita memang menyimpan nama kabupaten di sana.
             */
            function getKabupatenKota() {
                var params = new URLSearchParams(window.location.search);
                var k = params.get('kabupaten_kota');
                if (k && k.trim() !== '') {
                    return k;
                }
                try {
                    var s = sessionStorage.getItem('curhat_unit_sentra');
                    if (s && s.trim() !== '') {
                        return s;
                    }
                } catch (e) {}
                return '';
            }

            var apiUrl = '{{ url('/api/v1/curhat') }}';

            function showAlert(type, message) {
                if (!alertBox) return;
                alertBox.classList.remove('d-none', 'alert-success', 'alert-danger');
                alertBox.classList.add(type === 'success' ? 'alert-success' : 'alert-danger');
                alertBox.textContent = message;
            }

            // helper untuk memastikan nomor HP selalu diawali "62"
            (function setupPhoneField() {
                var phone = document.getElementById('chat-phone');
                if (!phone) return;

                // prefiks awal jika kosong
                if (!phone.value.trim()) {
                    phone.value = '62';
                }

                phone.addEventListener('focus', function() {
                    if (!phone.value.trim()) {
                        phone.value = '62';
                    }
                });

                phone.addEventListener('input', function() {
                    if (phone.value.length < 2) {
                        phone.value = '62';
                    } else if (!phone.value.startsWith('62')) {
                        // paksa awalan kembali ke 62
                        phone.value = '62' + phone.value.replace(/^0+/, '').replace(/^62+/, '');
                    }
                });
            })();

            form.addEventListener('submit', async function(e) {
                e.preventDefault();

                var nama = document.getElementById('chat-name');
                var email = document.getElementById('chat-email');
                var phone = document.getElementById('chat-phone');
                var category = document.getElementById('chat-category');
                var keluhan = document.getElementById('chat-message');

                [nama, email, phone, category, keluhan].forEach(function(el) {
                    if (el) el.classList.remove('is-invalid');
                });
                if (alertBox) alertBox.classList.add('d-none');

                var ok = true;
                var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                if (!nama.value.trim()) {
                    nama.classList.add('is-invalid');
                    ok = false;
                }
                if (!phone.value.trim()) {
                    phone.classList.add('is-invalid');
                    ok = false;
                }
                if (!category.value.trim()) {
                    category.classList.add('is-invalid');
                    ok = false;
                }
                if (!keluhan.value.trim()) {
                    keluhan.classList.add('is-invalid');
                    ok = false;
                }
                if (email.value.trim() && !emailRe.test(email.value.trim())) {
                    email.classList.add('is-invalid');
                    ok = false;
                }

                // ambil kabupaten_kota dan unit_sentra
                var kabupatenKota = getKabupatenKota();
                var unitSentra = getUnitSentra() || kabupatenKota;

                // Try to resolve kabupaten/kota into the form expected by BakorwilService
                // e.g. 'Kabupaten Malang' or 'Kota Malang'
                async function resolveKabupatenForBakorwil(rawName) {
                    if (!rawName) return rawName;
                    var candidate = String(rawName || '').trim();
                    // if already contains 'kabupaten' or 'kota' (case-insensitive), return capitalized form
                    if (/\bkabupaten\b/i.test(candidate) || /\bkota\b/i.test(candidate)) {
                        // normalize spacing and capitalization
                        return candidate.replace(/\s+/g,' ').replace(/(^|\s)\S/g, function(t){return t.toUpperCase();});
                    }

                    // fetch lokasis and try to match by name (case-insensitive)
                    try {
                        var list = await fetchAllPaginated('{{ url('/api/v1/lokasis') }}');
                        for (var i = 0; i < list.length; i++) {
                            var it = list[i];
                            var name = (it.formatted_nama || it.Nama || it.nama || it.name || '').toString().trim();
                            var plain = (it.nama || it.name || '').toString().trim();
                            if (!name && !plain) continue;

                            if (plain && plain.toLowerCase() === candidate.toLowerCase()) {
                                // determine tipe: 1 => kabupaten, 0 => kota
                                var tipe = typeof it.tipe !== 'undefined' ? parseInt(it.tipe) : null;
                                var base = plain.toLowerCase().split(/\s+/).map(function(w){ return w.charAt(0).toUpperCase() + w.slice(1).toLowerCase(); }).join(' ');
                                if (tipe === 1) return 'Kabupaten ' + base;
                                if (tipe === 0) return 'Kota ' + base;
                                // fallback use formatted or name
                                if (name) return name.replace(/\bKAB\.?\b/i,'Kabupaten').replace(/\bKOTA\b/i,'Kota');
                            }

                            // also match formatted_nama (some entries may include KAB./KOTA prefixes)
                            if (name && name.toLowerCase().indexOf(candidate.toLowerCase()) !== -1) {
                                // try to normalize KAB. -> Kabupaten, KOTA -> Kota
                                return name.replace(/\bKAB\.?\b/i,'Kabupaten').replace(/\bKOTA\b/i,'Kota').replace(/\s+/g,' ').replace(/(^|\s)\S/g, function(t){return t.toUpperCase();});
                            }
                        }
                    } catch (e) {
                        console.error('Failed resolving lokasis', e);
                    }

                    // last resort: return candidate capitalized
                    return candidate.replace(/\s+/g,' ').replace(/(^|\s)\S/g, function(t){return t.toUpperCase();});
                }

                // resolve before validation
                kabupatenKota = await resolveKabupatenForBakorwil(kabupatenKota);
                unitSentra = unitSentra || kabupatenKota;

                if (!kabupatenKota) {
                    showAlert('danger',
                        'Kabupaten/kota tidak ditemukan. Silakan kembali dan pilih kabupaten/kota terlebih dahulu.'
                        );
                    ok = false;
                }

                if (!ok) return;

                // isikan ke hidden input (untuk fallback jika suatu saat form dikirim biasa)
                var hiddenUnit = document.getElementById('chat-unit-sentra');
                if (hiddenUnit) hiddenUnit.value = unitSentra;

                var hiddenKab = document.getElementById('chat-kabupaten');
                if (hiddenKab) hiddenKab.value = kabupatenKota;

                var judul = category.options[category.selectedIndex].text || category.value;

                var payload = {
                    nama: nama.value.trim(),
                    nomor_hp: phone.value.trim(),
                    judul: judul,
                    keluhan: keluhan.value.trim(),
                    unit_sentra: unitSentra,
                    kabupaten_kota: kabupatenKota
                };
                if (email.value && email.value.trim()) {
                    payload.email = email.value.trim();
                }

                try {
                    console.log('Curhat payload:', payload);
                } catch (e) {}

                var oldText = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = 'Mengirim...';

                try {
                    var res = await fetch(apiUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    });

                    var data = {};
                    try {
                        data = await res.json();
                    } catch (e) {}

                    if (!res.ok) {
                        var msg = data.message || 'Terjadi kesalahan saat mengirim curhat.';

                        if (data.errors) {
                            var firstField = Object.keys(data.errors)[0];
                            if (data.errors[firstField] && data.errors[firstField][0]) {
                                msg = data.errors[firstField][0];
                            }
                        }

                        if (data.input_received) {
                            msg += ' (input diterima: ' + data.input_received + ')';
                            try {
                                console.log('Server reported input_received:', data.input_received);
                            } catch (e) {}
                        }

                        showAlert('danger', msg);
                        return;
                    }

                    showAlert('success', 'Curhat Anda berhasil dikirim. Menghubungkan ke WhatsApp...');

                    if (data && data.data && data.data.wa_link) {
                        try {
                            window.open(data.data.wa_link, '_blank');
                        } catch (e) {
                            window.location.href = data.data.wa_link;
                        }
                    }

                    form.reset();
                    setTimeout(function() {
                        window.location.href = '{{ url('/curhat') }}';
                    }, 1200);

                } catch (err) {
                    console.error(err);
                    showAlert('danger', 'Gagal terhubung ke server. Silakan coba lagi.');
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = oldText;
                }
            });
        });
    </script>
@endpush
