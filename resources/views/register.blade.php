<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro | TechZone</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #0f172a;
      font-family: 'Poppins', sans-serif;
      color: #e2e8f0;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding: 20px;
    }

    .register-container {
      background: linear-gradient(145deg, #1e293b, #0f172a);
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.4);
      padding: 40px;
      width: 100%;
      max-width: 500px;
      text-align: center;
      border: 1px solid #334155;
    }

    h2 {
      color: #38bdf8;
      margin-bottom: 25px;
      font-weight: 700;
      text-shadow: 0 0 10px rgba(56,189,248,0.5);
    }

    .btn-toggle {
      border: 2px solid #38bdf8;
      color: #38bdf8;
      background: transparent;
      margin: 0 10px;
      width: 45%;
      transition: 0.3s;
      font-weight: 500;
      border-radius: 8px;
    }

    .btn-toggle.active,
    .btn-toggle:hover {
      background-color: #38bdf8;
      color: #0f172a;
      box-shadow: 0 0 15px rgba(56,189,248,0.7);
    }

    .btn-custom {
      background-color: #38bdf8;
      color: #0f172a;
      border: none;
      width: 100%;
      margin-top: 15px;
      transition: 0.3s;
      font-weight: 600;
      border-radius: 8px;
    }

    .btn-custom:hover {
      background-color: #0ea5e9;
      box-shadow: 0 0 10px rgba(56,189,248,0.7);
    }

    .form-control {
      background-color: #1e293b;
      border: 1px solid #334155;
      color: #e2e8f0;
      border-radius: 8px;
    }

    .form-control:focus {
      border-color: #38bdf8;
      box-shadow: 0 0 5px rgba(56,189,248,0.5);
      background-color: #1e293b;
      color: #fff;
    }

    .form-section {
      display: none;
      margin-top: 20px;
    }

    .form-section.active {
      display: block;
      animation: fadeIn 0.4s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .login-link {
      display: block;
      margin-top: 15px;
      color: #38bdf8;
      font-weight: 500;
      text-decoration: none;
    }

    .login-link:hover {
      color: #0ea5e9;
      text-shadow: 0 0 8px rgba(56,189,248,0.7);
    }

    label {
      color: #94a3b8;
    }

    .alert-danger {
      background-color: #1e293b;
      border-color: #ef4444;
      color: #f87171;
    }
  </style>
</head>
<body>
  @if($errors->any())
  <div class="alert alert-danger">
    <ul>
      @foreach($errors->all() as $error)
      <li>{{$error}}</li>
      @endforeach
    </ul>
  </div>
  @endif

  <div class="register-container">
    <h2>Crear cuenta en <span style="color:#0ea5e9;">TechZone</span></h2>

    <div class="mb-3 d-flex justify-content-center">
      <button id="btnCliente" class="btn btn-toggle active">Cliente</button>
      <button id="btnVendedor" class="btn btn-toggle">Vendedor</button>
    </div>

    <!-- FORM CLIENTE -->
    <form id="formCliente" action="{{route('registroPost')}}" class="form-section active" method="POST">
      @csrf
      <div class="mb-3 text-start">
        <label class="form-label">Nombre completo</label>
        <input type="text" name="name" class="form-control" placeholder="Tu nombre" required>
      </div>
      <div class="mb-3 text-start">
        <label class="form-label">Correo electrónico</label>
        <input type="email" name="email" class="form-control" placeholder="Tu correo" required>
      </div>
      <div class="mb-3 text-start">
        <label class="form-label">Contraseña</label>
        <input type="password" name="password" class="form-control" placeholder="Tu contraseña" required>
      </div>
      <div class="mb-3 text-start">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono" class="form-control" placeholder="Ej: +57 1234567890" required>
        <input type="hidden" name="rol" value="cliente">
      </div>
      <button type="submit" class="btn btn-custom">Registrarme como Cliente</button>
    </form>

    <!-- FORM VENDEDOR -->
    <form id="formVendedor" action="{{route('registroPost')}}" class="form-section" method="POST">
      @csrf
      <div class="mb-3 text-start">
        <label class="form-label">Nombre completo</label>
        <input type="text" name="name" class="form-control" placeholder="Tu nombre" required>
      </div>
      <div class="mb-3 text-start">
        <label class="form-label">Correo electrónico</label>
        <input type="email" name="email" class="form-control" placeholder="Tu correo" required>
      </div>
      <div class="mb-3 text-start">
        <label class="form-label">Contraseña</label>
        <input type="password" name="password" class="form-control" placeholder="Tu contraseña" required>
      </div>
      <div class="mb-3 text-start">
        <label class="form-label">Nombre del local</label>
        <input type="text" name="Nombre_local" class="form-control" placeholder="Ej: TechStore Pro" required>
      </div>
      <div class="mb-3 text-start">
        <label class="form-label">Dirección del local</label>
        <input type="text" name="Direccion_local" class="form-control" placeholder="Ej: Calle 123 #45-67" required>
        <input type="hidden" name="rol" value="vendedor">
      </div>
      <div class="mb-3 text-start">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono" class="form-control" placeholder="Ej: +57 1234567890" required>
      </div>
      <button type="submit" class="btn btn-custom">Registrarme como Vendedor</button>
    </form>

    <a href="/login" class="login-link">
      ¿Ya tienes cuenta? Inicia sesión
    </a>
  </div>

  <script>
    const btnCliente = document.getElementById('btnCliente');
    const btnVendedor = document.getElementById('btnVendedor');
    const formCliente = document.getElementById('formCliente');
    const formVendedor = document.getElementById('formVendedor');

    btnCliente.addEventListener('click', () => {
      btnCliente.classList.add('active');
      btnVendedor.classList.remove('active');
      formCliente.classList.add('active');
      formVendedor.classList.remove('active');
    });

    btnVendedor.addEventListener('click', () => {
      btnVendedor.classList.add('active');
      btnCliente.classList.remove('active');
      formVendedor.classList.add('active');
      formCliente.classList.remove('active');
    });
  </script>

  <script>
    window.addEventListener("pageshow", function (event) {
        if (event.persisted || window.performance.getEntriesByType("navigation")[0].type === "back_forward") {
            window.location.href = "{{ route('login') }}";
        }
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
