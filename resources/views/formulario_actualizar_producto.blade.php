<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Producto</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #e3f2fd, #bbdefb);
      min-height: 100vh;
    }

    .card {
      border-radius: 1.5rem;
      background-color: #ffffff;
    }

    .form-label {
      color: #0d47a1;
      font-weight: 600;
    }

    input.form-control {
      border-radius: 10px;
      border: 1px solid #90caf9;
      transition: all 0.2s ease-in-out;
    }

    input.form-control:focus {
      border-color: #0d47a1;
      box-shadow: 0 0 6px rgba(13, 71, 161, 0.3);
    }

    .btn-danger {
      background-color: #1565c0;
      border: none;
    }

    .btn-danger:hover {
      background-color: #0d47a1;
    }

    .btn-outline-secondary:hover {
      background-color: #e3f2fd;
      color: #0d47a1;
    }

    h3 {
      color: #0d47a1;
      font-weight: bold;
      letter-spacing: 1px;
    }

    .icon-container {
      background-color: #e3f2fd;
      width: 70px;
      height: 70px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 15px auto;
    }

    .icon-container i {
      font-size: 2rem;
      color: #1565c0;
    }
  </style>
</head>

<body>
  <div class="container py-5 d-flex justify-content-center align-items-center">
    <div class="card shadow-lg p-5 w-100" style="max-width: 520px;">
      
      <div class="icon-container">
        <i class="bi bi-bag-plus-fill"></i>
      </div>
      <h3 class="text-center mb-4">Editar Producto</h3>

      <form action="{{route('producto.update',$ids)}}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
          <label for="precio" class="form-label">💵 Precio</label>
          <input type="number" class="form-control form-control-lg" name="precio" placeholder="Ej: 249000" min="0" required>
        </div>

        <div class="mb-4">
          <label for="stock" class="form-label">📦 Stock Disponible</label>
          <input type="number" class="form-control form-control-lg" name="stock" placeholder="Ej: 10" min="0" required>
        </div>

        <div class="d-flex justify-content-between mt-4">
          <button type="reset" class="btn btn-outline-secondary px-4 py-2">
            <i class="bi bi-x-circle"></i> Limpiar
          </button>
          <button type="submit" class="btn btn-danger px-4 py-2">
            <i class="bi bi-check-circle-fill"></i> Guardar
          </button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
