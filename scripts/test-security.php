<?php
// scripts/test-security.php - Pruebas unitarias de TOTP, cifrado y .env.
require __DIR__ . '/../app/Core/Totp.php';
require __DIR__ . '/../app/Core/Crypto.php';
require __DIR__ . '/../app/Core/env.php';

$failures = 0;
function check(string $name, bool $ok): void
{
    global $failures;
    echo ($ok ? 'OK   ' : 'FAIL ') . $name . PHP_EOL;
    if (!$ok) {
        $failures++;
    }
}

$secret = Totp::generateSecret();
$code = Totp::code($secret);
check('TOTP genera secreto base32', strlen($secret) === 32);
check('TOTP genera código de 6 dígitos', strlen($code) === 6);
check('TOTP verifica el código actual', Totp::verify($secret, $code));
check('TOTP rechaza un código fuera de ventana', !Totp::verify($secret, Totp::code($secret, time() + 3600)));

putenv('APP_KEY=base64:' . base64_encode(random_bytes(32)));
$encrypted = Crypto::encrypt('secreto-de-prueba');
check('Crypto usa prefijo enc:v1', str_starts_with((string) $encrypted, 'enc:v1:'));
check('Crypto descifra el valor', Crypto::decrypt($encrypted) === 'secreto-de-prueba');

putenv('APP_KEY=');
check('Crypto guarda en claro sin APP_KEY', Crypto::encrypt('plano') === 'plano');
check('Crypto falla cerrado sin APP_KEY', Crypto::decrypt($encrypted) === $encrypted);

putenv('CUNA_TEST_ENV');
putenv('CUNA_TEST_QUOTED');
$tmp = tempnam(sys_get_temp_dir(), 'cuna-env-');
file_put_contents($tmp, "CUNA_TEST_ENV=bar\nCUNA_TEST_QUOTED=\"hola mundo\"\n");
cuna_load_env($tmp);
check('Env carga valores simples', getenv('CUNA_TEST_ENV') === 'bar');
check('Env carga valores entre comillas', getenv('CUNA_TEST_QUOTED') === 'hola mundo');
unlink($tmp);

exit($failures > 0 ? 1 : 0);
