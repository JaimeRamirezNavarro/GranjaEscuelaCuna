-- 002_padres.sql - Cuentas de padres/tutores (login propio + OAuth).
CREATE TABLE IF NOT EXISTS padres (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT UNIQUE NOT NULL,
    nombre TEXT,
    apellidos TEXT,
    password TEXT,
    provider TEXT NOT NULL DEFAULT 'local',
    provider_id TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
