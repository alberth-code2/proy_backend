<?php
// Archivo principal de entrada - Sistema Cine
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Cine - TAW-251</title>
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

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 50px;
            color: white;
        }

        .header h1 {
            font-size: 4em;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .header p {
            font-size: 1.3em;
            opacity: 0.9;
        }

        .modules-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .module-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            text-align: center;
        }

        .module-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
        }

        .module-icon {
            font-size: 4em;
            margin-bottom: 20px;
        }

        .module-title {
            font-size: 1.8em;
            font-weight: bold;
            margin-bottom: 15px;
            color: #2c3e50;
        }

        .module-description {
            color: #7f8c8d;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .module-features {
            list-style: none;
            margin-bottom: 30px;
            text-align: left;
        }

        .module-features li {
            padding: 8px 0;
            border-bottom: 1px solid #ecf0f1;
            color: #555;
        }

        .module-features li:before {
            content: "✓ ";
            color: #27ae60;
            font-weight: bold;
        }

        .btn {
            display: inline-block;
            padding: 15px 30px;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            font-size: 1.1em;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
        }

        .btn-success {
            background: linear-gradient(135deg, #27ae60, #229954);
            color: white;
        }

        .btn-warning {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
        }

        .btn-info {
            background: linear-gradient(135deg, #9b59b6, #8e44ad);
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .team-info {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            color: white;
            text-align: center;
        }

        .team-members {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .team-member {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 10px;
            backdrop-filter: blur(5px);
        }

        .highlight {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            border: 3px solid #fff;
            animation: glow 2s infinite alternate;
        }

        @keyframes glow {
            from { box-shadow: 0 0 20px rgba(231, 76, 60, 0.5); }
            to { box-shadow: 0 0 30px rgba(231, 76, 60, 0.8); }
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 2.5em;
            }
            
            .modules-grid {
                grid-template-columns: 1fr;
            }
            
            .team-members {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎬 Sistema de Cine</h1>
            <p>TAW-251 - Tecnologías y Aplicaciones Web</p>
        </div>

        <div class="team-info">
            <h2>👥 Equipo de Desarrollo</h2>
            <div class="team-members">
                <div class="team-member">
                    <strong>QUENTA MAMANI NICK RANDY</strong><br>
                    Módulo: Entradas y Compras
                </div>
                <div class="team-member">
                    <strong>MACHACA ARCANI MAYA SALOME</strong><br>
                    Módulo: Entradas y Compras
                </div>
                <div class="team-member">
                    <strong>COSSIO GALLEGOS JOSHUA ERICK</strong><br>
                    Módulo: Usuarios y Roles
                </div>
                <div class="team-member highlight">
                    <strong>GUARACHI ARGUATA ALBERTH</strong><br>
                    Módulo: Películas y Cartelera ⭐
                </div>
            </div>
        </div>

        <div class="modules-grid">
            <!-- Módulo de Películas y Cartelera (Tu módulo) -->
            <div class="module-card highlight">
                <div class="module-icon">🎬</div>
                <div class="module-title">Gestión de Películas y Cartelera</div>
                <div class="module-description">
                    Módulo desarrollado por <strong>GUARACHI ARGUATA ALBERTH</strong>
                </div>
                <ul class="module-features">
                    <li>Registrar Películas (GPC01)</li>
                    <li>Visualizar Cartelera (GPC02)</li>
                    <li>Búsqueda de Películas (GPC03)</li>
                    <li>Selección por Formato (GPC04)</li>
                    <li>Próximos Estrenos (GPC05)</li>
                    <li>Registro Pre-Estreno (GPC06)</li>
                    <li>Filtro por Popularidad (GPC07)</li>
                </ul>
                <a href="capaPresentacion/peliculas/cartelera.php" class="btn btn-primary">
                    Acceder al Módulo
                </a>
            </div>

            <!-- Módulo de Entradas y Compras -->
            <div class="module-card">
                <div class="module-icon">🎫</div>
                <div class="module-title">Entradas y Compras</div>
                <div class="module-description">
                    Gestión completa del sistema de venta de entradas y control de accesos.
                </div>
                <ul class="module-features">
                    <li>Control de entradas</li>
                    <li>Reserva y compra</li>
                    <li>Carrito de compras</li>
                    <li>Selección de butacas</li>
                    <li>Comprobantes de compra</li>
                    <li>Validación QR</li>
                </ul>
                <a href="capaPresentacion/entradas/carrito.php" class="btn btn-success">
                    Próximamente
                </a>
            </div>

            <!-- Módulo de Usuarios y Roles -->
            <div class="module-card">
                <div class="module-icon">👥</div>
                <div class="module-title">Gestión de Usuarios</div>
                <div class="module-description">
                    Sistema de autenticación, roles y permisos para administración del sistema.
                </div>
                <ul class="module-features">
                    <li>Registro de usuarios</li>
                    <li>Sistema de login</li>
                    <li>Gestión de roles</li>
                    <li>Perfiles de usuario</li>
                    <li>Control de accesos</li>
                    <li>Reportes de usuarios</li>
                </ul>
                <a href="capaPresentacion/usuarios/login.php" class="btn btn-warning">
                    Próximamente
                </a>
            </div>

            <!-- Módulo de Estadísticas -->
            <div class="module-card">
                <div class="module-icon">📊</div>
                <div class="module-title">Estadísticas y Reportes</div>
                <div class="module-description">
                    Sistema de reportes y estadísticas para la administración del cine.
                </div>
                <ul class="module-features">
                    <li>Reportes de ventas</li>
                    <li>Estadísticas por período</li>
                    <li>Análisis de ocupación</li>
                    <li>Inventario de boletos</li>
                    <li>Gestión de salas</li>
                    <li>Películas más vendidas</li>
                </ul>
                <a href="capaPresentacion/estadisticas/reportes.php" class="btn btn-info">
                    Próximamente
                </a>
            </div>
        </div>

        <div style="text-align: center; margin-top: 50px; color: white;">
            <p style="font-size: 1.1em; opacity: 0.8;">
                © 2024 Sistema de Cine - Arquitectura de 3 Capas<br>
                Universidad Mayor de San Andrés - Carrera de Informática
            </p>
        </div>
    </div>

    <script>
        // Efectos de interacción
        document.querySelectorAll('.module-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-15px) scale(1.02)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Mensaje de bienvenida
        console.log(`
        🎬 Sistema de Cine - TAW-251
        ================================
        Módulo de Películas y Cartelera
        Desarrollado por: GUARACHI ARGUATA ALBERTH
        
        Características implementadas:
        ✓ 7 Requerimientos funcionales
        ✓ Arquitectura de 3 capas
        ✓ Interfaz responsive
        ✓ Validaciones completas
        ✓ Manejo de errores
        `);
    </script>
</body>
</html>
