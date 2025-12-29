@extends('layouts.app')

@section('title', 'Kirim Masukan - MWHS')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/kirim_masukan.css') }}">
@endpush

@section('content')
    <section class="section kirim-page">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="section-title text-center mb-4">
                        <h2 class="kirim-masukan-title" style="color:#185a9d;">Kirim Masukan</h2>
                    </div>

                    <form id="feedback-form" class="kirim-feedback-form bg-white p-4 shadow-lg" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input id="nama" name="nama" type="text" class="form-control"
                                placeholder="Nama Anda" />
                            <div class="invalid-feedback">Nama wajib diisi.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input id="email" name="email" type="email" class="form-control"
                                placeholder="Email Anda" />
                            <div class="invalid-feedback">Email tidak valid.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pesan</label>
                            {{-- NAMA FIELD DISAMAKAN DENGAN VALIDATOR API: "masukan" --}}
                            <textarea id="masukan" name="masukan" class="form-control" rows="6" placeholder="Tulis masukan Anda di sini..."></textarea>
                            <div class="invalid-feedback">Masukan wajib diisi.</div>
                        </div>

                        {{-- Tempat menampilkan pesan sukses / error dari server --}}
                        <div id="feedback-alert" class="alert d-none" role="alert"></div>

                        <div class="text-center">
                            <button type="submit" id="feedback-submit" class="btn btn-main btn-round-full">
                                Kirim
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function() {

            // Form utama untuk kirim masukan
            const form = document.getElementById('feedback-form');
            // Input nama
            const namaEl = document.getElementById('nama');
            // Input email
            const emailEl = document.getElementById('email');
            // Textarea masukan (isi pesan)
            const masukanEl = document.getElementById('masukan');
            // Box untuk menampilkan alert (sukses / error)
            const alertBox = document.getElementById('feedback-alert');
            // Tombol submit "Kirim"
            const submitBtn = document.getElementById('feedback-submit');

            // URL endpoint API untuk kirim masukan
            const apiUrl = "{{ url('/api/v1/masukan') }}";
            const csrfToken = "{{ csrf_token() }}";

            function showAlert(type, message) {
                alertBox.classList.remove('d-none', 'alert-success', 'alert-danger');
                alertBox.classList.add(type === 'success' ? 'alert-success' : 'alert-danger');
                alertBox.innerHTML = message;
            }

            // Event handler untuk submit form kirim masukan
            form.addEventListener('submit', async function(e) {
                e.preventDefault();

                // bersihkan state invalid
                [namaEl, emailEl, masukanEl].forEach(el => el.classList.remove('is-invalid'));

                let ok = true;
                const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                if (!namaEl.value.trim()) {
                    namaEl.classList.add('is-invalid');
                    ok = false;
                }

                if (!emailRe.test(emailEl.value.trim())) {
                    emailEl.classList.add('is-invalid');
                    ok = false;
                }

                if (!masukanEl.value.trim()) {
                    masukanEl.classList.add('is-invalid');
                    ok = false;
                }

                // Jika ada validasi yang gagal, hentikan proses kirim
                if (!ok) return;

                // Susun payload untuk dikirim ke API
                const payload = {
                    nama: namaEl.value.trim(),
                    email: emailEl.value.trim(),
                    masukan: masukanEl.value.trim()
                };

                const oldText = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = 'Mengirim...';

                try {
                    // Kirim data ke API dengan metode POST dan format JSON
                    const res = await fetch(apiUrl, {
                        method: 'POST',
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": csrfToken
                        },
                        body: JSON.stringify(payload)
                    });

                    // Coba parse response dari server sebagai JSON
                    let data = {};
                    try {
                        data = await res.json();
                    } catch (_) {}

                    // Jika status HTTP gagal
                    if (!res.ok) {
                        let msg = data.message || 'Terjadi kesalahan.';
                        if (data.errors) {
                            const firstField = Object.keys(data.errors)[0];
                            msg = data.errors[firstField][0];

                            if (firstField === 'nama') namaEl.classList.add('is-invalid');
                            if (firstField === 'email') emailEl.classList.add('is-invalid');
                            if (firstField === 'masukan') masukanEl.classList.add('is-invalid');
                        }

                        showAlert('danger', msg);
                        return;
                    }

                    // Berhasil
                    showAlert('success', 'Terima kasih atas masukan Anda.');
                    form.reset();

                } catch (err) {
                    console.error(err);
                    showAlert('danger', 'Gagal konek ke server. Silakan coba lagi.');
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = oldText;
                }
            });
        })();
    </script>
@endpush
