-- 001_initial.sql - Esquema inicial (se aplica solo en instalaciones nuevas).
CREATE TABLE IF NOT EXISTS inscripciones (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    campamento TEXT NOT NULL,
    tutor_nombre TEXT NOT NULL,
    tutor_apellidos TEXT NOT NULL,
    tutor_dni TEXT NOT NULL,
    tutor_telefono TEXT NOT NULL,
    tutor_email TEXT NOT NULL,
    nino_nombre TEXT NOT NULL,
    nino_apellidos TEXT NOT NULL,
    nino_nacimiento TEXT NOT NULL,
    alergias TEXT,
    opciones TEXT,
    estado TEXT NOT NULL DEFAULT 'pendiente',
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS usuarios (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    usuario TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS login_attempts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    ip TEXT NOT NULL,
    attempted_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS inscripcion_throttle (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    ip TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
