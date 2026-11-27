-- 008_edicion.sql - Edición/año del campamento al que pertenece la inscripción.
-- No es el año de registro: en nov-2026 una inscripción de Verano es de la edición 2027.
ALTER TABLE inscripciones ADD COLUMN edicion INTEGER;

CREATE INDEX IF NOT EXISTS idx_inscripciones_camp_edicion
    ON inscripciones (campamento, edicion);
