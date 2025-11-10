<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pasarela de Pagos | TechZone</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #0f172a;
      font-family: 'Segoe UI', sans-serif;
      color: #e2e8f0;
    }

    .navbar {
      background: linear-gradient(90deg, #1e3a8a, #0ea5e9);
      box-shadow: 0 0 20px rgba(59,130,246,0.3);
    }

    .navbar-brand {
      color: #e0f2fe;
      font-weight: bold;
      font-size: 1.3rem;
    }

    .navbar-brand:hover {
      color: #38bdf8;
    }

    .card {
      background: #1e293b;
      border: 1px solid #38bdf8;
      border-radius: 15px;
      box-shadow: 0 0 25px rgba(56,189,248,0.2);
    }

    .card-header {
      background: linear-gradient(90deg, #0ea5e9, #1e3a8a);
      color: white;
      font-weight: bold;
      letter-spacing: 1px;
      border-top-left-radius: 15px;
      border-top-right-radius: 15px;
    }

    .form-control, .form-select {
      background-color: #0f172a;
      border: 1px solid #38bdf8;
      color: #e2e8f0;
      border-radius: 10px;
      transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
      box-shadow: 0 0 10px #38bdf8;
      border-color: #38bdf8;
    }

    .btn-primary {
      background: linear-gradient(90deg, #0ea5e9, #1e3a8a);
      border: none;
      border-radius: 10px;
      font-weight: 600;
      letter-spacing: 0.5px;
      transition: 0.3s;
    }

    .btn-primary:hover {
      box-shadow: 0 0 15px #38bdf8;
      transform: translateY(-2px);
    }

    .list-group-item {
      background-color: #0f172a;
      border: 1px solid #1e3a8a;
      color: #e2e8f0;
      border-radius: 10px;
    }

    .text-blue {
      color: #38bdf8 !important;
    }

    .footer {
      color: #94a3b8;
    }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg px-4">
    <a class="navbar-brand" href="#">💻 TechZone</a>
  </nav>

  <!-- CONTENEDOR PRINCIPAL -->
  <div class="container my-5">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card shadow-lg p-4">
          <div class="card-header text-center fs-5">
            🧾 Pasarela de Pagos
          </div>

          <div class="card-body">
            <h5 class="mb-4 text-center text-blue">Resumen de Compra</h5>

            <ul class="list-group mb-4">
              <li class="list-group-item d-flex justify-content-between fw-bold">
                <span>{{$detalle->productos->nombre_producto}}</span>
                <span>Cantidad {{$detalle->cantidad}}</span>
                <span>Total: {{$detalle->subtotal}}</span>
              </li>
              <li class="list-group-item fw-semibold">
                <p>Dueño: {{$detalle->productos->vendedores->user->name}}</p>
                <p>Dirección: {{$detalle->productos->vendedores->direccion_local}}</p>
                <p>Local: {{$detalle->productos->vendedores->nombre_local}}</p>
              </li>
            </ul>

            <form action="{{route('ventaspost',['id'=>$detalle->id,'subtotal'=>$detalle->subtotal])}}" method="POST">
              @csrf
              <input type="hidden" value="{{$detalle->subtotal}}" name ="total">

              <h6 class="text-blue mb-3">Método de Pago</h6>
              <div class="mb-4">
                <select class="form-select" name="Metodo_Pago">
                  <option selected>Tarjeta de crédito o débito</option>
                  <option value="PSE - Pago en línea">PSE - Pago en línea</option>
                  <option value="Paypal">PayPal</option>
                </select>
              </div>

              <div class="row mb-4">
                <div class="col-md-8 mb-3">
                  <label class="form-label">Número de Tarjeta</label>
                  <input type="text" class="form-control" placeholder="1234 5678 9012 3456">
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">CVV</label>
                  <input type="text" class="form-control" placeholder="123">
                </div>
              </div>

              <div class="row mb-4">
                <div class="col-md-6">
                  <label class="form-label">Fecha de Expiración</label>
                  <input type="text" class="form-control" placeholder="MM/AA">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Titular</label>
                  <input type="text" class="form-control" placeholder="Nombre Apellido">
                </div>
              </div>

              <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary btn-lg">
                  <i class="bi bi-lock-fill"></i> Pagar Ahora
                </button>
              </div>
            </form>
          </div>
        </div>

        <div class="text-center mt-4 footer small">
          <p>🔒 Pago 100% seguro con cifrado SSL</p>
          <p>© 2025 TechZone | Todos los derechos reservados</p>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
