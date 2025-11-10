<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar Sesión | TechZone</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #0f172a;
      font-family: 'Segoe UI', sans-serif;
      color: #e2e8f0;
    }

    .container-login {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: radial-gradient(circle at top, #1e293b, #0f172a);
      padding: 20px;
    }

    .login-card {
      background: linear-gradient(135deg, #1e293b, #0f172a);
      border-radius: 15px;
      box-shadow: 0 0 25px rgba(0,0,0,0.4);
      width: 400px;
      padding: 35px;
      border: 1px solid #334155;
    }

    .btn-blue {
      background-color: #38bdf8;
      color: #0f172a;
      font-weight: 600;
      border-radius: 8px;
      transition: 0.3s;
    }

    .btn-blue:hover {
      background-color: #0ea5e9;
      box-shadow: 0 0 10px rgba(56,189,248,0.7);
    }

    .logo {
      text-align: center;
      margin-bottom: 25px;
    }

    .logo h2 {
      color: #38bdf8;
      font-weight: bold;
      text-shadow: 0 0 10px rgba(56,189,248,0.7);
    }

    .form-control {
      background-color: #1e293b;
      border: 1px solid #334155;
      color: #e2e8f0;
      border-radius: 8px;
    }

    .form-control:focus {
      border-color: #38bdf8;
      box-shadow: 0 0 8px rgba(56,189,248,0.5);
      background-color: #1e293b;
      color: #fff;
    }

    label {
      color: #93a3b8;
    }

    a {
      color: #38bdf8;
    }

    a:hover {
      color: #0ea5e9;
      text-shadow: 0 0 8px rgba(56,189,248,0.7);
    }

    .alert-danger {
      background-color: #1e293b;
      border-color: #ef4444;
      color: #f87171;
    }
  </style>
</head>

<body>
  <div class="container-login">

    @if($errors->any())
    <div class="login-card mb-4">
      <ul>
        @foreach ($errors->all() as $error)
        <li>{{$error}}</li>
        @endforeach
      </ul>
    </div>
    @endif

    <div class="login-card">
      <div class="logo">
        <h2>💻 TechZone</h2>
        <p class="text-muted" style="color:#94a3b8 !important;">Tu tienda de tecnología</p>
      </div>

      <form class="form-cliente" action="{{route('loginpost')}}" method="POST">
        @csrf
        <div class="mb-3">
          <label for="emailCliente" class="form-label">Correo electrónico</label>
          <input type="email" name="email" class="form-control" id="emailCliente" required>
        </div>
        <div class="mb-3">
          <label for="passwordCliente" class="form-label">Contraseña</label>
          <input type="password" name="password" class="form-control" id="passwordCliente" required>
        </div>

        <button type="submit" class="btn btn-blue w-100">Iniciar sesión</button>

        <div class="text-center mt-3">
          <a href="/registro" class="text-decoration-none">¿No tienes cuenta? Regístrate</a>
        </div>
      </form>
    </div>
  </div>
</body>

<script>
  window.addEventListener("pageshow", function (event) {
    if (event.persisted || window.performance.getEntriesByType("navigation")[0].type === "back_forward") {
      window.location.href = "{{ route('login') }}";
    }
  });
</script>

</html>
