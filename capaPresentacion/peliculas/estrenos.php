<?php
// Página de estrenos de películas - MÓDULO PELÍCULAS Y CARTELERA
session_start();
require_once __DIR__ . '/../../capaNegocio/peliculas/EstrenoController.php';

$estrenoController = new EstrenoController();

// Obtener parámetros de filtro
$genero_filtro = $_GET['genero'] ?? '';
$mes_filtro = $_GET['mes'] ?? '';
$anio_filtro = $_GET['anio'] ?? date('Y');

try {
    // Obtener próximos estrenos
    if ($genero_filtro) {
        $estrenos = $estrenoController->obtenerEstrenosPorGenero($genero_filtro);
    } elseif ($mes_filtro && $anio_filtro) {
        $estrenos = $estrenoController->obtenerEstrenosPorMes($anio_filtro, $mes_filtro);
    } else {
        $estrenos = $estrenoController->obtenerProximosEstrenos();
    }

    // Obtener estrenos de la semana
    $estrenos_semana = $estrenoController->obtenerEstrenosSemana();
    
    // Obtener estadísticas
    $estadisticas = $estrenoController->obtenerEstadisticasEstrenos();

} catch (Exception $e) {
    $error = $e->getMessage();
    $estrenos = [];
    $estrenos_semana = [];
    $estadisticas = [];
}

// Generar opciones de meses y años
$meses = [
    1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
    5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
    9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
];

$anio_actual = (int)date('Y');
$anios = range($anio_actual, $anio_actual + 2);

$generos = ['Acción', 'Aventura', 'Comedia', 'Drama', 'Terror', 'Ciencia Ficción', 'Romance', 'Animación', 'Documental', 'Suspenso'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Próximos Estrenos - Sistema Cine</title>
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
            background: linear-gradient(135deg, #e74c3c, #c0392b);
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

        .stats {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin: 20px 0;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 2.5em;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .stat-label {
            opacity: 0.9;
            font-size: 1.1em;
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
            grid-template-columns: 1fr 1fr 1fr auto;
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

        .filter-group select {
            padding: 10px;
            border: 2px solid #e1e8ed;
            border-radius: 8px;
            font-size: 14px;
        }

        .filter-group select:focus {
            outline: none;
            border-color: #e74c3c;
        }

        .section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .section-title {
            font-size: 2em;
            margin-bottom: 20px;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .coming-soon-badge {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.6em;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .movies-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }

        .movie-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            position: relative;
        }

        .movie-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .movie-card.coming-soon {
            border: 3px solid #e74c3c;
        }

        .movie-poster {
            width: 100%;
            height: 220px;
            background: linear-gradient(135deg, #e74c3c, #c0392b);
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
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8em;
            font-weight: 600;
        }

        .release-date {
            position: absolute;
            bottom: 10px;
            left: 10px;
            background: rgba(231, 76, 60, 0.9);
            color: white;
            padding: 8px 12px;
            border-radius: 10px;
            font-size: 0.9em;
            font-weight: 600;
        }

        .movie-info {
            padding: 25px;
        }

        .movie-title {
            font-size: 1.5em;
            font-weight: bold;
            margin-bottom: 10px;
            color: #2c3e50;
        }

        .movie-details {
            color: #7f8c8d;
            margin-bottom: 15px;
            line-height: 1.6;
        }

        .days-until {
            background: linear-gradient(135deg, #27ae60, #229954);
            color: white;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
            font-weight: 600;
            margin-top: 15px;
        }

        .days-until.this-week {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            animation: glow 2s infinite alternate;
        }

        @keyframes glow {
            from { box-shadow: 0 0 5px rgba(243, 156, 18, 0.5); }
            to { box-shadow: 0 0 20px rgba(243, 156, 18, 0.8); }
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
                <div class="logo">🎬 Próximos Estrenos</div>
                <div class="nav-buttons">
                    <a href="registrar.php" class="btn btn-primary">Registrar Estreno</a>
                    <a href="cartelera.php" class="btn btn-secondary">Ver Cartelera</a>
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
                <div class="stat-number"><?php echo $estadisticas['total_proximos_estrenos']; ?></div>
                <div class="stat-label">Próximos Estrenos</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo $estadisticas['estrenos_este_mes']; ?></div>
                <div class="stat-label">Este Mes</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo $estadisticas['estrenos_proximo_mes']; ?></div>
                <div class="stat-label">Próximo Mes</div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Filtros -->
        <div class="filters">
            <form method="GET" action="">
                <div class="filters-row">
                    <div class="filter-group">
                        <label for="genero">Género</label>
                        <select id="genero" name="genero">
                            <option value="">Todos los géneros</option>
                            <?php foreach ($generos as $genero): ?>
                                <option value="<?php echo htmlspecialchars($genero); ?>"
                                        <?php echo $genero_filtro === $genero ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($genero); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="mes">Mes</label>
                        <select id="mes" name="mes">
                            <option value="">Todos los meses</option>
                            <?php foreach ($meses as $num => $nombre): ?>
                                <option value="<?php echo $num; ?>"
                                        <?php echo $mes_filtro == $num ? 'selected' : ''; ?>>
                                    <?php echo $nombre; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="anio">Año</label>
                        <select id="anio" name="anio">
                            <?php foreach ($anios as $anio): ?>
                                <option value="<?php echo $anio; ?>"
                                        <?php echo $anio_filtro == $anio ? 'selected' : ''; ?>>
                                    <?php echo $anio; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="filter-group">
                        <button type="submit" class="btn btn-primary">Filtrar</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Estrenos de esta semana -->
        <?php if (!empty($estrenos_semana)): ?>
        <div class="section">
            <h2 class="section-title">
                🔥 Estrenos de Esta Semana
                <span class="coming-soon-badge">¡MUY PRONTO!</span>
            </h2>
            <div class="movies-grid">
                <?php foreach ($estrenos_semana as $estreno): ?>
                    <?php
                    $fecha_estreno = new DateTime($estreno['fecha_estreno']);
                    $hoy = new DateTime();
                    $dias_restantes = $hoy->diff($fecha_estreno)->days;
                    ?>
                    <div class="movie-card coming-soon">
                        <div class="movie-poster">
                            <?php if (!empty($estreno['imagen_url'])): ?>
                                <img src="<?php echo htmlspecialchars($estreno['imagen_url']); ?>" 
                                     alt="<?php echo htmlspecialchars($estreno['titulo']); ?>">
                            <?php else: ?>
                                🎭 Próximamente
                            <?php endif; ?>
                            <div class="movie-format">
                                <?php echo htmlspecialchars($estreno['formato']); ?>
                            </div>
                            <div class="release-date">
                                <?php echo $fecha_estreno->format('d/m/Y'); ?>
                            </div>
                        </div>
                        <div class="movie-info">
                            <div class="movie-title">
                                <?php echo htmlspecialchars($estreno['titulo']); ?>
                            </div>
                            <div class="movie-details">
                                <strong>Director:</strong> <?php echo htmlspecialchars($estreno['director']); ?><br>
                                <strong>Género:</strong> <?php echo htmlspecialchars($estreno['genero']); ?><br>
                                <strong>Duración:</strong> <?php echo $estreno['duracion']; ?> min<br>
                                <strong>Clasificación:</strong> <?php echo htmlspecialchars($estreno['clasificacion']); ?>
                            </div>
                            <?php if (!empty($estreno['descripcion'])): ?>
                                <p style="margin: 10px 0; color: #555; font-size: 0.9em;">
                                    <?php echo htmlspecialchars(substr($estreno['descripcion'], 0, 120)); ?>
                                    <?php echo strlen($estreno['descripcion']) > 120 ? '...' : ''; ?>
                                </p>
                            <?php endif; ?>
                            <div class="days-until this-week">
                                <?php if ($dias_restantes == 0): ?>
                                    ¡ESTRENA HOY!
                                <?php elseif ($dias_restantes == 1): ?>
                                    ¡Estrena mañana!
                                <?php else: ?>
                                    Faltan <?php echo $dias_restantes; ?> días
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Todos los próximos estrenos -->
        <div class="section">
            <h2 class="section-title">
                📅 
                <?php if ($genero_filtro): ?>
                    Estrenos de <?php echo htmlspecialchars($genero_filtro); ?>
                <?php elseif ($mes_filtro && $anio_filtro): ?>
                    Estrenos de <?php echo $meses[$mes_filtro] . ' ' . $anio_filtro; ?>
                <?php else: ?>
                    Todos los Próximos Estrenos
                <?php endif; ?>
            </h2>

            <?php if (empty($estrenos)): ?>
                <div class="no-results">
                    <h3>No hay estrenos programados</h3>
                    <p>No se encontraron próximos estrenos con los filtros seleccionados.</p>
                </div>
            <?php else: ?>
                <div class="movies-grid">
                    <?php foreach ($estrenos as $estreno): ?>
                        <?php
                        $fecha_estreno = new DateTime($estreno['fecha_estreno']);
                        $hoy = new DateTime();
                        $dias_restantes = $hoy->diff($fecha_estreno)->days;
                        $es_esta_semana = $dias_restantes <= 7;
                        ?>
                        <div class="movie-card">
                            <div class="movie-poster">
                                <?php if (!empty($estreno['imagen_url'])): ?>
                                    <img src="<?php echo htmlspecialchars($estreno['imagen_url']); ?>" 
                                         alt="<?php echo htmlspecialchars($estreno['titulo']); ?>">
                                <?php else: ?>
                                    🎭 Próximamente
                                <?php endif; ?>
                                <div class="movie-format">
                                    <?php echo htmlspecialchars($estreno['formato']); ?>
                                </div>
                                <div class="release-date">
                                    <?php echo $fecha_estreno->format('d/m/Y'); ?>
                                </div>
                            </div>
                            <div class="movie-info">
                                <div class="movie-title">
                                    <?php echo htmlspecialchars($estreno['titulo']); ?>
                                </div>
                                <div class="movie-details">
                                    <strong>Director:</strong> <?php echo htmlspecialchars($estreno['director']); ?><br>
                                    <strong>Género:</strong> <?php echo htmlspecialchars($estreno['genero']); ?><br>
                                    <strong>Duración:</strong> <?php echo $estreno['duracion']; ?> min<br>
                                    <strong>Clasificación:</strong> <?php echo htmlspecialchars($estreno['clasificacion']); ?>
                                </div>
                                <?php if (!empty($estreno['descripcion'])): ?>
                                    <p style="margin: 10px 0; color: #555; font-size: 0.9em;">
                                        <?php echo htmlspecialchars(substr($estreno['descripcion'], 0, 120)); ?>
                                        <?php echo strlen($estreno['descripcion']) > 120 ? '...' : ''; ?>
                                    </p>
                                <?php endif; ?>
                                <div class="days-until <?php echo $es_esta_semana ? 'this-week' : ''; ?>">
                                    <?php if ($dias_restantes == 0): ?>
                                        ¡ESTRENA HOY!
                                    <?php elseif ($dias_restantes == 1): ?>
                                        ¡Estrena mañana!
                                    <?php elseif ($dias_restantes <= 7): ?>
                                        Faltan <?php echo $dias_restantes; ?> días
                                    <?php else: ?>
                                        <?php echo $fecha_estreno->format('d \d\e F'); ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Auto-submit en cambio de filtros
        document.getElementById('mes').addEventListener('change', function() {
            this.form.submit();
        });

        document.getElementById('anio').addEventListener('change', function() {
            this.form.submit();
        });

        // Limpiar filtros
        function limpiarFiltros() {
            window.location.href = 'estrenos.php';
        }

        // Agregar botón de limpiar filtros si hay filtros activos
        <?php if ($genero_filtro || $mes_filtro): ?>
            const filtersRow = document.querySelector('.filters-row');
            const clearBtn = document.createElement('div');
            clearBtn.className = 'filter-group';
            clearBtn.innerHTML = '<button type="button" class="btn btn-secondary" onclick="limpiarFiltros()">Limpiar</button>';
            filtersRow.appendChild(clearBtn);
        <?php endif; ?>
    </script>
</body>
</html>
