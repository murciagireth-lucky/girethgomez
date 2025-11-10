<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Cliente | SportZone</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Íconos -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    /* ======== ESTILO GENERAL ======== */
    body {
      background-color: #0a0a0a;
      color: #f1f1f1;
      font-family: 'Poppins', sans-serif;
      overflow-x: hidden;
    }

    /* ======== NAVBAR SUPERIOR ======== */
    .navbar {
      background: linear-gradient(90deg, #0d47a1, #1e1e2f);
      box-shadow: 0 3px 15px rgba(0,0,0,0.5);
      z-index: 10;
    }

    .navbar-brand {
      color: #fff;
      font-weight: 700;
      font-size: 1.6rem;
      letter-spacing: 1px;
      text-transform: uppercase;
    }

    .navbar .nav-link {
      color: #fff;
      transition: 0.3s;
      font-weight: 500;
    }

    .navbar .nav-link:hover {
      color: #90caf9;
    }

    .btn-light {
      background-color: #ff4b5c;
      border: none;
      color: #fff;
      transition: 0.3s;
    }

    .btn-light:hover {
      background-color: #ff1f3a;
      color: #fff;
    }

    /* ======== CONTENEDOR PRINCIPAL ======== */
    .dashboard {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      padding: 30px;
    }

    /* ======== SIDEBAR DE CATEGORÍAS ======== */
    .sidebar {
      background: #121212;
      border-radius: 15px;
      padding: 20px;
      width: 260px;
      min-height: 80vh;
      box-shadow: 0 0 20px rgba(255,255,255,0.05);
      position: sticky;
      top: 80px;
    }

    .sidebar h5 {
      color: #90caf9;
      font-weight: 600;
      text-align: center;
      margin-bottom: 20px;
    }

    .category-bar {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .category-bar button {
      border-radius: 12px;
      border: 1px solid #1565c0;
      color: #90caf9;
      background: transparent;
      padding: 10px 15px;
      text-align: left;
      font-weight: 500;
      transition: 0.3s;
    }

    .category-bar button:hover,
    .category-bar button.active {
      background-color: #1565c0;
      color: #fff;
      transform: translateX(4px);
    }

    /* ======== SECCIÓN DE PRODUCTOS ======== */
    .productos {
      flex: 1;
    }

    .productos h4 {
      text-align: center;
      color: #90caf9;
      margin-bottom: 30px;
      text-shadow: 0 0 10px rgba(144,202,249,0.8);
      letter-spacing: 1px;
    }

    .product-card {
      border: none;
      border-radius: 20px;
      background: rgba(30,30,47,0.8);
      color: #fff;
      overflow: hidden;
      box-shadow: 0 4px 25px rgba(0,0,0,0.4);
      backdrop-filter: blur(6px);
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .product-card:hover {
      transform: scale(1.03);
      box-shadow: 0 8px 30px rgba(0,0,0,0.6);
    }

    .product-img {
      height: 220px;
      object-fit: cover;
      width: 100%;
      border-bottom: 2px solid #0d47a1;
    }

    .product-card h6 {
      color: #e3f2fd;
      font-weight: 600;
    }

    .price-old {
      text-decoration: line-through;
      color: #888;
      font-size: 0.9rem;
    }

    .price-new {
      color: #ff5252;
      font-weight: bold;
      font-size: 1.1rem;
    }

    .btn-outline-danger {
      border-color: #90caf9;
      color: #90caf9;
      transition: 0.3s;
    }

    .btn-outline-danger:hover {
      background-color: #90caf9;
      color: #0a0a0a;
    }

    /* ======== FOOTER ======== */
    footer {
      background: #0d47a1;
      color: #fff;
      text-align: center;
      padding: 15px;
      margin-top: 40px;
      box-shadow: 0 -2px 10px rgba(0,0,0,0.4);
    }

    /* ======== ANIMACIÓN ======== */
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(10px);}
      to {opacity: 1; transform: translateY(0);}
    }

    .producto-item {
      animation: fadeIn 0.6s ease forwards;
    }
  </style>
</head>

<body>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg px-4">
    <a class="navbar-brand" href="#">💻 SportZone</a>
    <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link" href="/compras/historial">tus Compras</li>
        <li class="nav-item">
          <a class="nav-link" href="/carrito_productos">Carrito</a>
        </li>
        <form action="{{route('logout')}}" method="POST">
          @csrf
          <li class="nav-item">
            <button type="submit" class="btn btn-light ms-3 px-3 py-1">Cerrar Sesión</button>
          </li>
        </form>
      </ul>
    </div>
  </nav>

  <!-- DASHBOARD -->
  <div class="dashboard">
    
    <!-- SIDEBAR -->
    <aside class="sidebar">
      <h5><i class="bi bi-filter-circle"></i> Categorías</h5>
      <div class="category-bar">
        <button class="btn active" data-category="all">Todos</button>
        @foreach($tipos as $tipo)
          <button class="btn" data-category="{{$tipo->categoria}}">{{$tipo->categoria}}</button>
        @endforeach
      </div>
    </aside>

    <!-- PRODUCTOS -->
    <section class="productos">
      <h4>🚀 Productos en Oferta</h4>
      <div class="row g-4" id="productosContainer">
        @foreach($productos as $producto)
          <div class="col-12 col-sm-6 col-md-4 col-lg-3 producto-item" data-category="{{$producto->tipo_producto->categoria}}">
            <div class="product-card p-3">
              <img src="{{asset('storage/productos/'.$producto->imagen)}}" class="product-img" alt="Producto">
              <div class="p-3">
                <h6 class="mb-1">{{$producto->nombre_producto}}</h6>
                <small class="text-secondary">Ofrecido por: {{$producto->vendedores->user->name}}</small><br>
                <small class="text-secondary">Stock: {{$producto->stock}}</small>
                <div class="mt-2 mb-2">
                  <span class="price-old">$320.000</span><br>
                  <span class="price-new">{{$producto->precio}}</span>
                </div>
                <form action="{{route('info_producto', $producto->id)}}">
                  <button type="submit" class="btn btn-outline-danger w-100">
                    <i class="bi bi-cart-plus-fill"></i> Añadir al carrito
                  </button>
                </form>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </section>

  </div>

  <!-- FOOTER -->
  <footer>
    © 2025 SportZone | Todos los derechos reservados
  </footer>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // --- FILTRADO DE PRODUCTOS ---
    const botones = document.querySelectorAll('.category-bar button');
    const productos = document.querySelectorAll('.producto-item');

    botones.forEach(boton => {
      boton.addEventListener('click', () => {
        botones.forEach(b => b.classList.remove('active'));
        boton.classList.add('active');

        const categoria = boton.getAttribute('data-category');

        productos.forEach(p => {
          if (categoria === 'all' || p.getAttribute('data-category') === categoria) {
            p.style.display = 'block';
          } else {
            p.style.display = 'none';
          }
        });
      });
    });
  </script>

</body>
</html>
