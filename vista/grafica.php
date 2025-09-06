<?php
  include("../conexion.php");
  session_start();
  if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
      header("Location: login_admin.php");
      exit();
  }

  // Consulta para obtener los votos por programa
  $sql = "SELECT programa, COUNT(*) as total FROM encuesta GROUP BY programa";
  $result = $conn->query($sql);

  $programas = [];
  $totales = [];

  // Convertimos los nombres a algo más legible
  while ($row = $result->fetch_assoc()) {
      $nombrePrograma = '';
      switch ($row['programa']) {
          case 'programacion': 
              $nombrePrograma = 'Programación de Software'; 
              break;
          case 'contabilizacion': 
              $nombrePrograma = 'Contabilización de Operaciones Comerciales y Financieras'; 
              break;
          case 'asesoria': 
              $nombrePrograma = 'Asesoría Comercial'; 
              break;
          case 'asistencia': 
              $nombrePrograma = 'Asistencia Administrativa'; 
              break;
          default: 
              $nombrePrograma = $row['programa'];
      }

      $programas[] = $nombrePrograma;
      $totales[] = $row['total'];
  }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gráficas de Resultados</title>
  <link rel="icon" href="img/logo_misael.png">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
      animation: fadeIn 0.8s ease-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .grafica-container {
      display: flex;
      justify-content: center;
      gap: 40px;
      flex-wrap: wrap;
    }

    canvas {
      background: #fff;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0px 8px 25px rgba(0,0,0,0.1);
    }

    .actions {
      margin-top: 25px;
      display: flex;
      justify-content: center;
      gap: 15px;
      flex-wrap: wrap;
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
    <h1><i class="fa-solid fa-chart-column"></i> Resultados de la Elección</h1>
    <p>Visualización de los votos registrados</p>
  </header>

  <div class="card">
    <div class="grafica-container">
      <!-- Gráfica de barras -->
      <div>
        <h3>Gráfica de Barras</h3>
        <canvas id="barChart" width="400" height="300"></canvas>
      </div>

      <!-- Gráfica de pastel -->
      <div>
        <h3>Gráfica de Pastel</h3>
        <canvas id="pieChart" width="400" height="300"></canvas>
      </div>
    </div>

    <div class="actions">
      <a href="vista_admin.php" class="btn"><i class="fa-solid fa-rotate-left"></i> Volver al Panel</a>
      <a href="#" onclick="salir()" class="btn"><i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión</a>
    </div>
  </div>

  <script>
    const labels = <?php echo json_encode($programas); ?>;
    const data = <?php echo json_encode($totales); ?>;
    const colors = ['#11537fff', '#f48d17', '#c20404ff', '#13790eff'];

    // 📊 Gráfica de Barras
    new Chart(document.getElementById('barChart'), {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [{
          label: 'Cantidad de votos',
          data: data,
          backgroundColor: colors,
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false },
          title: {
            display: true,
            text: 'Distribución de votos (Barras)'
          }
        },
        scales: {
          y: { 
            beginAtZero: true,
            ticks: { stepSize: 1 }
          }
        }
      }
    });

    // 🥧 Gráfica de Pastel
    new Chart(document.getElementById('pieChart'), {
      type: 'pie',
      data: {
        labels: labels,
        datasets: [{
          label: 'Cantidad de votos',
          data: data,
          backgroundColor: colors
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { position: 'bottom' },
          title: {
            display: true,
            text: 'Distribución de votos (Pastel)'
          }
        }
      }
    });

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
              window.location.href = '../controlador/admin_c.php?accion=salir';
          }
      });
    }
  </script>
  <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
</body>
</html>
