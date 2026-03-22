<?php

/**
 * Génère un hachage de mot de passe avec un sel aléatoire.
 * 
 * @param string $password Le mot de passe en clair.
 * @return array Un tableau contenant le 'hash' et le 'salt' utilisé.
 * 
 * EXPLICATION : 
 * - random_bytes(5) génère 5 octets aléatoires cryptographiquement sécurisés.
 * - bin2hex convertit ces octets en une chaîne hexadécimale (le sel).
 * - crypt() hache le mot de passe en utilisant le sel fourni.
 * 
 * ALTERNATIVE MODERNE : password_hash() gère automatiquement le sel de manière transparente.
 * @see https://www.php.net/manual/fr/function.crypt.php
 * @see https://www.php.net/manual/fr/function.password-hash.php
 */
function my_password_hash(string $password): array
{
    $salt = bin2hex(random_bytes(5));

    $hash = crypt($password, $salt);

    return [
        "hash" => $hash,
        "salt" => $salt
    ];
}

/**
 * Vérifie si un mot de passe correspond à un hash donné en utilisant le sel original.
 * 
 * @param string $password Le mot de passe saisi.
 * @param string $salt Le sel utilisé lors du hachage initial.
 * @param string $hash Le hash stocké.
 * @return bool True si le mot de passe correspond, False sinon.
 * 
 * EXPLICATION : crypt($password, $salt) recalcule le hash avec le même sel pour comparer le résultat.
 */
function my_password_verify(string $password, string $salt, string $hash)
{
    return crypt($password , $salt) == $hash;
}
