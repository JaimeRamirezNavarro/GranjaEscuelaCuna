-- 004_indexes.sql - Índices para consultas frecuentes (panel y área de padres).
CREATE INDEX IF NOT EXISTS idx_inscripciones_padre ON inscripciones(padre_id);
CREATE INDEX IF NOT EXISTS idx_inscripciones_email ON inscripciones(tutor_email);
CREATE INDEX IF NOT EXISTS idx_inscripciones_fecha ON inscripciones(fecha_registro);
CREATE INDEX IF NOT EXISTS idx_inscripciones_estado ON inscripciones(estado);
CREATE INDEX IF NOT EXISTS idx_inscripciones_camp ON inscripciones(campamento);
CREATE INDEX IF NOT EXISTS idx_login_ip_time ON login_attempts(ip, attempted_at);
CREATE INDEX IF NOT EXISTS idx_throttle_ip_time ON inscripcion_throttle(ip, created_at);
