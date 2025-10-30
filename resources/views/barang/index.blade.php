@extends('layouts.app')
@section('page-title','Produk')

@section('content')
<div class="mb-3">
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">+ Tambah Minuman</button>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show shadow-sm">
    ☕ {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

<table class="table align-middle text-center shadow-sm rounded-3" style="overflow:hidden;">
  <thead>
    <tr>
      <th style="background: linear-gradient(90deg, #4E3B31, #3B2F2F); color: #F8EDE3;">No</th>
      <th style="background: linear-gradient(90deg, #4E3B31, #3B2F2F); color: #F8EDE3;">Gambar</th>
      <th style="background: linear-gradient(90deg, #4E3B31, #3B2F2F); color: #F8EDE3;">Nama</th>
    <th style="background: linear-gradient(90deg, #4E3B31, #3B2F2F); color: #F8EDE3;">Jenis</th>
    <!-- <th style="background: linear-gradient(90deg, #4E3B31, #3B2F2F); color: #F8EDE3;">size</th> -->
      <th style="background: linear-gradient(90deg, #4E3B31, #3B2F2F); color: #F8EDE3;">Kode</th>
      <th style="background: linear-gradient(90deg, #4E3B31, #3B2F2F); color: #F8EDE3;">Harga</th>
      <th style="background: linear-gradient(90deg, #4E3B31, #3B2F2F); color: #F8EDE3;">Qty</th>
      <th style="background: linear-gradient(90deg, #4E3B31, #3B2F2F); color: #F8EDE3;">Status</th>
      <th style="background: linear-gradient(90deg, #4E3B31, #3B2F2F); color: #F8EDE3;">Aksi</th>
    </tr>
  </thead>
  <tbody style="background:#F8EDE3; color:#3B2F2F;">
    @foreach($barangs as $b)
    <tr>
      <td>{{ $b->id }}</td>
      <td>
        @if($b->gambar)
          <img src="{{ asset('storage/' . $b->gambar) }}" alt="{{ $b->nama }}" class="rounded shadow-sm" style="width:60px; height:60px; object-fit:cover;">
        @else
          <span class="text-muted">Tidak ada</span>
        @endif
      </td>
      <td class="fw-semibold">{{ $b->nama }}</td>
      <td>
        @if($b->jenis == 'Coffee')
            <span class="badge bg-coffee text-light px-3 py-2">☕ Coffee</span>
        @elseif($b->jenis == 'Non Coffee')
            <span class="badge bg-noncoffee text-dark px-3 py-2">🍹 Non Coffee</span>
        @else
            <span class="badge bg-secondary px-3 py-2">{{ $b->jenis }}</span>
        @endif
        </td>
        <!-- <td style="font-weight:500; color:#3B2F2F;">
        {{ $b->ukuran ?? '-' }}
        </td> -->

      <td>{{ $b->kode }}</td>
      <td>Rp{{ number_format($b->harga,0,',','.') }}</td>
      <td>{{ $b->qty }}</td>
      <td>
        @if($b->status == 'hampir_habis')
          <span class="badge bg-warning text-dark px-3 py-2">⚠️ Hampir Habis</span>
        @elseif($b->status == 'habis')
          <span class="badge bg-danger px-3 py-2">Habis</span>
        @else
          <span class="badge bg-success px-3 py-2">Tersedia</span>
        @endif
      </td>
      <td>
        {{-- Tombol Edit --}}
        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $b->id }}">✏️</button>
        {{-- Tombol Delete --}}
        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $b->id }}">🗑️</button>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
  </tbody>
</table>

{{-- ✅ TARUH SEMUA MODAL DI LUAR TABLE LOOP --}}
@foreach($barangs as $b)
  {{-- MODAL EDIT --}}
  <div class="modal fade" id="editModal{{ $b->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <form action="{{ route('barang.update', $b->id) }}" method="POST" enctype="multipart/form-data" class="modal-content modal-caffora">
        @csrf
        @method('PUT')
        <div class="modal-header border-0">
          <h5 class="modal-title fw-bold text-coffee-dark">✏️ Edit Minuman</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nama</label>
              <input name="nama" value="{{ $b->nama }}" class="form-control form-caffora" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Kode</label>
              <input name="kode" value="{{ $b->kode }}" class="form-control form-caffora" required>
            </div>
 <div class="col-md-6">
  <label class="form-label">Jenis</label>
  <select name="jenis" class="form-select" required>
    <option value="Coffee" {{ $b->jenis == 'Coffee' ? 'selected' : '' }}>Coffee</option>
    <option value="Non Coffee" {{ $b->jenis == 'Non Coffee' ? 'selected' : '' }}>Non Coffee</option>
  </select>
</div>

<div class="col-md-6">
  <label class="form-label">Ukuran</label>
  <select name="ukuran" class="form-select" required>
    <option value="Small" {{ $b->ukuran == 'Small' ? 'selected' : '' }}>Small</option>
    <option value="Medium" {{ $b->ukuran == 'Medium' ? 'selected' : '' }}>Medium</option>
    <option value="Large" {{ $b->ukuran == 'Large' ? 'selected' : '' }}>Large</option>
  </select>
</div>

            <div class="col-md-6">
              <label class="form-label">Harga</label>
              <input name="harga" type="number" value="{{ $b->harga }}" class="form-control form-caffora" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Qty</label>
              <input name="qty" type="number" value="{{ $b->qty }}" class="form-control form-caffora" required>
            </div>
            <div class="col-12">
              <label class="form-label">Gambar (opsional)</label>
              <input name="gambar" type="file" class="form-control form-caffora">
            </div>
          </div>
        </div>
        <div class="modal-footer border-0">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Update</button>
        </div>
      </form>
    </div>
  </div>

  {{-- MODAL HAPUS --}}
  <div class="modal fade" id="deleteModal{{ $b->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <form action="{{ route('barang.destroy', $b->id) }}" method="POST" class="modal-content modal-caffora">
        @csrf
        @method('DELETE')
        <div class="modal-body text-center p-4">
          <h5 class="text-danger fw-bold">⚠️ Hapus Produk?</h5>
          <p class="text-dark">Apakah kamu yakin ingin menghapus <b>{{ $b->nama }}</b>?</p>
          <div class="d-flex justify-content-center gap-3 mt-3">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-danger">Ya, Hapus</button>
          </div>
        </div>
      </form>
    </div>
  </div>
@endforeach
{{ $barangs->links() }}

{{-- ================== MODAL TAMBAH ================== --}}
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data" class="modal-content modal-caffora">
      @csrf
      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold text-coffee-dark">☕ Tambah Minuman</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label">Nama</label><input name="nama" class="form-control form-caffora" required></div>
          <div class="col-md-6"><label class="form-label">Kode</label><input name="kode" class="form-control form-caffora" required></div>
<div class="col-md-6">
  <label class="form-label">Jenis</label>
  <select name="jenis" class="form-select" required>
    <option value="Coffee">Coffee</option>
    <option value="Non Coffee">Non Coffee</option>
  </select>
</div>
<div class="col-md-6">
  <label class="form-label">Ukuran</label>
  <select name="ukuran" class="form-select" required>
    <option value="Small">Small</option>
    <option value="Medium">Medium</option>
    <option value="Large">Large</option>
  </select>
</div>
          <div class="col-md-6"><label class="form-label">Harga</label><input name="harga" type="number" class="form-control form-caffora" required></div>
          <div class="col-md-6"><label class="form-label">Qty</label><input name="qty" type="number" class="form-control form-caffora" required></div>
          <div class="col-12"><label class="form-label">Gambar</label><input name="gambar" type="file" class="form-control form-caffora"></div>
        </div>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<style>
:root {
  --coffee-cream: #F8EDE3;
  --coffee-dark: #3B2F2F;
  --coffee-accent: #E0B973;
}
.modal-caffora {
  background: var(--coffee-cream) !important;
  color: var(--coffee-dark) !important;
  border-radius: 16px;
  border: 1px solid #ddd;
  box-shadow: 0 10px 40px rgba(0,0,0,0.3);
}
.form-caffora {
  background: #fff;
  color: var(--coffee-dark);
  border: 1px solid #ccc;
  border-radius: 8px;
  transition: 0.3s;
}
.form-caffora:focus {
  border-color: var(--coffee-accent);
  box-shadow: 0 0 8px var(--coffee-accent);
}
.btn-primary {
  background: linear-gradient(90deg, #E0B973, #C8A97E);
  border: none;
  color: var(--coffee-dark);
  font-weight: 600;
}
.btn-secondary {
  background: #4E3B31;
  border: none;
  color: #fff;
}
.btn-secondary:hover {
  background: #5C4334;
}

/* 🎨 Tema warna badge jenis */
.bg-coffee {
  background: linear-gradient(90deg, #6F4E37, #4E3B31);
  color: #F8EDE3 !important;
  font-weight: 600;
}

.bg-noncoffee {
  background: linear-gradient(90deg, #FFD580, #E0B973);
  color: #3B2F2F !important;
  font-weight: 600;
}

/* ✨ Extra kecil tambahan biar tabel lebih manis */
.table td, .table th {
  vertical-align: middle;
}

.badge {
  border-radius: 10px;
  font-size: 0.85rem;
}
</style>

@endsection
