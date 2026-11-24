-- Intentos fallidos de verificación TOTP, por usuario e IP.
CREATE TABLE IF NOT EXISTS twofa_attempts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    usuario_id INTEGER NOT NULL,
    ip TEXT NOT NULL,
    attempted_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_twofa_attempts
    ON twofa_attempts (usuario_id, ip, attempted_at);
