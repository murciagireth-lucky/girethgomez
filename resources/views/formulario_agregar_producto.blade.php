<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Agregar Producto | TechZone</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Íconos -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #0f172a, #1e293b);
      font-family: 'Segoe UI', sans-serif;
      color: #e2e8f0;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 30px;
    }

    .card {
      background-color: #111827;
      border: 1px solid rgba(56, 189, 248, 0.2);
      border-radius: 16px;
      box-shadow: 0 6px 25px rgba(0, 0, 0, 0.6);
      color: #e2e8f0;
    }

    h3 {
      color: #38bdf8;
      font-weight: bold;
      text-shadow: 0 0 8px rgba(56, 189, 248, 0.4);
    }

    .form-label {
      color: #94a3b8;
      font-weight: 600;
    }

    .form-control, .form-select {
      background-color: #1e293b;
      border: 1px solid #334155;
      color: #e2e8f0;
      border-radius: 10px;
      transition: all 0.3s;
    }

    .form-control:focus, .form-select:focus {
      border-color: #38bdf8;
      box-shadow: 0 0 10px rgba(56, 189, 248, 0.4);
      background-color: #0f172a;
      color: #e2e8f0;
    }

    .btn-danger {
      background-color: #38bdf8;
      border: none;
      color: #0f172a;
      font-weight: bold;
      border-radius: 10px;
      transition: all 0.3s;
    }

    .btn-danger:hover {
      background-color: #0ea5e9;
      color: #fff;
      transform: scale(1.05);
    }

    .btn-outline-secondary {
      border-color: #64748b;
      color: #94a3b8;
      border-radius: 10px;
      transition: all 0.3s;
    }

    .btn-outline-secondary:hover {
      background-color: #334155;
      color: #e2e8f0;
    }

    input[type="file"]::-webkit-file-upload-button {
      background-color: #38bdf8;
      border: none;
      color: #0f172a;
      border-radius: 8px;
      padding: 6px 12px;
      font-weight: 600;
      transition: 0.3s;
    }

    input[type="file"]::-webkit-file-upload-button:hover {
      background-color: #0ea5e9;
      color: white;
    }

    .tech-border {
      position: relative;
      border: 2px solid transparent;
      border-image: linear-gradient(90deg, #38bdf8, #0ea5e9);
      border-image-slice: 1;
      border-radius: 16px;
      padding: 2px;
    }

    .card-inner {
      background-color: #111827;
      border-radius: 14px;
      padding: 30px;
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="tech-border shadow-lg mx-auto" style="max-width: 720px;">
      <div class="card-inner">
        <h3 class="text-center mb-4"><i class="bi bi-cpu-fill me-2"></i>Agregar Nuevo Producto</h3>

        <form action="{{route('post_productos')}}" enctype="multipart/form-data" method="POST">
          @csrf

          <!-- Sección 1: Nombre + Categoría -->
          <div class="row">
            <div class="col-md-7 mb-3">
              <label for="nombre" class="form-label">Nombre del producto</label>
              <input type="text" class="form-control" name="nombre_producto" placeholder="Ej: Tarjeta Gráfica RTX 4080" required>
            </div>
            <div class="col-md-5 mb-3">
              <label for="categoria" class="form-label">Categoría</label>
              <select name="fk_id_tipo_producto" class="form-select" required>
                @foreach($ids as $id)
                <option value="{{$id->id}}">{{$id->categoria}}</option>
                @endforeach
              </select>
            </div>
          </div>

          <!-- Sección 2: Precio + Stock -->
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="precio" class="form-label">Precio</label>
              <input type="number" class="form-control" name="precio" placeholder="Ej: 2490000" required>
            </div>
            <div class="col-md-6 mb-3">
              <label for="stock" class="form-label">Stock disponible</label>
              <input type="number" class="form-control" name="stock" placeholder="Ej: 10" required>
            </div>
          </div>

          <!-- Sección 3: Descripción -->
          <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea class="form-control" name="descripcion" rows="3" placeholder="Describe brevemente el producto" required></textarea>
          </div>

          <!-- Sección 4: Imagen -->
          <div class="mb-4">
            <label for="imagen" class="form-label">Imagen del producto</label>
            <input type="file" class="form-control" name="imagen" accept="image/*">
          </div>

          <!-- Botones -->
          <div class="d-flex justify-content-between mt-4">
            <button type="reset" class="btn btn-outline-secondary">
              <i class="bi bi-x-circle"></i> Limpiar
            </button>
            <button type="submit" class="btn btn-danger">
              <i class="bi bi-check-circle-fill"></i> Guardar Producto
            </button>
          </div>

        </form>
      </div>
    </div>
  </div>

</body>
</html>
