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
      box-shadow: 0 0 20px rgba(59,130,246,0.4);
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
      background-color: #1e293b;
      border: 1px solid #38bdf8;
      border-radius: 16px;
      box-shadow: 0 0 25px rgba(56,189,248,0.2);
      transition: transform 0.3s ease;
    }

    .card:hover {
      transform: scale(1.02);
    }

    .card-header {
      background: linear-gradient(90deg, #0ea5e9, #1e3a8a);
      color: white;
      font-weight: bold;
      letter-spacing: 0.5px;
      border-top-left-radius: 16px;
      border-top-right-radius: 16px;
      text-shadow: 0 0 5px rgba(255,255,255,0.3);
    }

    .list-group-item {
      background-color: #0f172a;
      border: 1px solid #1e3a8a;
      color: #e2e8f0;
      border-radius: 10px;
    }

    input[type="number"] {
      background-color: #0f172a;
      border: 1px solid #38bdf8;
      color: #e2e8f0;
      border-radius: 10px;
      padding: 5px 10px;
      text-align: center;
      width: 100px;
      transition: all 0.3s;
    }

    input[type="number"]:focus {
      outline: none;
      box-shadow: 0 0 10px #38bdf8;
      border-color: #38bdf8;
    }

    .btn-success {
      background: linear-gradient(90deg, #0ea5e9, #1e3a8a);
      border: none;
      border-radius: 10px;
      font-weight: 600;
      letter-spacing: 0.5px;
      transition: 0.3s;
    }

    .btn-success:hover {
      box-shadow: 0 0 15px #38bdf8;
      transform: translateY(-2px);
    }

    .btn-danger {
      background: #1e293b;
      color: #38bdf8;
      border: 1px solid #38bdf8;
      border-radius: 10px;
      transition: 0.3s;
    }

    .btn-danger:hover {
      background: #0ea5e9;
      color: white;
      box-shadow: 0 0 10px #38bdf8;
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
            <h5 class="mb-4 text-center text-blue">🧠 Info Producto de Compra</h5>

            <ul class="list-group mb-4">
              <li class="list-group-item d-flex justify-content-between">
                <span>Nombre del Producto:</span>
                <span class="fw-bold">{{$id->nombre_producto}}</span>
              </li>
              <li class="list-group-item d-flex justify-content-between">
                <span>Precio:</span>
                <span class="fw-bold">{{$id->precio}}</span>
              </li>
              <li class="list-group-item d-flex justify-content-between">
                <span>Vendedor:</span>
                <span>{{$id->vendedores->user->name}}</span>
              </li>
              <li class="list-group-item d-flex justify-content-between">
                <span>Stock Disponible:</span>
                <span>{{$id->stock}}</span>
              </li>
              <form action="{{route('carritopost',$id->id)}}" method="POST" class="w-100 mt-3">
                @csrf
                <li class="list-group-item d-flex flex-column align-items-center text-center fw-bold">
                  <label for="cantidad" class="mb-2 text-blue">Cantidad que deseas llevar</label>
                  <input id="cantidad" name="cantidad" type="number" min="1" max="{{$id->stock}}">
                </li>
            </ul> 

            <div class="d-flex justify-content-between mt-4">
              <button class="btn btn-danger"><i class="bi bi-x-circle"></i> Cancelar</button>
              <button class="btn btn-success"><i class="bi bi-cart-fill"></i> Enviar al Carrito</button>
            </div>
            </form>
          </div>
        </div>

        <div class="text-center mt-4 footer small">
          <p>⚡ Estilo TechZone | Compra segura y moderna</p>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const inputCantidad = document.getElementById('cantidad');
    const stockMaximo = parseInt(inputCantidad.max);

    inputCantidad.addEventListener('input', () => {
      const valor = parseInt(inputCantidad.value);
      if (valor > stockMaximo) {
        alert('No puedes superar la cantidad máxima de los productos (Stock: ' + stockMaximo + ')');
        inputCantidad.value = stockMaximo;
      } else if (valor < 1) {
        alert('La cantidad mínima es 1');
        inputCantidad.value = 1;
      }
    });
  </script>
</body>
</html>
