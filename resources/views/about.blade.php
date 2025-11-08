<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tentang Saya - Aplikasi Aktivitas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: radial-gradient(circle at top left, #1b1b1b, #0f0f0f);
      color: #e4d6a7;
      font-family: 'Playfair Display', serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: space-between;
      margin: 0;
    }

    nav {
      width: 100%;
      background: rgba(30, 30, 30, 0.95);
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0.8rem 2rem;
      border-bottom: 1px solid #6b4e2e;
      box-shadow: 0 2px 10px rgba(0,0,0,0.5);
      position: sticky;
      top: 0;
      z-index: 10;
    }

    nav .logo {
      font-weight: 700;
      font-size: 1.3rem;
      color: #d1b97c;
      letter-spacing: 1px;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 1.5rem;
      margin: 0;
      padding: 0;
    }

    nav a {
      color: #d1b97c;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s, transform 0.2s;
    }

    nav a:hover {
      color: #ffda77;
      transform: translateY(-2px);
    }

    .about-section {
      text-align: center;
      padding: 80px 20px;
      flex: 1;
    }

    .about-section img {
      width: 180px;
      height: 180px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid #c9a86a;
      box-shadow: 0 4px 20px rgba(255, 255, 255, 0.1);
      margin-bottom: 25px;
    }

    .about-section h1 {
      font-size: 2rem;
      font-weight: 700;
      color: #ffda77;
      margin-bottom: 10px;
    }

    .about-section p {
      color: #e4d6a7;
      max-width: 650px;
      margin: 0 auto;
      line-height: 1.6;
      font-size: 1rem;
    }

    .social-links a {
      margin: 0 10px;
      color: #c9a86a;
      text-decoration: none;
      font-size: 1.4rem;
      transition: all 0.3s ease;
    }

    .social-links a:hover {
      color: #ffda77;
      transform: scale(1.2);
    }

    footer {
      text-align: center;
      padding: 15px;
      background-color: #1b1b1b;
      color: #d1b97c;
      font-size: 0.9rem;
      border-top: 1px solid #6b4e2e;
      width: 100%;
    }

    /* === Responsif === */
    @media (max-width: 768px) {
      nav {
        flex-direction: column;
        align-items: flex-start;
      }
      nav ul {
        flex-direction: column;
        width: 100%;
      }
      nav a {
        padding: 8px 0;
      }
      .about-section img {
        width: 140px;
        height: 140px;
      }
    }
  </style>
</head>
<body>
  @include('navigasi')

  <section class="about-section">
    <img src="{{ asset('image/ini.png') }}" alt="Foto Adi Kusuma Udin">
    <h1>Adi Kusuma Udin</h1>
    <p>
      Saya seorang mahasiswa Teknik Informatika yang bersemangat dalam dunia web development dan desain UI/UX.
      Saat ini saya sedang mengembangkan website portofolio untuk membantu manajemen kegiatan harian
      agar lebih teratur dan efisien.
    </p>

    <div class="social-links mt-4">
      <a href="mailto:adiu02722@gmail.com" title="Email"><i class="bi bi-envelope-fill"></i></a>
      <a href="https://github.com/" target="_blank" title="GitHub"><i class="bi bi-github"></i></a>
      <a href="https://linkedin.com/" target="_blank" title="LinkedIn"><i class="bi bi-linkedin"></i></a>
    </div>
  </section>

  <footer>
    &copy; {{ date('Y') }} Adi Kusuma Udin | All Rights Reserved
  </footer>
</body>
</html>
