@extends('layouts.app')

@section('title', 'Beranda - MWHS')

@push('styles')
    <link href="{{ asset('css/beranda.css') }}" rel="stylesheet">
@endpush

@section('content')

    {{-- HERO --}}
    <section class="hero-section"
        style="background:linear-gradient(#185a9d, #43cea2, #ffffff);
                      padding:100px 0 70px;
                      margin-top:5px;">
        <div class="container">
            <div class="row align-items-center">
                {{-- Kiri: informasi utama --}}
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="mb-2 d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="currentColor" aria-hidden="true" focusable="false" class="me-2"
                            style="color:#fff; filter: drop-shadow(0 2px 4px rgba(67,206,162,0.6));">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" />
                            <circle cx="12" cy="9" r="2.5" fill="#43cea2" />
                        </svg>
                        <span class="text-uppercase text-sm" style="font-weight:600; color:#fff;">
                            Provinsi Jawa Timur
                        </span>
                    </div>

                    <h1 class="fw-bold mb-1"
                        style="color:#fff; font-size:3.4rem; font-weight:900; letter-spacing:-0.5px; text-shadow: 0 4px 12px rgba(0,0,0,0.4); font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
                        SEHATI JATIM
                    </h1>
                    <p class="mb-1"
                        style="color:#fff; font-style:italic; font-size:1.15rem; font-weight:700; letter-spacing:0.5px; text-shadow: 0 2px 6px rgba(0,0,0,0.2);">
                        Mental Wellness &amp; Happiness Service
                    </p>
                    <p class="mb-4" style="color:#e6fff7; font-weight:450; line-height:1.7; text-align:justify;">
                        Platform layanan kesehatan jiwa yang menyediakan informasi, dukungan, dan akses ke tenaga
                        profesional. Bersama, kita wujudkan masyarakat yang lebih sehat secara mental dan bahagia.</p>

                    {{-- Stats di dalam hero --}}
                    <div class="row text-center">
                        <div class="col-4">
                            <h3 class="fw-bold mb-0" style="color:#fff; font-size:2rem; font-weight:800;">500+</h3>
                            <small style="color:#e6fff7; font-weight:600;">Tenaga Ahli</small>
                        </div>
                        <div class="col-4">
                            <h3 class="fw-bold mb-0" style="color:#fff; font-size:2rem; font-weight:800;">100+</h3>
                            <small style="color:#e6fff7; font-weight:600;">Fasyankes</small>
                        </div>
                        <div class="col-4">
                            <h3 class="fw-bold mb-0" style="color:#fff; font-size:2rem; font-weight:800;">24/7</h3>
                            <small style="color:#e6fff7; font-weight:600;">Layanan</small>
                        </div>
                    </div>
                </div>

                {{-- Kanan: kartu hero slider (gambar dari API) --}}
                <div class="col-lg-6">
                    <div class="hero-slider-wrapper"
                        style="background:rgba(255,255,255,0.18);
                                    border-radius:26px;
                                    padding:12px;">
                        <div class="hero-slider">
                            {{-- Slide akan di-generate via JS dari /api/v1/hero-slides --}}
                        </div>
                    </div>
                </div>

                <div class="btn-container" style="margin-top:20px; margin-left:15px;">
                    <a href="#features" class="btn btn-main-2 btn-icon btn-round-full btn-explore"
                        style="background:linear-gradient(135deg,#43cea2,#185a9d);border:none;color:#fff;transition:all 0.3s ease;transform:scale(1);padding:0.45rem 1.3rem;font-size:0.9rem;font-weight:550;display:inline-block;"
                        onmouseover="this.style.background='linear-gradient(135deg,#3bb896,#164a8a)';this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 20px rgba(67,206,162,0.4)';"
                        onmouseout="this.style.background='linear-gradient(135deg,#43cea2,#185a9d)';this.style.transform='translateY(0)';this.style.boxShadow='none';">
                        Mulai Jelajahi
                        <!-- chevron-right (stroke) — thinner alternative to the filled triangle -->
                        <svg class="ml-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16"
                            height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true" focusable="false"
                            style="display:inline-block; vertical-align:middle;">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var exploreBtn = document.querySelector('.btn-explore');
            if (!exploreBtn) return;

            exploreBtn.addEventListener('click', function(e) {
                e.preventDefault();

                // kecilkan tombol sebentar sebagai feedback
                exploreBtn.style.transform = 'scale(0.95)';
                setTimeout(function() {
                    exploreBtn.style.transform = 'scale(1)';
                }, 160);

                var target = document.getElementById('features');
                if (!target) {
                    window.location.href = "{{ url('/layanan') }}";
                    return;
                }

                // offset ringan agar judul fitur tidak tertutup header
                var offset = -60;
                var top = target.getBoundingClientRect().top + window.pageYOffset + offset;
                window.scrollTo({
                    top: top,
                    behavior: 'smooth'
                });
            });
        });
    </script>

    {{-- DUA FITUR UTAMA --}}
    <section id="features"
        style="background:#f8fffe;
                        margin-top: 10px;     /* sedikit overlap ke area hijau */
                        padding:0 0 10px;
                        position:relative;
                        z-index:2;">
        <div class="container" style="max-width:1000px;">
            <div class="row g-4 justify-content-center align-items-stretch">

                {{-- Pingin Curhat / Cerita? --}}
                <div class="col-lg-6 col-md-12">
                    <div
                        style="background:#ffffff;
                                    border-radius:28px;
                                    padding:30px 36px;
                                    box-shadow:0 8px 24px rgba(18,92,137,0.25), 0 16px 48px rgba(18,92,137,0.15);
                                    border:1px solid rgba(67,206,162,0.2);
                                    display:flex;
                                    flex-direction:row;
                                    align-items:flex-start;
                                    gap:22px;
                                    height:100%;">

                        {{-- Teks --}}
                        <div class="flex-fill">
                            <h4 class="mb-2"
                                style="color:#185a9d;
                                           font-weight:800;
                                           font-size:1.5rem;
                                           text-align:center;">
                                Pingin Curhat / Cerita?
                            </h4>
                            <p class="mb-4"
                                style="color:#333;
                                          font-size:.98rem;
                                          font-weight:400;
                                          line-height:1.7;
                                          text-align:justify;">
                                Konseling hangat &amp; aman. Bahas bullying, work-life balance,
                                keluarga, emosi, kepribadian, dan lainnya — kami siap mendengarkan.
                            </p>

                            <div style="text-align: center;">
                                <a href="{{ url('/curhat') }}" class="btn btn-sm"
                                    style="background:linear-gradient(135deg,#33d49c,#185a9d);
                                              border:none;
                                              color:#fff;
                                              border-radius:999px;
                                              padding:.55rem 1.7rem;
                                              font-size:.9rem;
                                              font-weight:600;
                                              letter-spacing:.02em;
                                              text-transform:uppercase;
                                              box-shadow:0 10px 24px rgba(24,90,157,0.25);
                                              transition:all .25s ease;">
                                    Mulai Curhat
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Cari Layanan Kesehatan Jiwa --}}
                <div class="col-lg-6 col-md-12">
                    <div
                        style="background:#ffffff;
                                    border-radius:28px;
                                    padding:30px 36px;
                                    box-shadow:0 8px 24px rgba(18,92,137,0.25), 0 16px 48px rgba(18,92,137,0.15);
                                    border:1px solid rgba(67,206,162,0.2);
                                    display:flex;
                                    flex-direction:row;
                                    align-items:flex-start;
                                    gap:22px;
                                    height:100%;">

                        {{-- Teks --}}
                        <div class="flex-fill">
                            <h4 class="mb-2"
                                style="color:#185a9d;
                                           font-weight:800;
                                           font-size:1.5rem;
                                           text-align:center;">
                                Cari Layanan Kesehatan Jiwa
                            </h4>
                            <p class="mb-4"
                                style="color:#333;
                                          font-size:.98rem;
                                          font-weight:400;
                                          line-height:1.7;
                                          text-align:justify;">
                                Temukan psikolog, psikiater, fasilitas kesehatan, komunitas peduli jiwa,
                                dan hotline sesuai lokasimu di Jawa Timur.
                            </p>

                            <div style="text-align: center;">
                                <a href="{{ url('/layanan') }}" class="btn btn-sm"
                                    style="background:linear-gradient(135deg,#33d49c,#185a9d);
                                              border:none;
                                              color:#fff;
                                              border-radius:999px;
                                              padding:.55rem 1.7rem;
                                              font-size:.9rem;
                                              font-weight:600;
                                              letter-spacing:.02em;
                                              text-transform:uppercase;
                                              box-shadow:0 10px 24px rgba(24,90,157,0.25);
                                              transition:all .25s ease;">
                                    Cari Layanan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- BAGIAN LAIN TETAP --}}
    <section class="section service gray-bg" style="margin-top: 10px; padding-top: 50px; padding-bottom: 50px;">

        <div class="container" style="max-width: 1100px; margin: 20px auto;">
            <div class="row justify-content-center mb-4">
                <div class="col-lg-10 text-center">
                    <h2 style="color: #185a9d; font-weight:900; font-size: 2.5rem; text-shadow: 0 2px 4px rgba(0,0,0,0.2); letter-spacing: -0.5px;">Pusat Informasi</h2>
                </div>
            </div>
            <div class="row justify-content-center align-items-stretch text-center">

                <div class="col-lg-3 col-md-6 col-sm-6 mb-3">
                    <a href="{{ url('/faq') }}" class="text-decoration-none text-reset">
                        <div class="service-item p-3 position-relative"
                            style="background: #fff; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); transition: all 0.3s ease; min-height: 160px; display: flex; flex-direction: column; justify-content: center;"
                            onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.15)';"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 15px rgba(0,0,0,0.08)';">
                            <div class="icon mb-2">
                                <i class="icofont-question-circle" style="color: #185a9d; font-size: 40px;"></i>
                            </div>
                            <h5 style="color: #185a9d; margin-bottom: 4px;">FAQ</h5>
                            <p style="color: #2e2e2e; font-size: 14px;">Pertanyaan Umum</p>
                            <span class="stretched-link" aria-hidden="true"></span>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6 mb-3">
                    <a href="{{ url('/artikel') }}" class="text-decoration-none text-reset">
                        <div class="service-item p-3"
                            style="background: #fff; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); transition: all 0.3s ease; min-height: 160px; display: flex; flex-direction: column; justify-content: center;"
                            onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.15)';"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 15px rgba(0,0,0,0.08)';">
                            <div class="icon mb-2">
                                <i class="icofont-newspaper" style="color: #185a9d; font-size: 40px;"></i>
                            </div>
                            <h5 style="color: #185a9d; margin-bottom: 4px;">Artikel</h5>
                            <p style="color: #2e2e2e; font-size: 14px;">Edukasi & Tips</p>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6 mb-3">
                    <a href="{{ url('/media') }}" class="text-decoration-none text-reset">
                        <div class="service-item p-3"
                            style="background: #fff; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); transition: all 0.3s ease; min-height: 160px; display: flex; flex-direction: column; justify-content: center;"
                            onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.15)';"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 15px rgba(0,0,0,0.08)';">
                            <div class="icon mb-2">
                                <i class="icofont-image" style="color: #185a9d; font-size: 40px;"></i>
                            </div>
                            <h5 style="color: #185a9d; margin-bottom: 4px;">Media</h5>
                            <p style="color: #2e2e2e; font-size: 14px;">Infografis & Lainnya</p>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6 mb-3">
                    <a href="{{ url('/kirim_masukan') }}" class="text-decoration-none text-reset">
                        <div class="service-item p-3"
                            style="background: #fff; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); transition: all 0.3s ease; min-height: 160px; display: flex; flex-direction: column; justify-content: center;"
                            onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.15)';"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 15px rgba(0,0,0,0.08)';">
                            <div class="icon mb-2">
                                <i class="icofont-comment" style="color: #185a9d; font-size: 40px;"></i>
                            </div>
                            <h5 style="color: #185a9d; margin-bottom: 4px;">Masukan</h5>
                            <p style="color: #2e2e2e; font-size: 14px;">Saran & Keluhan</p>
                            <span class="stretched-link" aria-hidden="true"></span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Kontak Sentra Layanan -->
    <section id="kontak-sentra" class="py-5" style="background: #f8fffe;">
        <div class="container">
            <div class="row justify-content-center mb-4">
                <div class="col-lg-10 text-center">
                    <h2 style="color: #185a9d; font-weight:900; font-size: 2.5rem; text-shadow: 0 2px 4px rgba(0,0,0,0.2);">Hotline Darurat Kesehatan Jiwa</h2>
                    <p class="text-muted">Gunakan hotline berikut untuk situasi krisis, konsultasi segera, atau kebutuhan
                        rujukan layanan kesehatan jiwa.</p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <!-- Sentra list -->
                    <div class="mb-3 p-3" style="background:#fff; border-radius:12px; border:1px solid #eaf8f2;">
                        <div class="d-flex align-items-start">
                            <div
                                style="width:68px; height:68px; border-radius:50%; background:#43cea2; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:18px; margin-right:16px;">
                                I</div>
                            <div class="flex-fill">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h5 style="color:#185a9d; margin-bottom:4px;">Hotline Keswa Surabaya</h5>
                                        <div style="font-size:13px; color:#2e2e2e;">Konsultasi Darurat, Rujukan Cepat •
                                            <span style="color:#6c757d;">RS Surabaya Medical Service</span>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="badge"
                                            style="background:#43cea2;color:#fff;border-radius:12px;padding:.35rem .6rem;">Online</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex align-items-center gap-2">
                                    <a href="tel:0800-123-456" class="btn btn-sm"
                                        style="background: linear-gradient(135deg,#43cea2,#185a9d); color:#fff; border:none; padding:.45rem .8rem; border-radius:8px; text-transform: none;"
                                        onmouseover="this.style.boxShadow='0 8px 20px rgba(67,206,162,0.25)';"
                                        onmouseout="this.style.boxShadow='none';">Nomor Hotline 0800-123-456</a>
                                </div>
                                <div class="mt-3 text-muted" style="font-size:13px;">KOTA SURABAYA</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3 p-3" style="background:#fff; border-radius:12px; border:1px solid #eaf8f2;">
                        <div class="d-flex align-items-start">
                            <div
                                style="width:68px; height:68px; border-radius:50%; background:#43cea2; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:18px; margin-right:16px;">
                                II</div>
                            <div class="flex-fill">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h5 style="color:#185a9d; margin-bottom:4px;">Call Center Jiwa Malang</h5>
                                        <div style="font-size:13px; color:#2e2e2e;">Informasi Layanan, Dukungan Krisis •
                                            <span style="color:#6c757d;">RS Islam Malang</span>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="badge"
                                            style="background:#43cea2;color:#fff;border-radius:12px;padding:.35rem .6rem;">Online</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex align-items-center gap-2">
                                    <a href="tel:0800123456" class="btn btn-sm"
                                        style="background: linear-gradient(135deg,#43cea2,#185a9d); color:#fff; border:none; padding:.45rem .8rem; border-radius:8px; text-transform: none;"
                                        onmouseover="this.style.boxShadow='0 8px 20px rgba(67,206,162,0.25)';"
                                        onmouseout="this.style.boxShadow='none';">Nomor Hotline 0341-500-911</a>
                                </div>
                                <div class="mt-3 text-muted" style="font-size:13px;">KAB. MALANG</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3 p-3" style="background:#fff; border-radius:12px; border:1px solid #eaf8f2;">
                        <div class="d-flex align-items-start">
                            <div
                                style="width:68px; height:68px; border-radius:50%; background:#43cea2; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:18px; margin-right:16px;">
                                III</div>
                            <div class="flex-fill">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h5 style="color:#185a9d; margin-bottom:4px;">Layanan Gawat Jiwa Madiun</h5>
                                        <div style="font-size:13px; color:#2e2e2e;">Penanganan Awal, Rujukan Psikiatri •
                                            <span style="color:#6c757d;">RS Umum Daerah Kota Madiun</span>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="badge"
                                            style="background:#43cea2;color:#fff;border-radius:12px;padding:.35rem .6rem;">Online</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex align-items-center gap-2">
                                    <a href="tel:0800123456" class="btn btn-sm"
                                        style="background: linear-gradient(135deg,#43cea2,#185a9d); color:#fff; border:none; padding:.45rem .8rem; border-radius:8px; text-transform: none;"
                                        onmouseover="this.style.boxShadow='0 8px 20px rgba(67,206,162,0.25)';"
                                        onmouseout="this.style.boxShadow='none';">Nomor Hotline 0351-700-112</a>
                                </div>
                                <div class="mt-3 text-muted" style="font-size:13px;">KAB. MADIUN</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3 p-3" style="background:#fff; border-radius:12px; border:1px solid #eaf8f2;">
                        <div class="d-flex align-items-start">
                            <div
                                style="width:68px; height:68px; border-radius:50%; background:#43cea2; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:18px; margin-right:16px;">
                                IV</div>
                            <div class="flex-fill">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h5 style="color:#185a9d; margin-bottom:4px;">Hotline Sidoarjo Sehat</h5>
                                        <div style="font-size:13px; color:#2e2e2e;">Informasi dan Konsultasi Singkat •
                                            <span style="color:#6c757d;">RS Umum Daerah Sidoarjo Barat</span></div>
                                    </div>
                                    <div>
                                        <span class="badge"
                                            style="background:#43cea2;color:#fff;border-radius:12px;padding:.35rem .6rem;">Online</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex align-items-center gap-2">
                                    <a href="tel:0800123456" class="btn btn-sm"
                                        style="background: linear-gradient(135deg,#43cea2,#185a9d); color:#fff; border:none; padding:.45rem .8rem; border-radius:8px; text-transform: none;"
                                        onmouseover="this.style.boxShadow='0 8px 20px rgba(67,206,162,0.25)';"
                                        onmouseout="this.style.boxShadow='none';">Nomor Hotline 031-600-2000</a>
                                </div>
                                <div class="mt-3 text-muted" style="font-size:13px;">KAB. SIDOARJO</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3 p-3" style="background:#fff; border-radius:12px; border:1px solid #eaf8f2;">
                        <div class="d-flex align-items-start">
                            <div
                                style="width:68px; height:68px; border-radius:50%; background:#43cea2; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:18px; margin-right:16px;">
                                V</div>
                            <div class="flex-fill">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h5 style="color:#185a9d; margin-bottom:4px;">Call Center Pasuruan Tenang</h5>
                                        <div style="font-size:13px; color:#2e2e2e;">Krisis Mental, Rujukan Psikolog • <span
                                                style="color:#6c757d;">RS Mata Pasuruan</span></div>
                                    </div>
                                    <div>
                                        <span class="badge"
                                            style="background:#43cea2;color:#fff;border-radius:12px;padding:.35rem .6rem;">Online</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex align-items-center gap-2">
                                    <a href="tel:0800123456" class="btn btn-sm"
                                        style="background: linear-gradient(135deg,#43cea2,#185a9d); color:#fff; border:none; padding:.45rem .8rem; border-radius:8px; text-transform: none;"
                                        onmouseover="this.style.boxShadow='0 8px 20px rgba(67,206,162,0.25)';"
                                        onmouseout="this.style.boxShadow='none';">Nomor Hotline 0343-450-450</a>
                                </div>
                                <div class="mt-3 text-muted" style="font-size:13px;">KAB. PASURUAN</div>
                            </div>
                        </div>
                    </div>

                    <!-- more sentra cards could be looped here -->
                </div>

                <div class="col-lg-4">
                    <div class="p-4 mb-4" style="background:#fff;border-radius:12px;border:1px solid #eaf8f2;">
                        <h5 style="color:#185a9d;">Layanan Konsultasi</h5>
                        <ul class="list-unstyled mt-3 mb-0" style="color:#2e2e2e; font-size:14px;">
                            <li class="mb-2">● <strong>Konsultasi Gratis</strong> — Layanan konsultasi tanpa biaya</li>
                            <li class="mb-2">● <strong>Privasi Terjamin</strong> — Data dan percakapan aman</li>
                            <li class="mb-0">● <strong>24/7 Available</strong> — Layanan tersedia sepanjang waktu</li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </section>

    {{-- HERO SLIDER SCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var $slider = $('.hero-slider');
            if (!$slider.length) return;

            var apiUrl = "{{ url('/api/v1/hero-slides') }}";
            var fallbackBg = "{{ asset('images/banner.svg') }}";
            var baseUrl = "{{ url('/') }}";

            // Ubah field gambar jadi URL yang bisa dipakai <background-image>
            function resolveImageUrl(imageField) {
                if (!imageField) {
                    return fallbackBg;
                }

                // Kalau string biasa
                if (typeof imageField === 'string') {
                    var val = imageField.trim();

                    // Kadang dari backend dikirim JSON string, coba parse dulu
                    if (val.charAt(0) === '{') {
                        try {
                            var obj = JSON.parse(val);
                            return resolveImageUrl(obj);
                        } catch (e) {
                            // kalau gagal parse, lanjut ke bawah
                        }
                    }

                    // Sudah full URL
                    if (val.startsWith('http://') || val.startsWith('https://')) {
                        return val;
                    }

                    // Sudah diawali slash -> anggap path publik
                    if (val.startsWith('/')) {
                        return baseUrl + val;
                    }

                    // Kalau sudah mengandung "storage/"
                    if (val.startsWith('storage/')) {
                        return baseUrl + '/' + val;
                    }

                    // Kalau path mengandung folder (contoh: "hero-slides/xxx.png")
                    if (val.indexOf('/') !== -1) {
                        // Anggap path relatif terhadap /storage
                        return baseUrl + '/storage/' + val;
                    }

                    // Hanya nama file (contoh: "01K9PGW2....png")
                    // -> default: /storage/<nama-file>
                    return baseUrl + '/storage/' + val;
                }

                // Kalau object (mis. dari media library)
                if (typeof imageField === 'object') {
                    if (imageField.url) return resolveImageUrl(imageField.url);
                    if (imageField.original_url) return resolveImageUrl(imageField.original_url);
                    if (imageField.full_url) return resolveImageUrl(imageField.full_url);
                }

                return fallbackBg;
            }

            // Bangun satu slide – hanya gambar saja
            function buildSlide(item) {
                var bg = resolveImageUrl(item.gambar);

                return `
                    <div class="hero-slide">
                        <div class="hero-slide-inner"
                             style="border-radius:22px; overflow:hidden;
                                    min-height:260px;
                                    background:url('${bg}') no-repeat center center / cover;">
                        </div>
                    </div>`;
            }

            function initSlick() {
                if (typeof $slider.slick !== 'function') return;

                $slider.slick({
                    dots: true,
                    arrows: true,
                    autoplay: true,
                    autoplaySpeed: 6000,
                    fade: true,
                    speed: 800,
                    pauseOnHover: false,
                    prevArrow: '<button type="button" class="slick-prev" aria-label="Previous">‹</button>',
                    nextArrow: '<button type="button" class="slick-next" aria-label="Next">›</button>'
                });
            }

            fetch(apiUrl)
                .then(function(response) {
                    if (!response.ok) {
                        throw new Error('HTTP ' + response.status);
                    }
                    return response.json();
                })
                .then(function(json) {
                    var list = [];

                    // Beberapa kemungkinan bentuk response
                    if (Array.isArray(json)) {
                        list = json;
                    } else if (Array.isArray(json.data)) {
                        list = json.data;
                    } else if (json.data && Array.isArray(json.data.data)) {
                        list = json.data.data;
                    }

                    console.log('Hero slides dari API:', list);

                    // (Opsional) kalau mau filter aktif, bolehin berbagai bentuk nilai:
                    // list = list.filter(function (item) {
                    //     return item.gambar &&
                    //            (item.aktif === undefined ||
                    //             item.aktif === 1 ||
                    //             item.aktif === '1' ||
                    //             item.aktif === true ||
                    //             item.aktif === 'true');
                    // });

                    // Urutkan berdasarkan kolom urutan (kalau ada)
                    list.sort(function(a, b) {
                        var ua = typeof a.urutan === 'number' ? a.urutan : parseInt(a.urutan || '9999',
                            10);
                        var ub = typeof b.urutan === 'number' ? b.urutan : parseInt(b.urutan || '9999',
                            10);
                        return ua - ub;
                    });

                    if (!list.length) {
                        $slider.html(buildSlide({
                            gambar: null
                        }));
                        initSlick();
                        return;
                    }

                    $slider.empty();
                    list.forEach(function(item) {
                        $slider.append(buildSlide(item));
                    });

                    initSlick();
                })
                .catch(function(err) {
                    console.error('Gagal memuat hero-slides:', err);
                    $slider.html(buildSlide({
                        gambar: null
                    }));
                    initSlick();
                });
        });
    </script>
@endsection
