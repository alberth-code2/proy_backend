<?php
// DAO para cartelera - MÓDULO PELÍCULAS Y CARTELERA
require_once __DIR__ . '/../conexion.php';

class CarteleraDAO {
    private $conexion;

    public function __construct() {
        $this->conexion = Conexion::getConnection();
    }

    // Obtener funciones de cartelera con horarios
    public function obtenerFuncionesCartelera() {
        try {
            $sql = "SELECT f.*, p.titulo, p.descripcion, p.duracion, p.genero, p.clasificacion, 
                           p.director, p.formato, p.imagen_url, s.nombre as nombre_sala, s.capacidad
                    FROM funciones f 
                    INNER JOIN peliculas p ON f.pelicula_id = p.id 
                    INNER JOIN salas s ON f.sala_id = s.id
                    WHERE p.estado = 'activa' AND f.fecha >= CURDATE()
                    ORDER BY f.fecha ASC, f.hora ASC";
            
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error al obtener funciones de cartelera: " . $e->getMessage());
        }
    }

    // Obtener funciones por película
    public function obtenerFuncionesPorPelicula($pelicula_id) {
        try {
            $sql = "SELECT f.*, s.nombre as nombre_sala, s.capacidad
                    FROM funciones f 
                    INNER JOIN salas s ON f.sala_id = s.id
                    WHERE f.pelicula_id = :pelicula_id AND f.fecha >= CURDATE()
                    ORDER BY f.fecha ASC, f.hora ASC";
            
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindParam(':pelicula_id', $pelicula_id);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error al obtener funciones por película: " . $e->getMessage());
        }
    }

    // Crear nueva función para cartelera
    public function crearFuncion($pelicula_id, $sala_id, $fecha, $hora, $precio) {
        try {
            $sql = "INSERT INTO funciones (pelicula_id, sala_id, fecha, hora, precio, butacas_disponibles) 
                    SELECT :pelicula_id, :sala_id, :fecha, :hora, :precio, s.capacidad
                    FROM salas s WHERE s.id = :sala_id";
            
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindParam(':pelicula_id', $pelicula_id);
            $stmt->bindParam(':sala_id', $sala_id);
            $stmt->bindParam(':fecha', $fecha);
            $stmt->bindParam(':hora', $hora);
            $stmt->bindParam(':precio', $precio);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Error al crear función: " . $e->getMessage());
        }
    }

    // Obtener funciones por fecha
    public function obtenerFuncionesPorFecha($fecha) {
        try {
            $sql = "SELECT f.*, p.titulo, p.formato, p.duracion, p.imagen_url, s.nombre as nombre_sala
                    FROM funciones f 
                    INNER JOIN peliculas p ON f.pelicula_id = p.id 
                    INNER JOIN salas s ON f.sala_id = s.id
                    WHERE f.fecha = :fecha AND p.estado = 'activa'
                    ORDER BY f.hora ASC";
            
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindParam(':fecha', $fecha);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error al obtener funciones por fecha: " . $e->getMessage());
        }
    }

    // Obtener salas disponibles
    public function obtenerSalasDisponibles() {
        try {
            $sql = "SELECT * FROM salas WHERE estado = 'activa' ORDER BY nombre ASC";
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error al obtener salas: " . $e->getMessage());
        }
    }

    // Verificar disponibilidad de sala
    public function verificarDisponibilidadSala($sala_id, $fecha, $hora, $duracion_pelicula) {
        try {
            // Calcular hora de fin aproximada
            $hora_fin = date('H:i:s', strtotime($hora) + ($duracion_pelicula * 60) + 1800); // +30min limpieza
            
            $sql = "SELECT COUNT(*) as conflictos
                    FROM funciones f
                    INNER JOIN peliculas p ON f.pelicula_id = p.id
                    WHERE f.sala_id = :sala_id AND f.fecha = :fecha 
                    AND (
                        (f.hora <= :hora AND ADDTIME(f.hora, SEC_TO_TIME(p.duracion * 60 + 1800)) > :hora) OR
                        (f.hora < :hora_fin AND f.hora >= :hora)
                    )";
            
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindParam(':sala_id', $sala_id);
            $stmt->bindParam(':fecha', $fecha);
            $stmt->bindParam(':hora', $hora);
            $stmt->bindParam(':hora_fin', $hora_fin);
            $stmt->execute();
            
            $resultado = $stmt->fetch();
            return $resultado['conflictos'] == 0;
        } catch (PDOException $e) {
            throw new Exception("Error al verificar disponibilidad: " . $e->getMessage());
        }
    }
}
