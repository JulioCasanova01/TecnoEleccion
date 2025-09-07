<?php 
  session_start();
  if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
      header("Location: login_admin.php");
      exit();
  }
  include '../../conexion.php';

  // Consultar encuestas creadas
  $stmt = $conn->prepare("SELECT id, titulo, descripcion, fecha_creacion, codigo FROM encuestas WHERE id_usuario = ? ORDER BY fecha_creacion DESC");
  $id_usuario = $_SESSION['id_usuario'];
  $stmt->bind_param("i", $id_usuario);
  $stmt->execute();
  $result = $stmt->get_result();
  $encuestas = $result->fetch_all(MYSQLI_ASSOC);
  $stmt->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de Encuestas</title>
  <link rel="icon" href="../img/logo_misael.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

  <style>
    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      padding: 20px;
      color: #1e293b;
    }

    header {
      text-align: center;
      margin-bottom: 30px;
    }

    header h1 {
      font-size: 2rem;
      font-weight: 700;
      color: #fff;
      margin-bottom: 10px;
    }

    header p {
      color: rgba(255, 255, 255, 0.9);
      font-size: 1rem;
    }

    .card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
      padding: 30px;
      margin-bottom: 25px;
      animation: fadeIn 0.8s ease-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }

    th, td {
      padding: 14px 16px;
      border-bottom: 1px solid #e5e7eb;
      text-align: left;
      font-size: 0.95rem;
    }

    th {
      background: #ef4444;
      color: #fff;
      font-weight: 600;
    }

    tr:hover {
      background: #fef3c7;
    }

    .btn {
      background: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%);
      color: white;
      border: none;
      margin-top: 9px;
      padding: 12px 18px;
      border-radius: 12px;
      font-size: 0.95rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
      display: inline-block;
      text-align: center;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(239, 68, 68, 0.3);
    }

    form .input-group {
      margin-bottom: 15px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      font-size: 0.9rem;
      color: #374151;
    }

    input, textarea {
      width: 96%;
      padding: 12px 14px;
      border: 1px solid #d1d5db;
      border-radius: 12px;
      font-size: 0.95rem;
      outline: none;
      transition: border 0.3s;
    }

    input:focus, textarea:focus {
      border-color: #ef4444;
    }

    textarea {
      resize: none;
      height: 100px;
    }

    .error {
      background: #fee2e2;
      color: #b91c1c;
      padding: 10px;
      border-radius: 10px;
      margin-bottom: 15px;
      font-size: 0.9rem;
    }

    /* 📱 RESPONSIVE DESIGN */
    @media (max-width: 768px) {
      header h1 {
        font-size: 1.5rem;
      }

      .card {
        padding: 20px;
      }

      .btn {
        display: block;
        width: 100%;
        margin-bottom: 10px;
      }

      table {
        display: block;
        overflow-x: auto;
        white-space: nowrap;
        border-radius: 10px;
      }

      th, td {
        font-size: 0.85rem;
        padding: 10px;
      }
    }

    @media (max-width: 480px) {
      header h1 {
        font-size: 1.2rem;
      }

      header p {
        font-size: 0.9rem;
      }

      .btn {
        font-size: 0.85rem;
        padding: 10px;
      }

      input, textarea {
        font-size: 0.85rem;
        padding: 10px;
      }

      th, td {
        font-size: 0.8rem;
        padding: 8px;
      }
    }
  </style>

</head>
<body>
  <header>
    <h1><i class="fa-solid fa-list-check"></i> Gestión de Encuestas</h1>
    <p>Visualiza y crea nuevas encuestas</p>
  </header>

  <div class="card">
    <button class="btn" onclick="salir()"><i class="fas fa-sign-out-alt"></i> salir</button>
    <hr>
    <h2><i class="fa-solid fa-plus"></i> Crear nueva encuesta</h2>


    <form action="../../controlador/encuesta_c.php?accion=registrar" method="POST">
      <input type="hidden" name="id_usuario" value="<?= $id_usuario ?>">
      <div class="input-group">
        <label for="titulo">Título</label>
        <input type="text" id="titulo" name="titulo" required>
      </div>
      <div class="input-group">
        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" required></textarea>
      </div>
      <button type="submit" class="btn"><i class="fa-solid fa-paper-plane"></i> Crear Encuesta</button>
    </form>
  </div>

  <div class="card">
    <h2><i class="fa-solid fa-table"></i> Encuestas creadas</h2>
    <table>
      <thead>
        <tr>
          <th>Código</th>
          <th>Título</th>
          <th>Descripción</th>
          <th>Fecha</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($encuestas) > 0): ?>
          <?php foreach ($encuestas as $encuesta): ?>
            <tr>
              <td><?= $encuesta['codigo']; ?></td>
              <td><?= htmlspecialchars($encuesta['titulo']); ?></td>
              <td><?= htmlspecialchars($encuesta['descripcion']); ?></td>
              <td><?= $encuesta['fecha_creacion']; ?></td>
              <td>
                <a href="vista_encuesta.php?id=<?= $encuesta['id']; ?>" class="btn"><i class="fa-solid fa-eye"></i> Ver Encuesta</a>
                <a href="resultados.php?id=<?= $encuesta['id']; ?>" class="btn"><i class="fa-solid fa-chart-pie"></i> Ver resultados</a>
                <a href="crear_pregunta.php?id=<?= $encuesta['id']; ?>" class="btn"><i class="fa-solid fa-plus"></i> Añadir Pregunta</a>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="4">No hay encuestas creadas todavía.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <script>
    // Función de salir
    function salir() {
      Swal.fire({
          title: '¿Estás seguro de salir?',
          text: "Se cerrará tu sesión actual.",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#ef4444',
          cancelButtonColor: '#6b7280',
          confirmButtonText: 'Sí, salir',
          cancelButtonText: 'Cancelar'
      }).then((result) => {
          if (result.isConfirmed) {
              window.location.href = '../../controlador/admin_c.php?accion=salir';
          }
      });
    }
  </script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
