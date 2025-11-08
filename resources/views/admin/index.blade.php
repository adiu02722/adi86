<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin | Aplikasi Aktivitas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #2b2b2b, #3e2723);
      color: #f8f5f2;
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .navbar {
      background-color: #4e342e;
    }

    .navbar-brand {
      font-weight: 600;
      color: #f8f5f2 !important;
      letter-spacing: 1px;
    }

    .navbar a.nav-link {
      color: #d7ccc8 !important;
      transition: 0.3s;
    }

    .navbar a.nav-link:hover {
      color: #ffffff !important;
    }

    .container {
      flex: 1;
      padding: 50px 20px;
    }

    .card {
      background-color: #5d4037;
      border: none;
      border-radius: 15px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
      color: #f8f5f2;
      transition: all 0.3s;
    }

    .card:hover {
      transform: translateY(-3px);
      background-color: #6d4c41;
    }

    footer {
      text-align: center;
      padding: 15px;
      background-color: #3e2723;
      color: #d7ccc8;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark px-4">
    <a class="navbar-brand" href="#">Admin Dashboard</a>
    <div class="ms-auto">
      <form action="{{ route('admin.logout') }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit" class="btn btn-outline-light btn-sm">
          <i class="bi bi-box-arrow-right"></i> Logout
        </button>
      </form>
    </div>
  </nav>
  <footer>
    &copy; {{ date('Y') }} Aplikasi Aktivitas | Panel Admin
  </footer>
</body>
</html>
