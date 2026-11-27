-- 009_autoriza_imagen.sql - Consentimiento de uso de imágenes (1 = sí, 0 = no).
-- NULL en inscripciones anteriores a este campo (no se preguntaba/guardaba).
ALTER TABLE inscripciones ADD COLUMN autoriza_imagen INTEGER;
