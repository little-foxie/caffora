@extends('layouts.guest')

@section('content')
  <div class="text-center mb-4">
    <h4 class="fw-bold text-dark mb-1">Masuk ke <span style="color:#E0B973;">Caffora</span></h4>
    <small class="text-muted">Silakan login untuk melanjutkan</small>
  </div>

  <form method="POST" action="{{ route('login.post') }}" id="loginForm" novalidate>
    @csrf

    <div class="mb-3">
      <label class="form-label fw-semibold text-dark">Username</label>
      <input name="username" value="{{ old('username') }}" required
             class="form-control @error('username') is-invalid @enderror" placeholder="contoh: admin">
      @error('username') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3 position-relative">
      <label class="form-label fw-semibold text-dark">Password</label>
      <input name="password" type="password" required class="form-control @error('password') is-invalid @enderror" id="passwordInput" placeholder="Masukkan password">
      <button type="button" id="togglePwd" class="btn btn-sm position-absolute" style="right:10px; top:50%; transform:translateY(-50%); background:transparent; border:none;">👁️</button>
      @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>

    @if($errors->has('username'))
      <div class="alert alert-danger small">Username atau password salah.</div>
    @endif

    <div class="d-grid mt-3">
      <button class="btn btn-primary">Masuk</button>
    </div>

    <div class="text-center mt-3 text-muted">
      <small>Belum punya akun? <a href="#" onclick="alert('Hubungi admin untuk menambah user 🙂')">Hubungi admin</a></small>
    </div>
  </form>

  @push('scripts')
  <script>
    document.getElementById('togglePwd').addEventListener('click', function(){
      const inp = document.getElementById('passwordInput');
      if (inp.type === 'password') { inp.type = 'text'; this.textContent = '🙈'; }
      else { inp.type = 'password'; this.textContent = '👁️'; }
    });
  </script>
  @endpush
@endsection
