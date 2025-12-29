@extends('layouts.app')

@section('title', 'FAQ - MWHS')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/faq.css') }}">
@endpush

@section('content')
    <main>
        <div style="margin-top: 50px;"></div>
        <section class="faq-hero text-center">
            <div class="container">
                <h1 class="fw-bold">Tanya Jawab (FAQ)</h1>
                <p class="faq-subtitle text-muted mb-4">Pertanyaan yang Sering Diajukan</p>

                <div class="row justify-content-center mb-4">
                    <div class="col-lg-8">
                        <form class="faq-search d-flex align-items-center justify-content-center">
                            <input id="faqSearch" type="search" class="form-control me-2" placeholder="Cari pertanyaan..."
                                aria-label="Cari FAQ">
                            <button id="faqSearchBtn" type="button" class="btn btn-main-gradient ms-2">Cari</button>
                        </form>
                    </div>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div id="faqContent">
                            <div id="faqAccordion" class="faq-accordion">
                                <div id="faq-loading" class="text-muted py-3">Memuat FAQ...</div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script>
        (function() {
            // Menunggu sampai seluruh dokumen HTML selesai di-load
            document.addEventListener('DOMContentLoaded', function() {

                // Ambil elemen penting dari DOM untuk interaksi
                var searchBtn = document.getElementById('faqSearchBtn');
                var searchInput = document.getElementById('faqSearch');
                var faqAccordion = document.getElementById('faqAccordion');

                function attachFaqToggleHandlers() {
                    var toggles = document.querySelectorAll('.faq-toggle');
                    toggles.forEach(function(btn) {
                        btn.addEventListener('click', function() {
                            // Ambil selector target dari atribut data-target
                            var targetSelector = btn.getAttribute('data-target');
                            if (!targetSelector) return;

                            // Cari elemen konten berdasarkan selector tadi
                            var content = document.querySelector(targetSelector);
                            if (!content) return;

                            var isShown = content.classList.contains('show');

                            if (isShown) {
                                content.classList.remove('show');
                                btn.setAttribute('aria-expanded', 'false');
                            } else {
                                content.classList.add('show');
                                btn.setAttribute('aria-expanded', 'true');
                            }
                        });
                    });
                }

                // ====== Helper: filter FAQ berdasarkan input search ======
                /**
                 * doFilter()
                 * --------------------------------------
                 * Fungsi ini melakukan filter FAQ yang sudah dimuat di halaman,
                 * berdasarkan kata kunci yang diketik di input pencarian.
                 * Filter dilakukan hanya pada judul pertanyaan (header).
                 */
                function doFilter() {
                    var q = (searchInput && searchInput.value || '').trim().toLowerCase();
                    var cards = document.querySelectorAll('#faqAccordion .card');
                    if (!q) {
                        cards.forEach(function(c) {
                            c.style.display = '';
                        });
                        return;
                    }

                    cards.forEach(function(card) {
                        var header = card.querySelector('.btn-link');
                        var text = header ? header.textContent.trim().toLowerCase() : '';
                        card.style.display = text.indexOf(q) !== -1 ? '' : 'none';
                    });
                }

                if (searchBtn) {
                    searchBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        doFilter();
                    });
                }

                if (searchInput) {
                    searchInput.addEventListener('keydown', function(e) {
                        if (e.key === 'Enter') {
                            e.preventDefault();
                            doFilter();
                        }
                    });
                }

                // ====== Load FAQ dari API /api/v1/faqs ======
                /**
                 * loadFaqs()
                 * --------------------------------------
                 * Fungsi utama untuk mengambil data FAQ dari endpoint API:
                 *    /api/v1/faqs
                 */
                async function loadFaqs() {
                    if (!faqAccordion) return;

                    faqAccordion.innerHTML = '<div class="text-muted py-3">Memuat FAQ...</div>';

                    // Base URL API FAQ
                    let url = '{{ url('/api/v1/faqs') }}';
                    let allFaqs = [];

                    try {
                        // Loop untuk menangani pagination: selama masih ada "url" berikutnya, terus fetch
                        while (url) {
                            const res = await fetch(url); // Panggil API
                            if (!res.ok) throw new Error('HTTP ' + res.status);
                            const json = await res.json();

                            let pageData = [];

                            if (Array.isArray(json)) {
                                pageData = json;
                            } else if (Array.isArray(json.data)) {
                                pageData = json.data;
                            } else if (json.data && Array.isArray(json.data.data)) {
                                pageData = json.data.data;
                            }

                            allFaqs = allFaqs.concat(pageData);

                            let nextUrl = null;
                            if (json.links && (json.links.next || json.links.next_page_url)) {
                                nextUrl = json.links.next || json.links.next_page_url;
                            } else if (json.next_page_url) {
                                nextUrl = json.next_page_url;
                            } else if (json.data && json.data.links && (json.data.links.next || json.data
                                    .links.next_page_url)) {
                                nextUrl = json.data.links.next || json.data.links.next_page_url;
                            } else if (json.data && json.data.next_page_url) {
                                nextUrl = json.data.next_page_url;
                            }

                            url = nextUrl || null;
                        }
                        // Jika tidak ada data FAQ sama sekali
                        if (!allFaqs.length) {
                            faqAccordion.innerHTML =
                                '<div class="text-muted py-3">Belum ada data FAQ.</div>';
                            return;
                        }

                        faqAccordion.innerHTML = '';

                        // Loop melalui semua FAQ dan buat elemen HTML-nya
                        allFaqs.forEach(function(item, index) {
                            var pertanyaan = item.pertanyaan || item.question || item.judul || (
                                'Pertanyaan #' + (index + 1));
                            var jawaban = item.jawaban || item.answer || item.deskripsi || '';

                            var headingId = 'headingFaq' + index;
                            var collapseId = 'collapseFaq' + index;

                            var card = document.createElement('div');
                            card.className = 'card';

                            card.innerHTML =
                                '<div class="card-header" id="' + headingId + '">' +
                                '<button type="button" class="faq-toggle btn-link" ' +
                                'data-target="#' + collapseId + '" ' +
                                'aria-expanded="false" ' +
                                'aria-controls="' + collapseId + '">' +
                                pertanyaan +
                                '</button>' +
                                '</div>' +
                                '<div id="' + collapseId +
                                '" class="collapse-content" aria-labelledby="' + headingId + '">' +
                                '<div class="card-body">' + jawaban + '</div>' +
                                '</div>';
                            faqAccordion.appendChild(card);
                        });

                        attachFaqToggleHandlers();

                    } catch (err) {
                        console.error(err);
                        faqAccordion.innerHTML =
                            '<div class="alert alert-danger mt-3">Gagal memuat data FAQ dari server.</div>';
                    }
                }

                // Panggil fungsi loadFaqs untuk mulai memuat data FAQ
                loadFaqs();
            });
        })();
    </script>
@endpush
