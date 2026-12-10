<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use RuntimeException;

class Database {
    private static ?PDO $instancia = null;

    private function __construct() {}

    private function __clone() {}

    public static function getConexion(): PDO {
        if (self::$instancia === null) {
            $config = require __DIR__ . '/../../config/database.php';

            foreach (['host', 'database', 'username', 'password'] as $clave) {
                if ($config[$clave] === false || $config[$clave] === '') {
                    throw new RuntimeException("Falta configurar la conexión a la base de datos: $clave");
                }
            }

            $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['database']};charset=utf8mb4";

            try {
                self::$instancia = new PDO($dsn, $config['username'], $config['password'], [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lanza excepciones en errores SQL
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Devuelve arrays asociativos por defecto
                    PDO::ATTR_EMULATE_PREPARES   => false,                  // Usa consultas preparadas reales de MySQL
                ]);
            } catch (PDOException $e) {
                throw new RuntimeException('No se pudo conectar a la base de datos.', 0, $e);
            }
        }

        return self::$instancia;
    }
}
