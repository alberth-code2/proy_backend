<?php
// Controlador para películas - MÓDULO PELÍCULAS Y CARTELERA
require_once __DIR__ . '/../../capaDatos/peliculas/PeliculaDAO.php';

class PeliculaController {
    private $peliculaDAO;

    public function __construct() {
        $this->peliculaDAO = new PeliculaDAO();
    }

    // GPC01 - Registrar Películas
    public function registrarPelicula($datos) {
        try {
            // Validaciones
            if (empty($datos['titulo'])) {
                throw new Exception("El título es obligatorio");
            }
            if (empty($datos['duracion']) || $datos['duracion'] <= 0) {
                throw new Exception("La duración debe ser mayor a 0");
            }
            if (empty($datos['fecha_estreno'])) {
                throw new Exception("La fecha de estreno es obligatoria");
            }

            // Validar que la fecha no sea en el pasado (excepto para películas ya estrenadas)
            $fecha_estreno = new DateTime($datos['fecha_estreno']);
            $hoy = new DateTime();
            
            if ($fecha_estreno < $hoy && !isset($datos['ya_estrenada'])) {
                throw new Exception("La fecha de estreno no puede ser en el pasado");
            }

            return $this->peliculaDAO->registrarPelicula(
                $datos['titulo'],
                $datos['descripcion'] ?? '',
                $datos['duracion'],
                $datos['genero'] ?? 'Sin especificar',
                $datos['clasificacion'] ?? 'ATP',
                $datos['director'] ?? 'Sin especificar',
                $datos['formato'] ?? '2D',
                $datos['imagen_url'] ?? '',
                $datos['trailer_url'] ?? '',
                $datos['fecha_estreno']
            );
        } catch (Exception $e) {
            throw new Exception("Error al registrar película: " . $e->getMessage());
        }
    }

    // GPC03 - Buscar película
    public function buscarPelicula($termino) {
        try {
            if (empty($termino)) {
                throw new Exception("Debe proporcionar un término de búsqueda");
            }
            
            return $this->peliculaDAO->buscarPelicula($termino);
        } catch (Exception $e) {
            throw new Exception("Error al buscar película: " . $e->getMessage());
        }
    }

    // GPC04 - Obtener películas por formato
    public function obtenerPeliculasPorFormato($formato) {
        try {
            $formatosValidos = $this->peliculaDAO->obtenerFormatos();
            if (!in_array($formato, $formatosValidos)) {
                throw new Exception("Formato no válido");
            }
            
            return $this->peliculaDAO->obtenerPeliculasPorFormato($formato);
        } catch (Exception $e) {
            throw new Exception("Error al obtener películas por formato: " . $e->getMessage());
        }
    }

    // GPC05 - Mostrar próximos estrenos
    public function obtenerProximosEstrenos() {
        try {
            return $this->peliculaDAO->obtenerProximosEstrenos();
        } catch (Exception $e) {
            throw new Exception("Error al obtener próximos estrenos: " . $e->getMessage());
        }
    }

    // GPC06 - Registrar películas antes de su estreno
    public function registrarProximoEstreno($datos) {
        try {
            // Validaciones específicas para próximos estrenos
            if (empty($datos['titulo'])) {
                throw new Exception("El título es obligatorio");
            }
            if (empty($datos['fecha_estreno'])) {
                throw new Exception("La fecha de estreno es obligatoria");
            }

            // Validar que la fecha sea futura
            $fecha_estreno = new DateTime($datos['fecha_estreno']);
            $hoy = new DateTime();
            
            if ($fecha_estreno <= $hoy) {
                throw new Exception("La fecha de estreno debe ser futura para próximos estrenos");
            }

            return $this->peliculaDAO->registrarPeliculaProximoEstreno(
                $datos['titulo'],
                $datos['descripcion'] ?? '',
                $datos['duracion'] ?? 120,
                $datos['genero'] ?? 'Sin especificar',
                $datos['clasificacion'] ?? 'ATP',
                $datos['director'] ?? 'Sin especificar',
                $datos['formato'] ?? '2D',
                $datos['imagen_url'] ?? '',
                $datos['trailer_url'] ?? '',
                $datos['fecha_estreno']
            );
        } catch (Exception $e) {
            throw new Exception("Error al registrar próximo estreno: " . $e->getMessage());
        }
    }

    // GPC07 - Filtrar películas por popularidad
    public function obtenerPeliculasPorPopularidad($orden = 'DESC') {
        try {
            if (!in_array($orden, ['ASC', 'DESC'])) {
                $orden = 'DESC';
            }
            
            return $this->peliculaDAO->obtenerPeliculasPorPopularidad($orden);
        } catch (Exception $e) {
            throw new Exception("Error al filtrar por popularidad: " . $e->getMessage());
        }
    }

    // Métodos auxiliares
    public function obtenerPeliculaPorId($id) {
        try {
            if (!is_numeric($id) || $id <= 0) {
                throw new Exception("ID de película no válido");
            }
            
            return $this->peliculaDAO->obtenerPeliculaPorId($id);
        } catch (Exception $e) {
            throw new Exception("Error al obtener película: " . $e->getMessage());
        }
    }

    public function obtenerFormatos() {
        return $this->peliculaDAO->obtenerFormatos();
    }

    public function obtenerGeneros() {
        return $this->peliculaDAO->obtenerGeneros();
    }

    public function validarDatosPelicula($datos) {
        $errores = [];

        if (empty($datos['titulo'])) {
            $errores[] = "El título es obligatorio";
        }

        if (empty($datos['duracion']) || !is_numeric($datos['duracion']) || $datos['duracion'] <= 0) {
            $errores[] = "La duración debe ser un número mayor a 0";
        }

        if (!empty($datos['formato']) && !in_array($datos['formato'], $this->obtenerFormatos())) {
            $errores[] = "Formato no válido";
        }

        if (!empty($datos['genero']) && !in_array($datos['genero'], $this->obtenerGeneros())) {
            $errores[] = "Género no válido";
        }

        return $errores;
    }

    public function actualizarPopularidad($id, $incremento = 1) {
        try {
            $pelicula = $this->obtenerPeliculaPorId($id);
            if (!$pelicula) {
                throw new Exception("Película no encontrada");
            }

            $nueva_popularidad = $pelicula['popularidad'] + $incremento;
            return $this->peliculaDAO->actualizarPopularidad($id, $nueva_popularidad);
        } catch (Exception $e) {
            throw new Exception("Error al actualizar popularidad: " . $e->getMessage());
        }
    }
}
