@extends('layouts.app')

@section('title', 'Layanan - MWHS')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/layanan.css') }}">
@endpush

@section('content')
    <div style="margin-top: 20px;"></div>
    <section class="section layanan-page">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="text-center mb-4">
                        <h2 class="layanan-hero-title mb-2">
                            Temukan Pusat Layanan Kesehatan Jiwa
                        </h2>
                        <p class="text-muted layanan-hero-subtitle">
                            Masukkan lokasi Anda di bawah ini untuk menemukan pusat layanan kesehatan jiwa
                            yang tersedia di sekitar Provinsi Jawa Timur.
                        </p>
                    </div>

                    <div class="search-filter-container">
                        <div class="search-form mb-4">
                            <div class="card border-0 layanan-card">
                                <div class="card-body layanan-card-body">
                                    <form id="layanan-search-form">
                                        <div class="row">
                                            <div class="col-12 mb-3 location-input">
                                                <div class="d-flex align-items-center location-row justify-content-between">
                                                    <div class="flex-grow-1 location-flex" style="position:relative;">
                                                        <input type="text" id="location_search"
                                                            class="form-control location-input-control"
                                                            placeholder="Masukkan / pilih lokasi Anda..." autocomplete="off"
                                                            style="height:50px;">
                                                        <input type="hidden" id="location" name="location">                         {{-- Container badge lokasi yang dipilih (multi select) --}}
                                                        <div id="selectedLocations" class="selected-locations mt-2"></div>
                                                        <div id="locationDropdown" class="location-dropdown"
                                                            style="display:none;"></div>

                                                    </div>

                                                    <div>
                                                        <div class="d-flex align-items-center" style="margin-top: -5px;">
                                                            <button id="btnCari"
                                                                class="btn btn-layanan btn-layanan-primary mr-2"
                                                                type="submit" style="height: 50px;">
                                                                <i class="icofont-search-1 mr-2"></i> Cari
                                                            </button>

                                                            <button id="btnFilter" class="btn btn-layanan btn-layanan-ghost"
                                                                type="button" aria-expanded="false"
                                                                aria-controls="filterPanel" style="height: 50px;">
                                                                <i class="icofont-filter mr-1"></i> Filter
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-2">
                                            <label class="form-label layanan-label">Cari Jenis Layanan</label>

                                            {{-- Pills: bisa multi-aktif, nanti disinkronkan ke <select id="service_type"> --}}
                                            <div class="d-flex flex-wrap" id="pillGroup">
                                                <button type="button" class="service-pill" data-value="fasilitas"
                                                    aria-pressed="false">
                                                    Fasilitas Kesehatan
                                                </button>

                                                <button type="button" class="service-pill" data-value="tenaga"
                                                    aria-pressed="false">
                                                    Tenaga Profesional
                                                </button>

                                                <button type="button" class="service-pill" data-value="lintas"
                                                    aria-pressed="false">
                                                    Dukungan Lintas Sektor
                                                </button>

                                                <button type="button" class="service-pill" data-value="komunitas"
                                                    aria-pressed="false">
                                                    Komunitas/Kelompok Peduli
                                                </button>

                                                <button type="button" class="service-pill" data-value="callcenter"
                                                    aria-pressed="false">
                                                    Call center/hotline se-Jawa Timur
                                                </button>
                                            </div>
                                        </div>

                                        <div id="filterPanel" class="mwhs-filter-panel" style="display:none;">
                                            <div class="mwhs-filter-head layanan-label">Filter Pencarian</div>

                                            <div class="mwhs-filter-body">
                                                <div class="row" id="tenaga-filters" style="display:none;">
                                                    <div class="col-md-6 mb-2">
                                                        <label class="mwhs-check">
                                                            <input type="checkbox" id="filter_verified"
                                                                name="filter_verified" value="1">
                                                            <span>Tampilkan yang terverifikasi saja</span>
                                                        </label>
                                                    </div>

                                                    <div class="col-md-6 mb-2">
                                                        <label class="mwhs-check">
                                                            <input type="checkbox" id="filter_praktik" name="filter_praktik"
                                                                value="1">
                                                            <span>Praktik Mandiri</span>
                                                        </label>
                                                    </div>
                                                </div>

                                                <hr class="mwhs-divider" id="divider-tenaga" style="display:none;">

                                                <div class="row" id="fasilitas-filters" style="display:none;">
                                                    <div class="col-md-6">
                                                        <div class="mwhs-filter-title layanan-label">Fasilitas Pelayanan
                                                            Kesehatan</div>

                                                        <label class="mwhs-check">
                                                            <input type="checkbox" id="ft_klinik" name="facility_type[]"
                                                                value="klinik">
                                                            <span>Klinik</span>
                                                        </label>

                                                        <label class="mwhs-check">
                                                            <input type="checkbox" id="ft_puskesmas"
                                                                name="facility_type[]" value="puskesmas">
                                                            <span>Puskesmas</span>
                                                        </label>

                                                        <label class="mwhs-check">
                                                            <input type="checkbox" id="ft_rs" name="facility_type[]"
                                                                value="rumah_sakit">
                                                            <span>Rumah Sakit</span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <select class="form-control" name="service_type" id="service_type"
                                            style="display:none;">
                                            <option value="">Pilih Jenis Layanan</option>
                                            <option value="fasilitas">Fasilitas Kesehatan</option>
                                            <option value="tenaga">Tenaga Profesional</option>
                                            <option value="lintas">Dukungan Lintas Sektor</option>
                                            <option value="komunitas">Komunitas/Kelompok Peduli</option>
                                            <option value="callcenter">Call Center/Hotline</option>
                                            <option value="multi">Multi Pilihan</option>
                                        </select>

                                        <div class="mt-3">
                                            <button id="btnReset" class="btn btn-link p-0 reset-link" type="button">
                                                Reset pencarian
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div id="layanan-results" class="mt-4"></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <script>
        (function() {
            var css =
                '\n.location-dropdown{position:absolute;left:0;top:calc(100% + 6px);width:100%;max-height:260px;overflow:auto;border:1px solid #e6e6e6;background:#fff;border-radius:6px;box-shadow:0 6px 18px rgba(0,0,0,0.08);z-index:1050;font-size:14px;}\n' +
                '.location-dropdown .location-item:hover{background:#f5f7fb;}\n' +
                '.selected-locations .badge{display:inline-flex;align-items:center;padding:6px 8px;border-radius:16px;}\n';
            var s = document.createElement("style");
            s.type = "text/css";
            s.appendChild(document.createTextNode(css));
            document.head.appendChild(s);
        })();

        document.addEventListener("DOMContentLoaded", function() {
            // ===================== CONFIG =====================
            // API_BASE
            const API_BASE = window.location.origin + "/api/v1";

            // ===================== DOM =====================
            // Reference element untuk jenis layanan
            var serviceSelect = document.getElementById("service_type");
            var servicePills = document.querySelectorAll(".service-pill");

            // Tombol filter dan panelnya
            var btnFilter = document.getElementById("btnFilter");
            var filterPanel = document.getElementById("filterPanel");

            // Section filter yang tampil tergantung jenis layanan aktif
            var tenagaFilters = document.getElementById("tenaga-filters");
            var dividerTenaga = document.getElementById("divider-tenaga");
            var fasilitasFilters = document.getElementById("fasilitas-filters");

            // Input lokasi
            var lokasiSearchInput = document.getElementById("location_search");
            var lokasiHidden = document.getElementById("location");

            // Form dan container hasil
            var form = document.getElementById("layanan-search-form");
            var resultsDiv = document.getElementById("layanan-results");

            // checkbox filter tenaga
            var cbVerified = document.getElementById("filter_verified");
            var cbPraktik = document.getElementById("filter_praktik");

            // checkbox filter fasilitas (3 jenis)
            var cbKlinik = document.getElementById("ft_klinik");
            var cbPusk = document.getElementById("ft_puskesmas");
            var cbRS = document.getElementById("ft_rs");

            // ===================== STATE =====================
            // autoChecked dipakai untuk menandai checkbox yang dicentang otomatis oleh sistem (bukan user)
            var autoChecked = {};

            // currentLocationMode:
            // - "id" => lokasi disimpan sebagai ID lokasis (multi select)
            // - "kab" => lokasi disimpan sebagai teks kab/kota (single) (dipakai di layanan tenaga)
            var currentLocationMode = "id"; // id | kab

            // debounce timer agar tidak memfilter tiap 1 karakter terlalu cepat
            var lokasiDebounceTimer = null;

            // selectedLocations: lokasi multi select (mode id)
            var selectedLocations = []; // [{id, text}]

            // Cache lokasi:
            // - lokasiList: array lokasi untuk dropdown
            // - lokasiMap: id->text
            // - lokasiNameToId: nama(normalize)->id
            var lokasiList = [];
            var lokasiMap = {};
            var lokasiNameToId = {};

            // Cache mapping unit fasilitas dan tipe unit
            var unitFasilitasMap = null;
            var unitTypeToIds = null;

            // Cache mapping tipe layanan (lintas/komunitas)
            var tipeLayananMap = null;

            // ===================== HELPERS =====================
            // normalize string agar pencarian tidak case sensitive
            function normalize(str) {
                return String(str || "").trim().toLowerCase();
            }

            // escape untuk mencegah XSS ketika render data ke innerHTML
            function escapeHtml(str) {
                return String(str || "")
                    .replace(/&/g, "&amp;")
                    .replace(/</g, "&lt;")
                    .replace(/>/g, "&gt;");
            }

            // Menampilkan/menyembunyikan panel filter
            function openFilterPanel(open) {
                if (!filterPanel || !btnFilter) return;
                if (open) {
                    filterPanel.style.display = "block";
                    btnFilter.setAttribute("aria-expanded", "true");
                    btnFilter.classList.add("is-open");
                } else {
                    filterPanel.style.display = "none";
                    btnFilter.setAttribute("aria-expanded", "false");
                    btnFilter.classList.remove("is-open");
                }
            }

            // Toggle panel filter via tombol Filter
            if (btnFilter) {
                btnFilter.addEventListener("click", function() {
                    var isOpen = filterPanel && filterPanel.style.display !== "none";
                    openFilterPanel(!isOpen);
                });
            }

            // Helper: ambil teks lokasi pertama yang dipilih (buat konversi mode)
            function getFirstSelectedLocationText() {
                if (selectedLocations && selectedLocations.length) return selectedLocations[0].text || "";
                return "";
            }

            // Helper: saat pindah mode kab->id, coba cocokkan teks kab ke ID lokasi
            function tryConvertKabTextToIdSelection(kabText) {
                const t = String(kabText || "").trim();
                if (!t) return false;

                const id = lokasiNameToId[normalize(t)];
                if (!id) return false;

                addSelectedLocation(id, lokasiMap[String(id)] || t);
                return true;
            }

            // Fetch JSON standar (mengharapkan response json)
            async function fetchJson(url) {
                const res = await fetch(url, {
                    headers: {
                        Accept: "application/json"
                    }
                });
                if (!res.ok) throw new Error("HTTP " + res.status);
                return await res.json();
            }

            // Fetch semua halaman paginated (maksimal maxPages untuk mencegah infinite loop)
            async function fetchAllPaginated(baseUrl, maxPages = 10) {
                let url = baseUrl;
                let all = [];
                let pageCount = 0;

                while (url && pageCount < maxPages) {
                    pageCount++;
                    const json = await fetchJson(url);

                    // Support beberapa format API: array langsung / json.data / json.data.data
                    let pageData = [];
                    if (Array.isArray(json)) pageData = json;
                    else if (Array.isArray(json.data)) pageData = json.data;
                    else if (json.data && Array.isArray(json.data.data)) pageData = json.data.data;

                    all = all.concat(pageData);

                    // Deteksi next page url dari beberapa bentuk response pagination
                    let nextUrl =
                        (json.links && (json.links.next || json.links.next_page_url) && (json.links.next || json
                            .links.next_page_url)) ||
                        json.next_page_url ||
                        (json.data && json.data.links && (json.data.links.next || json.data.links
                            .next_page_url) && (json.data.links.next || json.data.links.next_page_url)) ||
                        (json.data && json.data.next_page_url) ||
                        null;

                    url = nextUrl;
                }

                return all;
            }

            // ===================== SELECTED LOCATIONS =====================
            // Render badge lokasi yang dipilih + membuat hidden inputs location[] untuk submit multi lokasi
            function renderSelectedLocations() {
                var container = document.getElementById("selectedLocations");
                if (!container) return;
                container.innerHTML = "";

                selectedLocations.forEach(function(s) {
                    var tag = document.createElement("span");
                    tag.className = "badge badge-primary mr-1 mb-1";
                    tag.style.cursor = "default";
                    tag.style.backgroundColor = "#185A9D";
                    tag.innerHTML =
                        escapeHtml(s.text) +
                        ' <a href="#" data-id="' + s.id +
                        '" class="text-white ml-1 remove-loc" style="text-decoration:none;">&times;</a>';
                    container.appendChild(tag);
                });

                // sync hidden inputs location[] => mengikuti selectedLocations
                var existing = form.querySelectorAll('input[name="location[]"]');
                existing.forEach(function(e) {
                    e.parentNode.removeChild(e);
                });

                selectedLocations.forEach(function(s) {
                    var h = document.createElement("input");
                    h.type = "hidden";
                    h.name = "location[]";
                    h.value = s.id;
                    form.appendChild(h);
                });

                // event remove badge lokasi
                var removes = container.querySelectorAll(".remove-loc");
                removes.forEach(function(r) {
                    r.addEventListener("click", function(ev) {
                        ev.preventDefault();
                        var id = this.getAttribute("data-id");
                        selectedLocations = selectedLocations.filter(function(x) {
                            return String(x.id) !== String(id);
                        });
                        renderSelectedLocations();
                    });
                });
            }

            // Tambah lokasi ke selectedLocations (mencegah duplikat)
            function addSelectedLocation(id, text) {
                id = String(id || "").trim();
                if (!id) return;
                for (var i = 0; i < selectedLocations.length; i++) {
                    if (String(selectedLocations[i].id) === id) return;
                }
                selectedLocations.push({
                    id: id,
                    text: text || lokasiMap[id] || id
                });
                renderSelectedLocations();
                // setelah pilih lokasi, kosongkan input teks supaya user bisa tambah lokasi lain
                if (lokasiSearchInput) lokasiSearchInput.value = "";
            }

            // ===================== CUSTOM DROPDOWN =====================
            // Membuat daftar dropdown berdasarkan items hasil filter
            function renderLocationDropdown(items) {
                var dd = document.getElementById("locationDropdown");
                if (!dd) return;
                dd.innerHTML = "";

                if (!items || !items.length) {
                    dd.style.display = "none";
                    return;
                }

                // Batasi max 50
                items.slice(0, 50).forEach(function(it) {
                    var row = document.createElement("div");
                    row.className = "location-item";
                    row.style.padding = "8px 10px";
                    row.style.cursor = "pointer";
                    row.style.borderBottom = "1px solid #f1f1f1";
                    row.innerText = it.text;

                    // Klik item dropdown:
                    // - mode kab => simpan teks kab di input+hidden
                    // - mode id => tambah ke selectedLocations
                    row.addEventListener("click", function() {
                        if (currentLocationMode === "kab") {
                            lokasiSearchInput.value = it.text;
                            if (lokasiHidden) lokasiHidden.value = it.text;
                        } else {
                            addSelectedLocation(it.id, it.text);
                            if (lokasiHidden) lokasiHidden.value = "";
                        }
                        hideLocationDropdown();
                    });

                    dd.appendChild(row);
                });

                dd.style.display = "block";
            }

            function showLocationDropdown() {
                var dd = document.getElementById("locationDropdown");
                if (!dd) return;
                dd.style.display = "block";
            }

            function hideLocationDropdown() {
                var dd = document.getElementById("locationDropdown");
                if (!dd) return;
                dd.style.display = "none";
            }

            // Klik di luar dropdown menutup
            document.addEventListener("click", function(ev) {
                var dd = document.getElementById("locationDropdown");
                var container = document.querySelector(".location-flex");
                if (!dd || !container) return;
                if (container.contains(ev.target)) return;
                hideLocationDropdown();
            });

            // ===================== LOAD LOKASIS =====================
            // Mengambil list lokasi dari endpoint /lokasis (sekali saja, lalu cache)
            async function loadLokasisOnce() {
                if (lokasiList.length) return;

                const allLokasis = await fetchAllPaginated(API_BASE + "/lokasis?per_page=200", 5);

                lokasiList = [];
                lokasiMap = {};
                lokasiNameToId = {};

                allLokasis.forEach(function(item) {
                    const id = item.id;
                    const text = item.formatted_nama || item.nama || item.Nama || item.name || (
                        "Lokasi #" + id);

                    lokasiList.push({
                        id: id,
                        text: String(text)
                    });
                    lokasiMap[String(id)] = String(text);
                    // Map nama->id untuk konversi input teks menjadi ID
                    lokasiNameToId[normalize(text)] = id;
                });
            }

            // Filter dropdown berdasarkan query (prioritas startsWith lalu includes)
            function filterLokasiOptions(query) {
                var q = normalize(query || "");
                var results = [];

                if (!q) {
                    results = lokasiList.slice();
                } else {
                    var starts = [],
                        includes = [];
                    lokasiList.forEach(function(it) {
                        var key = normalize(it.text);
                        if (key.indexOf(q) === 0) starts.push(it);
                        else if (key.indexOf(q) !== -1) includes.push(it);
                    });
                    results = starts.concat(includes);
                }

                renderLocationDropdown(results);
            }

            // Sinkronisasi input lokasi ke selectedLocations (mode id) / hidden (mode kab)
            async function syncHiddenLocationFromInput() {
                if (!lokasiSearchInput || !lokasiHidden) return;
                var text = (lokasiSearchInput.value || "").trim();

                // Mode kab: hidden isi teks kab
                if (currentLocationMode === "kab") {
                    lokasiHidden.value = text;
                    return;
                }

                // Mode id: jika user mengetik lalu pilih enter/blur, coba konversi teks ke ID
                if (!text) return;

                const id = lokasiNameToId[normalize(text)];
                if (id) {
                    addSelectedLocation(id, lokasiMap[String(id)] || text);
                    // hidden dikosongkan karena mode id pakai location[] (multi)
                    lokasiHidden.value = "";
                    lokasiSearchInput.value = "";
                }
            }

            // Listener input lokasi (debounce) + focus/blur/enter
            if (lokasiSearchInput) {
                // Input mengetik: load lokasi + filter dropdown
                lokasiSearchInput.addEventListener("input", async function() {
                    if (lokasiDebounceTimer) clearTimeout(lokasiDebounceTimer);
                    var v = lokasiSearchInput.value || "";
                    lokasiDebounceTimer = setTimeout(async function() {
                        await loadLokasisOnce();
                        filterLokasiOptions(v);
                        showLocationDropdown();
                    }, 150);
                });

                // Focus: tampilkan dropdown
                lokasiSearchInput.addEventListener("focus", async function() {
                    await loadLokasisOnce();
                    filterLokasiOptions(lokasiSearchInput.value || "");
                    showLocationDropdown();
                });

                lokasiSearchInput.addEventListener("blur", function() {
                    setTimeout(function() {
                        syncHiddenLocationFromInput();
                        hideLocationDropdown();
                    }, 200);
                });

                // Enter: pilih input sebagai lokasi (kalau match), lalu tutup dropdown
                lokasiSearchInput.addEventListener("keydown", function(ev) {
                    if (ev.key === "Enter") {
                        ev.preventDefault();
                        syncHiddenLocationFromInput();
                        hideLocationDropdown();
                        return false;
                    }
                });
            }

            // Mengubah mode lokasi:
            // - preserve true: menjaga lokasi yang dipilih saat pindah mode (id<->kab)
            // - preserve false: reset semuanya
            async function setLocationMode(mode, opts) {
                opts = opts || {};
                const nextMode = mode || "id";

                // kalau mode tidak berubah: cukup pastikan lokasis sudah ter-load
                if (currentLocationMode === nextMode) {
                    await loadLokasisOnce();
                    return;
                }

                // simpan nilai sebelum pindah mode
                const prevMode = currentLocationMode;
                const prevInputText = (lokasiSearchInput ? lokasiSearchInput.value : "") || "";
                const prevHiddenVal = (lokasiHidden ? lokasiHidden.value : "") || "";
                const prevSelected = (selectedLocations || []).slice();

                currentLocationMode = nextMode;

                const preserve = opts.preserve !== false;

                // Jika tidak preserve: reset semua lokasi
                if (!preserve) {
                    if (lokasiSearchInput) lokasiSearchInput.value = "";
                    if (lokasiHidden) lokasiHidden.value = "";
                    selectedLocations = [];
                    renderSelectedLocations();
                    await loadLokasisOnce();
                    return;
                }

                // Pindah dari ID -> KAB:
                // ambil teks dari lokasi terpilih pertama dan pindahkan ke input/hidden
                if (prevMode === "id" && nextMode === "kab") {
                    const textFromSelected = prevSelected.length ? (prevSelected[0].text || "") : "";
                    const text = textFromSelected || prevInputText || prevHiddenVal || "";

                    if (lokasiSearchInput) lokasiSearchInput.value = text;
                    if (lokasiHidden) lokasiHidden.value = text;

                    // kab mode tidak menggunakan multi select id
                    selectedLocations = [];
                    renderSelectedLocations();
                }

                // Pindah dari KAB -> ID:
                // konversi teks kab menjadi id lokasi
                if (prevMode === "kab" && nextMode === "id") {
                    const kabText = prevInputText || prevHiddenVal || "";

                    selectedLocations = [];
                    renderSelectedLocations();

                    await loadLokasisOnce();

                    const ok = tryConvertKabTextToIdSelection(kabText);

                    // Jika match: input dikosongkan
                    // Jika tidak match: biarkan input tetap (user bisa pilih manual)
                    if (lokasiSearchInput) lokasiSearchInput.value = ok ? "" : kabText;
                    if (lokasiHidden) lokasiHidden.value = ""; // id mode pakai location[] hidden
                }

                await loadLokasisOnce();
            }

            // ===================== UNIT FASILITAS MAP =====================
            // Mengambil data unit fasilitas untuk mapping unit_fasilitas_id -> nama
            // mengelompokkan ID unit berdasarkan kategori (klinik/puskesmas/rumah_sakit)
            async function getUnitFasilitasMapAndTypeIds() {
                if (unitFasilitasMap && unitTypeToIds) return {
                    map: unitFasilitasMap,
                    typeIds: unitTypeToIds
                };

                unitFasilitasMap = {};
                unitTypeToIds = {
                    klinik: [],
                    puskesmas: [],
                    rumah_sakit: []
                };

                const allUnits = await fetchAllPaginated(API_BASE + "/unit-fasilitas?per_page=200", 5);

                allUnits.forEach(function(u) {
                    const id = String(u.id);
                    const nama = String(u.nama || u.nama_unit || u.name || "").trim();
                    unitFasilitasMap[id] = nama;

                    // Penentuan kategori unit berdasarkan nama unit (heuristik string)
                    const n = normalize(nama);
                    if (n.includes("klinik")) unitTypeToIds.klinik.push(id);
                    if (n.includes("puskesmas")) unitTypeToIds.puskesmas.push(id);
                    if (n.includes("rumah sakit") || n.includes("rumahsakit") || n === "rs")
                        unitTypeToIds.rumah_sakit.push(id);
                });

                return {
                    map: unitFasilitasMap,
                    typeIds: unitTypeToIds
                };
            }

            // ===================== TIPE LAYANAN MAP (lintas/komunitas) =====================
            // Mapping tipe_layanan_id -> nama tipe layanan
            async function getTipeLayananMap() {
                if (tipeLayananMap) return tipeLayananMap;
                tipeLayananMap = {};

                const list = await fetchAllPaginated(API_BASE + "/tipe-layanans?per_page=200", 5);
                list.forEach(function(t) {
                    const id = String(t.id);
                    const nama = t.nama || t.name || ("Tipe #" + id);
                    tipeLayananMap[id] = String(nama);
                });

                return tipeLayananMap;
            }

            // ===================== UI FILTER SHOW/HIDE PER PILLS =====================
            // Ambil pill yang sedang aktif
            function getActivePillValues() {
                return Array.from(servicePills)
                    .filter(p => p.classList.contains("active"))
                    .map(p => p.getAttribute("data-value"));
            }

            // Set nilai select tersembunyi berdasarkan pill aktif:
            // - 1 pill => val = pill itu
            // - >1 pill => val = "multi"
            // - 0 pill => val = ""
            function setServiceTypeByActivePills() {
                var active = getActivePillValues();
                if (!serviceSelect) return;
                if (active.length === 1) serviceSelect.value = active[0];
                else if (active.length > 1) serviceSelect.value = "multi";
                else serviceSelect.value = "";
            }

            // Menampilkan panel filter yang sesuai layanan aktif
            function showFiltersByActivePills() {
                var active = getActivePillValues();

                tenagaFilters.style.display = "none";
                dividerTenaga.style.display = "none";
                fasilitasFilters.style.display = "none";

                if (active.includes("fasilitas")) fasilitasFilters.style.display = "flex";
                if (active.includes("tenaga")) {
                    tenagaFilters.style.display = "flex";
                    dividerTenaga.style.display = "block";
                }
            }

            // Auto-check beberapa checkbox saat pill dipilih
            function applyAutoChecksFromActivePills() {
                var active = getActivePillValues();

                function applyAuto(el, should) {
                    if (!el) return;
                    var id = el.id || null;
                    if (should) {
                        if (!el.checked) {
                            el.checked = true;
                            if (id) autoChecked[id] = true;
                        }
                    } else {
                        if (id && autoChecked[id]) {
                            el.checked = false;
                            delete autoChecked[id];
                        }
                    }
                }

                // Jika fasilitas dipilih, centang "klinik" default
                applyAuto(cbKlinik, active.includes("fasilitas"));
                // Jika tenaga dipilih, centang "praktik mandiri" default
                applyAuto(cbPraktik, active.includes("tenaga"));
            }

            // Update mode lokasi berdasarkan layanan:
            // - Tenaga => kab (string)
            // - Selain itu => id (multi id)
            async function updateLocationModeFromActivePills() {
                var active = getActivePillValues();
                var desiredMode = active.includes("tenaga") ? "kab" : "id";

                // preserve lokasi ketika pindah mode
                await setLocationMode(desiredMode, {
                    preserve: true
                });
            }

            // Event klik pill: toggle active, set select, buka panel filter, auto-check, show filters, update mode lokasi
            if (servicePills && servicePills.length) {
                servicePills.forEach(function(pill) {
                    pill.addEventListener("click", async function() {
                        this.classList.toggle("active");
                        this.setAttribute("aria-pressed", this.classList.contains("active") ?
                            "true" : "false");

                        setServiceTypeByActivePills();
                        openFilterPanel(true);

                        applyAutoChecksFromActivePills();
                        showFiltersByActivePills();
                        await updateLocationModeFromActivePills();
                    });
                });
            }

            // ===================== RENDER HELPERS =====================
            // Header hasil pencarian per jenis layanan
            function renderResultsHeader(serviceText) {
                return '<h5 class="mb-2" style="color:#185a9d;">Hasil Pencarian ' + escapeHtml(serviceText || "") +
                    '</h5>';
            }

            // Helper untuk membuat baris label:value pada card
            function cardRow(label, value) {
                return '<p class="mb-1"><strong>' + escapeHtml(label) + ":</strong> " + escapeHtml(value || "-") +
                    "</p>";
            }

            // ===================== SEARCH FUNCTIONS =====================
            // Tiap fungsi search mengambil data dari endpoint masing-masing, lalu filter berdasarkan lokasi & checkbox.

            // Cari fasilitas kesehatan berdasarkan lokasi_id dan filter unit (klinik/puskesmas/rs)
            async function searchFasilitasKesehatans(lokasiIds, serviceText) {
                resultsDiv.innerHTML =
                    '<div class="alert alert-info">Memuat hasil fasilitas kesehatan...</div>';

                try {
                    await loadLokasisOnce();

                    const unitData = await getUnitFasilitasMapAndTypeIds();
                    const unitMap = unitData.map;
                    const typeIds = unitData.typeIds;

                    // Build allowed unit ids berdasarkan checkbox
                    let allowedUnitIds = [];
                    if (cbKlinik && cbKlinik.checked) allowedUnitIds = allowedUnitIds.concat(typeIds.klinik);
                    if (cbPusk && cbPusk.checked) allowedUnitIds = allowedUnitIds.concat(typeIds.puskesmas);
                    if (cbRS && cbRS.checked) allowedUnitIds = allowedUnitIds.concat(typeIds.rumah_sakit);
                    allowedUnitIds = Array.from(new Set(allowedUnitIds));

                    // Fetch data fasilitas kesehatan
                    let list = await fetchAllPaginated(API_BASE + "/fasilitas-kesehatans?per_page=200", 5);

                    // Filter berdasarkan lokasi multi (array) atau single
                    if (Array.isArray(lokasiIds) && lokasiIds.length) {
                        const setIds = lokasiIds.map(String);
                        list = list.filter(it => setIds.includes(String(it.lokasi_id || "")));
                    } else if (lokasiIds) {
                        list = list.filter(it => String(it.lokasi_id || "") === String(lokasiIds));
                    }

                    // Filter unit fasilitas
                    if (allowedUnitIds.length) {
                        const setUnits = allowedUnitIds.map(String);
                        list = list.filter(it => setUnits.includes(String(it.unit_fasilitas_id || "")));
                    }

                    if (!list.length) {
                        resultsDiv.innerHTML =
                            '<div class="alert alert-warning">Tidak ditemukan fasilitas kesehatan yang sesuai.</div>';
                        return;
                    }

                    let html = renderResultsHeader(serviceText || "Fasilitas Kesehatan");

                    // Render hasil dalam bentuk card
                    list.forEach(function(item) {
                        var namaFasyankes = item.nama_fasyankes || ("Fasyankes #" + (item.id || ""));
                        var unitId = String(item.unit_fasilitas_id || "");
                        var unitNama = unitMap[unitId] || ("Unit #" + unitId);

                        var lokasiIdItem = String(item.lokasi_id || "");
                        var lokasiNama = lokasiMap[lokasiIdItem] || ("Lokasi #" + lokasiIdItem);

                        html += '<div class="card mb-2"><div class="card-body">' +
                            cardRow("Nama Fasyankes", namaFasyankes) +
                            cardRow("Unit Fasilitas", unitNama) +
                            cardRow("Lokasi", lokasiNama) +
                            "</div></div>";
                    });

                    resultsDiv.innerHTML = html;
                } catch (e) {
                    console.error(e);
                    resultsDiv.innerHTML =
                        '<div class="alert alert-danger">Gagal memuat data fasilitas kesehatan.</div>';
                }
            }

            // Cari tenaga profesional berdasarkan namaKab + filter verified & praktik
            async function searchTenagaProfesional(namaKab, serviceText) {
                resultsDiv.innerHTML = '<div class="alert alert-info">Memuat hasil tenaga profesional...</div>';

                try {
                    const params = new URLSearchParams();
                    params.set("per_page", "100");

                    // Filter by kab/kota (mode kab)
                    if (namaKab) params.set("nama_kab", namaKab);
                    // Filter verified
                    if (cbVerified && cbVerified.checked) params.set("status_verifikasi", "true");
                    // Filter praktik mandiri
                    if (cbPraktik && cbPraktik.checked) params.set("tipe_fasyankes", "Praktek Nakes Mandiri");

                    const json = await fetchJson(API_BASE + "/tenaga-kesehatan-jiwas?" + params.toString());
                    const list = Array.isArray(json.data) ? json.data : [];

                    if (!list.length) {
                        resultsDiv.innerHTML =
                            '<div class="alert alert-warning">Tidak ditemukan tenaga profesional yang sesuai.</div>';
                        return;
                    }

                    let html = renderResultsHeader(serviceText || "Tenaga Profesional");

                    list.forEach(function(item) {
                        var nama = item.nama_lengkap || ("Tenaga #" + (item.id || ""));
                        var fasyankes = item.nama_fasyankes || "-";
                        var tipe = item.tipe_fasyankes || "-";
                        var kab = item.nama_kab_label || item.nama_kab || "-";

                        html += '<div class="card mb-2"><div class="card-body">' +
                            cardRow("Nama Tenaga", nama) +
                            cardRow("Nama Fasyankes", fasyankes) +
                            cardRow("Tipe Fasyankes", tipe) +
                            cardRow("Kab/Kota", kab) +
                            "</div></div>";
                    });

                    resultsDiv.innerHTML = html;
                } catch (e) {
                    console.error(e);
                    resultsDiv.innerHTML =
                        '<div class="alert alert-danger">Gagal memuat data tenaga kesehatan jiwa.</div>';
                }
            }

            // ===== LINTAS SEKTOR =====
            async function searchLintasSektor(lokasiIds, serviceText) {
                resultsDiv.innerHTML =
                    '<div class="alert alert-info">Memuat hasil dukungan lintas sektor...</div>';

                try {
                    await loadLokasisOnce();
                    const tipeMap = await getTipeLayananMap();

                    let list = await fetchAllPaginated(API_BASE + "/layanan-lintas-sektors?per_page=200", 5);

                    // Filter lokasi
                    if (Array.isArray(lokasiIds) && lokasiIds.length) {
                        const setIds = lokasiIds.map(String);
                        list = list.filter(it => setIds.includes(String(it.lokasi_id || "")));
                    } else if (lokasiIds) {
                        list = list.filter(it => String(it.lokasi_id || "") === String(lokasiIds));
                    }

                    if (!list.length) {
                        resultsDiv.innerHTML =
                            '<div class="alert alert-warning">Tidak ditemukan layanan lintas sektor.</div>';
                        return;
                    }

                    let html = renderResultsHeader(serviceText || "Dukungan Lintas Sektor");

                    list.forEach(function(item) {
                        var nama = item.nama || "Tanpa Nama";
                        var lid = String(item.lokasi_id || "");
                        var lokasiNama = lokasiMap[lid] || ("Lokasi #" + lid);

                        var tid = String(item.tipe_layanan_id || "");
                        var tipeNama = tipeMap[tid] || ("Tipe #" + tid);

                        html += '<div class="card mb-2"><div class="card-body">' +
                            cardRow("Nama", nama) +
                            cardRow("Tipe Layanan", tipeNama) +
                            cardRow("Lokasi", lokasiNama) +
                            "</div></div>";
                    });

                    resultsDiv.innerHTML = html;
                } catch (e) {
                    console.error(e);
                    resultsDiv.innerHTML =
                        '<div class="alert alert-danger">Gagal memuat data lintas sektor.</div>';
                }
            }

            // ===== KOMUNITAS =====
            async function searchKomunitas(lokasiIds, serviceText) {
                resultsDiv.innerHTML =
                    '<div class="alert alert-info">Memuat hasil komunitas/kelompok peduli...</div>';

                try {
                    await loadLokasisOnce();
                    const tipeMap = await getTipeLayananMap();

                    let list = await fetchAllPaginated(API_BASE + "/komunitas?per_page=200", 5);

                    // Filter lokasi
                    if (Array.isArray(lokasiIds) && lokasiIds.length) {
                        const setIds = lokasiIds.map(String);
                        list = list.filter(it => setIds.includes(String(it.lokasi_id || "")));
                    } else if (lokasiIds) {
                        list = list.filter(it => String(it.lokasi_id || "") === String(lokasiIds));
                    }

                    if (!list.length) {
                        resultsDiv.innerHTML =
                            '<div class="alert alert-warning">Tidak ditemukan data komunitas.</div>';
                        return;
                    }

                    let html = renderResultsHeader(serviceText || "Komunitas/Kelompok Peduli");

                    list.forEach(function(item) {
                        var nama = item.nama || "Tanpa Nama";
                        var lid = String(item.lokasi_id || "");
                        var lokasiNama = lokasiMap[lid] || ("Lokasi #" + lid);

                        var tid = String(item.tipe_layanan_id || "");
                        var tipeNama = tipeMap[tid] || ("Tipe #" + tid);

                        html += '<div class="card mb-2"><div class="card-body">' +
                            cardRow("Nama", nama) +
                            cardRow("Tipe Layanan", tipeNama) +
                            cardRow("Lokasi", lokasiNama) +
                            "</div></div>";
                    });

                    resultsDiv.innerHTML = html;
                } catch (e) {
                    console.error(e);
                    resultsDiv.innerHTML = '<div class="alert alert-danger">Gagal memuat data komunitas.</div>';
                }
            }

            // ===== HOTLINE =====
            async function searchHotlines(lokasiIds, serviceText) {
                resultsDiv.innerHTML =
                    '<div class="alert alert-info">Memuat hasil call center/hotline...</div>';

                try {
                    await loadLokasisOnce();
                    let list = await fetchAllPaginated(API_BASE + "/hotlines?per_page=200", 5);

                    // Filter lokasi
                    if (Array.isArray(lokasiIds) && lokasiIds.length) {
                        const setIds = lokasiIds.map(String);
                        list = list.filter(it => setIds.includes(String(it.lokasi_id || "")));
                    } else if (lokasiIds) {
                        list = list.filter(it => String(it.lokasi_id || "") === String(lokasiIds));
                    }

                    if (!list.length) {
                        resultsDiv.innerHTML =
                            '<div class="alert alert-warning">Tidak ditemukan data hotline.</div>';
                        return;
                    }

                    let html = renderResultsHeader(serviceText || "Call Center/Hotline");

                    list.forEach(function(item) {
                        var nama = item.nama || "Tanpa Nama";
                        var nomor = item.nomor || item.no_telp || item.telepon || "-";

                        var lid = String(item.lokasi_id || "");
                        var lokasiNama = lokasiMap[lid] || ("Lokasi #" + lid);

                        html += '<div class="card mb-2"><div class="card-body">' +
                            cardRow("Nama", nama) +
                            cardRow("Nomor", nomor) +
                            cardRow("Lokasi", lokasiNama) +
                            "</div></div>";
                    });

                    resultsDiv.innerHTML = html;
                } catch (e) {
                    console.error(e);
                    resultsDiv.innerHTML = '<div class="alert alert-danger">Gagal memuat data hotline.</div>';
                }
            }

            // ===================== SUBMIT (multi layanan & multi lokasi) =====================
            if (form) {
                form.addEventListener("submit", async function(e) {
                    // Mencegah submit default, karena pencarian dilakukan via JS
                    e.preventDefault();

                    // Pastikan lokasi sudah ter-load dan input tersinkron
                    await loadLokasisOnce();
                    await syncHiddenLocationFromInput();

                    var val = serviceSelect.value;

                    // locationVal:
                    // - mode kab => string kab/kota (lokasiHidden.value)
                    // - mode id => array id dari selectedLocations
                    var locationVal = "";
                    if (currentLocationMode === "kab") {
                        locationVal = (lokasiHidden ? lokasiHidden.value : "").trim();
                    } else {
                        if (selectedLocations && selectedLocations.length) {
                            locationVal = selectedLocations.map(s => s.id);
                        } else {
                            locationVal = "";
                        }
                    }

                    // MULTI layanan: jalankan beberapa search lalu gabungkan hasil html
                    if (val === "multi") {
                        var active = getActivePillValues();
                        resultsDiv.innerHTML =
                            '<div class="alert alert-info">Memuat hasil pencarian...</div>';
                        var parts = [];

                        for (let i = 0; i < active.length; i++) {
                            const v = active[i];

                            if (v === "fasilitas") {
                                await searchFasilitasKesehatans(locationVal, "Fasilitas Kesehatan");
                                parts.push(resultsDiv.innerHTML);
                            }
                            if (v === "tenaga") {
                                // Tenaga selalu pakai string kab dari hidden
                                const kab = (lokasiHidden ? lokasiHidden.value : "").trim();
                                await searchTenagaProfesional(kab, "Tenaga Profesional");
                                parts.push(resultsDiv.innerHTML);
                            }
                            if (v === "lintas") {
                                await searchLintasSektor(locationVal, "Dukungan Lintas Sektor");
                                parts.push(resultsDiv.innerHTML);
                            }
                            if (v === "komunitas") {
                                await searchKomunitas(locationVal, "Komunitas/Kelompok Peduli");
                                parts.push(resultsDiv.innerHTML);
                            }
                            if (v === "callcenter") {
                                await searchHotlines(locationVal, "Call Center/Hotline");
                                parts.push(resultsDiv.innerHTML);
                            }
                        }

                        resultsDiv.innerHTML = parts.join('<div style="height:10px;"></div>');
                        return;
                    }

                    // SINGLE layanan: panggil fungsi sesuai select
                    if (val === "fasilitas") return await searchFasilitasKesehatans(locationVal,
                        "Fasilitas Kesehatan");
                    if (val === "tenaga") return await searchTenagaProfesional((lokasiHidden ?
                        lokasiHidden.value : "").trim(), "Tenaga Profesional");
                    if (val === "lintas") return await searchLintasSektor(locationVal,
                        "Dukungan Lintas Sektor");
                    if (val === "komunitas") return await searchKomunitas(locationVal,
                        "Komunitas/Kelompok Peduli");
                    if (val === "callcenter") return await searchHotlines(locationVal,
                        "Call Center/Hotline");

                    // Jika belum pilih layanan
                    resultsDiv.innerHTML =
                        '<div class="alert alert-info">Silakan pilih jenis layanan terlebih dahulu.</div>';
                });

                // RESET: bersihkan state form + pill + filter + lokasi + hasil
                var resetBtn = document.getElementById('btnReset');
                if (resetBtn) {
                    resetBtn.addEventListener('click', function() {
                        form.reset();
                        resultsDiv.innerHTML = '';

                        // matikan semua pill
                        servicePills.forEach(function(p) {
                            p.classList.remove('active');
                            p.setAttribute('aria-pressed', 'false');
                        });

                        // reset select hidden + input lokasi
                        if (serviceSelect) serviceSelect.value = '';
                        if (lokasiSearchInput) lokasiSearchInput.value = '';
                        if (lokasiHidden) lokasiHidden.value = '';

                        // hapus selectedLocations
                        selectedLocations = [];
                        renderSelectedLocations();

                        // sembunyikan filter bagian tenaga & fasilitas
                        tenagaFilters.style.display = 'none';
                        dividerTenaga.style.display = 'none';
                        fasilitasFilters.style.display = 'none';

                        // tutup panel filter dan kembalikan mode lokasi ke ID
                        openFilterPanel(false);
                        setLocationMode('id');
                    });
                }
            }
        });
    </script>

@endsection
