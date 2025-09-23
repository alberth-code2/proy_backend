<?php
// Página para registrar películas - MÓDULO PELÍCULAS Y CARTELERA
session_start();
require_once __DIR__ . '/../../capaNegocio/peliculas/PeliculaController.php';

$peliculaController = new PeliculaController();
$mensaje = '';
$tipo_mensaje = '';

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $datos = [
            'titulo' => $_POST['titulo'] ?? '',
            'descripcion' => $_POST['descripcion'] ?? '',
            'duracion' => $_POST['duracion'] ?? 0,
            'genero' => $_POST['genero'] ?? '',
            'clasificacion' => $_POST['clasificacion'] ?? '',
            'director' => $_POST['director'] ?? '',
            'formato' => $_POST['formato'] ?? '',
            'imagen_url' => $_POST['imagen_url'] ?? '',
            'trailer_url' => $_POST['trailer_url'] ?? '',
            'fecha_estreno' => $_POST['fecha_estreno'] ?? ''
        ];

        if (isset($_POST['tipo_registro']) && $_POST['tipo_registro'] === 'proximo_estreno') {
            $resultado = $peliculaController->registrarProximoEstreno($datos);
            $mensaje = "Próximo estreno registrado exitosamente";
        } else {
            $datos['ya_estrenada'] = isset($_POST['ya_estrenada']);
            $resultado = $peliculaController->registrarPelicula($datos);
            $mensaje = "Película registrada exitosamente";
        }
        
        $tipo_mensaje = 'success';
    } catch (Exception $e) {
        $mensaje = $e->getMessage();
        $tipo_mensaje = 'error';
    }
}

$formatos = $peliculaController->obtenerFormatos();
$generos = $peliculaController->obtenerGeneros();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Película - Sistema Cine</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .header p {
            opacity: 0.9;
            font-size: 1.1em;
        }

        .form-container {
            padding: 40px;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .alert.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e1e8ed;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        textarea {
            resize: vertical;
            height: 100px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
        }

        .checkbox-group input[type="checkbox"] {
            width: auto;
        }

        .radio-group {
            display: flex;
            gap: 20px;
            margin-top: 10px;
        }

        .radio-group label {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 0;
            font-weight: normal;
        }

        .radio-group input[type="radio"] {
            width: auto;
        }

        .btn {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            width: 100%;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(52, 152, 219, 0.3);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #95a5a6, #7f8c8d);
            margin-right: 10px;
            width: auto;
            padding: 15px 25px;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .btn-group {
                flex-direction: column;
            }
            
            .btn-secondary {
                width: 100%;
                margin-right: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎬 Registrar Película</h1>
            <p>Módulo de Gestión de Películas y Cartelera</p>
        </div>

        <div class="form-container">
            <?php if ($mensaje): ?>
                <div class="alert <?php echo $tipo_mensaje; ?>">
                    <?php echo htmlspecialchars($mensaje); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Tipo de Registro:</label>
                    <div class="radio-group">
                        <label>
                            <input type="radio" name="tipo_registro" value="pelicula_actual" checked>
                            Película Actual/Ya Estrenada
                        </label>
                        <label>
                            <input type="radio" name="tipo_registro" value="proximo_estreno">
                            Próximo Estreno
                        </label>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="titulo">Título *</label>
                        <input type="text" id="titulo" name="titulo" required>
                    </div>
                    <div class="form-group">
                        <label for="director">Director</label>
                        <input type="text" id="director" name="director">
                    </div>
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción</label>
                    <textarea id="descripcion" name="descripcion" placeholder="Breve descripción de la película..."></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="duracion">Duración (minutos) *</label>
                        <input type="number" id="duracion" name="duracion" min="1" max="300" required>
                    </div>
                    <div class="form-group">
                        <label for="genero">Género</label>
                        <select id="genero" name="genero">
                            <option value="">Seleccionar género</option>
                            <?php foreach ($generos as $genero): ?>
                                <option value="<?php echo htmlspecialchars($genero); ?>">
                                    <?php echo htmlspecialchars($genero); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="clasificacion">Clasificación</label>
                        <select id="clasificacion" name="clasificacion">
                            <option value="ATP">ATP (Apta para todo público)</option>
                            <option value="+13">+13</option>
                            <option value="+16">+16</option>
                            <option value="+18">+18</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="formato">Formato</label>
                        <select id="formato" name="formato">
                            <?php foreach ($formatos as $formato): ?>
                                <option value="<?php echo htmlspecialchars($formato); ?>">
                                    <?php echo htmlspecialchars($formato); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="fecha_estreno">Fecha de Estreno *</label>
                    <input type="date" id="fecha_estreno" name="fecha_estreno" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="imagen_url">URL de Imagen</label>
                        <input type="url" id="imagen_url" name="imagen_url" placeholder="https://ejemplo.com/imagen.jpg">
                    </div>
                    <div class="form-group">
                        <label for="trailer_url">URL de Trailer</label>
                        <input type="url" id="trailer_url" name="trailer_url" placeholder="https://youtube.com/watch?v=...">
                    </div>
                </div>

                <div class="form-group" id="ya_estrenada_group">
                    <div class="checkbox-group">
                        <input type="checkbox" id="ya_estrenada" name="ya_estrenada">
                        <label for="ya_estrenada">Esta película ya fue estrenada anteriormente</label>
                    </div>
                </div>

                <div class="btn-group">
                    <button type="button" class="btn btn-secondary" onclick="window.location.href='cartelera.php'">
                        Cancelar
                    </button>
                    <button type="submit" class="btn">
                        Registrar Película
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Manejar cambio de tipo de registro
        const radioButtons = document.querySelectorAll('input[name="tipo_registro"]');
        const yaEstrenadaGroup = document.getElementById('ya_estrenada_group');
        const fechaEstreno = document.getElementById('fecha_estreno');

        radioButtons.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.value === 'proximo_estreno') {
                    yaEstrenadaGroup.style.display = 'none';
                    fechaEstreno.min = new Date().toISOString().split('T')[0];
                } else {
                    yaEstrenadaGroup.style.display = 'block';
                    fechaEstreno.removeAttribute('min');
                }
            });
        });

        // Validación del formulario
        document.querySelector('form').addEventListener('submit', function(e) {
            const titulo = document.getElementById('titulo').value.trim();
            const duracion = parseInt(document.getElementById('duracion').value);
            const fechaEstreno = new Date(document.getElementById('fecha_estreno').value);
            const hoy = new Date();
            const tipoRegistro = document.querySelector('input[name="tipo_registro"]:checked').value;

            if (!titulo) {
                alert('El título es obligatorio');
                e.preventDefault();
                return;
            }

            if (!duracion || duracion <= 0) {
                alert('La duración debe ser mayor a 0');
                e.preventDefault();
                return;
            }

            if (tipoRegistro === 'proximo_estreno' && fechaEstreno <= hoy) {
                alert('Para próximos estrenos, la fecha debe ser futura');
                e.preventDefault();
                return;
            }
        });
    </script>
</body>
</html>
