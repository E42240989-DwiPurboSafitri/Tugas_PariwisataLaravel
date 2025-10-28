@extends('layouts.app')
@section('title','Selamat Datang')
@section('content')
  <div class="card">
    <h1 class="title">Selamat Datang 👋</h1>
    <p class="lead">Pilih destinasi wisata lalu lanjutkan ke pemesanan.</p>

    <div class="grid">
      <a class="option" href="{{ url('/tiket/Papuma/20000') }}">
        <span><strong>Papuma</strong></span><span class="chip">Rp 20.000</span>
      </a>
      <a class="option" href="{{ url('/tiket/WatuUlo/15000') }}">
        <span><strong>Watu Ulo</strong></span><span class="chip">Rp 15.000</span>
      </a>
      <a class="option" href="{{ url('/tiket/PancerPuger/10000') }}">
        <span><strong>Pancer Puger</strong></span><span class="chip">Rp 10.000</span>
      </a>
    </div>

    <div class="divider"></div>
    <p class="note">Atau akses langsung: <code>/tiket/&lt;tempat&gt;/&lt;harga&gt;</code></p>
  </div>
@endsection
