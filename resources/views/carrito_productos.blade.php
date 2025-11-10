<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Carrito de Compras | SportZone</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Íconos -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: #0a192f;
      font-family: 'Poppins', sans-serif;
      color: #e0e6ed;
    }

    /* NAVBAR */
    .navbar {
      background: linear-gradient(90deg, #0d47a1, #1565c0);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    }

    .navbar-brand {
      color: #fff;
      font-weight: bold;
      font-size: 1.6rem;
    }

    .navbar .nav-link {
      color: #e3f2fd;
      font-weight: 500;
    }

    .navbar .nav-link:hover {
      color: #90caf9;
    }

    .btn-outline-light {
      border-color: #90caf9;
      color: #90caf9;
    }

    .btn-outline-light:hover {
      background-color: #90caf9;
      color: #0a192f;
    }

    /* CONTENEDOR PRINCIPAL */
    .container {
      background: #112240;
      border-radius: 15px;
      padding: 30px;
      margin-top: 40px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.4);
    }

    h2 {
      color: #90caf9;
      font-weight: 700;
      margin-bottom: 30px;
      text-align: center;
      text-shadow: 0 0 10px rgba(144,202,249,0.6);
    }

    /* TABLA */
    .table {
      border-collapse: separate;
      border-spacing: 0 10px;
      width: 100%;
      color: #fff;
    }

    .table thead tr {
      background: linear-gradient(90deg, #1565c0, #0d47a1);
      color: #fff;
      border-radius: 10px;
    }

    .table thead th {
      border: none;
      text-align: center;
      padding: 15px;
      letter-spacing: 0.5px;
    }

    .table tbody tr {
      background-color: #1e293b;
      transition: all 0.3s;
      border-radius: 10px;
    }

    .table tbody tr:hover {
      background-color: #243b55;
      transform: scale(1.01);
    }

    .table tbody td {
      text-align: center;
      vertical-align: middle;
      padding: 15px;
      border: none;
    }

    /* BOTONES */
    .btn-success {
      background-color: #00c853;
      border: none;
      transition: 0.3s;
    }

    .btn-success:hover {
      background-color: #00e676;
      transform: scale(1.05);
    }

    .btn-danger {
      background-color: #ff1744;
      border: none;
      transition: 0.3s;
    }

    .btn-danger:hover {
      background-color: #ff5252;
      transform: scale(1.05);
    }

    /* PIE DE PÁGINA */
    footer {
      text-align: center;
      color: #90caf9;
      margin-top: 60px;
      padding: 20px;
      font-size: 0.9rem;
    }

    /* ANIMACIÓN */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(15px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .table tbody tr {
      animation: fadeInUp 0.5s ease forwards;
    }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-dark px-4">
    <a class="navbar-brand" href="#">🏅 SportZone</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item">
          <a class="nav-link" href="/Cliente/dashboard">Comprar</a>
        </li>
        <li class="nav-item">
          <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-outline-light ms-2">Cerrar Sesión</button>
          </form>
        </li>
      </ul>
    </div>
  </nav>

  <!-- CONTENEDOR PRINCIPAL -->
  <div class="container">
    <h2><i class="bi bi-cart4"></i> Carrito de Compras</h2>
    <table class="table align-middle">
      <thead>
        <tr>
          <th>🛒 Producto</th>
          <th>📦 Cantidad</th>
          <th>💲 Precio Unitario</th>
          <th>👤 Dueño</th>
          <th>💰 Subtotal</th>
          <th>⚙️ Acción</th>
        </tr>
      </thead>
      <tbody>
        @foreach($carritos as $car)
        <tr>
          <td>{{$car->productos->nombre_producto}}</td>
          <td>{{$car->cantidad}}</td>
          <td>${{number_format($car->productos->precio, 0, ',', '.')}}</td>
          <td>{{$car->productos->vendedores->user->name}}</td>
          <td>${{number_format($car->subtotal, 0, ',', '.')}}</td>
          <td>
            <form action="{{route('show_pasarela',$car->id)}}" method="POST" class="d-inline">
              @csrf
              <button type="submit" class="btn btn-success btn-sm mb-1"><i class="bi bi-bag-check"></i> Comprar</button>
            </form>
            <form action="{{route('detalle.block',$car->id)}}" method="POST" class="d-inline">
              @csrf
              @method('PUT')
              <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-x-circle"></i> Cancelar</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <footer>© 2025 SportZone | Interfaz renovada 💙</footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
