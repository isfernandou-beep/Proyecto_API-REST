<?php
namespace App;

/**
 * Interfaz que define los métodos de seguridad
 * para el manejo de contraseñas.
 */
interface AuthInterface {

    /**
     * Genera un hash seguro de la contraseña usando PASSWORD_BCRYPT.
     *
     * @param string $password Contraseña en texto plano
     * @return string Hash generado
     */
    public static function hashPassword(string $password): string;

    /**
     * Verifica si una contraseña coincide con su hash.
     *
     * @param string $password Contraseña en texto plano
     * @param string $hash Hash guardado en la base de datos
     * @return bool true si coincide, false si no
     */
    public static function verifyPassword(string $password, string $hash): bool;
}