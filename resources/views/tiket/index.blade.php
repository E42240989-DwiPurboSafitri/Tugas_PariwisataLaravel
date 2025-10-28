@extends('layouts.app')


@section('content')
<h1 class="text-4xl font-bold text-gray-900">Jelajah Wisata</h1>
<p class="mt-3 text-gray-600">Klik nama wisata untuk melihat detail dan harga tiket.</p>


<div class="mt-8 space-y-4">
@foreach ($wisata as $item)
<a href="{{ url('/tiket/'.$item['slug'].'/'.$item['price']) }}"
class="block p-5 rounded-2xl border border-gray-200 hover:border-indigo-400 hover:bg-indigo-50 transition">
<div class="flex items-center justify-between">
<div>
<div class="text-lg font-semibold text-gray-800">{{ $item['name'] }}</div>
<div class="text-sm text-gray-500">{{ $item['kota'] }}</div>
</div>
<div class="text-sm text-indigo-500 font-medium">Lihat detail →</div>
</div>
</a>
@endforeach
</div>


<div class="mt-10 text-sm text-gray-500">
<!-- <div class="font-semibold mb-1">Contoh akses (sesuai deskripsi tugas):</div>
<code class="block">/tiket/Papuma/20000</code>
<code class="block">/tiket/WatuUlo/15000</code> -->
</div>
@endsection