@extends('layouts.app')


@section('content')
<a href="{{ url('/') }}" class="inline-flex items-center text-sm text-indigo-600 hover:underline">← Kembali</a>


<div class="mt-4 flex items-start gap-6">
<!-- <img src="{{ $item['img'] }}" alt="{{ $item['name'] }}" class="w-36 h-36 object-cover rounded-2xl"> -->
<div>
<h1 class="text-3xl font-bold text-gray-900">Tempat Wisata: {{ $item['name'] }}</h1>
<p class="mt-1 text-gray-600">{{ $item['kota'] }}</p>
<p class="mt-4 text-gray-700 max-w-prose">{{ $item['desc'] }}</p>


<div class="mt-6 p-4 rounded-2xl bg-indigo-50 text-indigo-900 inline-block">
<span class="font-semibold">Harga Tiket:</span>
Rp {{ number_format($item['price'], 0, ',', '.') }}
</div>
</div>
</div>


<div class="mt-8 text-gray-500 text-sm">
<!-- <div>Format URL: <code>/tiket/{tempat}/{harga}</code></div>
<div>URL saat ini: <code>/tiket/{{ $item['slug'] }}/{{ $item['price'] }}</code></div> -->
</div>
@endsection