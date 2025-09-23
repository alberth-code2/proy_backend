-- Script de creación de base de datos para el MÓDULO PELÍCULAS Y CARTELERA
-- Desarrollado por: GUARACHI ARGUATA ALBERTH
-- Sistema de Cine - TAW-251

-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS cine_db;
USE cine_db;

-- Tabla de películas
CREATE TABLE IF NOT EXISTS peliculas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titulo VARCHAR(255) NOT NULL,
    descripcion TEXT,
    duracion INT NOT NULL, -- en minutos
    genero VARCHAR(100),
    clasificacion VARCHAR(10) DEFAULT 'ATP',
    director VARCHAR(255),
    formato VARCHAR(50) DEFAULT '2D',
    imagen_url VARCHAR(500),
    trailer_url VARCHAR(500),
    fecha_estreno DATE NOT NULL,
    popularidad INT DEFAULT 0,
    estado ENUM('activa', 'proximo_estreno', 'inactiva') DEFAULT 'activa',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabla de salas
CREATE TABLE IF NOT EXISTS salas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    capacidad INT NOT NULL,
    tipo VARCHAR(50) DEFAULT 'Estándar', -- Estándar, VIP, IMAX, etc.
    estado ENUM('activa', 'mantenimiento', 'inactiva') DEFAULT 'activa',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de funciones (horarios de películas)
CREATE TABLE IF NOT EXISTS funciones (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pelicula_id INT NOT NULL,
    sala_id INT NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    butacas_disponibles INT NOT NULL,
    estado ENUM('activa', 'cancelada', 'finalizada') DEFAULT 'activa',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pelicula_id) REFERENCES peliculas(id) ON DELETE CASCADE,
    FOREIGN KEY (sala_id) REFERENCES salas(id) ON DELETE CASCADE,
    UNIQUE KEY unique_funcion (sala_id, fecha, hora)
);

-- Insertar datos de ejemplo para salas
INSERT INTO salas (nombre, capacidad, tipo) VALUES 
('Sala 1 - Estándar', 120, 'Estándar'),
('Sala 2 - VIP', 80, 'VIP'),
('Sala 3 - IMAX', 200, 'IMAX'),
('Sala 4 - 3D', 150, '3D'),
('Sala 5 - 4DX', 100, '4DX');

-- Insertar películas de ejemplo
INSERT INTO peliculas (titulo, descripcion, duracion, genero, clasificacion, director, formato, fecha_estreno, popularidad, estado) VALUES 
('Avengers: Endgame', 'La batalla final contra Thanos. Los Vengadores restantes deben encontrar una manera de deshacer las acciones de Thanos y restaurar el equilibrio en el universo.', 181, 'Acción', '+13', 'Anthony Russo, Joe Russo', 'IMAX', '2024-01-15', 150, 'activa'),

('Toy Story 4', 'Woody, Buzz Lightyear y el resto de la pandilla reciben a un nuevo juguete llamado Forky en la habitación de Bonnie.', 100, 'Animación', 'ATP', 'Josh Cooley', '3D', '2024-01-20', 95, 'activa'),

('Joker', 'Arthur Fleck, un comediante fallido, se transforma gradualmente en el criminal conocido como Joker.', 122, 'Drama', '+16', 'Todd Phillips', '2D', '2024-02-01', 200, 'activa'),

('Frozen 2', 'Elsa, Anna, Kristoff y Olaf van muy lejos del reino de Arendelle para descubrir la verdad sobre un misterio ancestral.', 103, 'Animación', 'ATP', 'Chris Buck, Jennifer Lee', '4DX', '2024-02-10', 75, 'activa'),

('Spider-Man: No Way Home', 'Peter Parker lucha contra villanos de diferentes universos cuando un hechizo sale mal.', 148, 'Acción', '+13', 'Jon Watts', 'IMAX', '2024-12-25', 0, 'proximo_estreno'),

('The Batman 2', 'Bruce Wayne continúa su cruzada contra el crimen en Gotham City enfrentando nuevas amenazas.', 155, 'Acción', '+13', 'Matt Reeves', 'IMAX', '2025-03-15', 0, 'proximo_estreno'),

('Avatar 3', 'Jake Sully y Neytiri continúan su aventura en Pandora con nuevos desafíos y descubrimientos.', 180, 'Ciencia Ficción', '+13', 'James Cameron', '3D', '2025-06-20', 0, 'proximo_estreno');

-- Insertar funciones de ejemplo
INSERT INTO funciones (pelicula_id, sala_id, fecha, hora, precio, butacas_disponibles) VALUES 
-- Avengers: Endgame
(1, 3, '2024-09-23', '14:00:00', 25.00, 200),
(1, 3, '2024-09-23', '17:30:00', 25.00, 200),
(1, 3, '2024-09-23', '21:00:00', 30.00, 200),
(1, 3, '2024-09-24', '14:00:00', 25.00, 200),
(1, 3, '2024-09-24', '17:30:00', 25.00, 200),

-- Toy Story 4
(2, 4, '2024-09-23', '15:00:00', 20.00, 150),
(2, 4, '2024-09-23', '18:00:00', 20.00, 150),
(2, 1, '2024-09-24', '16:00:00', 15.00, 120),

-- Joker
(3, 1, '2024-09-23', '19:00:00', 18.00, 120),
(3, 1, '2024-09-23', '22:00:00', 20.00, 120),
(3, 2, '2024-09-24', '20:00:00', 35.00, 80),

-- Frozen 2
(4, 5, '2024-09-23', '16:00:00', 35.00, 100),
(4, 5, '2024-09-24', '15:00:00', 35.00, 100),
(4, 1, '2024-09-24', '18:30:00', 15.00, 120);

-- Crear índices para optimizar consultas
CREATE INDEX idx_peliculas_fecha_estreno ON peliculas(fecha_estreno);
CREATE INDEX idx_peliculas_genero ON peliculas(genero);
CREATE INDEX idx_peliculas_formato ON peliculas(formato);
CREATE INDEX idx_peliculas_estado ON peliculas(estado);
CREATE INDEX idx_peliculas_popularidad ON peliculas(popularidad DESC);
CREATE INDEX idx_funciones_fecha ON funciones(fecha);
CREATE INDEX idx_funciones_pelicula ON funciones(pelicula_id);
CREATE INDEX idx_funciones_sala ON funciones(sala_id);

-- Crear vistas útiles
CREATE VIEW vista_cartelera AS
SELECT 
    p.id as pelicula_id,
    p.titulo,
    p.descripcion,
    p.duracion,
    p.genero,
    p.clasificacion,
    p.director,
    p.formato,
    p.imagen_url,
    p.trailer_url,
    p.fecha_estreno,
    p.popularidad,
    COUNT(f.id) as total_funciones,
    MIN(f.precio) as precio_minimo,
    MAX(f.precio) as precio_maximo
FROM peliculas p
LEFT JOIN funciones f ON p.id = f.pelicula_id AND f.fecha >= CURDATE()
WHERE p.estado = 'activa'
GROUP BY p.id
ORDER BY p.popularidad DESC, p.fecha_estreno DESC;

CREATE VIEW vista_proximos_estrenos AS
SELECT 
    id,
    titulo,
    descripcion,
    duracion,
    genero,
    clasificacion,
    director,
    formato,
    imagen_url,
    trailer_url,
    fecha_estreno,
    DATEDIFF(fecha_estreno, CURDATE()) as dias_restantes
FROM peliculas 
WHERE fecha_estreno > CURDATE() AND estado IN ('proximo_estreno', 'activa')
ORDER BY fecha_estreno ASC;

-- Procedimiento almacenado para buscar películas
DELIMITER //
CREATE PROCEDURE BuscarPeliculas(IN termino_busqueda VARCHAR(255))
BEGIN
    SELECT * FROM peliculas 
    WHERE (titulo LIKE CONCAT('%', termino_busqueda, '%') 
           OR genero LIKE CONCAT('%', termino_busqueda, '%') 
           OR director LIKE CONCAT('%', termino_busqueda, '%'))
    AND estado = 'activa'
    ORDER BY popularidad DESC;
END //
DELIMITER ;

-- Función para calcular la ocupación de una función
DELIMITER //
CREATE FUNCTION CalcularOcupacion(funcion_id INT) 
RETURNS DECIMAL(5,2)
READS SQL DATA
DETERMINISTIC
BEGIN
    DECLARE capacidad_total INT;
    DECLARE butacas_disp INT;
    DECLARE ocupacion DECIMAL(5,2);
    
    SELECT s.capacidad, f.butacas_disponibles 
    INTO capacidad_total, butacas_disp
    FROM funciones f
    JOIN salas s ON f.sala_id = s.id
    WHERE f.id = funcion_id;
    
    IF capacidad_total > 0 THEN
        SET ocupacion = ((capacidad_total - butacas_disp) / capacidad_total) * 100;
    ELSE
        SET ocupacion = 0;
    END IF;
    
    RETURN ocupacion;
END //
DELIMITER ;

-- Trigger para actualizar automáticamente la fecha de actualización
DELIMITER //
CREATE TRIGGER actualizar_fecha_pelicula
    BEFORE UPDATE ON peliculas
    FOR EACH ROW
BEGIN
    SET NEW.fecha_actualizacion = CURRENT_TIMESTAMP;
END //
DELIMITER ;

-- Trigger para validar que no se superpongan funciones en la misma sala
DELIMITER //
CREATE TRIGGER validar_superposicion_funciones
    BEFORE INSERT ON funciones
    FOR EACH ROW
BEGIN
    DECLARE conflictos INT DEFAULT 0;
    DECLARE duracion_pelicula INT;
    
    -- Obtener la duración de la película
    SELECT duracion INTO duracion_pelicula 
    FROM peliculas WHERE id = NEW.pelicula_id;
    
    -- Verificar conflictos
    SELECT COUNT(*) INTO conflictos
    FROM funciones f
    JOIN peliculas p ON f.pelicula_id = p.id
    WHERE f.sala_id = NEW.sala_id 
    AND f.fecha = NEW.fecha
    AND (
        (f.hora <= NEW.hora AND ADDTIME(f.hora, SEC_TO_TIME(p.duracion * 60 + 1800)) > NEW.hora) OR
        (f.hora < ADDTIME(NEW.hora, SEC_TO_TIME(duracion_pelicula * 60 + 1800)) AND f.hora >= NEW.hora)
    );
    
    IF conflictos > 0 THEN
        SIGNAL SQLSTATE '45000' 
        SET MESSAGE_TEXT = 'Conflicto de horarios: La sala ya está ocupada en ese horario';
    END IF;
END //
DELIMITER ;

-- Crear usuario específico para la aplicación (opcional)
-- CREATE USER 'cine_app'@'localhost' IDENTIFIED BY 'cine_password_2024';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON cine_db.* TO 'cine_app'@'localhost';
-- FLUSH PRIVILEGES;

-- Mostrar información del setup
SELECT 'Base de datos creada exitosamente' as mensaje;
SELECT COUNT(*) as peliculas_insertadas FROM peliculas;
SELECT COUNT(*) as salas_creadas FROM salas;
SELECT COUNT(*) as funciones_programadas FROM funciones;

-- Consultas de verificación
SELECT 'Verificación de datos:' as info;
SELECT * FROM vista_cartelera LIMIT 5;
SELECT * FROM vista_proximos_estrenos LIMIT 3;