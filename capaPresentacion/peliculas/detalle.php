<?php
// Página de detalle de película - MÓDULO PELÍCULAS Y CARTELERA
session_start();
require_once __DIR__ . '/../../capaNegocio/peliculas/PeliculaController.php';
require_once __DIR__ . '/../../capaNegocio/peliculas/CarteleraController.php';

$peliculaController = new PeliculaController();
$carteleraController = new CarteleraController();

$pelicula_id = $_GET['id'] ?? 0;
$error = '';

try {
    if (!$pelicula_id || !is_numeric($pelicula_id)) {
        throw new Exception("ID de película no válido");
    }

    $pelicula = $peliculaController->obtenerPeliculaPorId($pelicula_id);
    if (!$pelicula) {
        throw new Exception("Película no encontrada");
    }

    // Obtener funciones de la película
    $funciones = $carteleraController->obtenerFuncionesPorPelicula($pelicula_id);

    // Incrementar popularidad (vista)
    $peliculaController->actualizarPopularidad($pelicula_id, 1);

} catch (Exception $e) {
    $error = $e->getMessage();
    $pelicula = null;
    $funciones = [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pelicula ? htmlspecialchars($pelicula['titulo']) : 'Película'; ?> - Sistema Cine</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            min-height: 100vh;
            color: #333;
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 15px 0;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .back-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #2c3e50;
            text-decoration: none;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 25px;
            background: #ecf0f1;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            background: #d5dbdb;
            transform: translateX(-3px);
        }

        .nav-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
        }

        .btn-secondary {
            background: linear-gradient(135deg, #95a5a6, #7f8c8d);
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .movie-detail {
            background: white;
            border-radius: 20px;
            margin: 30px 0;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .movie-hero {
            display: grid;
            grid-template-columns: 400px 1fr;
            gap: 40px;
            padding: 40px;
            background: linear-gradient(135deg, #f8f9fa, #ffffff);
        }

        .movie-poster {
            width: 100%;
            height: 500px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            position: relative;
        }

        .movie-poster img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .movie-poster.no-image {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2em;
        }

        .format-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(52, 152, 219, 0.9);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9em;
        }

        .movie-info {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .movie-title {
            font-size: 3em;
            font-weight: bold;
            margin-bottom: 15px;
            color: #2c3e50;
            line-height: 1.1;
        }

        .movie-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 25px;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #ecf0f1;
            padding: 10px 15px;
            border-radius: 25px;
            font-weight: 600;
            color: #2c3e50;
        }

        .movie-description {
            font-size: 1.1em;
            line-height: 1.7;
            color: #555;
            margin-bottom: 25px;
        }

        .movie-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .detail-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            border-left: 4px solid #3498db;
        }

        .detail-label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .detail-value {
            color: #555;
            font-size: 1.1em;
        }

        .popularity-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
            margin-top: 15px;
        }

        .functions-section {
            background: #f8f9fa;
            padding: 40px;
        }

        .section-title {
            font-size: 2.2em;
            margin-bottom: 25px;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .functions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .function-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border-left: 5px solid #3498db;
        }

        .function-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .function-datetime {
            font-size: 1.3em;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .function-details {
            color: #7f8c8d;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .function-price {
            font-size: 1.4em;
            font-weight: bold;
            color: #27ae60;
            text-align: center;
            background: #e8f5e8;
            padding: 10px;
            border-radius: 8px;
        }

        .trailer-section {
            padding: 40px;
            background: white;
        }

        .trailer-container {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }

        .trailer-video {
            width: 100%;
            height: 450px;
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .no-functions {
            text-align: center;
            padding: 50px;
            color: #7f8c8d;
        }

        .no-functions h3 {
            margin-bottom: 10px;
            color: #2c3e50;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            border: 1px solid #f5c6cb;
            text-align: center;
        }

        @media (max-width: 768px) {
            .movie-hero {
                grid-template-columns: 1fr;
                gap: 20px;
                padding: 20px;
            }

            .movie-poster {
                height: 400px;
            }

            .movie-title {
                font-size: 2em;
            }

            .movie-meta {
                justify-content: center;
            }

            .functions-grid {
                grid-template-columns: 1fr;
            }

            .header-content {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <div class="header-content">
                <a href="cartelera.php" class="back-btn">
                    ← Volver a Cartelera
                </a>
                <div class="nav-buttons">
                    <a href="registrar.php" class="btn btn-primary">Registrar Película</a>
                    <a href="estrenos.php" class="btn btn-secondary">Próximos Estrenos</a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <?php if ($error): ?>
            <div class="error">
                <h3>Error</h3>
                <p><?php echo htmlspecialchars($error); ?></p>
            </div>
        <?php elseif ($pelicula): ?>
            <div class="movie-detail">
                <!-- Hero Section -->
                <div class="movie-hero">
                    <div class="movie-poster <?php echo empty($pelicula['imagen_url']) ? 'no-image' : ''; ?>">
                        <?php if (!empty($pelicula['imagen_url'])): ?>
                            <img src="<?php echo htmlspecialchars($pelicula['imagen_url']); ?>" 
                                 alt="<?php echo htmlspecialchars($pelicula['titulo']); ?>">
                        <?php else: ?>
                            🎭
                        <?php endif; ?>
                        <div class="format-badge">
                            <?php echo htmlspecialchars($pelicula['formato']); ?>
                        </div>
                    </div>

                    <div class="movie-info">
                        <h1 class="movie-title"><?php echo htmlspecialchars($pelicula['titulo']); ?></h1>
                        
                        <div class="movie-meta">
                            <div class="meta-item">
                                🎬 <?php echo htmlspecialchars($pelicula['director']); ?>
                            </div>
                            <div class="meta-item">
                                🎭 <?php echo htmlspecialchars($pelicula['genero']); ?>
                            </div>
                            <div class="meta-item">
                                ⏱️ <?php echo $pelicula['duracion']; ?> min
                            </div>
                            <div class="meta-item">
                                📅 <?php echo date('d/m/Y', strtotime($pelicula['fecha_estreno'])); ?>
                            </div>
                        </div>

                        <?php if (!empty($pelicula['descripcion'])): ?>
                            <div class="movie-description">
                                <?php echo nl2br(htmlspecialchars($pelicula['descripcion'])); ?>
                            </div>
                        <?php endif; ?>

                        <div class="movie-details">
                            <div class="detail-item">
                                <div class="detail-label">Clasificación</div>
                                <div class="detail-value"><?php echo htmlspecialchars($pelicula['clasificacion']); ?></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Estado</div>
                                <div class="detail-value">
                                    <?php 
                                    $estado = $pelicula['estado'] === 'activa' ? 'En Cartelera' : 'Próximo Estreno';
                                    echo $estado; 
                                    ?>
                                </div>
                            </div>
                        </div>

                        <?php if ($pelicula['popularidad'] > 0): ?>
                            <div class="popularity-badge">
                                ⭐ Popularidad: <?php echo $pelicula['popularidad']; ?> vistas
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Trailer Section -->
                <?php if (!empty($pelicula['trailer_url'])): ?>
                <div class="trailer-section">
                    <h2 class="section-title">🎥 Trailer</h2>
                    <div class="trailer-container">
                        <?php
                        $trailer_url = $pelicula['trailer_url'];
                        // Convertir URL de YouTube a embed si es necesario
                        if (strpos($trailer_url, 'youtube.com/watch') !== false) {
                            $video_id = parse_url($trailer_url, PHP_URL_QUERY);
                            parse_str($video_id, $params);
                            if (isset($params['v'])) {
                                $trailer_url = "https://www.youtube.com/embed/" . $params['v'];
                            }
                        }
                        ?>
                        <iframe class="trailer-video" 
                                src="<?php echo htmlspecialchars($trailer_url); ?>" 
                                allowfullscreen>
                        </iframe>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Functions Section -->
                <div class="functions-section">
                    <h2 class="section-title">
                        🎫 Funciones Disponibles
                        <span style="font-size: 0.6em; background: #3498db; color: white; padding: 5px 10px; border-radius: 15px;">
                            <?php echo count($funciones); ?> funciones
                        </span>
                    </h2>

                    <?php if (empty($funciones)): ?>
                        <div class="no-functions">
                            <h3>Sin funciones programadas</h3>
                            <p>Esta película no tiene funciones programadas actualmente.</p>
                        </div>
                    <?php else: ?>
                        <div class="functions-grid">
                            <?php foreach ($funciones as $funcion): ?>
                                <div class="function-card">
                                    <div class="function-datetime">
                                        <?php 
                                        $fecha = new DateTime($funcion['fecha'] . ' ' . $funcion['hora']);
                                        echo $fecha->format('l, d \d\e F \a \l\a\s H:i'); 
                                        ?>
                                    </div>
                                    <div class="function-details">
                                        <strong>Sala:</strong> <?php echo htmlspecialchars($funcion['nombre_sala']); ?><br>
                                        <strong>Capacidad:</strong> <?php echo $funcion['capacidad']; ?> butacas<br>
                                        <strong>Disponibles:</strong> <?php echo $funcion['butacas_disponibles']; ?> butacas
                                    </div>
                                    <div class="function-price">
                                        $<?php echo number_format($funcion['precio'], 2); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Formatear fechas en español
        const days = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
        const months = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 
                       'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];

        document.querySelectorAll('.function-datetime').forEach(element => {
            const text = element.textContent;
            // Aquí podrías agregar lógica adicional para formateo si es necesario
        });

        // Efecto hover para las cards de funciones
        document.querySelectorAll('.function-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.borderLeftWidth = '8px';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.borderLeftWidth = '5px';
            });
        });
    </script>
</body>
</html>
