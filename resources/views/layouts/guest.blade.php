<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title','Login - Caffora')</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root {
      --dark: #2B211F;       /* espresso */
      --medium: #4E3B31;     /* roasted bean */
      --light: #C8A97E;      /* caramel */
      --cream: #F8EDE3;      /* milk foam */
      --accent: #E0B973;     /* honey tone */
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(160deg, var(--dark), var(--medium), var(--light));
      color: var(--cream);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }

    /* Login Card */
    .auth-card {
      width: 400px;
      background: var(--cream);
      color: var(--dark);
      border-radius: 18px;
      box-shadow: 0 10px 35px rgba(0,0,0,0.25);
      padding: 2rem 2rem 2.2rem;
      animation: fadeUp 0.5s ease-in-out;
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .form-control {
      border-radius: 10px;
      padding: 0.7rem 0.9rem;
      background: #fffaf7;
      border: 1px solid #ddd;
      transition: all 0.2s;
    }
    .form-control:focus {
      border-color: var(--accent);
      box-shadow: 0 0 5px rgba(224,185,115,0.6);
    }

    .btn-primary {
      background: linear-gradient(90deg, var(--accent), var(--light));
      border: none;
      border-radius: 10px;
      font-weight: 600;
      color: var(--dark);
      padding: 0.6rem;
      transition: all 0.2s ease;
    }
    .btn-primary:hover {
      background: linear-gradient(90deg, var(--light), var(--accent));
      box-shadow: 0 4px 14px rgba(200,169,126,0.5);
      transform: translateY(-1px);
    }

    .text-muted a {
      color: var(--medium);
      text-decoration: none;
    }
    .text-muted a:hover {
      color: var(--accent);
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="auth-card">
    @yield('content')
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>
