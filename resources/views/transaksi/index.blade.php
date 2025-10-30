@extends('layouts.app')
@section('page-title','Transaksi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">+ Tambah Transaksi</button>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show shadow-sm">
    ☕ {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

<table class="table align-middle text-center shadow-sm rounded-3" style="overflow:hidden;">
  <thead">
    <tr>
      <th style="background: linear-gradient(90deg, #4E3B31, #3B2F2F); color: #F8EDE3;">Kode</th>
      <th style="background: linear-gradient(90deg, #4E3B31, #3B2F2F); color: #F8EDE3;">Tanggal</th>
      <th style="background: linear-gradient(90deg, #4E3B31, #3B2F2F); color: #F8EDE3;">Total</th>
      <th style="background: linear-gradient(90deg, #4E3B31, #3B2F2F); color: #F8EDE3;">Detail Produk</th>
    </tr>
  </thead>
  <tbody style="background:#FDF6EC; color:#3B2F2F;">
    @foreach($transaksis as $trx)
      <tr>
        <td>{{ $trx->kode_transaksi }}</td>
        <td>{{ \Carbon\Carbon::parse($trx->tanggal)->format('d M Y') }}</td>
        <td>Rp{{ number_format($trx->total_harga,0,',','.') }}</td>
        <td>
          <ul class="mb-0">
            @foreach($trx->details as $d)
              <li>{{ $d->barang->nama }} ({{ $d->qty }}x) — Rp{{ number_format($d->subtotal,0,',','.') }}</li>
            @endforeach
          </ul>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

{{-- Modal Tambah Transaksi --}}
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form action="{{ route('transaksi.simpan') }}" method="POST" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Tambah Transaksi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="produk-container">
          <div class="row mb-3 produk-item">
            <div class="col-md-6">
              <label>Produk</label>
              <select name="barang_id[]" class="form-select" required>
                <option value="">-- Pilih Produk --</option>
                @foreach($barangs as $b)
                  <option value="{{ $b->id }}">{{ $b->nama }} (Stok: {{ $b->qty }})</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label>Jumlah</label>
              <input type="number" name="qty[]" class="form-control" min="1" required>
            </div>
            <div class="col-md-2 d-flex align-items-end">
              <button type="button" class="btn btn-danger btn-remove w-100">🗑️</button>
            </div>
          </div>
        </div>
        <button type="button" id="add-produk" class="btn btn-outline-primary">+ Tambah Produk</button>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>

</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  // Ambil elemen utama
  const container = document.getElementById('produk-container');
  const addButton = document.getElementById('add-produk');

  // --- Tambah produk baru ---
  addButton.addEventListener('click', () => {
    // ambil satu produk-item pertama
    const item = container.querySelector('.produk-item');

    if (!item) return;

    // clone element tersebut
    const clone = item.cloneNode(true);

    // kosongkan value input & select
    const select = clone.querySelector('select');
    const input = clone.querySelector('input');

    if (select) select.value = '';
    if (input) input.value = '';

    // tambahkan clone ke container
    container.appendChild(clone);
  });

  // --- Hapus produk ---
  container.addEventListener('click', (e) => {
    if (e.target.classList.contains('btn-remove')) {
      const items = container.querySelectorAll('.produk-item');
      // biar minimal tetap ada 1 baris produk
      if (items.length > 1) {
        e.target.closest('.produk-item').remove();
      } else {
        alert('Minimal 1 produk harus ada dalam transaksi!');
      }
    }
  });
});
</script>
@endpush


<style>
.modal-content { background:#FDF6EC; color:#3B2F2F; }
.btn-outline-primary { border-color:#E0B973; color:#4E3B31; }
.btn-outline-primary:hover { background:#E0B973; color:#3B2F2F; }
.produk-item {
  background: #FFF8EE;
  border-radius: 10px;
  padding: 1rem;
  margin-bottom: .75rem;
  box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}
</style>
@endsection
