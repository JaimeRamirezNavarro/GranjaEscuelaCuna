-- 005_admin_totp.sql - Secreto TOTP para el 2FA del administrador.
ALTER TABLE usuarios ADD COLUMN totp_secret TEXT;
