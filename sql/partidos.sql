-- ==========================================
-- RIVORA - Módulo de gestión de partidos
-- Base de datos: rivora (MySQL / MariaDB)
--
-- Este script es idempotente y NO borra ni modifica datos:
--   1. Crea la tabla `partidos` solo si no existe.
--   2. Si ya existía (database/rivora.sql), amplía el ENUM de estado
--      con FINALIZADO (manteniendo ACTA_CERRADA para no perder datos)
--      y permite que `id_arbitro` sea NULL (partido sin árbitro).
-- ==========================================

USE rivora;

-- 1. Crear la tabla solo si no existe (misma estructura base del proyecto).
CREATE TABLE IF NOT EXISTS partidos (
    id_partido INT AUTO_INCREMENT PRIMARY KEY,
    fecha_hora DATETIME NOT NULL,
    goles_local INT DEFAULT NULL,
    goles_visitante INT DEFAULT NULL,
    estado ENUM('PROGRAMADO', 'FINALIZADO', 'ACTA_CERRADA', 'APLAZADO') NOT NULL DEFAULT 'PROGRAMADO',
    observaciones_acta TEXT,
    id_jornada INT NOT NULL,
    id_equipo_local INT NOT NULL,
    id_equipo_visitante INT NOT NULL,
    id_instalacion INT NOT NULL,
    id_arbitro INT NULL,
    CONSTRAINT fk_partido_jornada FOREIGN KEY (id_jornada) REFERENCES jornadas(id_jornada) ON DELETE CASCADE,
    CONSTRAINT fk_partido_local FOREIGN KEY (id_equipo_local) REFERENCES equipos(id_equipo),
    CONSTRAINT fk_partido_visitante FOREIGN KEY (id_equipo_visitante) REFERENCES equipos(id_equipo),
    CONSTRAINT fk_partido_instalacion FOREIGN KEY (id_instalacion) REFERENCES instalaciones(id_instalacion),
    CONSTRAINT fk_partido_arbitro FOREIGN KEY (id_arbitro) REFERENCES usuarios(id_usuario)
) ENGINE=InnoDB;

-- 2. Actualizar la tabla existente: añadir FINALIZADO y permitir árbitro NULL.
--    No elimina columnas, filas ni valores existentes.
ALTER TABLE partidos
    MODIFY estado ENUM('PROGRAMADO', 'FINALIZADO', 'ACTA_CERRADA', 'APLAZADO') NOT NULL DEFAULT 'PROGRAMADO';

ALTER TABLE partidos
    MODIFY id_arbitro INT NULL;
