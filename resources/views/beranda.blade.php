<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beranda | Aplikasi Aktivitas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">

  <style>
    body {
      background-color: #fdfcf8;
      font-family: 'Roboto', sans-serif;
      color: #3e3e3e;
      margin: 0;
      padding: 0;
    }

    .hero {
      text-align: center;
      padding: 100px 20px 60px;
      background: linear-gradient(135deg, #ede0d4, #e6ccb2);
      color: #3e3e3e;
    }

    .hero h1 {
      font-family: 'Playfair Display', serif;
      font-size: 3rem;
      color: #5b4636;
      margin-bottom: 15px;
    }

    .hero p {
      max-width: 600px;
      margin: 0 auto;
      font-size: 1.1rem;
      color: #6b705c;
    }

    .card-vintage {
      background-color: #fffdf9;
      border: 1px solid #d4a373;
      border-radius: 12px;
      padding: 25px;
      text-align: center;
      transition: all 0.3s ease;
      box-shadow: 0 4px 8px rgba(0,0,0,0.08);
    }

    .card-vintage:hover {
      transform: translateY(-6px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }

    .card-vintage h4 {
      font-family: 'Playfair Display', serif;
      color: #5b4636;
      margin-bottom: 10px;
    }

    .card-vintage p {
      color: #6c584c;
      font-size: 0.95rem;
      margin-bottom: 15px;
    }

    .card-vintage a {
      background-color: #d4a373;
      color: #fff;
      border: none;
      border-radius: 8px;
      padding: 8px 18px;
      font-weight: 500;
      text-decoration: none;
      transition: background-color 0.3s ease;
    }

    .card-vintage a:hover {
      background-color: #b07d52;
    }

    .login-btn {
      display: inline-block;
      background-color: #6d4c41;
      color: #fff;
      padding: 12px 30px;
      border-radius: 10px;
      font-weight: 500;
      text-decoration: none;
      margin-top: 40px;
      transition: 0.3s;
    }

    .login-btn:hover {
      background-color: #4e342e;
      transform: scale(1.05);
      color: #fff;
    }

    footer {
      background-color: #f2e8cf;
      color: #5b4636;
      text-align: center;
      padding: 15px;
      border-top: 1px solid #d4a373;
      font-family: 'Playfair Display', serif;
      margin-top: 60px;
    }

    @media (max-width: 768px) {
      .hero h1 {
        font-size: 2.2rem;
      }
      .hero p {
        font-size: 1rem;
      }
      .card-vintage {
        margin-bottom: 20px;
      }
      .login-btn {
        width: 80%;
        padding: 12px;
      }
    }
  </style>
</head>
<body>

  <section class="hero">
    <h1>Selamat Datang di Website Saya</h1>
    <p>Tempat di mana semua aktivitas dimulai dengan semangat baru.</p>
  </section>

  <div class="container py-5">
    <div class="row g-4 justify-content-center">
      <div class="col-md-4">
        <div class="card-vintage">
          <h4>📅 Aktivitas</h4>
          <p>Kelola semua kegiatan harianmu dengan mudah dan elegan.</p>
          <a href="{{ url('/aktivitas') }}">Lihat Aktivitas</a>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card-vintage">
          <h4>💌 Kontak</h4>
          <p>Kirim pesan atau saran langsung dari halaman kontak.</p>
          <a href="{{ url('/kontak') }}">Hubungi Saya</a>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card-vintage">
          <h4>👤 Tentang Saya</h4>
          <p>Kenali lebih dekat pembuat aplikasi dan inspirasinya.</p>
          <a href="{{ url('/about') }}">Tentang Saya</a>
        </div>
      </div>
    </div>

    <div class="text-center">
      <a href="{{ route('admin.login') }}" class="login-btn">Login</a>
    </div>
  </div>

  <footer>
    © {{ date('Y') }} Adi Kusuma Udin — Dibuat sepenuh hati
  </footer>

</body>
</html>
