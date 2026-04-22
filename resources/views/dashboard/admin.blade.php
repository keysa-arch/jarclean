@extends('adminlte::page')

@section('title', 'Admin Dashboard')

@section('content_header')@stop

@section('css')
<style>
  body {
    background: #f6f7fb;
  }

  .card-modern {
    border: none;
    border-radius: 16px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.05);
    transition: 0.2s;
  }

  .card-modern:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 24px rgba(0,0,0,0.08);
  }

  .icon-box {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
  }

  .menu-card {
    border-radius: 14px;
    transition: 0.2s;
  }

  .menu-card:hover {
    transform: translateY(-2px);
    background: #fafafa;
  }

  .title {
    font-weight: 600;
    letter-spacing: 0.3px;
  }

  .subtitle {
    font-size: 12px;
    color: #888;
  }
</style>
@stop

@section('content')
<div class="py-3">

  {{-- HEADER --}}
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="title mb-1">Dashboard Admin</h4>
      <span class="subtitle">Monitoring sistem laundry</span>
    </div>
    <small class="text-muted">
      {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMM YYYY') }}
    </small>
  </div>

  {{-- STAT --}}
  <div class="row g-3 mb-4">
    <div class="col-md-6">
      <div class="card-modern p-3 bg-white">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="icon-box" style="background:#EAF3DE">
            <i class="fas fa-file-alt" style="color:#639922"></i>
          </div>
        </div>

        <div style="font-size:26px;font-weight:600">
          {{ number_format(\App\Models\Transaksi::count()) }}
        </div>

        <div class="subtitle mb-2">Total Transaksi</div>

        <div style="height:4px;background:#eee;border-radius:10px">
          <div style="width:60%;height:100%;background:#639922;border-radius:10px"></div>
        </div>
      </div>
    </div>
  </div>

  {{-- MENU --}}
  <div class="mb-3 d-flex align-items-center gap-2">
    <span class="subtitle text-uppercase">Menu Navigasi</span>
    <hr class="flex-grow-1">
  </div>

  <div class="row g-3">
    @foreach([
      ['route' => 'transaksi.index', 'title' => 'Transaksi', 'sub' => 'Kelola data transaksi', 'color' => '#639922', 'icon' => 'fa-file-alt'],
      ['route' => 'laporan.index', 'title' => 'Laporan', 'sub' => 'Rekap keuangan', 'color' => '#5F5E5A', 'icon' => 'fa-chart-bar'],
      ['route' => 'service.index', 'title' => 'Service', 'sub' => 'Jenis layanan', 'color' => '#185FA5', 'icon' => 'fa-concierge-bell'],
    ] as $m)
    <div class="col-md-4 col-6">
      <a href="{{ route($m['route']) }}" class="text-decoration-none">
        <div class="menu-card card-modern p-3 bg-white">
          <div class="d-flex align-items-center gap-3">
            <div class="icon-box" style="background:{{ $m['color'] }}20">
              <i class="fas {{ $m['icon'] }}" style="color:{{ $m['color'] }}"></i>
            </div>
            <div>
              <div style="font-weight:600">{{ $m['title'] }}</div>
              <div class="subtitle">{{ $m['sub'] }}</div>
            </div>
          </div>
        </div>
      </a>
    </div>
    @endforeach
  </div>

</div>
@stop