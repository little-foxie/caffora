<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title','Caffora')</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --coffee-dark: #3B2F2F;
      --coffee-medium: #4E3B31;
      --coffee-light: #C8A97E;
      --coffee-cream: #F8EDE3;
      --coffee-accent: #E0B973;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: var(--coffee-dark);
      color: var(--coffee-cream);
      margin: 0;
      height: 100vh;
      overflow: hidden;
    }

    .app-shell {
      display: flex;
      height: 100%;
    }

    /* SIDEBAR */
    .app-sidebar {
      width: 250px;
      background: linear-gradient(180deg, var(--coffee-medium), var(--coffee-dark));
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      box-shadow: 5px 0 15px rgba(0,0,0,0.3);
      padding: 1rem;
      transition: 0.3s ease;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 0.6rem;
      margin-bottom: 2rem;
    }

    .brand .logo {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      background: linear-gradient(135deg, var(--coffee-accent), var(--coffee-light));
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--coffee-dark);
      font-weight: bold;
    }

    .brand h4 {
      color: var(--coffee-cream);
      margin: 0;
      font-weight: 700;
      letter-spacing: 0.5px;
    }

    .nav-side {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .nav-side li {
      margin-bottom: 0.6rem;
    }

    .nav-side a {
      display: flex;
      align-items: center;
      gap: 0.8rem;
      color: var(--coffee-cream);
      text-decoration: none;
      padding: 0.6rem 0.8rem;
      border-radius: 10px;
      transition: all 0.2s ease;
      font-weight: 500;
    }

    .nav-side a svg {
      width: 20px;
      height: 20px;
      opacity: 0.9;
    }

    .nav-side a:hover {
      background: rgba(255,255,255,0.08);
      color: var(--coffee-accent);
      transform: translateX(4px);
    }

    .nav-side a.active {
      background: linear-gradient(90deg, var(--coffee-accent), transparent);
      color: var(--coffee-dark);
      font-weight: 600;
      border-left: 4px solid var(--coffee-cream);
    }

    .sidebar-footer {
      font-size: 0.85rem;
      text-align: center;
      opacity: 0.85;
      padding-top: 1rem;
      border-top: 1px solid rgba(255,255,255,0.1);
    }

    /* MAIN CONTENT */
    .app-main {
      flex: 1;
      background: linear-gradient(180deg, #2B211F, #3B2F2F);
      overflow-y: auto;
      padding: 1.5rem;
    }

    .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1rem;
    }

    .topbar h3 {
      color: var(--coffee-accent);
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    .user {
      display: flex;
      align-items: center;
      gap: 0.8rem;
    }

    .user .avatar {
      width: 38px;
      height: 38px;
      border-radius: 10px;
      background: linear-gradient(135deg, var(--coffee-accent), var(--coffee-light));
      color: var(--coffee-dark);
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .btn-logout {
      background: none;
      border: 1px solid var(--coffee-light);
      color: var(--coffee-cream);
      font-size: 0.85rem;
      border-radius: 8px;
      padding: 4px 10px;
    }

    .btn-logout:hover {
      background: var(--coffee-accent);
      color: var(--coffee-dark);
      border-color: var(--coffee-accent);
    }

    /* Scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
    }
    ::-webkit-scrollbar-thumb {
      background: var(--coffee-light);
      border-radius: 8px;
    }
    /* ===== Fix modal contrast (Caffora Theme) ===== */
    .modal-content {
  background: rgba(40,30,25,0.92);
  backdrop-filter: blur(10px);
}
.modal-content {
  background: var(--bg-2);
  color: var(--text);
  border-radius: 12px;
  border: 1px solid var(--border);
  box-shadow: 0 10px 40px rgba(0,0,0,0.4);
}

.modal-header {
  border-bottom: 1px solid var(--border);
}

.modal-title {
  color: var(--accent);
  font-weight: 700;
}

.modal-body label {
  color: var(--text) !important;
  font-weight: 500;
}

.modal-footer {
  border-top: 1px solid var(--border);
}

.form-control {
  background: rgba(255,255,255,0.06);
  color: var(--text);
  border: 1px solid var(--border);
  border-radius: 8px;
}

.form-control:focus {
  border-color: var(--accent);
  box-shadow: 0 0 0 0.2rem rgba(224,185,115,0.25);
}

.btn-close {
  filter: invert(0.8);
}

/* Tombol utama: kuning kontras tapi tetap "kopi vibes" */
.btn-primary {
  background: linear-gradient(90deg, #FFD86B, #E0B973);
  color: #3B2F2F;
  font-weight: 700;
  border: none;
  border-radius: 8px;
  padding: .55rem 1rem;
  box-shadow: 0 4px 14px rgba(255, 216, 107, 0.3);
  transition: all 0.2s ease;
}
.btn-primary:hover {
  background: linear-gradient(90deg, #FFE28A, #FFD86B);
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(255, 216, 107, 0.4);
}

/* Tombol sekunder (batal, tutup modal) */
.btn-secondary {
  background: #6C757D;
  color: #fff;
  border: none;
  font-weight: 600;
  border-radius: 8px;
  padding: .55rem 1rem;
  transition: all 0.2s ease;
}
.btn-secondary:hover {
  background: #5A6268;
}

/* Tambah sedikit warna kontras di tombol sidebar atau floating action */
.btn-add {
  background: #FFD86B;
  color: #3B2F2F;
  border-radius: 50px;
  font-weight: 700;
  box-shadow: 0 4px 18px rgba(255, 216, 107, 0.4);
  padding: .5rem 1.25rem;
  border: none;
  transition: all .25s ease;
}
.btn-add:hover {
  background: #FFE28A;
  transform: translateY(-2px);
  box-shadow: 0 6px 24px rgba(255, 216, 107, 0.55);
}
.img-thumb {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  overflow: hidden;
  margin: auto;
  box-shadow: 0 2px 10px rgba(0,0,0,0.25);
  transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.img-thumb img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.img-thumb:hover {
  transform: scale(1.1);
  box-shadow: 0 6px 16px rgba(0,0,0,0.4);
}


  </style>
</head>
<body>
  <div class="app-shell">
    {{-- Sidebar --}}
    <aside class="app-sidebar">
      <div>
        <div class="brand">
          <div class="logo">☕</div>
          <h4>Caffora</h4>
        </div>

        <ul class="nav-side">
          <li>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
              <svg fill="currentColor" viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zM13 21h8V11h-8v10zM13 3v6h8V3h-8zM3 21h8v-8H3v8z"/></svg>
              Dashboard
            </a>
          </li>
          <li>
            <a href="{{ route('barang.index') }}" class="{{ request()->routeIs('barang.*') ? 'active' : '' }}">
              <svg fill="currentColor" viewBox="0 0 24 24"><path d="M3 3h18v4H3zM3 8h18v13H3z"/></svg>
              Produk
            </a>
          </li>
          <li>
            <a href="{{ route('transaksi.index') }}" class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
              <svg stroke="currentColor" fill="none" viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M7 18h10" stroke-width="1.6" stroke-linecap="round"/></svg>
              Transaksi
            </a>
          </li>
          <li>
            <a href="#" onclick="alert('Fitur Kelola Pengguna belum diaktifkan')">
              <svg fill="currentColor" viewBox="0 0 24 24"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 20v-1a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4v1"/></svg>
              Pengguna
            </a>
          </li>
        </ul>
      </div>

      <div class="sidebar-footer">
        <div>☕ Caffora • since 2025</div>
        <small></small>
      </div>
    </aside>

    {{-- Content --}}
    <div class="app-main">
      <div class="topbar">
        <h3>@yield('page-title','Dashboard')</h3>
        <div class="dropdown">
  <button class="d-flex align-items-center border-0 bg-transparent dropdown-toggle"
          type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false"
          style="color:#F8EDE3;">
    @if(auth()->user()->photo)
      <img src="{{ asset('storage/' . auth()->user()->photo) }}" 
           alt="Foto Profil" 
           style="width:42px; height:42px; border-radius:50%; object-fit:cover; border:2px solid #E0B973;">
    @else
      <div class="d-flex align-items-center justify-content-center" 
           style="width:42px; height:42px; border-radius:50%; background:#E0B973; color:#3B2F2F; font-weight:700;">
        {{ strtoupper(substr(auth()->user()->username,0,1)) }}
      </div>
    @endif
    <span class="ms-2 fw-semibold" style="font-size:0.9rem;">{{ auth()->user()->name ?? auth()->user()->username }}</span>
  </button>

  <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" 
      aria-labelledby="profileDropdown"
      style="background:#F8EDE3; border-radius:12px; overflow:hidden; min-width:190px;">
    <li class="px-3 py-2" style="color:#3B2F2F;">
      <small class="fw-semibold">{{ auth()->user()->name ?? auth()->user()->username }}</small><br>
      <small class="text-muted">{{ auth()->user()->email ?? 'User' }}</small>
    </li>
    <li><hr class="dropdown-divider"></li>
    <li>
      <a href="#" class="dropdown-item d-flex align-items-center gap-2" 
         data-bs-toggle="modal" data-bs-target="#profileModal"
         style="color:#3B2F2F; font-weight:500;">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M4 20h4l10-10-4-4L4 16v4zM15 6l3 3" stroke="#3B2F2F" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Edit Profil
      </a>
    </li>
    <li>
      <form action="{{ route('logout') }}" method="POST" class="m-0">
        @csrf
        <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2" style="font-weight:500;">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24"><path d="M15 3H9a6 6 0 0 0-6 6v6a6 6 0 0 0 6 6h6M10 12h10m0 0-3-3m3 3-3 3" stroke="#dc3545" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          Logout
        </button>
      </form>
    </li>
  </ul>
</div>


<!-- Modal Edit Profil -->
<div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{ route('user.updateProfile') }}" method="POST" enctype="multipart/form-data" class="modal-content">
      @csrf
      @method('PUT')
      <div class="modal-header" style="background:#4E3B31; color:#F8EDE3;">
        <h5 class="modal-title" id="profileModalLabel">Edit Profil</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body" style="background:#F8EDE3; color:#3B2F2F;">
        <div class="text-center mb-3">
          @if(auth()->user()->photo)
            <img src="{{ asset('storage/' . auth()->user()->photo) }}" 
                 alt="Profil" 
                 class="rounded-circle shadow" 
                 style="width: 100px; height: 100px; object-fit: cover;">
          @else
            <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center text-light shadow" 
                 style="width: 100px; height: 100px; font-size: 2rem;">
              {{ strtoupper(substr(auth()->user()->username,0,1)) }}
            </div>
          @endif
        </div>

        <div class="mb-3">
          <label for="name" class="form-label">Nama Lengkap</label>
          <input type="text" class="form-control" id="name" name="name" 
                 value="{{ auth()->user()->name }}" required>
        </div>

        <div class="mb-3">
          <label for="photo" class="form-label">Foto Profil (opsional)</label>
          <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
          <small class="text-muted">Ukuran maksimal 2MB</small>
        </div>
      </div>

      <div class="modal-footer" style="background:#F8EDE3;">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary" 
                style="background: linear-gradient(90deg,#E0B973,#C8A97E); border:none;">
          Simpan Perubahan
        </button>
      </div>
    </form>
  </div>
</div>
@push('scripts')
<script>
document.getElementById('photo').addEventListener('change', function(event) {
  const preview = document.querySelector('#profileModal img');
  const file = event.target.files[0];
  if (file) {
    preview.src = URL.createObjectURL(file);
  }
});
</script>
@endpush

<style>
.avatar, .avatar-img {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: #E0B973;
  color: #fff;
  font-weight: 700;
  text-align: center;
  line-height: 40px;
  cursor: pointer;
  transition: all 0.3s ease;
}
.avatar:hover, .avatar-img:hover {
  transform: scale(1.08);
  box-shadow: 0 0 10px rgba(224,185,115,0.6);
}
.avatar-img {
  object-fit: cover;
}

</style>

      </div>

      @yield('content')
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>
