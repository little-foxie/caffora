@extends('layouts.app')
@section('page-title','Dashboard')

@section('content')
<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="card shadow-sm p-3 text-center bg-light">
      <h6 class="text-muted">Total Produk</h6>
      <h3 class="fw-bold">{{ $totalProduk }}</h3>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm p-3 text-center bg-light">
      <h6 class="text-muted">Total Stok</h6>
      <h3 class="fw-bold">{{ $totalStok }}</h3>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm p-3 text-center bg-light">
      <h6 class="text-muted">Hampir Habis</h6>
      <h3 class="fw-bold">{{ $produkHampirHabis }}</h3>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm p-3 text-center bg-light">
      <h6 class="text-muted">Produk Terlaris</h6>
      <h5 class="fw-bold text-coffee">{{ $terlaris ? $terlaris->nama : '-' }}</h5>
    </div>
  </div>
</div>

{{-- 📊 GRAFIK PRODUK TERLARIS --}}
<div class="chart-card">
  <h5 class="mb-3">☕ Top 5 Produk Terlaris</h5>
  <canvas 
    id="chartTerlaris"
    data-labels='@json($topProducts->pluck("nama"))'
    data-values='@json($topProducts->pluck("total"))'
    height="140">
  </canvas>
</div>

{{-- 📈 GRAFIK PENJUALAN 7 HARI TERAKHIR --}}
<div class="chart-card">
  <h5 class="mb-3">📅 Total Penjualan 7 Hari Terakhir</h5>
  <canvas 
    id="chartPenjualan"
    data-labels='@json($tanggalLabels)'
    data-values='@json($nilaiPenjualan)'
    height="140">
  </canvas>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

  // ===== CHART PRODUK TERLARIS =====
  const ctxTerlaris = document.getElementById('chartTerlaris');
  if (ctxTerlaris) {
    const labelsTerlaris = JSON.parse(ctxTerlaris.dataset.labels);
    const dataTerlaris = JSON.parse(ctxTerlaris.dataset.values);

    new Chart(ctxTerlaris, {
      type: 'bar',
      data: {
        labels: labelsTerlaris,
        datasets: [{
          label: 'Jumlah Terjual',
          data: dataTerlaris,
          backgroundColor: [
            '#C8A97E',
            '#E0B973',
            '#8B5E3C',
            '#D2B48C',
            '#4E3B31'
          ],
          borderRadius: 6
        }]
      },
      options: {
        plugins: { legend: { display: false } },
        scales: {
          x: {
            ticks: { color: '#3B2F2F', font: { size: 13, weight: 'bold' } }
          },
          y: {
            ticks: { color: '#4E3B31' },
            grid: { color: 'rgba(0,0,0,0.1)' }
          }
        }
      }
    });
  }

  // ===== CHART PENJUALAN 7 HARI TERAKHIR =====
  const ctxPenjualan = document.getElementById('chartPenjualan');
  if (ctxPenjualan) {
    const labelsPenjualan = JSON.parse(ctxPenjualan.dataset.labels);
    const dataPenjualan = JSON.parse(ctxPenjualan.dataset.values);

    new Chart(ctxPenjualan, {
      type: 'line',
      data: {
        labels: labelsPenjualan,
        datasets: [{
          label: 'Total Penjualan (Rp)',
          data: dataPenjualan,
          borderColor: '#E0B973',
          backgroundColor: 'rgba(224,185,115,0.25)',
          tension: 0.4,
          fill: true,
          borderWidth: 3,
          pointRadius: 5,
          pointBackgroundColor: '#8B5E3C'
        }]
      },
      options: {
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: function(context) {
                return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
              }
            }
          }
        },
        scales: {
          x: {
            ticks: { color: '#3B2F2F', font: { size: 13, weight: 'bold' } }
          },
          y: {
            ticks: {
              color: '#4E3B31',
              callback: val => 'Rp ' + val.toLocaleString('id-ID')
            },
            grid: { color: 'rgba(0,0,0,0.05)' }
          }
        }
      }
    });
  }

});
</script>
@endpush




<style>
.text-coffee { color: #4E3B31; }
.card.bg-light {
  background-color: #F8EDE3 !important;
  color: #3B2F2F;
  border: none;
  border-radius: 12px;
}
  /* Jarak antar chart dan dari atas */
  .chart-card {
    background: #FDF6EC;
    color: #3B2F2F;
    padding: 1.5rem;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    margin-bottom: 2rem; /* 💡 ini jarak antar grafik */
  }

  canvas {
    margin-top: 1rem; /* 💡 jarak antara judul dan grafik */
  }
    /* Responsive */
  @media (max-width: 768px) {
    .chart-card {
      padding: 1.2rem;
      margin-bottom: 1.5rem;
    }
  }
</style>

