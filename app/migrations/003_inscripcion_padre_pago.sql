-- 003_inscripcion_padre_pago.sql - Vincula la inscripción con el padre y guarda el importe.
ALTER TABLE inscripciones ADD COLUMN padre_id INTEGER;
ALTER TABLE inscripciones ADD COLUMN importe REAL NOT NULL DEFAULT 50;
