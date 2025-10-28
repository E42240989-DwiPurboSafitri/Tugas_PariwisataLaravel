<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Tiket Wisata</title>
<!-- Tailwind CDN untuk cepat (bisa diganti build Laravel Mix/Vite) -->
<script src="https://cdn.tailwindcss.com"></script>
<style>
/* Nuansa UI meniru referensi: latar biru muda + kartu putih membulat */
body { background: #dfeafb; }
.card-3d-shadow { box-shadow: 0 20px 40px rgba(31,41,55,.15); }
.soft { filter: drop-shadow(0 10px 20px rgba(99,102,241,.25)); }
.blob { background: linear-gradient(135deg, #7c3aed 0%, #6366f1 100%); }
</style>
</head>
<body class="min-h-screen flex items-center justify-center py-10">
<div class="w-full max-w-6xl bg-white rounded-3xl overflow-hidden card-3d-shadow">
<div class="grid md:grid-cols-2">
<!-- Kiri: Konten utama -->
<div class="p-8 md:p-12">
<div class="flex items-center gap-2 mb-8">
<div class="h-8 w-8 rounded-lg blob"></div>
<span class="font-semibold tracking-wide text-gray-700">Dwi Travel</span>
</div>
@yield('content')
</div>
<!-- Kanan: Ilustrasi -->
<div class="relative bg-indigo-500/10 p-6 md:p-10">
<div class="absolute -top-10 -right-10 h-64 w-64 rounded-full blob opacity-70 soft"></div>
<div class="absolute bottom-6 right-6 h-40 w-40 rounded-2xl bg-white/70 backdrop-blur"></div>
<div class="relative z-10 h-full flex items-center justify-center">
<div class="text-center">
<div class="mx-auto w-60 h-60 rounded-full bg-white flex items-center justify-center soft">
<span class="text-7xl">🛹</span>
</div>
<p class="mt-6 text-gray-600 max-w-xs">
Temukan destinasi favoritmu dan lihat detail tiket dengan sekali klik.
</p>
</div>
</div>
</div>
</div>
</div>
</body>
</html>