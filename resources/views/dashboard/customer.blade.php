@extends('adminlte::page')

@section('title', 'Dashboard Customer')

@section('css')
<style>
  body {
    background: #f5f7fb;
  }

  .card-modern {
    border: none;
    border-radius: 16px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.05);
  }

  .btn-primary-soft {
    background: #4F46E5;
    color: #fff;
    border-radius: 10px;
    font-size: 13px;
    padding: 8px 16px;
    border: none;
  }

  .btn-primary-soft:hover {
    background: #4338CA;
  }

  .badge-status {
    padding: 5px 10px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 500;
  }

  .status-process { background:#FEF3C7; color:#92400E; }
  .status-done { background:#D1FAE5; color:#065F46; }
  .status-taken { background:#E0E7FF; color:#3730A3; }

  .table-clean th {
    background: transparent;
    font-size: 12px;
    color: #888;
    border: none;
  }

  .table-clean td {
    border: none;
    padding: 14px 10px;
  }

  .trx-row:hover {
    background: #f9fafb;
  }
</style>
@stop

@section('content')
<div class="container-fluid py-3">

  {{-- HEADER --}}
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="mb-0 fw-semibold">Halo, Customer </h4>
      <small class="text-muted">
        {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMM YYYY') }}
      </small>
    </div>

    <a href="{{ route('customer.transaksi.create') }}" class="btn btn-primary-soft">
      + Transaksi Baru
    </a>
  </div>

  {{-- HERO --}}
  <div class="card-modern p-4 mb-4 d-flex justify-content-between align-items-center">
    <div>
      <h5 class="mb-1 fw-semibold">Laundry Cepat & Bersih</h5>
      <small class="text-muted">
        Layanan kiloan, setrika, dan dry clean kualitas premium
      </small>
    </div>

    <div style="font-size:40px;"></div>
  </div>

  {{-- RIWAYAT --}}
  <div class="card-modern p-3">

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h6 class="mb-0 fw-semibold">Riwayat Transaksi</h6>
    </div>

    @php
      $filterStatus = request('status', 'semua');

      $filtered = $filterStatus === 'semua'
          ? $transaksis
          : $transaksis->where('status', $filterStatus);
    @endphp

    <div class="table-responsive">
      <table class="table table-clean mb-0">
        <thead>
          <tr>
            <th>No</th>
            <th>Layanan</th>
            <th>Berat</th>
            <th>Total</th>
            <th>Status</th>
            <th>Tanggal</th>
          </tr>
        </thead>

        <tbody>
          @forelse ($filtered->values() as $i => $trx)
          <tr class="trx-row">
            <td>{{ $i + 1 }}</td>

            <td class="fw-semibold">
              {{ $trx->service->name ?? '-' }}
            </td>

            <td>{{ $trx->qty }} kg</td>

            <td class="fw-semibold">
              Rp {{ number_format($trx->total, 0, ',', '.') }}
            </td>

            <td>
              @if($trx->status == 'process')
                <span class="badge-status status-process">Proses</span>
              @elseif($trx->status == 'done')
                <span class="badge-status status-done">Selesai</span>
              @else
                <span class="badge-status status-taken">Diambil</span>
              @endif
            </td>

            <td>
              {{ $trx->created_at->format('d M Y') }}
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="text-center py-4 text-muted">
              Belum ada transaksi
            </td>
          </tr>
          @endforelse
        </tbody>

      </table>
    </div>

  </div>

</div>
@stop