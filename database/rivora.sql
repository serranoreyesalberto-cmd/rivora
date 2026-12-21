CREATE DATABASE IF NOT EXISTS rivora
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE rivora;

-- 1. Tabla usuarios
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    apellidos VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('ADMIN', 'DELEGADO', 'ARBITRO') NOT NULL,
    telefono VARCHAR(20),
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Tabla torneos
CREATE TABLE torneos (
    id_torneo INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    temporada VARCHAR(30) NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    estado ENUM('INSCRIPCION', 'EN_CURSO', 'FINALIZADO') DEFAULT 'INSCRIPCION',
    id_admin INT NOT NULL,
    CONSTRAINT fk_torneo_admin FOREIGN KEY (id_admin) REFERENCES usuarios(id_usuario)
) ENGINE=InnoDB;

-- 3. Tabla instalaciones
CREATE TABLE instalaciones (
    id_instalacion INT AUTO_INCREMENT PRIMARY KEY,
    nombre_recinto VARCHAR(120) NOT NULL,
    pista VARCHAR(50) NOT NULL,
    direccion VARCHAR(200) NOT NULL,
    activa BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB;

-- 4. Tabla equipos
CREATE TABLE equipos (
    id_equipo INT AUTO_INCREMENT PRIMARY KEY,
    nombre_equipo VARCHAR(100) NOT NULL,
    escudo_url VARCHAR(255) DEFAULT 'default.png',
    color_equipacion VARCHAR(50),
    telefono_contacto_alt VARCHAR(20),
    estado_inscripcion ENUM('PENDIENTE', 'APROBADO', 'RECHAZADO') DEFAULT 'PENDIENTE',
    id_torneo INT NOT NULL,
    id_delegado INT NOT NULL UNIQUE,
    CONSTRAINT fk_equipo_torneo FOREIGN KEY (id_torneo) REFERENCES torneos(id_torneo),
    CONSTRAINT fk_equipo_delegado FOREIGN KEY (id_delegado) REFERENCES usuarios(id_usuario)
) ENGINE=InnoDB;

-- 5. Tabla jugadores
CREATE TABLE jugadores (
    id_jugador INT AUTO_INCREMENT PRIMARY KEY,
    dni VARCHAR(15) NOT NULL UNIQUE,
    nombre VARCHAR(80) NOT NULL,
    apellidos VARCHAR(120) NOT NULL,
    dorsal INT NOT NULL,
    posicion ENUM('PORTERO', 'DEFENSA', 'MEDIO', 'DELANTERO') NOT NULL,
    sancionado BOOLEAN DEFAULT FALSE,
    id_equipo INT NOT NULL,
    CONSTRAINT fk_jugador_equipo FOREIGN KEY (id_equipo) REFERENCES equipos(id_equipo) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 6. Tabla jornadas
CREATE TABLE jornadas (
    id_jornada INT AUTO_INCREMENT PRIMARY KEY,
    numero_jornada INT NOT NULL,
    fecha_prevista DATE NOT NULL,
    id_torneo INT NOT NULL,
    CONSTRAINT fk_jornada_torneo FOREIGN KEY (id_torneo) REFERENCES torneos(id_torneo) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 7. Tabla partidos
CREATE TABLE partidos (
    id_partido INT AUTO_INCREMENT PRIMARY KEY,
    fecha_hora DATETIME NOT NULL,
    goles_local INT DEFAULT 0,
    goles_visitante INT DEFAULT 0,
    estado ENUM('PROGRAMADO', 'ACTA_CERRADA', 'APLAZADO') DEFAULT 'PROGRAMADO',
    observaciones_acta TEXT,
    id_jornada INT NOT NULL,
    id_equipo_local INT NOT NULL,
    id_equipo_visitante INT NOT NULL,
    id_instalacion INT NOT NULL,
    id_arbitro INT NOT NULL,
    CONSTRAINT fk_partido_jornada FOREIGN KEY (id_jornada) REFERENCES jornadas(id_jornada) ON DELETE CASCADE,
    CONSTRAINT fk_partido_local FOREIGN KEY (id_equipo_local) REFERENCES equipos(id_equipo),
    CONSTRAINT fk_partido_visitante FOREIGN KEY (id_equipo_visitante) REFERENCES equipos(id_equipo),
    CONSTRAINT fk_partido_instalacion FOREIGN KEY (id_instalacion) REFERENCES instalaciones(id_instalacion),
    CONSTRAINT fk_partido_arbitro FOREIGN KEY (id_arbitro) REFERENCES usuarios(id_usuario)
) ENGINE=InnoDB;

-- 8. Tabla incidencias_partido
CREATE TABLE incidencias_partido (
    id_incidencia INT AUTO_INCREMENT PRIMARY KEY,
    tipo ENUM('GOL', 'AMARILLA', 'ROJA') NOT NULL,
    minuto INT NOT NULL,
    id_partido INT NOT NULL,
    id_jugador INT NOT NULL,
    CONSTRAINT fk_incidencia_partido FOREIGN KEY (id_partido) REFERENCES partidos(id_partido) ON DELETE CASCADE,
    CONSTRAINT fk_incidencia_jugador FOREIGN KEY (id_jugador) REFERENCES jugadores(id_jugador)
) ENGINE=InnoDB;

-- ==========================================
-- DATOS DE PRUEBA INICIALES (SEEDERS)
-- Contraseña de todos los usuarios de prueba: 123456
-- ==========================================

INSERT INTO usuarios (nombre, apellidos, email, password, rol, telefono) VALUES
('Alberto', 'Serrano Reyes', 'admin@rivora.es', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ADMIN', '600111222'),
('Carlos', 'Gómez Martín', 'delegado1@rivora.es', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'DELEGADO', '600333444'),
('Ana', 'Martínez López', 'delegado2@rivora.es', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'DELEGADO', '600555666'),
('Jose', 'Lopez López', 'delegado3@rivora.es', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'DELEGADO', '600555666'),
('Javier', 'Ruiz Sánchez', 'arbitro@rivora.es', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ARBITRO', '600777888');

INSERT INTO torneos (nombre, temporada, fecha_inicio, fecha_fin, estado, id_admin) VALUES
('Liga Local Fútbol 7 Arganda', '2026/2027', '2026-10-01', '2027-05-30', 'EN_CURSO', 1);

INSERT INTO instalaciones (nombre_recinto, pista, direccion, activa) VALUES
('Ciudad del Fútbol', 'Campo F7 - Pista 1', 'Camino del Molino, s/n, Arganda del Rey', TRUE),
('Ciudad del Fútbol', 'Campo F7 - Pista 2', 'Camino del Molino, s/n, Arganda del Rey', TRUE);

INSERT INTO equipos (nombre_equipo, color_equipacion, telefono_contacto_alt, estado_inscripcion, id_torneo, id_delegado) VALUES
('SanJose FC', 'Azul y Blanco', '611222333', 'APROBADO', 1, 2),
('Laser TPM', 'Rojo y Verde Lima', '644555666', 'APROBADO', 1, 3);

INSERT INTO jugadores (dni, nombre, apellidos, dorsal, posicion, id_equipo) VALUES
('12345678A', 'Carlos', 'Gómez Martín', 1, 'PORTERO', 1),
('23456789B', 'Marcos', 'Pérez Díaz', 9, 'DELANTERO', 1),
('34567890C', 'David', 'Torres Gil', 10, 'MEDIO', 2),
('45678901D', 'Rubén', 'Navarro Sanz', 4, 'DEFENSA', 2);

INSERT INTO jornadas (numero_jornada, fecha_prevista, id_torneo) VALUES
(1, '2026-11-28', 1);

INSERT INTO partidos (fecha_hora, goles_local, goles_visitante, estado, id_jornada, id_equipo_local, id_equipo_visitante, id_instalacion, id_arbitro) VALUES
('2026-11-28 18:00:00', 0, 0, 'PROGRAMADO', 1, 1, 2, 1, 4);