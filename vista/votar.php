<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Votación de Programas Técnicos</title>
    <link rel="icon" href="img/logo_misael.png">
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
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="white" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            pointer-events: none;
        }

        .container {
            max-width: 600px;
            width: 100%;
            position: relative;
            z-index: 1;
        }

        .form-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow:
                0 20px 40px rgba(0, 0, 0, 0.1),
                0 0 0 1px rgba(255, 255, 255, 0.2);
            overflow: hidden;
            animation: slideUp 0.8s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
            position: relative;
        }

        .header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #f59e0b, #ef4444, #8b5cf6, #06b6d4);
        }

        .header h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: -0.025em;
        }

        .header p {
            opacity: 0.9;
            font-size: 1.1rem;
            font-weight: 400;
        }

        .form-content {
            padding: 40px 30px;
        }

        .info-section {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 32px;
            border-left: 4px solid #4f46e5;
            position: relative;
        }

        .info-section::before {
            content: '📋';
            position: absolute;
            top: 24px;
            right: 24px;
            font-size: 1.5rem;
        }

        .info-section h3 {
            color: #1e293b;
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .info-section p {
            color: #475569;
            line-height: 1.6;
            margin-bottom: 16px;
        }

        .programs-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 12px;
            margin: 16px 0;
        }

        .program-item {
            background: white;
            padding: 12px 16px;
            border-radius: 8px;
            border-left: 3px solid #10b981;
            font-size: 0.9rem;
            color: #374151;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
            font-family: inherit;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            transform: translateY(-1px);
        }

        .form-textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-select {
            cursor: pointer;
            background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>');
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 20px;
            appearance: none;
        }

        .submit-button {
            width: 100%;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            border: none;
            padding: 18px 24px;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .submit-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .submit-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.3);
        }

        .submit-button:hover::before {
            left: 100%;
        }

        .submit-button:active {
            transform: translateY(0);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }

            .header {
                padding: 30px 20px;
            }

            .header h1 {
                font-size: 1.75rem;
            }

            .form-content {
                padding: 30px 20px;
            }

            .info-section {
                padding: 20px;
            }

            .programs-list {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .header h1 {
                font-size: 1.5rem;
            }

            .header p {
                font-size: 1rem;
            }

            .form-input,
            .form-select,
            .form-textarea {
                padding: 14px 16px;
            }
        }

        /* Loading animation for form submission */
        .submit-button.loading {
            pointer-events: none;
        }

        .submit-button.loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border: 2px solid transparent;
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
        }

        @keyframes spin {
            to {
                transform: translateY(-50%) rotate(360deg);
            }
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            font-size: 0.9rem;
            text-decoration: none;
            color: #ef4444;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .back-link:hover {
            color: #b91c1c;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="form-card">
            <div class="header">
                <h1>Encuesta de Programas Técnicos</h1>
                <p>Selecciona tu programa de formación preferido</p>
            </div>

            <div class="form-content">
                <div class="info-section">
                    <h3>Instrucciones</h3>
                    <p>
                        Bienvenido a la encuesta de selección de programas técnicos.
                        Aquí podrás escoger uno de los siguientes programas disponibles:
                    </p>
                    <div class="programs-list">
                        <div class="program-item">Contabilización de Operaciones Comerciales y Financieras</div>
                        <div class="program-item">Asesoría Comercial</div>
                        <div class="program-item">Asistencia Administrativa</div>
                        <div class="program-item">Programación de Software</div>
                    </div>
                    <p>
                        Por favor ingresa tus datos correctamente.
                        Recuerda que el número de celular debe ser único para cada estudiante.
                    </p>
                </div>

                <form action="../controlador/admin_c.php?accion=registrar" method="POST" id="votingForm">
                    <div class="form-group">
                        <label for="nombre" class="form-label">Nombre del estudiante</label>
                        <input type="text" class="form-input" id="nombre" name="nombre" placeholder="Ej: Juan Pérez"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="celular" class="form-label">Número de celular</label>
                        <input type="number" class="form-input" id="celular" name="celular" placeholder="Ej: 3XXXXXXXXX"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="comentario" class="form-label">Comentario (opcional)</label>
                        <textarea class="form-textarea" id="comentario" name="comentario"
                            placeholder="Escribe un comentario si lo deseas..."></textarea>
                    </div>

                    <div class="form-group">
                        <label for="programa" class="form-label">Selecciona un programa</label>
                        <select class="form-select" id="programa" name="programa" required>
                            <option value="" disabled selected>-- Escoge el programa preferido --</option>
                            <option value="contabilizacion">Contabilización de Operaciones Comerciales y Financieras
                            </option>
                            <option value="asesoria">Asesoría Comercial</option>
                            <option value="asistencia">Asistencia Administrativa</option>
                            <option value="programacion">Programación de Software</option>
                        </select>
                    </div>

                    <button type="submit" class="submit-button" id="submitBtn">
                        Enviar Voto
                    </button>
                </form>
                <a href="index.php" class="back-link">⬅ Volver al inicio</a>
            </div>
        </div>

    </div>

    <script>

        // Add focus animations to form inputs
        const inputs = document.querySelectorAll('.form-input, .form-select, .form-textarea');
        inputs.forEach(input => {
            input.addEventListener('focus', function () {
                this.parentElement.style.transform = 'scale(1.02)';
            });

            input.addEventListener('blur', function () {
                this.parentElement.style.transform = 'scale(1)';
            });
        });
    </script>
</body>

</html>