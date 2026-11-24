<?php
// app/Core/Crypto.php - Cifrado de secretos en reposo (AES-256-GCM).
// La clave vive en APP_KEY (.env). Sin clave, se guarda en claro por compatibilidad.
class Crypto
{
    private const PREFIX = 'enc:v1:';
    private const CIPHER = 'aes-256-gcm';
    private const IV_BYTES = 12;
    private const TAG_BYTES = 16;

    public static function encrypt(?string $plain): ?string
    {
        if ($plain === null || $plain === '') {
            return $plain;
        }

        $key = self::key();
        if ($key === null) {
            error_log('APP_KEY no definida o inválida: el secreto se guardará sin cifrar.');
            return $plain;
        }

        $iv = random_bytes(self::IV_BYTES);
        $tag = '';
        $cipher = openssl_encrypt($plain, self::CIPHER, $key, OPENSSL_RAW_DATA, $iv, $tag);
        if ($cipher === false) {
            return $plain;
        }

        return self::PREFIX . base64_encode($iv . $tag . $cipher);
    }

    public static function decrypt(?string $stored): ?string
    {
        if ($stored === null || $stored === '' || !str_starts_with($stored, self::PREFIX)) {
            return $stored;
        }

        $key = self::key();
        if ($key === null) {
            // Sin clave no se puede descifrar: se devuelve el valor original
            // para que el llamador lo detecte y falle cerrado.
            return $stored;
        }

        $raw = base64_decode(substr($stored, strlen(self::PREFIX)), true);
        if ($raw === false || strlen($raw) < self::IV_BYTES + self::TAG_BYTES) {
            return $stored;
        }

        $iv = substr($raw, 0, self::IV_BYTES);
        $tag = substr($raw, self::IV_BYTES, self::TAG_BYTES);
        $cipher = substr($raw, self::IV_BYTES + self::TAG_BYTES);
        $plain = openssl_decrypt($cipher, self::CIPHER, $key, OPENSSL_RAW_DATA, $iv, $tag);

        return $plain === false ? $stored : $plain;
    }

    public static function isReady(): bool
    {
        return self::key() !== null;
    }

    private static function key(): ?string
    {
        $value = getenv('APP_KEY') ?: '';
        if ($value === '') {
            return null;
        }
        if (str_starts_with($value, 'base64:')) {
            $value = substr($value, 7);
        }
        $key = base64_decode($value, true);
        if ($key === false || strlen($key) !== 32) {
            return null;
        }
        return $key;
    }
}
