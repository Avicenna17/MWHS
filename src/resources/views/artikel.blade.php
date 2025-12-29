@extends('layouts.app')

@section('title', 'Artikel - MWHS')

@push('styles')
    <link href="{{ asset('css/artikel.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="page-offset"></div>

    {{-- HERO --}}
    <section class="article-hero">
        <div class="container text-center">
            <h1 class="article-hero-title">Artikel & Edukasi</h1>
            <p class="article-hero-subtitle">
                Artikel resmi dan sumber pengetahuan terkait kesehatan mental
            </p>
        </div>
    </section>

    {{-- LIST --}}
    <section class="article-section">
        <div class="container">
            <div class="article-wrap">
                <div id="article-grid" class="article-grid">
                    <div id="article-loading" class="article-loading">
                        Memuat artikel...
                    </div>
                </div>

                {{-- PAGINATION --}}
                <div class="artikel-pagination" id="artikel-pagination" style="display:none;">
                    <button class="pager-btn pager-prev" id="prev-page" type="button" disabled>
                        <span class="pager-icon" aria-hidden="true">
                            <!-- double-left -->
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M13.5 17.5L8 12l5.5-5.5" stroke="currentColor" stroke-width="2.6"
                                    stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M18.5 17.5L13 12l5.5-5.5" stroke="currentColor" stroke-width="2.6"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span class="pager-text">PREV</span>
                    </button>

                    <div class="page-info" id="page-info">Page 1 / 1</div>

                    <button class="pager-btn pager-next" id="next-page" type="button" disabled>
                        <span class="pager-text">NEXT</span>
                        <span class="pager-icon" aria-hidden="true">
                            <!-- double-right -->
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M10.5 6.5L16 12l-5.5 5.5" stroke="currentColor" stroke-width="2.6"
                                    stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M5.5 6.5L11 12l-5.5 5.5" stroke="currentColor" stroke-width="2.6"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function() {
            document.addEventListener('DOMContentLoaded', function() {
                var grid = document.getElementById('article-grid');
                var pagination = document.getElementById('artikel-pagination');
                var prevBtn = document.getElementById('prev-page');
                var nextBtn = document.getElementById('next-page');
                var pageInfo = document.getElementById('page-info');

                var currentPage = 1;
                var lastPage = 1;

                // GANTI base URL kalau production (lebih aman kalau pakai env, tapi ini sesuai request kamu)
                var API_BASE = window.location.origin; // otomatis ikut http://localhost:8001

                function escapeHtml(str) {
                    return String(str || '')
                        .replaceAll('&', '&amp;')
                        .replaceAll('<', '&lt;')
                        .replaceAll('>', '&gt;')
                        .replaceAll('"', '&quot;')
                        .replaceAll("'", '&#039;');
                }

                function setPaginationUI() {
                    if (!pagination) return;

                    if (lastPage > 1) {
                        pagination.style.display = 'flex';
                        pageInfo.textContent = 'Page ' + currentPage + ' / ' + lastPage;
                        prevBtn.disabled = currentPage <= 1;
                        nextBtn.disabled = currentPage >= lastPage;
                    } else {
                        pagination.style.display = 'none';
                    }
                }

                async function loadArticles(page) {
                    if (!grid) return;

                    grid.innerHTML = '<div class="article-loading">Memuat artikel...</div>';

                    var url = API_BASE + '/api/v1/artikels?page=' + page;

                    try {
                        const res = await fetch(url, {
                            headers: {
                                'Accept': 'application/json'
                            }
                        });
                        if (!res.ok) throw new Error('HTTP ' + res.status);
                        const json = await res.json();

                        // items
                        let items = [];
                        if (Array.isArray(json)) items = json;
                        else if (Array.isArray(json.data)) items = json.data;
                        else if (json.data && Array.isArray(json.data.data)) items = json.data.data;

                        // lastPage
                        lastPage = 1;
                        if (json.meta && json.meta.last_page) lastPage = json.meta.last_page;
                        else if (json.last_page) lastPage = json.last_page;
                        else if (json.data && json.data.meta && json.data.meta.last_page) lastPage = json
                            .data.meta.last_page;

                        // kosong
                        if (!items.length) {
                            grid.innerHTML = '<div class="article-loading">Belum ada artikel.</div>';
                            setPaginationUI();
                            return;
                        }

                        // render
                        var html = '';
                        items.forEach(function(item) {
                            var judul = escapeHtml(item.judul || ('Artikel #' + (item.id || '')));
                            var ringkasan = escapeHtml(item.ringkasan || '');

                            var slugOrId = item.slug || item.id || '';
                            var link = slugOrId ?
                                '{{ url('/artikel') }}/' + encodeURIComponent(slugOrId) :
                                '#';

                            html +=
                                '<article class="article-item">' +
                                '<div class="article-card">' +
                                '<div class="article-card-body">' +
                                '<h3 class="article-title">' + judul + '</h3>' +
                                (ringkasan ?
                                    '<p class="article-desc">' + ringkasan + '</p>' :
                                    '<p class="article-desc article-desc-empty">Ringkasan belum tersedia.</p>'
                                    ) +
                                '</div>' +
                                '<div class="article-card-footer">' +
                                '<a href="' + link +
                                '" class="btn-article" aria-label="Baca selengkapnya: ' + judul +
                                '">' +
                                'Baca Selengkapnya' +
                                '</a>' +
                                '</div>' +
                                '</div>' +
                                '</article>';
                        });

                        grid.innerHTML = html;
                        setPaginationUI();

                        // optional: scroll ke grid pas pindah halaman
                        // grid.scrollIntoView({ behavior: 'smooth', block: 'start' });

                    } catch (err) {
                        console.error(err);
                        grid.innerHTML =
                            '<div class="article-error">Terjadi kesalahan saat memuat artikel dari server.</div>';
                        if (pagination) pagination.style.display = 'none';
                    }
                }

                if (prevBtn) {
                    prevBtn.addEventListener('click', function() {
                        if (currentPage > 1) {
                            currentPage -= 1;
                            loadArticles(currentPage);
                        }
                    });
                }

                if (nextBtn) {
                    nextBtn.addEventListener('click', function() {
                        if (currentPage < lastPage) {
                            currentPage += 1;
                            loadArticles(currentPage);
                        }
                    });
                }

                loadArticles(currentPage);
            });
        })();
    </script>
@endpush
