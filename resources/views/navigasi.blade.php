<style>
/* ==== NAVBAR WRAPPER ==== */
nav {
  background: #f5efe6; /* warna krem lembut */
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.8rem 2rem;
  border-bottom: 2px solid #d4a373;
  box-shadow: 0 3px 12px rgba(0,0,0,0.08);
  border-radius: 0 0 12px 12px;
  position: sticky;
  top: 0;
  z-index: 1000;
  font-family: 'Playfair Display', serif;
}

/* ==== LOGO ==== */
nav .logo {
  color: #4b3832;
  font-weight: bold;
  font-size: 1.4rem;
  letter-spacing: 1px;
  text-transform: uppercase;
}

/* ==== NAV LINKS ==== */
nav ul {
  display: flex;
  gap: 1.5rem;
  list-style: none;
  margin: 0;
  padding: 0;
}

nav a {
  text-decoration: none;
  color: #6b4f4f;
  font-weight: 500;
  transition: all 0.3s ease;
  font-size: 1rem;
  letter-spacing: 0.5px;
  position: relative;
}

nav a:hover {
  color: #b07d52;
}

nav a.active {
  color: #a47148;
}

nav a.active::after {
  content: "";
  position: absolute;
  bottom: -4px;
  left: 0;
  width: 100%;
  height: 2px;
  background: #a47148;
  border-radius: 2px;
}

/* ==== HAMBURGER MENU ==== */
.menu-toggle {
  display: none;
  flex-direction: column;
  cursor: pointer;
}

.menu-toggle span {
  height: 3px;
  width: 25px;
  background: #4b3832;
  margin: 4px 0;
  border-radius: 4px;
  transition: 0.3s;
}

/* ==== RESPONSIVE ==== */
@media (max-width: 768px) {
  nav ul {
    position: absolute;
    top: 70px;
    right: 0;
    background: #fdfcf8;
    flex-direction: column;
    align-items: flex-start;
    width: 200px;
    padding: 1rem 1.5rem;
    border-left: 2px solid #d4a373;
    border-bottom: 2px solid #d4a373;
    border-radius: 0 0 0 12px;
    box-shadow: -4px 8px 15px rgba(0,0,0,0.08);
    display: none;
  }

  nav ul.show {
    display: flex;
  }

  .menu-toggle {
    display: flex;
  }
}
</style>

<nav>
  <div class="logo">adi_artzone</div>
  <div class="menu-toggle" id="menu-toggle">
    <span></span>
    <span></span>
    <span></span>
  </div>
  <ul id="nav-links">
    <li><a href="{{ url('/') }}" class="{{ Request::is('/') ? 'active' : '' }}">Beranda</a></li>
    <li><a href="{{ url('/aktivitas') }}" class="{{ Request::is('aktivitas') ? 'active' : '' }}">Aktivitas</a></li>
    <li><a href="{{ url('/kontak') }}" class="{{ Request::is('kontak') ? 'active' : '' }}">Kontak</a></li>
    <li><a href="{{ url('/about') }}" class="{{ Request::is('about') ? 'active' : '' }}">Tentang</a></li>
  </ul>
</nav>

<script>
  const toggle = document.getElementById('menu-toggle');
  const navLinks = document.getElementById('nav-links');

  toggle.addEventListener('click', () => {
    navLinks.classList.toggle('show');
    toggle.classList.toggle('open');
  });
</script>
