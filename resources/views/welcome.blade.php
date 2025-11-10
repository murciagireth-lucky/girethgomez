<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TechZone | Tienda de Cómputo</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Íconos -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }

    /* Navbar */
    .navbar {
      background-color: #0d6efd;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .navbar-brand {
      font-weight: 700;
      font-size: 1.6rem;
      color: white !important;
    }
    .nav-link {
      color: white !important;
      font-weight: 500;
    }
    .nav-link:hover {
      color: #dbeafe !important;
    }

    /* Hero */
    .hero {
      background: url('https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
      height: 65vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      text-align: center;
      position: relative;
    }
    .hero::after {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.55);
    }
    .hero-content {
      position: relative;
      z-index: 2;
    }
    .hero h1 {
      font-size: 3rem;
      font-weight: 700;
    }
    .hero p {
      font-size: 1.2rem;
    }

    /* Categorías */
    .categories {
      background-color: white;
      padding: 60px 0;
      border-bottom: 1px solid #e5e7eb;
    }
    .category-card {
      text-align: center;
      transition: transform 0.3s;
    }
    .category-card:hover {
      transform: translateY(-5px);
    }
    .category-card i {
      font-size: 3rem;
      color: #0d6efd;
    }

    /* Productos */
    .products {
      padding: 60px 0;
    }
    .product-card {
      border: none;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      transition: transform 0.3s;
    }
    .product-card:hover {
      transform: scale(1.03);
    }
    .product-card img {
      height: 220px;
      object-fit: cover;
    }

    /* Footer */
    footer {
      background-color: #0d6efd;
      color: white;
      padding: 50px 0;
    }
    footer a {
      color: #dbeafe;
      text-decoration: none;
    }
    footer a:hover {
      color: white;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand" href="#">TechZone</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="/login">Inicia Sesion</a></li>
          <li class="nav-item"><a class="nav-link" href="/registro">Registrate</a></li>>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero -->
  <section class="hero">
    <div class="hero-content">
      <h1>Todo en tecnología al mejor precio</h1>
      <p>Encuentra laptops, periféricos y componentes de alto rendimiento</p>
      <a href="#" class="btn btn-light btn-lg mt-3"><i class="bi bi-shop me-2"></i>Ver Tienda</a>
    </div>
  </section>

  <!-- Categorías -->
  <section class="categories text-center">
    <div class="container">
      <h2 class="mb-5 fw-bold">Explora por categoría</h2>
      <div class="row g-4">
        <div class="col-md-3 col-sm-6">
          <div class="category-card">
            <i class="bi bi-laptop"></i>
            <h5 class="mt-3">Laptops</h5>
            <p class="text-muted">Equipos potentes y portátiles</p>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="category-card">
            <i class="bi bi-display"></i>
            <h5 class="mt-3">Monitores</h5>
            <p class="text-muted">Pantallas de alta definición</p>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="category-card">
            <i class="bi bi-keyboard"></i>
            <h5 class="mt-3">Periféricos</h5>
            <p class="text-muted">Teclados, ratones y más</p>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="category-card">
            <i class="bi bi-cpu"></i>
            <h5 class="mt-3">Componentes</h5>
            <p class="text-muted">Actualiza tu PC fácilmente</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Productos -->
  <section class="products">
    <div class="container">
      <h2 class="text-center mb-5 fw-bold">Productos Destacados</h2>
      <div class="row g-4">
        <div class="col-md-3">
          <div class="card product-card">
            <img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80" alt="">
            <div class="card-body text-center">
              <h5>Laptop ASUS ROG</h5>
              <p class="text-muted">RTX 4060 · 16GB RAM</p>
              <p class="fw-bold text-primary">$5.499.000</p>
              <a href="#" class="btn btn-outline-primary btn-sm">Comprar</a>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card product-card">
            <img src="https://images.unsplash.com/photo-1587202372616-b782c6c2b912?auto=format&fit=crop&w=800&q=80" alt="">
            <div class="card-body text-center">
              <h5>Monitor Samsung 27"</h5>
              <p class="text-muted">165Hz · Full HD</p>
              <p class="fw-bold text-primary">$1.299.000</p>
              <a href="#" class="btn btn-outline-primary btn-sm">Comprar</a>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card product-card">
            <img src="https://images.unsplash.com/photo-1606813902911-d019f83e1c49?auto=format&fit=crop&w=800&q=80" alt="">
            <div class="card-body text-center">
              <h5>Teclado Mecánico RGB</h5>
              <p class="text-muted">Switches Red</p>
              <p class="fw-bold text-primary">$349.000</p>
              <a href="#" class="btn btn-outline-primary btn-sm">Comprar</a>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card product-card">
            <img src="https://images.unsplash.com/photo-1587202372616-b782c6c2b912?auto=format&fit=crop&w=800&q=80" alt="">
            <div class="card-body text-center">
              <h5>Mouse Gamer Logitech</h5>
              <p class="text-muted">RGB · Inalámbrico</p>
              <p class="fw-bold text-primary">$299.000</p>
              <a href="#" class="btn btn-outline-primary btn-sm">Comprar</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container text-center text-md-start">
      <div class="row">
        <div class="col-md-4 mb-4">
          <h5>TechZone</h5>
          <p>Tu aliado en tecnología. Equipos, periféricos y componentes de última generación.</p>
        </div>
        <div class="col-md-4 mb-4">
          <h6>Enlaces Rápidos</h6>
          <ul class="list-unstyled">
            <li><a href="#">Inicio</a></li>
            <li><a href="#">Productos</a></li>
            <li><a href="#">Ofertas</a></li>
            <li><a href="#">Contacto</a></li>
          </ul>
        </div>
        <div class="col-md-4">
          <h6>Síguenos</h6>
          <a href="#" class="me-3"><i class="bi bi-facebook fs-4"></i></a>
          <a href="#" class="me-3"><i class="bi bi-instagram fs-4"></i></a>
          <a href="#"><i class="bi bi-twitter fs-4"></i></a>
        </div>
      </div>
      <div class="text-center mt-4">
        <p class="mb-0">&copy; 2025 TechZone. Todos los derechos reservados.</p>
      </div>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
