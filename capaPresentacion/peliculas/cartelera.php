<?php
// Página de cartelera de películas - MÓDULO PELÍCULAS Y CARTELERA
session_start();
require_once __DIR__ . '/../../capaNegocio/peliculas/CarteleraController.php';
require_once __DIR__ . '/../../capaNegocio/peliculas/PeliculaController.php';

$carteleraController = new CarteleraController();
$peliculaController = new PeliculaController();

// Obtener parámetros de filtro
$formato_filtro = $_GET['formato'] ?? '';
$busqueda = $_GET['busqueda'] ?? '';
$fecha_filtro = $_GET['fecha'] ?? date('Y-m-d');

try {
    // Obtener cartelera
    if ($busqueda) {
        $peliculas = $peliculaController->buscarPelicula($busqueda);
        // Agregar funciones a cada película
        foreach ($peliculas as &$pelicula) {
            $pelicula['funciones'] = $carteleraController->obtenerFuncionesPorPelicula($pelicula['id']);
        }
    } elseif ($formato_filtro) {
        $peliculas = $peliculaController->obtenerPeliculasPorFormato($formato_filtro);
        foreach ($peliculas as &$pelicula) {
            $pelicula['funciones'] = $carteleraController->obtenerFuncionesPorPelicula($pelicula['id']);
        }
    } else {
        $peliculas = $carteleraController->obtenerCartelera();
    }

    // Obtener funciones por fecha si se especifica
    $funciones_fecha = [];
    if ($fecha_filtro) {
        $funciones_fecha = $carteleraController->obtenerFuncionesPorFecha($fecha_filtro);
    }

    $formatos = $peliculaController->obtenerFormatos();
    $estadisticas = $carteleraController->obtenerEstadisticasCartelera();

} catch (Exception $e) {
    $error = $e->getMessage();
    $peliculas = [];
    $funciones_fecha = [];
    $formatos = [];
    $estadisticas = [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cartelera - Sistema Cine</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            color: #333;
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 20px 0;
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

        .logo {
            font-size: 2em;
            font-weight: bold;
            color: #2c3e50;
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

        .filters {
            background: white;
            margin: 20px 0;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .filters-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto;
            gap: 15px;
            align-items: end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
        }

        .filter-group label {
            margin-bottom: 5px;
            font-weight: 600;
            color: #2c3e50;
        }

        .filter-group input,
        .filter-group select {
            padding: 10px;
            border: 2px solid #e1e8ed;
            border-radius: 8px;
            font-size: 14px;
        }

        .filter-group input:focus,
        .filter-group select:focus {
            outline: none;
            border-color: #3498db;
        }

        .stats {
            background: linear-gradient(135deg, #27ae60, #229954);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 2em;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .stat-label {
            opacity: 0.9;
        }

        .content {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .movies-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }

        .movie-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .movie-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        .movie-poster {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #bdc3c7, #2c3e50);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2em;
            position: relative;
        }

        .movie-poster img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .movie-format {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(52, 152, 219, 0.9);
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8em;
            font-weight: 600;
        }

        .movie-info {
            padding: 20px;
        }

        .movie-title {
            font-size: 1.4em;
            font-weight: bold;
            margin-bottom: 10px;
            color: #2c3e50;
        }

        .movie-details {
            color: #7f8c8d;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .movie-functions {
            margin-top: 15px;
        }

        .functions-title {
            font-weight: 600;
            margin-bottom: 10px;
            color: #2c3e50;
        }

        .function-item {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .function-time {
            font-weight: 600;
            color: #2c3e50;
        }

        .function-details {
            font-size: 0.9em;
            color: #7f8c8d;
        }

        .popularity-badge {
            display: inline-block;
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 0.8em;
            font-weight: 600;
        }

        .no-results {
            text-align: center;
            padding: 50px;
            color: #7f8c8d;
        }

        .no-results h3 {
            margin-bottom: 10px;
            color: #2c3e50;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }

        @media (max-width: 768px) {
            .filters-row {
                grid-template-columns: 1fr;
            }

            .header-content {
                flex-direction: column;
                text-align: center;
            }

            .movies-grid {
                grid-template-columns: 1fr;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">🎬 Cartelera de Cine</div>
                <div class="nav-buttons">
                    <a href="registrar.php" class="btn btn-primary">Registrar Película</a>
                    <a href="estrenos.php" class="btn btn-secondary">Próximos Estrenos</a>
                    <a href="../../index.php" class="btn btn-secondary">Inicio</a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <?php if (isset($error)): ?>
            <div class="error">
                Error: <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Estadísticas -->
        <?php if (!empty($estadisticas)): ?>
        <div class="stats">
            <div class="stat-item">
                <div class="stat-number"><?php echo $estadisticas['total_funciones']; ?></div>
                <div class="stat-label">Funciones Totales</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo $estadisticas['peliculas_en_cartelera']; ?></div>
                <div class="stat-label">Películas en Cartelera</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo $estadisticas['funciones_hoy']; ?></div>
                <div class="stat-label">Funciones Hoy</div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Filtros -->
        <div class="filters">
            <form method="GET" action="">
                <div class="filters-row">
                    <div class="filter-group">
                        <label for="busqueda">Buscar Película</label>
                        <input type="text" id="busqueda" name="busqueda" 
                               placeholder="Título, género o director..."
                               value="<?php echo htmlspecialchars($busqueda); ?>">
                    </div>
                    <div class="filter-group">
                        <label for="formato">Formato</label>
                        <select id="formato" name="formato">
                            <option value="">Todos los formatos</option>
                            <?php foreach ($formatos as $formato): ?>
                                <option value="<?php echo htmlspecialchars($formato); ?>"
                                        <?php echo $formato_filtro === $formato ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($formato); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="fecha">Fecha</label>
                        <input type="date" id="fecha" name="fecha" 
                               value="<?php echo htmlspecialchars($fecha_filtro); ?>">
                    </div>
                    <div class="filter-group">
                        <button type="submit" class="btn btn-primary">Filtrar</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Contenido principal -->
        <div class="content">
            <h2>
                <?php if ($busqueda): ?>
                    Resultados para: "<?php echo htmlspecialchars($busqueda); ?>"
                <?php elseif ($formato_filtro): ?>
                    Películas en formato <?php echo htmlspecialchars($formato_filtro); ?>
                <?php else: ?>
                    Películas en Cartelera
                <?php endif; ?>
            </h2>

            <?php if (empty($peliculas)): ?>
                <div class="no-results">
                    <h3>No se encontraron películas</h3>
                    <p>Intenta con otros filtros o revisa que haya películas registradas.</p>
                </div>
            <?php else: ?>
                <div class="movies-grid">
                    <?php foreach ($peliculas as $pelicula): ?>
                        <div class="movie-card">
                            <div class="movie-poster">
                                <?php if (!empty($pelicula['imagen_url'])): ?>
                                    <img src="<?php echo htmlspecialchars($pelicula['imagen_url']); ?>" 
                                         alt="<?php echo htmlspecialchars($pelicula['titulo']); ?>">
                                <?php else: ?>
                                    🎭 Sin Imagen
                                <?php endif; ?>
                                <div class="movie-format">
                                    <?php echo htmlspecialchars($pelicula['formato']); ?>
                                </div>
                            </div>
                            <div class="movie-info">
                                <div class="movie-title">
                                    <?php echo htmlspecialchars($pelicula['titulo']); ?>
                                    <?php if ($pelicula['popularidad'] > 0): ?>
                                        <span class="popularity-badge">
                                            ⭐ <?php echo $pelicula['popularidad']; ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="movie-details">
                                    <strong>Director:</strong> <?php echo htmlspecialchars($pelicula['director']); ?><br>
                                    <strong>Género:</strong> <?php echo htmlspecialchars($pelicula['genero']); ?><br>
                                    <strong>Duración:</strong> <?php echo $pelicula['duracion']; ?> min<br>
                                    <strong>Clasificación:</strong> <?php echo htmlspecialchars($pelicula['clasificacion']); ?>
                                </div>
                                
                                <?php if (!empty($pelicula['descripcion'])): ?>
                                    <p style="margin: 10px 0; color: #555; font-size: 0.9em;">
                                        <?php echo htmlspecialchars(substr($pelicula['descripcion'], 0, 150)); ?>
                                        <?php echo strlen($pelicula['descripcion']) > 150 ? '...' : ''; ?>
                                    </p>
                                <?php endif; ?>

                                <?php if (!empty($pelicula['funciones'])): ?>
                                    <div class="movie-functions">
                                        <div class="functions-title">Próximas Funciones:</div>
                                        <?php foreach (array_slice($pelicula['funciones'], 0, 3) as $funcion): ?>
                                            <div class="function-item">
                                                <div class="function-time">
                                                    <?php echo date('d/m H:i', strtotime($funcion['fecha'] . ' ' . $funcion['hora'])); ?>
                                                </div>
                                                <div class="function-details">
                                                    <?php echo htmlspecialchars($funcion['nombre_sala']); ?> - 
                                                    $<?php echo number_format($funcion['precio'], 2); ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                        <?php if (count($pelicula['funciones']) > 3): ?>
                                            <div style="text-align: center; margin-top: 10px;">
                                                <a href="detalle.php?id=<?php echo $pelicula['id']; ?>" class="btn btn-secondary">
                                                    Ver todas las funciones
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="movie-functions">
                                        <div style="text-align: center; color: #7f8c8d; font-style: italic;">
                                            Sin funciones programadas
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Auto-submit en cambio de fecha
        document.getElementById('fecha').addEventListener('change', function() {
            this.form.submit();
        });

        // Limpiar filtros
        function limpiarFiltros() {
            window.location.href = 'cartelera.php';
        }

        // Agregar botón de limpiar filtros si hay filtros activos
        <?php if ($busqueda || $formato_filtro || $fecha_filtro !== date('Y-m-d')): ?>
            const filtersRow = document.querySelector('.filters-row');
            const clearBtn = document.createElement('div');
            clearBtn.className = 'filter-group';
            clearBtn.innerHTML = '<button type="button" class="btn btn-secondary" onclick="limpiarFiltros()">Limpiar</button>';
            filtersRow.appendChild(clearBtn);
        <?php endif; ?>
    </script>
</body>
</html>
