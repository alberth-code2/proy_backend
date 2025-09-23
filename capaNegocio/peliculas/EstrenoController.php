<?php
// Controlador para estrenos - MÓDULO PELÍCULAS Y CARTELERA
require_once __DIR__ . '/../../capaDatos/peliculas/PeliculaDAO.php';

class EstrenoController {
    private $peliculaDAO;

    public function __construct() {
        $this->peliculaDAO = new PeliculaDAO();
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
                throw new Exception("La fecha de estreno debe ser futura");
            }

            // Validar que no sea demasiado lejana (máximo 1 año)
            $max_fecha = new DateTime();
            $max_fecha->add(new DateInterval('P1Y'));
            
            if ($fecha_estreno > $max_fecha) {
                throw new Exception("La fecha de estreno no puede ser mayor a 1 año");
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

    // Obtener estrenos por mes
    public function obtenerEstrenosPorMes($year, $month) {
        try {
            if (!is_numeric($year) || !is_numeric($month)) {
                throw new Exception("Año y mes deben ser numéricos");
            }
            
            if ($month < 1 || $month > 12) {
                throw new Exception("Mes debe estar entre 1 y 12");
            }

            $estrenos = $this->peliculaDAO->obtenerProximosEstrenos();
            $estrenosMes = [];

            foreach ($estrenos as $estreno) {
                $fecha_estreno = new DateTime($estreno['fecha_estreno']);
                if ($fecha_estreno->format('Y') == $year && $fecha_estreno->format('n') == $month) {
                    $estrenosMes[] = $estreno;
                }
            }

            return $estrenosMes;
        } catch (Exception $e) {
            throw new Exception("Error al obtener estrenos por mes: " . $e->getMessage());
        }
    }

    // Obtener próximos estrenos de la semana
    public function obtenerEstrenosSemana() {
        try {
            $hoy = new DateTime();
            $fin_semana = new DateTime();
            $fin_semana->add(new DateInterval('P7D'));

            $estrenos = $this->peliculaDAO->obtenerProximosEstrenos();
            $estrenosSemana = [];

            foreach ($estrenos as $estreno) {
                $fecha_estreno = new DateTime($estreno['fecha_estreno']);
                if ($fecha_estreno >= $hoy && $fecha_estreno <= $fin_semana) {
                    $estrenosSemana[] = $estreno;
                }
            }

            return $estrenosSemana;
        } catch (Exception $e) {
            throw new Exception("Error al obtener estrenos de la semana: " . $e->getMessage());
        }
    }

    // Obtener estrenos por género
    public function obtenerEstrenosPorGenero($genero) {
        try {
            $generosValidos = $this->peliculaDAO->obtenerGeneros();
            if (!in_array($genero, $generosValidos)) {
                throw new Exception("Género no válido");
            }

            $estrenos = $this->peliculaDAO->obtenerProximosEstrenos();
            $estrenosGenero = [];

            foreach ($estrenos as $estreno) {
                if (strtolower($estreno['genero']) === strtolower($genero)) {
                    $estrenosGenero[] = $estreno;
                }
            }

            return $estrenosGenero;
        } catch (Exception $e) {
            throw new Exception("Error al obtener estrenos por género: " . $e->getMessage());
        }
    }

    // Obtener estadísticas de estrenos
    public function obtenerEstadisticasEstrenos() {
        try {
            $estrenos = $this->peliculaDAO->obtenerProximosEstrenos();
            
            $estadisticas = [
                'total_proximos_estrenos' => count($estrenos),
                'estrenos_por_genero' => [],
                'estrenos_por_formato' => [],
                'estrenos_este_mes' => 0,
                'estrenos_proximo_mes' => 0
            ];

            $hoy = new DateTime();
            $fin_mes_actual = new DateTime($hoy->format('Y-m-t'));
            $inicio_proximo_mes = new DateTime($hoy->format('Y-m-t'));
            $inicio_proximo_mes->add(new DateInterval('P1D'));
            $fin_proximo_mes = new DateTime($inicio_proximo_mes->format('Y-m-t'));

            foreach ($estrenos as $estreno) {
                $fecha_estreno = new DateTime($estreno['fecha_estreno']);
                
                // Contar por género
                $genero = $estreno['genero'];
                if (!isset($estadisticas['estrenos_por_genero'][$genero])) {
                    $estadisticas['estrenos_por_genero'][$genero] = 0;
                }
                $estadisticas['estrenos_por_genero'][$genero]++;

                // Contar por formato
                $formato = $estreno['formato'];
                if (!isset($estadisticas['estrenos_por_formato'][$formato])) {
                    $estadisticas['estrenos_por_formato'][$formato] = 0;
                }
                $estadisticas['estrenos_por_formato'][$formato]++;

                // Contar por mes
                if ($fecha_estreno >= $hoy && $fecha_estreno <= $fin_mes_actual) {
                    $estadisticas['estrenos_este_mes']++;
                }
                if ($fecha_estreno >= $inicio_proximo_mes && $fecha_estreno <= $fin_proximo_mes) {
                    $estadisticas['estrenos_proximo_mes']++;
                }
            }

            return $estadisticas;
        } catch (Exception $e) {
            throw new Exception("Error al obtener estadísticas de estrenos: " . $e->getMessage());
        }
    }

    // Activar estreno (cuando llega la fecha)
    public function activarEstrenos() {
        try {
            $hoy = date('Y-m-d');
            // Esta funcionalidad requeriría un método en el DAO para actualizar el estado
            // Por ahora retornamos las películas que deberían activarse
            
            $estrenos = $this->peliculaDAO->obtenerProximosEstrenos();
            $para_activar = [];

            foreach ($estrenos as $estreno) {
                if ($estreno['fecha_estreno'] <= $hoy) {
                    $para_activar[] = $estreno;
                }
            }

            return $para_activar;
        } catch (Exception $e) {
            throw new Exception("Error al activar estrenos: " . $e->getMessage());
        }
    }
}
