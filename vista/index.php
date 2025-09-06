<!-- index.php -->
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ingreso al Sistema de Encuesta</title>
  <link rel="icon" href="img/logo_misael.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      position: relative;
      overflow: hidden;
    }

    .container {
      max-width: 700px;
      width: 100%;
      position: relative;
      z-index: 1;
    }

    .card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 24px;
      box-shadow:
        0 20px 40px rgba(0, 0, 0, 0.1),
        0 0 0 1px rgba(255, 255, 255, 0.2);
      overflow: hidden;
      animation: fadeIn 1s ease-out;
      text-align: center;
      padding: 40px 30px;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .logo {
      width: 120px;
      margin: 0 auto 20px auto;
      display: block;
    }

    .header {
      margin-bottom: 30px;
    }

    .header h1 {
      font-size: 2rem;
      font-weight: 700;
      color: #1e293b;
      margin-bottom: 10px;
    }

    .header p {
      color: #475569;
      font-size: 1rem;
    }

    .options {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
      margin-top: 20px;
    }

    .option-card {
      background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
      color: white;
      border-radius: 16px;
      padding: 30px 20px;
      font-weight: 600;
      font-size: 1.2rem;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 10px 20px rgba(79, 70, 229, 0.3);
      text-decoration: none;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .option-card:hover {
      transform: translateY(-5px) scale(1.02);
      box-shadow: 0 15px 30px rgba(79, 70, 229, 0.4);
    }

    .option-card.student {
      background: linear-gradient(135deg, #06b6d4 0%, #3b82f6 100%);
    }

    .option-card.admin {
      background: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%);
    }

    @media (max-width: 600px) {
      .options {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="card">
      <!-- Logo del colegio -->
      <img src="img/logo_misael.png" alt="Escudo_Misael" class="logo" draggable="false">

      <div class="header">
        <h1>Bienvenido al Sistema de Encuesta para Elegir el Programa Técnico que Desees</h1>
        <p>Selecciona cómo deseas ingresar al sistema</p>
      </div>

      <div class="options">
        <a href="votar.php" class="option-card student"><i class="fa-solid fa-graduation-cap"></i> &bull; APRENDIZ &bull;</a>
        <a href="login_admin.php" class="option-card admin"><i class="fa-solid fa-user-tie"></i> &bull; ADMINISTRADOR &bull;</a>
      </div>
    </div>
  </div>
</body>
</html>
