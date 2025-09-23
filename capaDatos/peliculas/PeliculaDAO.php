<?php
// DAO para películas - MÓDULO PELÍCULAS Y CARTELERA
require_once __DIR__ . '/../conexion.php';

class PeliculaDAO {
    private $conexion;

    public function __construct() {
        $this->conexion = Conexion::getConnection();
    }

    // GPC01 - Registrar Películas
    public function registrarPelicula($titulo, $descripcion, $duracion, $genero, $clasificacion, $director, $formato, $imagen_url, $trailer_url, $fecha_estreno) {
        try {
            $sql = "INSERT INTO peliculas (titulo, descripcion, duracion, genero, clasificacion, director, formato, imagen_url, trailer_url, fecha_estreno, popularidad, estado) 
                    VALUES (:titulo, :descripcion, :duracion, :genero, :clasificacion, :director, :formato, :imagen_url, :trailer_url, :fecha_estreno, 0, 'activa')";
            
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindParam(':titulo', $titulo);
            $stmt->bindParam(':descripcion', $descripcion);
            $stmt->bindParam(':duracion', $duracion);
            $stmt->bindParam(':genero', $genero);
            $stmt->bindParam(':clasificacion', $clasificacion);
            $stmt->bindParam(':director', $director);
            $stmt->bindParam(':formato', $formato);
            $stmt->bindParam(':imagen_url', $imagen_url);
            $stmt->bindParam(':trailer_url', $trailer_url);
            $stmt->bindParam(':fecha_estreno', $fecha_estreno);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Error al registrar película: " . $e->getMessage());
        }
    }

    // GPC02 - Visualizar la cartelera (películas en cartelera)
    public function obtenerCartelera() {
        try {
            $sql = "SELECT * FROM peliculas 
                    WHERE estado = 'activa' AND fecha_estreno <= CURDATE()
                    ORDER BY popularidad DESC, fecha_estreno DESC";
            
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error al obtener cartelera: " . $e->getMessage());
        }
    }

    // GPC03 - Buscar película
    public function buscarPelicula($termino) {
        try {
            $sql = "SELECT * FROM peliculas 
                    WHERE (titulo LIKE :termino OR genero LIKE :termino OR director LIKE :termino) 
                    AND estado = 'activa'
                    ORDER BY popularidad DESC";
            
            $stmt = $this->conexion->prepare($sql);
            $termino = "%$termino%";
            $stmt->bindParam(':termino', $termino);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error al buscar película: " . $e->getMessage());
        }
    }

    // GPC04 - Seleccionar formato de película
    public function obtenerPeliculasPorFormato($formato) {
        try {
            $sql = "SELECT * FROM peliculas 
                    WHERE formato = :formato AND estado = 'activa'
                    ORDER BY popularidad DESC";
            
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindParam(':formato', $formato);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error al obtener películas por formato: " . $e->getMessage());
        }
    }

    // GPC05 - Mostrar próximos estrenos
    public function obtenerProximosEstrenos() {
        try {
            $sql = "SELECT * FROM peliculas 
                    WHERE fecha_estreno > CURDATE() AND estado = 'activa'
                    ORDER BY fecha_estreno ASC";
            
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error al obtener próximos estrenos: " . $e->getMessage());
        }
    }

    // GPC06 - Registrar películas antes de su estreno
    public function registrarPeliculaProximoEstreno($titulo, $descripcion, $duracion, $genero, $clasificacion, $director, $formato, $imagen_url, $trailer_url, $fecha_estreno) {
        try {
            $sql = "INSERT INTO peliculas (titulo, descripcion, duracion, genero, clasificacion, director, formato, imagen_url, trailer_url, fecha_estreno, popularidad, estado) 
                    VALUES (:titulo, :descripcion, :duracion, :genero, :clasificacion, :director, :formato, :imagen_url, :trailer_url, :fecha_estreno, 0, 'proximo_estreno')";
            
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindParam(':titulo', $titulo);
            $stmt->bindParam(':descripcion', $descripcion);
            $stmt->bindParam(':duracion', $duracion);
            $stmt->bindParam(':genero', $genero);
            $stmt->bindParam(':clasificacion', $clasificacion);
            $stmt->bindParam(':director', $director);
            $stmt->bindParam(':formato', $formato);
            $stmt->bindParam(':imagen_url', $imagen_url);
            $stmt->bindParam(':trailer_url', $trailer_url);
            $stmt->bindParam(':fecha_estreno', $fecha_estreno);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Error al registrar próximo estreno: " . $e->getMessage());
        }
    }

    // GPC07 - Filtrar películas por popularidad
    public function obtenerPeliculasPorPopularidad($orden = 'DESC') {
        try {
            $sql = "SELECT * FROM peliculas 
                    WHERE estado = 'activa'
                    ORDER BY popularidad $orden, fecha_estreno DESC";
            
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error al filtrar por popularidad: " . $e->getMessage());
        }
    }

    // Métodos auxiliares
    public function obtenerPeliculaPorId($id) {
        try {
            $sql = "SELECT * FROM peliculas WHERE id = :id";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            return $stmt->fetch();
        } catch (PDOException $e) {
            throw new Exception("Error al obtener película: " . $e->getMessage());
        }
    }

    public function obtenerFormatos() {
        return ['2D', '3D', 'IMAX', '4DX', 'VIP'];
    }

    public function obtenerGeneros() {
        return ['Acción', 'Aventura', 'Comedia', 'Drama', 'Terror', 'Ciencia Ficción', 'Romance', 'Animación', 'Documental', 'Suspenso'];
    }

    public function actualizarPopularidad($id, $popularidad) {
        try {
            $sql = "UPDATE peliculas SET popularidad = :popularidad WHERE id = :id";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindParam(':popularidad', $popularidad);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Error al actualizar popularidad: " . $e->getMessage());
        }
    }
}
