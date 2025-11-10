<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Mis Compras | TechZone</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    /* ====== BASE ====== */
    :root{
      --bg:#0d0f14;
      --panel:#111217;
      --muted:#bfc9d9;
      --accent-blue:#38bdf8; /* cyan-blue */
      --accent-red:#ff4d4d;
      --card:#171820;
    }

    body{
      background: linear-gradient(180deg, #090b0f 0%, #0f1724 100%);
      color: var(--muted);
      font-family: 'Segoe UI', sans-serif;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
    }

    /* ====== NAVBAR (mezcla rojo-azul) ====== */
    .navbar{
      background: linear-gradient(90deg, rgba(56,189,248,0.12), rgba(255,77,77,0.12));
      border-bottom: 1px solid rgba(255,255,255,0.03);
      backdrop-filter: blur(6px);
      box-shadow: 0 6px 18px rgba(2,6,23,0.6);
    }
    .navbar-brand{
      color:#fff;
      font-weight:700;
      letter-spacing:0.6px;
      text-transform:uppercase;
    }
    .nav-link{ color: rgba(255,255,255,0.9) !important; }
    .nav-link:hover{ color: var(--accent-blue) !important; }

    .btn-outline-light{ 
      border-color: rgba(56,189,248,0.35);
      color: var(--accent-blue);
      background: transparent;
    }
    .btn-outline-light:hover{
      background: linear-gradient(90deg, rgba(56,189,248,0.12), rgba(255,77,77,0.06));
      color: #071022;
    }

    /* ====== CONTENEDOR PRINCIPAL ====== */
    .container-main{
      max-width:1100px;
      margin:48px auto;
      padding:28px;
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      border-radius:14px;
      border: 1px solid rgba(255,255,255,0.03);
      box-shadow: 0 8px 30px rgba(2,6,23,0.7);
    }

    h2{
      color: #fff;
      font-weight:700;
      text-align:center;
      margin-bottom:22px;
      letter-spacing:0.6px;
    }

    /* ====== TABLA -> estilo "panel gamer / tech" ====== */
    .table-tech{
      width:100%;
      border-collapse: separate;
      border-spacing: 0 12px;
    }

    .table-tech thead th{
      background: linear-gradient(90deg, rgba(56,189,248,0.18), rgba(255,77,77,0.12));
      color:#021027;
      padding:14px;
      border-radius:8px;
      text-transform:uppercase;
      font-size:0.85rem;
      letter-spacing:0.6px;
      border: none;
    }

    .table-tech tbody tr{
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      border-radius:12px;
      transition: transform .18s ease, box-shadow .18s ease;
      box-shadow: 0 6px 20px rgba(2,6,23,0.6);
    }
    .table-tech tbody tr:hover{
      transform: translateY(-6px);
      box-shadow: 0 12px 30px rgba(8,20,40,0.6), 0 0 18px rgba(56,189,248,0.04);
    }

    .table-tech td{
      padding:18px;
      vertical-align: middle;
      text-align:center;
      border: none;
      color: var(--muted);
    }

    /* Imagen */
    .prod-thumb{
      width:86px;
      height:86px;
      object-fit:cover;
      border-radius:10px;
      box-shadow: 0 6px 18px rgba(2,6,23,0.7), inset 0 0 16px rgba(56,189,248,0.03);
      border: 1px solid rgba(56,189,248,0.06);
    }

    /* Precios */
    .precio{
      color: var(--accent-blue);
      font-weight:700;
      font-size:1rem;
      text-shadow: 0 0 8px rgba(56,189,248,0.06);
    }

    /* Botones acción */
    .btn-success{
      background: linear-gradient(90deg, #00c853, #00e676);
      border: none;
      color:#021022;
      font-weight:600;
      box-shadow: 0 6px 18px rgba(0,200,83,0.08);
    }
    .btn-success:hover{ transform: translateY(-2px); }

    .btn-danger{
      background: linear-gradient(90deg, #ff5252, #ff1744);
      border:none;
      color:#fff;
      font-weight:600;
      box-shadow: 0 6px 18px rgba(255,77,77,0.06);
    }
    .btn-danger:hover{ transform: translateY(-2px); }

    /* Accento pequeño en la celda de producto */
    .prod-name {
      display:flex;
      flex-direction:column;
      align-items:center;
      gap:6px;
    }
    .prod-name .meta{
      color: rgba(255,255,255,0.55);
      font-size:0.85rem;
    }

    /* Responsive tweaks */
    @media (max-width:768px){
      .table-tech thead th{ display:none; }
      .table-tech tbody td{ display:block; text-align:left; padding:12px 16px; }
      .table-tech tbody tr{ margin-bottom:12px; display:block; }
      .prod-thumb{ width:64px; height:64px; }
      .container-main{ padding:18px; margin:18px; }
    }
  </style>
</head>
<body>
  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-dark px-4">
    <a class="navbar-brand" href="#">💻 TechZone</a>
    <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link" href="/Cliente/dashboard">Comprar</i></a></li>
        <li class="nav-item">
          <a class="nav-link" href="/carrito_productos">ver Carrito
            <span id="contadorCarrito" class="badge bg-danger text-light ms-1"></span>
          </a>
        </li>
        <form action="{{route('logout')}}" method="POST">
          @csrf
          <li class="nav-item"><button type="submit" class="btn btn-outline-light ms-3">Cerrar Sesión</button></li>
        </form>
      </ul>
    </div>
  </nav>

  <!-- CONTENIDO PRINCIPAL -->
  <div class="container-main">
    <h2>🛒 Mis Compras</h2>

    <table class="table-tech">
      <thead>
        <tr>
          <th>Imagen</th>
          <th>Producto</th>
          <th>Cantidad</th>
          <th>Total</th>
          <th>Acciones</th>
        </tr>
      </thead>

      <tbody>
        @foreach($compra as $com)
        <tr>
          <td>
            <img src="{{asset('storage/productos/'.$com->detalle_venta->productos->imagen)}}" alt="Producto" class="prod-thumb">
          </td>

          <td>
            <div class="prod-name">
              <strong>{{$com->detalle_venta->productos->nombre_producto}}</strong>
              <span class="meta">Ofrecido por: {{$com->detalle_venta->productos->vendedores->user->name}}</span>
            </div>
          </td>

          <td>{{$com->detalle_venta->cantidad}}</td>

          <td class="precio">${{ number_format($com->total,0,',','.') }}</td>

          <td>
            <form action="{{route('show_pasarela',$com->id)}}" method="POST" style="display:inline-block;">
              @csrf
              <button type="submit" class="btn btn-success btn-sm mb-1"><i class="bi bi-bag-check"></i> Comprar</button>
            </form>

            <form action="{{route('detalle.block',$com->id)}}" method="POST" style="display:inline-block;">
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

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
