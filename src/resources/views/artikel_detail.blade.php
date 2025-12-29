@extends('layouts.app')

@section('title', 'Artikel - Detail')

@push('styles')
    <link href="{{ asset('css/artikel.css') }}" rel="stylesheet">

    {{-- Style sederhana untuk embed YouTube yang responsif --}}
    <style>
        .youtube-embed {
            position: relative;
            padding-bottom: 56.25%;
            /* 16:9 */
            height: 0;
            overflow: hidden;
            border-radius: 12px;
            margin: 1rem 0;
            background: #000;
        }

        .youtube-embed iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }
    </style>
@endpush

@section('content')
    @php
        // slug atau id dari route, dipakai di sisi front-end untuk mengambil detail artikel via API
        // Tidak menampilkan slug mentah sebagai judul pada render server-side.
        $slugValue = $slug ?? '';
        $initialTitle = '';
    @endphp

    <section class="section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <article class="bg-white p-4 rounded shadow-sm article-detail">
                        <h1 class="article-title" id="article-title" style="font-size: 2.5rem;">{{ $initialTitle }}</h1>
                        <div class="text-muted small article-meta" id="article-meta">
                            Diposting: - &middot; Penulis: -
                        </div>

                        <div class="article-hero-image mb-3">
                            <img id="article-image" src="{{ asset('images/article-placeholder.jpg') }}"
                                alt="{{ $initialTitle }}" class="img-fluid rounded">
                        </div>

                        <div class="article-content" id="article-content">
                        </div>

                        <footer class="mt-4">
                            <a href="{{ url('/artikel') }}" class="btn btn-sm"
                                style="background-color: #185A9D; color: white; border-color: #185A9D;">Kembali ke
                                Artikel</a>
                        </footer>
                    </article>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function() {
            document.addEventListener('DOMContentLoaded', function() {
                // slug/id artikel yang akan dipakai sebagai identitas untuk fetch API detail
                const slug = @json($slugValue);
                if (!slug) return;

                const titleEl = document.getElementById('article-title'); // elemen judul artikel
                const metaEl = document.getElementById('article-meta'); // elemen meta (penulis & tanggal)
                const imageEl = document.getElementById('article-image'); // elemen gambar artikel
                const contentEl = document.getElementById('article-content'); // kontainer isi artikel

                /**
                 * formatDate(d)
                 * -------------------------------------------------
                 * Helper untuk memformat tanggal.
                 */
                function formatDate(d) {
                    if (!d) return '-';
                    try {
                        const dt = new Date(d);
                        if (isNaN(dt.getTime())) return d;
                        const opts = {
                            day: '2-digit',
                            month: 'long',
                            year: 'numeric'
                        };
                        return dt.toLocaleDateString('id-ID', opts);
                    } catch (e) {
                        return d;
                    }
                }

                /**
                 * Mengubah link YouTube menjadi iframe embed responsif.
                 * - Mencari <a href="https://youtube.com/..."> atau <a href="https://youtu.be/...">
                 *   di dalam kontainer konten.
                 */
                function enhanceYouTubeEmbeds(container) {
                    if (!container) return;

                    const anchors = container.querySelectorAll(
                        'a[href*="youtube.com/watch"], a[href*="youtu.be/"]'
                    );

                    anchors.forEach(function(a) {
                        const url = a.getAttribute('href') || '';
                        let videoId = null;

                        try {
                            if (url.indexOf('youtu.be/') !== -1) {
                                // format: https://youtu.be/VIDEOID?param=...
                                videoId = url.split('youtu.be/')[1].split(/[?&]/)[0];
                            } else if (url.indexOf('youtube.com/watch') !== -1) {
                                // format: https://www.youtube.com/watch?v=VIDEOID
                                const u = new URL(url);
                                videoId = u.searchParams.get('v');
                            }
                        } catch (e) {
                            // kalau parsing URL gagal, skip
                        }

                        if (!videoId) return;

                        const wrapper = document.createElement('div');
                        wrapper.className = 'youtube-embed';

                        const iframe = document.createElement('iframe');
                        iframe.src = 'https://www.youtube.com/embed/' + encodeURIComponent(videoId);
                        iframe.setAttribute('allowfullscreen', 'allowfullscreen');
                        iframe.setAttribute('title', a.textContent || 'YouTube video');
                        iframe.setAttribute(
                            'allow',
                            'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share'
                        );

                        wrapper.appendChild(iframe);

                        // Jika link ada di dalam <p>, ganti seluruh <p> dengan embed agar tampak rapi
                        const parentP = a.closest('p');
                        if (parentP && parentP.parentNode) {
                            parentP.parentNode.replaceChild(wrapper, parentP);
                        } else if (a.parentNode) {
                            a.parentNode.replaceChild(wrapper, a);
                        }
                    });
                }

                function extractOne(json) {
                    if (!json) return null;

                    if (!Array.isArray(json) && typeof json === 'object') {
                        if (json.data && Array.isArray(json.data.data)) {
                            return json.data.data[0] || null;
                        }

                        if (Array.isArray(json.data)) {
                            return json.data[0] || null;
                        }

                        if (json.data && typeof json.data === 'object') {
                            return json.data;
                        }

                        if (json.id || json.slug || json.judul || json.title) {
                            return json;
                        }
                    }

                    if (Array.isArray(json) && json.length) {
                        return json[0];
                    }

                    return null;
                }

                /**
                 * fetchArticleDetail()
                 * -------------------------------------------------
                 * Fungsi utama untuk mengambil data detail artikel dari endpoint API:
                 *   http://127.0.0.1:8000/api/v1/artikels
                 */
                async function fetchArticleDetail() {
                    const base = window.location.origin + '/api/v1/artikels';

                    const candidates = [
                        base + '?slug=' + encodeURIComponent(slug),
                    ];

                    try {
                        const searchQuery = String(slug).replace(/[-_]+/g, ' ').trim();
                        if (searchQuery) {
                            candidates.push(base + '?per_page=1&search=' + encodeURIComponent(searchQuery));
                        }
                    } catch (e) {}

                    candidates.push(base + '/' + encodeURIComponent(slug));

                    if (/^\d+$/.test(String(slug))) {
                        candidates.push(base + '?id=' + encodeURIComponent(slug));
                    }

                    let article = null;
                    let lastError = null;

                    for (const url of candidates) {
                        try {
                            const res = await fetch(url, {
                                headers: {
                                    'Accept': 'application/json'
                                }
                            });
                            if (!res.ok) {
                                lastError = 'HTTP ' + res.status;
                                continue;
                            }
                            const json = await res.json();

                            let candidate = extractOne(json);
                            if (candidate) {

                                const normalize = s => String(s || '')
                                    .toString()
                                    .trim()
                                    .toLowerCase()
                                    .replace(/\s+/g, '-')
                                    .replace(/[^a-z0-9\-]/g, '');

                                const provided = normalize(slug);
                                const candSlug = normalize(
                                    (candidate.slug !== undefined && candidate.slug !== null) ?
                                    candidate.slug :
                                    ''
                                );

                                if (candSlug && provided && candSlug === provided) {
                                    article = candidate;
                                    break;
                                }

                                if (!candSlug) {
                                    const words = provided.split('-').filter(Boolean);
                                    const title = (candidate.judul || candidate.title || '').toLowerCase();
                                    let matched = 0;
                                    for (const w of words) {
                                        if (w.length >= 3 && title.indexOf(w) !== -1) matched++;
                                    }

                                    if (words.length === 0 || matched >= Math.max(1, Math.floor(words
                                            .length / 2))) {
                                        article = candidate;
                                        break;
                                    }
                                }
                            }
                        } catch (e) {
                            console.error('Error fetch', url, e);
                            lastError = e;
                        }
                    }

                    if (!article) {
                        console.error('Gagal mengambil artikel. Last error:', lastError);
                        contentEl.innerHTML =
                            '<div class="alert alert-warning">Artikel tidak ditemukan atau tidak dapat dimuat.</div>';
                        return;
                    }

                    const title = article.judul || 'Artikel';
                    const konten = article.konten || '';
                    const penulis = article.penulis || 'Tim MWHS';
                    const tgl = formatDate(
                        article.terbit ||
                        article.tanggal_terbit ||
                        article.published_at ||
                        article.created_at
                    );

                    let imgPath = article.cover_image || article.gambar || article.image || null;
                    if (imgPath) {
                        if (!/^https?:\/\//i.test(imgPath)) {
                            imgPath = '{{ asset('storage') }}/' + String(imgPath).replace(/^\/+/, '');
                        }
                        imageEl.src = imgPath;
                        imageEl.alt = title;
                    }

                    if (titleEl) {
                        titleEl.textContent = title;
                    }
                    if (metaEl) {
                        metaEl.innerHTML =
                            'Penulis: ' + penulis +
                            ' &middot; Terbit: ' + tgl;
                    }

                    // Render isi konten artikel
                    if (konten) {
                        if (/<[a-z][\s\S]*>/i.test(konten)) {
                            contentEl.innerHTML = konten;
                        } else {
                            contentEl.innerHTML = '<p>' + konten + '</p>';
                        }

                        // setelah konten di-render, ubah link YouTube menjadi embed
                        enhanceYouTubeEmbeds(contentEl);
                    } else {
                        contentEl.innerHTML =
                            '<p>Konten artikel belum tersedia.</p>';
                    }
                }

                // Panggil fungsi utama
                fetchArticleDetail();
            });
        })();
    </script>
@endpush
