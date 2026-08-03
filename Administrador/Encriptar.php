<?php
declare(strict_types=1);

/** Genera un hash seguro (Argon2id si está disponible, si no, bcrypt). */
function hash_password(string $plain): string {
    $algo = defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_BCRYPT;
    $opts = ($algo === PASSWORD_ARGON2ID)
        ? ['memory_cost'=>1<<17,'time_cost'=>3,'threads'=>1]
        : ['cost'=>12];
    $h = password_hash($plain, $algo, $opts);
    if ($h === false) throw new RuntimeException('No se pudo generar el hash.');
    return $h;
}
