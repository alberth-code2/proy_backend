<?php
// Controlador para cartelera - MÓDULO PELÍCULAS Y CARTELERA
require_once __DIR__ . '/../../capaDatos/peliculas/CarteleraDAO.php';
require_once __DIR__ . '/../../capaDatos/peliculas/PeliculaDAO.php';

class CarteleraController {
    private $carteleraDAO;
    private $peliculaDAO;

    public function __construct() {
        $this->carteleraDAO = new CarteleraDAO();
        $this->peliculaDAO = new PeliculaDAO();
    }

    // GPC02 - Visualizar la cartelera
    public function obtenerCartelera() {
        try {
            // Obtener películas en cartelera
            $peliculas = $this->peliculaDAO->obtenerCartelera();
            
            // Para cada película, obtener sus funciones
            foreach ($peliculas as &$pelicula) {
                $pelicula['funciones'] = $this->carteleraDAO->obtenerFuncionesPorPelicula($pelicula['id']);
            }
            
            return $peliculas;
        } catch (Exception $e) {
            throw new Exception("Error al obtener cartelera: " . $e->getMessage());
        }
    }

    // Obtener funciones completas de cartelera
    public function obtenerFuncionesCartelera() {
        try {
            return $this->carteleraDAO->obtenerFuncionesCartelera();
        } catch (Exception $e) {
            throw new Exception("Error al obtener funciones de cartelera: " . $e->getMessage());
        }
    }

    // Obtener funciones por película específica
    public function obtenerFuncionesPorPelicula($pelicula_id) {
        try {
            if (!is_numeric($pelicula_id) || $pelicula_id <= 0) {
                throw new Exception("ID de película no válido");
            }
            
            return $this->carteleraDAO->obtenerFuncionesPorPelicula($pelicula_id);
        } catch (Exception $e) {
            throw new Exception("Error al obtener funciones por película: " . $e->getMessage());
        }
    }

    // Crear nueva función
    public function crearFuncion($datos) {
        try {
            // Validaciones
            if (empty($datos['pelicula_id']) || !is_numeric($datos['pelicula_id'])) {
                throw new Exception("ID de película no válido");
            }
            if (empty($datos['sala_id']) || !is_numeric($datos['sala_id'])) {
                throw new Exception("ID de sala no válido");
            }
            if (empty($datos['fecha'])) {
                throw new Exception("La fecha es obligatoria");
            }
            if (empty($datos['hora'])) {
                throw new Exception("La hora es obligatoria");
            }
            if (empty($datos['precio']) || !is_numeric($datos['precio']) || $datos['precio'] <= 0) {
                throw new Exception("El precio debe ser mayor a 0");
            }

            // Validar que la fecha no sea en el pasado
            $fecha_funcion = new DateTime($datos['fecha']);
            $hoy = new DateTime();
            $hoy->setTime(0, 0); // Resetear hora para comparar solo fechas
            
            if ($fecha_funcion < $hoy) {
                throw new Exception("No se pueden crear funciones en fechas pasadas");
            }

            // Obtener información de la película para verificar disponibilidad
            $pelicula = $this->peliculaDAO->obtenerPeliculaPorId($datos['pelicula_id']);
            if (!$pelicula) {
                throw new Exception("Película no encontrada");
            }

            // Verificar disponibilidad de sala
            $disponible = $this->carteleraDAO->verificarDisponibilidadSala(
                $datos['sala_id'],
                $datos['fecha'],
                $datos['hora'],
                $pelicula['duracion']
            );

            if (!$disponible) {
                throw new Exception("La sala no está disponible en ese horario");
            }

            return $this->carteleraDAO->crearFuncion(
                $datos['pelicula_id'],
                $datos['sala_id'],
                $datos['fecha'],
                $datos['hora'],
                $datos['precio']
            );
        } catch (Exception $e) {
            throw new Exception("Error al crear función: " . $e->getMessage());
        }
    }

    // Obtener funciones por fecha
    public function obtenerFuncionesPorFecha($fecha) {
        try {
            if (empty($fecha)) {
                $fecha = date('Y-m-d'); // Fecha actual por defecto
            }

            // Validar formato de fecha
            $fecha_obj = DateTime::createFromFormat('Y-m-d', $fecha);
            if (!$fecha_obj) {
                throw new Exception("Formato de fecha no válido");
            }

            return $this->carteleraDAO->obtenerFuncionesPorFecha($fecha);
        } catch (Exception $e) {
            throw new Exception("Error al obtener funciones por fecha: " . $e->getMessage());
        }
    }

    // Obtener cartelera agrupada por formato
    public function obtenerCarteleraPorFormato() {
        try {
            $cartelera = $this->obtenerCartelera();
            $carteleraPorFormato = [];

            foreach ($cartelera as $pelicula) {
                $formato = $pelicula['formato'];
                if (!isset($carteleraPorFormato[$formato])) {
                    $carteleraPorFormato[$formato] = [];
                }
                $carteleraPorFormato[$formato][] = $pelicula;
            }

            return $carteleraPorFormato;
        } catch (Exception $e) {
            throw new Exception("Error al obtener cartelera por formato: " . $e->getMessage());
        }
    }

    // Obtener salas disponibles
    public function obtenerSalasDisponibles() {
        try {
            return $this->carteleraDAO->obtenerSalasDisponibles();
        } catch (Exception $e) {
            throw new Exception("Error al obtener salas: " . $e->getMessage());
        }
    }

    // Verificar disponibilidad de función
    public function verificarDisponibilidad($sala_id, $fecha, $hora, $pelicula_id) {
        try {
            $pelicula = $this->peliculaDAO->obtenerPeliculaPorId($pelicula_id);
            if (!$pelicula) {
                throw new Exception("Película no encontrada");
            }

            return $this->carteleraDAO->verificarDisponibilidadSala(
                $sala_id,
                $fecha,
                $hora,
                $pelicula['duracion']
            );
        } catch (Exception $e) {
            throw new Exception("Error al verificar disponibilidad: " . $e->getMessage());
        }
    }

    // Obtener estadísticas de cartelera
    public function obtenerEstadisticasCartelera() {
        try {
            $funciones = $this->obtenerFuncionesCartelera();
            
            $estadisticas = [
                'total_funciones' => count($funciones),
                'peliculas_en_cartelera' => 0,
                'funciones_por_formato' => [],
                'funciones_hoy' => 0
            ];

            $peliculas_unicas = [];
            $hoy = date('Y-m-d');

            foreach ($funciones as $funcion) {
                // Contar películas únicas
                if (!in_array($funcion['pelicula_id'], $peliculas_unicas)) {
                    $peliculas_unicas[] = $funcion['pelicula_id'];
                }

                // Contar por formato
                $formato = $funcion['formato'];
                if (!isset($estadisticas['funciones_por_formato'][$formato])) {
                    $estadisticas['funciones_por_formato'][$formato] = 0;
                }
                $estadisticas['funciones_por_formato'][$formato]++;

                // Contar funciones de hoy
                if ($funcion['fecha'] === $hoy) {
                    $estadisticas['funciones_hoy']++;
                }
            }

            $estadisticas['peliculas_en_cartelera'] = count($peliculas_unicas);

            return $estadisticas;
        } catch (Exception $e) {
            throw new Exception("Error al obtener estadísticas: " . $e->getMessage());
        }
    }
}
