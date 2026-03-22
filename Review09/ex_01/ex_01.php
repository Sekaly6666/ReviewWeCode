<?php 
/**
 * Hache un mot de passe en utilisant l'algorithme MD5.
 * 
 * @param string $password Le mot de passe en clair.
 * @return string Le hash MD5 (32 caractères hexadécimaux).
 * 
 * WARNING: L'algorithme MD5 n'est plus considéré comme sécurisé pour le hachage de mots de passe
 * car il est vulnérable aux attaques par force brute et aux collisions.
 * 
 * ALTERNATIVE MODERNE : Utilisez password_hash() avec PASSWORD_DEFAULT.
 * @see https://www.php.net/manual/fr/function.md5.php
 * @see https://www.php.net/manual/fr/function.password-hash.php
 */
function my_very_secure_hash($password): string {
    return md5($password);
}
