<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
// Halaman Beranda
Route::get('/', function () {
return view('beranda');
})->name('beranda');
// Halaman Login
Route::get('/login', function () {
return view('login');
})->name('login');
// Proses Login
Route::post('/login', function (Request $request) {
$username = $request->input('username');
$password = $request->input('password');
if ($username === 'admin' && $password === '12345') {
return redirect()->route('produk');
} else {
return back()->with('error', 'Username atau Password salah!');
}
})->name('login.process');
// Halaman Produk Penjualan
Route::get('/produk', function () {
$produk = [
    ['id' => 1, 'nama' => 'Headset Gaming RGB', 'harga' => 'Rp 450.000', 'foto' => 'images/headset.jpeg', 'deskripsi' => 'Headset gaming dengan lampu RGB dan suara bass yang powerful.'],
    ['id' => 2, 'nama' => 'Keyboard Mechanical', 'harga' => 'Rp 720.000', 'foto' => 'images/keyboard.jpeg', 'deskripsi' => 'Keyboard mechanical dengan switch biru dan lampu backlight.'],
    ['id' => 3, 'nama' => 'Smartwatch FitX', 'harga' => 'Rp 1.250.000', 'foto' => 'images/smartwatch.jpeg', 'deskripsi' => 'Smartwatch dengan sensor detak jantung dan notifikasi WhatsApp.'],
    ['id' => 4, 'nama' => 'Speaker Bluetooth Mini', 'harga' => 'Rp 390.000', 'foto' => 'images/speaker.jpeg', 'deskripsi' => 'Speaker portabel dengan suara jernih dan baterai tahan lama.'],
];

return view('produk', compact('produk'));
})->name('produk');
// Halaman Detail Pembelian
Route::get('/produk/{id}', function ($id) {
$produk = [
    ['id' => 1, 'nama' => 'Headset Gaming RGB', 'harga' => 'Rp 450.000', 'foto' => 'images/headset.jpeg', 'deskripsi' => 'Headset gaming dengan lampu RGB dan suara bass yang powerful.'],
    ['id' => 2, 'nama' => 'Keyboard', 'harga' => 'Rp 720.000', 'foto' => 'images/keyboard.jpeg', 'deskripsi' => 'Keyboard mechanical dengan switch biru dan lampu backlight.'],
    ['id' => 3, 'nama' => 'Smartwatch', 'harga' => 'Rp 1.250.000', 'foto' => 'images/smartwatch.jpeg', 'deskripsi' => 'Smartwatch dengan sensor detak jantung dan notifikasi WhatsApp.'],
    ['id' => 4, 'nama' => 'Speaker Bluetooth Mini', 'harga' => 'Rp 390.000', 'foto' => 'images/speaker.jpeg', 'deskripsi' => 'Speaker portabel dengan suara jernih dan baterai tahan lama.'],
];
// Pastikan ID valid
if (!array_key_exists($id, $produk)) {
abort(404, 'Produk tidak ditemukan');
}
$detail = $produk[$id];
return view('detail', compact('detail'));
})->name('produk.detail');
// Logout
Route::get('/logout', function () {
return redirect()->route('beranda');
})->name('logout');