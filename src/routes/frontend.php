<?php

use Illuminate\Support\Facades\Route;
use App\Models\TipeLayanan;
use App\Models\Lokasi;

// Root -> Beranda (homepage)
Route::view('/', 'beranda')->name('beranda');

// Static page routes (frontend-only views)
Route::view('/beranda', 'beranda');
Route::view('/faq', 'faq');
Route::view('/artikel', 'artikel');
Route::view('/media', 'media');
Route::view('/cek_data', 'cek_data');
Route::view('/kirim_masukan', 'kirim_masukan');

// Layanan (pakai data dari DB)
Route::get('/layanan', function () {
    $layanans = TipeLayanan::where('status', 1)
        ->orderBy('nama')
        ->get();

    $lokasis = Lokasi::orderBy('nama')->get();

    return view('layanan', compact('layanans', 'lokasis'));
})->name('layanan');

// Curhat (pakai data dari DB)
Route::get('/curhat', function () {
    $lokasis = Lokasi::orderBy('nama')->get();

    return view('curhat', compact('lokasis'));
})->name('curhat');

Route::view('/curhat/create', 'curhat_create')->name('curhat.create');

// Article detail (dynamic placeholder)
Route::get('/artikel/{slug}', function (string $slug) {
    // Dummy data sample
    $samples = [];
    for ($i = 1; $i <= 12; $i++) {
        $key = 'contoh-artikel-' . $i;
        $samples[$key] = [
            'title' => 'Contoh Artikel ' . $i . ': Judul Menarik',
            'image' => null, // gunakan null untuk placeholder di view
            'content' => '<p>Ini adalah paragraf pembuka untuk <strong>Contoh Artikel ' . $i . '</strong>. Konten ini hanya placeholder.</p>'
                       . '<p>Tambahkan lebih banyak paragraf atau markup HTML di sini.</p>',
            'author' => 'Tim MWHS',
            'published_at' => '2025-11-' . str_pad(($i % 28) + 1, 2, '0', STR_PAD_LEFT),
        ];
    }

    $article = $samples[$slug] ?? null;

    if ($article) {
        return view('artikel_detail', array_merge(['slug' => $slug], $article));
    }

    // Fallback jika slug tidak dikenali
    return view('artikel_detail', [
        'slug' => $slug,
        'title' => ucwords(str_replace('-', ' ', $slug)),
        'image' => null,
        'content' => '<p>Artikel dengan slug <code>' . e($slug) . '</code> belum tersedia.</p>',
        'author' => 'Tim MWHS',
        'published_at' => null,
    ]);
})->name('artikel.show');
