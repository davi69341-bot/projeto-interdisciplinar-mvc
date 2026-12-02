<?php

namespace App\Models;

use PDO;

/** Mantém e configura a conexão PDO reutilizada pela camada de modelos. */
class Database
{
    private static ?PDO $pdo = null;

    /** Abre a conexão MySQL usando variáveis de ambiente ou o arquivo de configuração local. */
    public static function connect(): PDO
    {
        $db = require __DIR__ . '/../../config/database.php';
        $host = getenv('DB_HOST');
        $name = getenv('DB_NAME');
        $user = getenv('DB_USER');
        $pass = getenv('DB_PASS');
        $charset = getenv('DB_CHARSET');

        return self::$pdo ??= new PDO(
            'mysql:host=' . ($host !== false && $host !== '' ? $host : $db['host'])
                . ';dbname=' . ($name !== false && $name !== '' ? $name : $db['name'])
                . ';charset=' . ($charset !== false && $charset !== '' ? $charset : $db['charset']),
            $user !== false ? $user : $db['user'],
            $pass !== false ? $pass : $db['pass'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }
}