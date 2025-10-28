<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes (tanpa controller)
|--------------------------------------------------------------------------
| Materi belum membahas controller, jadi seluruh logika dipindahkan
| ke route closure.
*/


// Data dummy – ganti ke DB kapan pun dibutuhkan
function wisataData(): array {
return [
[
'name' => 'Pantai Papuma',
'slug' => 'papuma',
'kota' => 'Jember, Jawa Timur',
'price' => 20000,
'desc' => 'Pantai pasir putih dengan tebing karang ikonik. Cocok untuk sunrise.',
'img' => 'https://images.unsplash.com/photo-1526779259212-939e64788e3c?q=80&w=1600&auto=format&fit=crop'
],
[
'name' => 'Watu Ulo',
'slug' => 'watuulo',
'kota' => 'Jember, Jawa Timur',
'price' => 15000,
'desc' => 'Garis batuan memanjang seperti ular di bibir pantai.',
'img' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?q=80&w=1600&auto=format&fit=crop'
],
[
'name' => 'Air Terjun Tancak',
'slug' => 'tancak',
'kota' => 'Bondowoso, Jawa Timur',
'price' => 10000,
'desc' => 'Air terjun tinggi dengan suasana sejuk dan rindang.',
'img' => 'https://images.unsplash.com/photo-1502082553048-f009c37129b9?q=80&w=1600&auto=format&fit=crop'
],
];
}


// Halaman utama: daftar wisata (tanpa harga)
Route::get('/', function () {
$wisata = collect(wisataData());
return view('tiket.index', compact('wisata'));
});


// Detail sesuai format tugas: /tiket/{tempat}/{harga}
Route::get('/tiket/{tempat}/{harga}', function (string $tempat, int $harga) {
$item = collect(wisataData())->firstWhere('slug', $tempat);
abort_if(!$item, 404);


// Validasi agar harga di URL sesuai data; jika tidak, redirect ke URL yang benar
if ((int)$item['price'] !== (int)$harga) {
return redirect("/tiket/{$item['slug']}/{$item['price']}");
}


return view('tiket.show', ['item' => $item]);
})->where(['harga' => '[0-9]+']);


?>