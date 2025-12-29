@extends('layouts.app')

@section('title', 'Media - MWHS')

@push('styles')
    <link href="{{ asset('css/media.css') }}" rel="stylesheet">

    {{-- Style tambahan untuk card media + modal --}}
    <style>
        .media-thumb {
            border-radius: 8px;
            overflow: hidden;
            background: #f5f7fb;
            position: relative;
        }

        .media-thumb.ratio-16x9 {
            padding-bottom: 56.25%;
            height: 0;
        }

        .media-thumb.ratio-16x9 img,
        .media-thumb.ratio-16x9 iframe,
        .media-thumb.ratio-16x9 video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
            object-fit: cover;
        }

        .media-thumb-video {
            background-color: #f5f7fb;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .media-badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 600;
            color: #fff;
            margin-bottom: 6px;
        }

        .media-badge.video {
            background: #dc3545;
        }

        .media-badge.image {
            background: #0d6efd;
        }

        .media-badge.infografis {
            background: #20c997;
        }

        .media-play-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.65);
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }

        .media-play-icon svg {
            width: 20px;
            height: 20px;
            fill: #fff;
            margin-left: 2px;
        }

        .media-hero h1 {
            color: #185a9d;
            font-family: "Exo", sans-serif;
            font-weight: 700;
        }

        .media-hero .lead {
            color: #6f8ba4;
            font-family: "Roboto", sans-serif;
        }

        .media-item h6 {
            color: #185a9d;
            font-family: "Exo", sans-serif;
            font-weight: 700;
            margin-bottom: .5rem;
        }

        .media-item p {
            color: #6f8ba4;
            font-family: "Roboto", sans-serif;
        }

        .media-item .media-btn {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 18px;
            font-weight: 700;
            font-family: "Exo", sans-serif;
            color: #fff;
            background: linear-gradient(135deg, #43cea2, #185a9d);
            border: 1px solid #185a9d;
            text-decoration: none;
            margin-top: 10px;
            box-shadow: 0 8px 22px rgba(24, 90, 157, 0.12);
            transition: transform .15s ease, box-shadow .15s ease, opacity .15s ease;
            cursor: pointer;
        }

        .media-item .media-btn:hover {
            transform: translateY(-2px);
        }

        .media-item .media-btn.is-disabled,
        .media-item .media-btn[aria-disabled="true"] {
            opacity: .55;
            pointer-events: none;
            cursor: not-allowed;
            transform: none;
        }

        .media-item {
            border-radius: 12px;
        }

        /* Modal video */
        .mwhs-video-modal .modal-content {
            border-radius: 14px;
            overflow: hidden;
        }

        .mwhs-video-modal .modal-header {
            border-bottom: 1px solid #eef8f6;
        }

        .mwhs-video-modal .modal-footer {
            border-top: 1px solid #eef8f6;
        }

        /* pastikan isi modal ikut embed-responsive bootstrap 4 */
        #mediaVideoContainer iframe,
        #mediaVideoContainer video {
            width: 100%;
            height: 100%;
            border: 0;
        }
    </style>
@endpush

@section('content')

    <div class="page-offset"></div>

    <!-- Media hero -->
    <section class="section media-hero">
        <div class="container text-center">
            <h1>Media Informasi</h1>
            <p class="lead">Kumpulan konten informasi terbaru seputar program, kegiatan, dan layanan yang tersedia</p>
        </div>
    </section>

    <section class="section media-grid">
        <div class="container media-container">
            <div id="media-grid" class="row g-4">
                {{-- Konten akan di-render via JavaScript dari API /api/v1/media --}}
                <div class="col-12" id="media-loading">
                    <div class="alert alert-info mb-0">Memuat data media...</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pagination controls -->
    <div class="container media-container">
        <div class="row">
            <div class="col-12 d-flex justify-content-center">
                <div class="media-pagination d-flex justify-content-center align-items-center gap-3 mt-2"
                    id="media-pagination">
                    <button class="btn btn-outline-primary btn-sm px-2 py-1" id="prev-page" disabled
                        style="font-size:0.78rem; line-height:1;">
                        Previous
                    </button>
                    <div class="page-info mx-2 small text-muted" id="page-info"
                        style="min-width:80px; text-align:center; align-self:center;">
                        Page 1 / 1
                    </div>
                    <button class="btn btn-primary btn-sm px-2 py-1" id="next-page"
                        style="font-size:0.78rem; line-height:1;">
                        Next
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ MODAL VIDEO (PLAY DI HALAMAN) --}}
    {{-- ✅ MODAL VIDEO (Bootstrap 4) --}}
    <div class="modal fade mwhs-video-modal" id="mediaVideoModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="mediaVideoTitle" style="color:#185a9d; font-weight:700;">Video</h5>

                    {{-- Bootstrap 4 close button --}}
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    {{-- Bootstrap 4: embed-responsive --}}
                    <div class="embed-responsive embed-responsive-16by9" id="mediaVideoContainer">
                        {{-- iframe / video akan di-inject lewat JS --}}
                    </div>

                    <div class="small text-muted mt-2" id="mediaVideoHint" style="display:none;">
                        Jika video tidak muncul, silakan gunakan tombol "Buka YouTube".
                    </div>
                </div>

                <div class="modal-footer d-flex justify-content-between">
                    <div class="d-flex" style="gap:8px;">
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="btnCopyVideoLink">
                            Salin Link
                        </button>

                        <a class="btn btn-outline-primary btn-sm" id="btnOpenYoutube" href="#" target="_blank"
                            rel="noopener">
                            Buka YouTube
                        </a>
                    </div>

                    {{-- Bootstrap 4 dismiss --}}
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    @php
        $mediaPlaceholderBase = asset('images');
    @endphp

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var grid = document.getElementById('media-grid');
                var loadingRow = document.getElementById('media-loading');
                var pageInfo = document.getElementById('page-info');
                var prevBtn = document.getElementById('prev-page');
                var nextBtn = document.getElementById('next-page');
                var paginationBox = document.getElementById('media-pagination');

                if (!grid) return;

                var perPage = 8;
                var current = 1;
                var allMedia = [];
                var totalPages = 1;

                var placeholderBase = @json($mediaPlaceholderBase);

                // ===== Modal refs =====
                var modalEl = document.getElementById('mediaVideoModal');
                var modalTitleEl = document.getElementById('mediaVideoTitle');
                var modalContainer = document.getElementById('mediaVideoContainer');
                var btnCopy = document.getElementById('btnCopyVideoLink');
                var btnOpenYoutube = document.getElementById('btnOpenYoutube');
                var hintEl = document.getElementById('mediaVideoHint');

                var currentVideoOriginalLink = null;

                function extractPageData(json) {
                    if (!json) return [];
                    if (Array.isArray(json)) return json;
                    if (Array.isArray(json.data)) return json.data;
                    if (json.data && Array.isArray(json.data.data)) return json.data.data;
                    return [];
                }

                function getNextUrl(json) {
                    if (!json) return null;
                    if (json.links && (json.links.next || json.links.next_page_url)) return json.links.next || json
                        .links.next_page_url;
                    if (json.next_page_url) return json.next_page_url;
                    if (json.data && json.data.links && (json.data.links.next || json.data.links.next_page_url))
                    return json.data.links.next || json.data.links.next_page_url;
                    if (json.data && json.data.next_page_url) return json.data.next_page_url;
                    return null;
                }

                async function loadMediaFromApi() {
                    let url = '{{ url('/api/v1/media') }}';
                    let results = [];

                    while (url) {
                        const res = await fetch(url, {
                            headers: {
                                'Accept': 'application/json'
                            }
                        });
                        if (!res.ok) throw new Error('HTTP ' + res.status);
                        const json = await res.json();
                        results = results.concat(extractPageData(json));
                        url = getNextUrl(json);
                    }

                    return results;
                }

                function getYouTubeId(url) {
                    if (!url) return null;
                    try {
                        // youtu.be/xxxx
                        if (url.indexOf('youtu.be/') !== -1) {
                            return url.split('youtu.be/')[1].split(/[?&]/)[0];
                        }

                        // youtube.com/watch?v=xxxx
                        if (url.indexOf('youtube.com') !== -1) {
                            var u = new URL(url);
                            var v = u.searchParams.get('v');
                            if (v) return v;

                            // youtube.com/shorts/xxxx
                            var m = url.match(/\/shorts\/([^?&/]+)/);
                            if (m && m[1]) return m[1];
                        }
                    } catch (e) {}
                    return null;
                }

                function getYouTubeEmbedUrl(originalUrl) {
                    var id = getYouTubeId(originalUrl);
                    if (!id) return null;
                    return 'https://www.youtube.com/embed/' + id + '?autoplay=1&rel=0';
                }

                function isDirectVideoFile(url) {
                    return !!(url && /\.(mp4|webm|ogg)$/i.test(url));
                }

                function escapeHtml(str) {
                    return String(str || '')
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;')
                        .replace(/'/g, '&#039;');
                }

                // ===== Modal helpers =====
                function clearModalPlayer() {
                    if (modalContainer) modalContainer.innerHTML = '';
                    if (hintEl) hintEl.style.display = 'none';
                    currentVideoOriginalLink = null;
                    if (btnOpenYoutube) btnOpenYoutube.setAttribute('href', '#');
                }

                function openVideoModal(opts) {
                    var title = (opts && opts.title) ? opts.title : 'Video';
                    var link = (opts && opts.link) ? opts.link : null;

                    if (!modalEl || !modalContainer) return;

                    clearModalPlayer();

                    if (modalTitleEl) modalTitleEl.textContent = title;
                    currentVideoOriginalLink = link;

                    if (btnOpenYoutube) btnOpenYoutube.setAttribute('href', link ? link : '#');

                    if (link) {
                        var embed = getYouTubeEmbedUrl(link);

                        if (embed) {
                            var iframe = document.createElement('iframe');
                            iframe.src = embed;
                            iframe.title = title;
                            iframe.setAttribute('allow',
                                'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share'
                            );
                            iframe.setAttribute('allowfullscreen', 'true');
                            iframe.style.width = '100%';
                            iframe.style.height = '100%';
                            iframe.style.border = '0';
                            modalContainer.appendChild(iframe);

                        } else if (isDirectVideoFile(link)) {
                            var video = document.createElement('video');
                            video.src = link;
                            video.controls = true;
                            video.autoplay = true;
                            video.playsInline = true;
                            video.style.width = '100%';
                            video.style.height = '100%';
                            modalContainer.appendChild(video);

                        } else {
                            if (hintEl) hintEl.style.display = 'block';
                        }
                    } else {
                        if (hintEl) hintEl.style.display = 'block';
                    }

                    // Bootstrap 4 modal
                    if (window.jQuery) {
                        window.jQuery('#mediaVideoModal').modal('show');
                    }
                }

                // Clear player when modal closed
                if (window.jQuery) {
                    window.jQuery('#mediaVideoModal').on('hidden.bs.modal', function() {
                        clearModalPlayer();
                    });
                }

                // Copy link
                if (btnCopy) {
                    btnCopy.addEventListener('click', async function() {
                        if (!currentVideoOriginalLink) return;

                        try {
                            await navigator.clipboard.writeText(currentVideoOriginalLink);
                            btnCopy.textContent = 'Tersalin ✓';
                            setTimeout(function() {
                                btnCopy.textContent = 'Salin Link';
                            }, 1200);
                        } catch (e) {
                            var ta = document.createElement('textarea');
                            ta.value = currentVideoOriginalLink;
                            document.body.appendChild(ta);
                            ta.select();
                            try {
                                document.execCommand('copy');
                            } catch (err) {}
                            document.body.removeChild(ta);

                            btnCopy.textContent = 'Tersalin ✓';
                            setTimeout(function() {
                                btnCopy.textContent = 'Salin Link';
                            }, 1200);
                        }
                    });
                }

                function renderPage() {
                    grid.innerHTML = '';

                    if (!allMedia.length) {
                        var emptyDiv = document.createElement('div');
                        emptyDiv.className = 'col-12';
                        emptyDiv.innerHTML =
                            '<div class="alert alert-warning mb-0">Belum ada data media untuk ditampilkan.</div>';
                        grid.appendChild(emptyDiv);
                        if (paginationBox) paginationBox.style.display = 'none';
                        return;
                    }

                    totalPages = Math.max(1, Math.ceil(allMedia.length / perPage));
                    if (current > totalPages) current = totalPages;

                    var start = (current - 1) * perPage;
                    var end = start + perPage;

                    allMedia.slice(start, end).forEach(function(item, idx) {
                        var title = item.judul || item.title || item.nama || 'Media';
                        var desc = item.deskripsi || item.description || item.ringkasan || item.summary || '';

                        var typeRaw = (item.tipe || item.jenis || item.media_type || item.type || '').toString()
                            .toLowerCase();
                        var link = item.url_media || item.link || item.url || null;

                        var isVideo = false;
                        if (typeRaw === 'video') isVideo = true;
                        if (!isVideo && link) {
                            if (/youtube\.com|youtu\.be/i.test(link) || /\.(mp4|webm|ogg)$/i.test(link))
                                isVideo = true;
                        }

                        var img = item.thumbnail_url || item.cover_image || item.gambar || item.image || item
                            .thumbnail || null;

                        var ytId = null;
                        if (isVideo && link) {
                            ytId = getYouTubeId(link);
                            if (!img && ytId) img = 'https://img.youtube.com/vi/' + ytId + '/hqdefault.jpg';
                        }

                        var localIdx = (start + idx) % 8 + 1;
                        if (!img) {
                            img = placeholderBase + '/media-placeholder-' + localIdx + '.jpg';
                        } else {
                            if (!/^https?:\/\//i.test(img)) {
                                img = img.replace(/^\/+/, '');
                                img = "{{ asset('storage') }}/" + img;
                            }
                        }

                        var typeLabel = 'Gambar';
                        var badgeClass = 'media-badge image';
                        if (isVideo) {
                            typeLabel = 'Video';
                            badgeClass = 'media-badge video';
                        } else if (typeRaw.indexOf('info') !== -1 || typeRaw.indexOf('infografis') !== -1) {
                            typeLabel = 'Infografis';
                            badgeClass = 'media-badge infografis';
                        }

                        var col = document.createElement('div');
                        col.className = 'col-6 col-md-3';

                        var safeTitle = escapeHtml(title);
                        var safeDesc = escapeHtml(desc || '-');
                        var hasLink = !!(link && String(link).trim().length);

                        var html = '';
                        html +=
                            '<div class="media-item p-2" style="background:#fff; border-radius:8px; border:1px solid #eef8f6; height:100%; display:flex; flex-direction:column;">';
                        html += '<span class="' + badgeClass + '">' + typeLabel + '</span>';

                        if (isVideo && hasLink) {
                            var bgUrl = img ? img.replace(/'/g, "\\'") : '';
                            var bgStyle = bgUrl ? ' style="background-image:url(\'' + bgUrl + '\');"' : '';

                            html += '<div class="media-thumb ratio-16x9 media-thumb-video mb-2 js-open-video"' +
                                bgStyle +
                                ' data-link="' + escapeHtml(link) + '" data-title="' + safeTitle +
                                '" role="button" tabindex="0" aria-label="Putar video">';
                            html += '<div class="media-play-icon">';
                            html +=
                                '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"></path></svg>';
                            html += '</div>';
                            html += '</div>';
                        } else {
                            html += '<div class="media-thumb ratio-16x9 mb-2">';
                            if (hasLink) html += '<a href="' + link + '">';
                            html += '<img src="' + img + '" alt="' + safeTitle + '">';
                            if (hasLink) html += '</a>';
                            html += '</div>';
                        }

                        html += '<h6 class="mb-1">' + safeTitle + '</h6>';
                        html += '<p class="text-muted small mb-0" style="flex:1;">' + safeDesc + '</p>';

                        if (hasLink) {
                            if (isVideo) {
                                html +=
                                    '<div class="mt-3"><a class="media-btn js-open-video" href="#" data-link="' +
                                    escapeHtml(link) +
                                    '" data-title="' + safeTitle + '">Lihat</a></div>';
                            } else {
                                html += '<div class="mt-3"><a class="media-btn" href="' + link +
                                    '">Lihat</a></div>';
                            }
                        } else {
                            html +=
                                '<div class="mt-3"><a class="media-btn is-disabled" href="#" aria-disabled="true">Lihat</a></div>';
                        }

                        html += '</div>';

                        col.innerHTML = html;
                        grid.appendChild(col);
                    });

                    if (pageInfo) pageInfo.textContent = 'Page ' + current + ' / ' + totalPages;
                    if (prevBtn) prevBtn.disabled = current <= 1;
                    if (nextBtn) nextBtn.disabled = current >= totalPages;
                    if (paginationBox) paginationBox.style.display = totalPages > 1 ? 'flex' : 'none';
                }

                // Click open video modal (event delegation)
                grid.addEventListener('click', function(e) {
                    var opener = e.target.closest ? e.target.closest('.js-open-video') : null;
                    if (!opener) return;

                    e.preventDefault();
                    var link = opener.getAttribute('data-link');
                    var title = opener.getAttribute('data-title') || 'Video';
                    if (!link) return;

                    openVideoModal({
                        title: title,
                        link: link
                    });
                });

                // Enter key for accessibility
                grid.addEventListener('keydown', function(e) {
                    if (e.key !== 'Enter') return;
                    var opener = e.target && e.target.classList && e.target.classList.contains(
                        'js-open-video') ? e.target : null;
                    if (!opener) return;

                    e.preventDefault();
                    var link = opener.getAttribute('data-link');
                    var title = opener.getAttribute('data-title') || 'Video';
                    if (!link) return;

                    openVideoModal({
                        title: title,
                        link: link
                    });
                });

                if (prevBtn) {
                    prevBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        if (current > 1) {
                            current--;
                            renderPage();
                        }
                    });
                }

                if (nextBtn) {
                    nextBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        if (current < totalPages) {
                            current++;
                            renderPage();
                        }
                    });
                }

                // ===== init =====
                (async function init() {
                    try {
                        allMedia = await loadMediaFromApi();
                    } catch (e) {
                        console.error('Load media error:', e);
                        grid.innerHTML =
                            '<div class="col-12"><div class="alert alert-danger mb-0">Terjadi kesalahan saat memuat data media dari server.</div></div>';
                        if (paginationBox) paginationBox.style.display = 'none';
                        return;
                    }

                    // remove loading
                    if (loadingRow && loadingRow.parentNode) loadingRow.parentNode.removeChild(loadingRow);

                    renderPage();
                })();
            });
        </script>
    @endpush

@endsection
