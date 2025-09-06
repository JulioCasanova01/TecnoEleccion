<?php session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login_admin.php");
    exit();
}
include '../conexion.php';
include '../modelo/admin_m.php';
$votos = obtenerVotos($conn);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel Administrativo</title>
  <link rel="icon" href="img/logo_misael.png">
  <!-- Font Awesome 6.x CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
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
      overflow-x: auto;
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

    .actions {
      margin-top: 20px;
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
    }

    .btn {
      background: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%);
      color: white;
      border: none;
      padding: 12px 18px;
      border-radius: 12px;
      font-size: 0.95rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
      text-align: center;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(239, 68, 68, 0.3);
    }

    .btn:active {
      transform: translateY(0);
    }
  </style>
</head>
<body>
  <header>
    <h1><i class="fa-solid fa-chart-column"></i> Panel Administrativo</h1>
    <p>Gestión y visualización de los votos registrados</p>
  </header>

  <div class="card">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Nombre</th>
          <th>Celular</th>
          <th>Programa</th>
          <th>Comentario</th>
          <th>Fecha</th>
        </tr>
      </thead>
      <tbody>
        
        <?php foreach ($votos as $voto):?>
            <?php 
                $programa = ($voto['programa'] == 'programacion') 
                    ? 'Programación de Software' 
                    : (
                        ($voto['programa'] == 'contabilizacion') 
                            ? 'Contabilización de Operaciones Comerciales y Financieras' 
                            : (
                                ($voto['programa'] == 'asesoria') 
                                    ? 'Asesoría Comercial' 
                                    : 'Asistencia Administrativa'
                            )
                    );
            ?>

            <tr>
                <td><?=$voto['id']; ?></td>
                <td><?=$voto['nombre']; ?></td>
                <td><?=$voto['celular']; ?></td>
                <td><?=$programa; ?></td>
                <td><?=$voto['comentario']; ?></td>
                <td><?=$voto['fecha_registro']; ?></td>
            </tr>
        <?php endforeach; ?>

      </tbody>
    </table>

    <div class="actions">
      <a href="exportar_excel.php" class="btn"><i class="fa-solid fa-file-export"></i> Exportar a Excel</a>
      <a href="grafica.php" class="btn"><i class="fa-solid fa-chart-line"></i>  Ver Gráfica de Resultados</a>
      <a href="#" onclick="salir()" class="btn"><i class="fa-solid fa-right-from-bracket"></i> Salir</a>
    </div>
  </div>
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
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
                    window.location.href = '../controlador/admin_c.php?accion=salir';
                }
            });
        }
    </script>
</body>
</html>
