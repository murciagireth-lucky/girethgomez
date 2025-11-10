<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Vendedor | TechZone</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Íconos -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #0d1117;
      font-family: 'Segoe UI', sans-serif;
      color: #e2e8f0;
    }

    /* ===== NAVBAR SUPERIOR ===== */
    .navbar-custom {
      background: linear-gradient(90deg, #111827, #1e293b);
      box-shadow: 0 2px 10px rgba(0,0,0,0.5);
      padding: 10px 20px;
      border-bottom: 2px solid #38bdf8;
    }

    .navbar-custom .navbar-brand {
      color: #38bdf8;
      font-weight: bold;
      font-size: 1.4rem;
    }

    .navbar-custom .nav-link {
      color: #cbd5e1;
      font-weight: 500;
      margin: 0 10px;
      transition: all 0.3s;
      border-radius: 8px;
      padding: 8px 14px;
    }

    .navbar-custom .nav-link:hover,
    .navbar-custom .nav-link.active {
      background-color: #38bdf8;
      color: #0f172a;
      font-weight: 600;
    }

    .navbar-custom .user-info {
      color: #38bdf8;
      font-weight: 600;
    }

    /* ===== CONTENIDO ===== */
    .main-content {
      padding: 30px;
      background: linear-gradient(135deg, #1e293b, #0f172a);
      min-height: 100vh;
    }

    .contenido {
      display: none;
    }

    .contenido.activo {
      display: block;
      animation: fadeIn 0.4s ease-in-out;
    }

    @keyframes fadeIn {
      from {opacity: 0;}
      to {opacity: 1;}
    }

    /* ===== TARJETAS ===== */
    .product-card {
      border: none;
      border-radius: 12px;
      background-color: #111827;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.5);
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .product-card:hover {
      transform: scale(1.03);
      box-shadow: 0 6px 20px rgba(56,189,248,0.3);
    }

    .product-img {
      height: 180px;
      object-fit: cover;
      width: 100%;
    }

    .price-old {
      text-decoration: line-through;
      color: #94a3b8;
      font-size: 0.9rem;
    }

    .price-new {
      color: #38bdf8;
      font-weight: bold;
      font-size: 1.1rem;
    }

    .btn-danger {
      background-color: #38bdf8 !important;
      color: #0f172a !important;
      border: none;
    }

    .btn-danger:hover {
      background-color: #0ea5e9 !important;
      color: white !important;
    }

    .table {
      background-color: #111827;
      color: #e2e8f0;
    }

    .table thead {
      background-color: #38bdf8;
      color: #0f172a;
    }

    .table tbody tr:hover {
      background-color: rgba(56,189,248,0.1);
    }

    .btn-outline-danger {
      border: 1px solid #38bdf8;
      color: #38bdf8;
    }

    .btn-outline-danger:hover {
      background-color: #38bdf8;
      color: #0f172a;
    }

  </style>
</head>
<body>

  <!-- NAVBAR SUPERIOR -->
  <nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container-fluid">
      <a class="navbar-brand" href="#"><i class="bi bi-cpu-fill me-2"></i>TechZone</a>

      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a href="#" class="nav-link active" onclick="mostrarSeccion('productos')"><i class="bi bi-gpu-card me-1"></i>Informe Productos</a>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link" onclick="mostrarSeccion('ventas')"><i class="bi bi-bar-chart-line-fill me-1"></i>Resumen de Ventas</a>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link" onclick="mostrarSeccion('Informes de Productos')"><i class="bi bi-activity me-1"></i>Informes de Productos</a>
        </li>
      </ul>

      <div class="d-flex align-items-center">
        <span class="user-info me-3"><i class="bi bi-person-circle"></i> {{auth()->user()->name}}</span>
        <form action="{{route('logout')}}" method="POST" class="m-0">
          @csrf
          <button type="submit" class="btn btn-sm" style="background-color:#38bdf8; color:#0f172a;">Cerrar Sesión</button>
        </form>
      </div>
    </div>
  </nav>

  <!-- CONTENIDO PRINCIPAL -->
  <div id="productos" class="main-content contenido activo">
    <h4 class="mb-4 text-info">🛍️ Productos en Oferta</h4>

{{-- ✅ MENSAJE DE PRODUCTO REGISTRADO CORRECTAMENTE --}}
@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i>
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<form action="{{route('form_productos')}}">
  <button class="btn btn-danger mb-3">Agregar Producto</button>
</form>


    <div class="row g-4">
      @foreach($producto as $productos)
      <div class="col-md-4">
        <div class="product-card p-2">
          <img src="{{asset('storage/productos/'.$productos->imagen)}}" class="product-img" alt="Producto">
          <div class="p-3">
            <h5>{{$productos->nombre_producto}}</h5>
            <p class="mb-1"><span class="price-old"></span> <span class="price-new">{{$productos->precio}}</span></p>
            <p class="mb-1">{{$productos->descripcion}}</p>
            <div class="d-flex justify-content-between">
              <form action="{{route('actualizar_producto',$productos->id)}}" method="POST">
                @csrf
                <button class="btn btn-outline-danger btn-sm" type="submit"><i class="bi bi-pencil-fill"></i> Editar</button>
              </form>
              <form action="{{route('producto.block',$productos->id)}}" method="POST" onclick="alerta_bloqueo()">
                @csrf
                @method('PUT')
                <button class="btn btn-danger btn-sm" type="submit"><i class="bi bi-trash-fill"></i> Eliminar</button>
              </form>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>

  <div id="ventas" class="main-content contenido">
    <h4 class="mb-4 text-info">📊 Control de Ventas</h4>
<div class="card-body p-0">
      <table class="table align-middle mb-0 border-0" 
             style="background: linear-gradient(180deg, #2196f3, #64b5f6); color: #fff;">
        <thead style="background-color: rgba(0, 0, 0, 0.25);">
          <tr>
            <th class="py-3">🛍️ Producto</th>
            <th>📅 Fecha Venta</th>
            <th>📦 Cantidad</th>
            <th>👤 Cliente</th>
            <th>💰 Total Recaudado</th>
          </tr>
        </thead>
        <tbody>
          @foreach($venta as $v)
          <tr class="border-bottom border-light">
            <td class="fw-semibold"><i class="bi bi-laptop me-2"></i>{{$v->detalle_venta->productos->nombre_producto}}</td>
            <td>{{ $v->created_at->format('d/m/Y H:i') }}</td>
            <td>{{$v->detalle_venta->cantidad}}</td>
            <td>{{$v->detalle_venta->clientes->user->name}}</td>
            <td class="fw-bold text-success">${{ number_format($v->total, 0, ',', '.') }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <div id="Informes de Productos" class="main-content contenido">
    <h4 class="mb-4 text-info">📦 Movimientos de Inventario</h4>
    <div class="card-body bg-light">
      <table class="table align-middle table-hover shadow-sm border-0">
        <thead class="bg-dark text-white">
          <tr>
            <th><i class="bi bi-box-seam"></i> Producto</th>
            <th><i class="bi bi-calendar3"></i> Fecha Movimiento</th>
            <th><i class="bi bi-arrow-repeat"></i> Tipo</th>
            <th><i class="bi bi-hash"></i> Cantidad</th>
            <th><i class="bi bi-card-text"></i> Descripción</th>
            <th><i class="bi bi-cash-stack"></i> Total</th>
          </tr>
        </thead>
        <tbody class="table-group-divider">
          @foreach($movimiento as $m)
          <tr>
            <td class="fw-semibold text-dark">
              <i class="bi bi-laptop me-2 text-danger"></i> {{$m->productos->nombre_producto}}
            </td>
            <td>{{ $m->created_at->format('d/m/Y H:i') }}</td>
            <td>
              <span class="badge 
                {{ $m->tipo_movimientos == 'Entrada' ? 'bg-success' : 
                   ($m->tipo_movimientos == 'Salida' ? 'bg-danger' : 'bg-secondary') }}">
                {{$m->tipo_movimientos}}
              </span>
            </td>
            <td>{{$m->cantidad}}</td>
            <td>{{$m->descripcion}}</td>
            <td class="text-success fw-bold">
              ${{ number_format($m->dinero_venta, 0, ',', '.') }}
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <script>
    function mostrarSeccion(id) {
      const secciones = document.querySelectorAll('.contenido');
      const links = document.querySelectorAll('.nav-link');
      secciones.forEach(s => s.classList.remove('activo'));
      links.forEach(l => l.classList.remove('active'));
      document.getElementById(id).classList.add('activo');
      event.target.classList.add('active');
    }

    function alerta_bloqueo(){
      alert('¿Desea bloquear este producto?');
    }

    window.addEventListener("pageshow", function (event) {
      if (event.persisted || window.performance.getEntriesByType("navigation")[0].type === "back_forward") {
        window.location.href = "{{ route('login') }}";
      }
    });
  </script>

</body>
</html>
