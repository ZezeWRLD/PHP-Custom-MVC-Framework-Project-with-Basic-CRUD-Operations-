<?php

namespace core;
use PDO;
use PDOException;
class Database
{
    private $pdo;

    public function __construct(array $config, $username = 'root', $password = '', array $options = [])
    {
        // Build DSN manually to ensure correct format
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $config['host'],
            $config['port'],
            $config['database'],
            $config['charset']
        );

        // Debug - uncomment to see DSN
        // error_log("Database DSN: " . $dsn);

        // Merge default options with provided options
        $defaultOptions = [
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        $finalOptions = array_replace($defaultOptions, $options);

        try {
            $this->pdo = new PDO($dsn, $username, $password, $finalOptions);
        } catch (PDOException $e) {
            throw new PDOException($e->getMessage(), (int)$e->getCode());
        }
    }

    public function insert($table, $data)
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));

        $sql = "INSERT INTO `{$table}` ({$columns}) VALUES ({$placeholders})";

        $this->query($sql, array_values($data));
        return $this->pdo->lastInsertId();
    }

    // Rest of the methods remain the same...
    public function query($query, $params = [])
    {
        $statement = $this->pdo->prepare($query);
        $statement->execute($params);
        return $statement;
    }

    public function fetchAll($query, $params = [])
    {
        $statement = $this->query($query, $params);
        return $statement->fetchAll();
    }

    public function fetch($query, $params = [])
    {
        $statement = $this->query($query, $params);
        return $statement->fetch();
    }


    public function fetchColumn($query, $params = [], $column = 0)
    {
        $statement = $this->query($query, $params);
        return $statement->fetchColumn($column);
    }

    public function lastInsertId()
    {
        return $this->pdo->lastInsertId();
    }

    // Get the PDO instance directly if needed
    public function getPdo()
    {
        return $this->pdo;
    }

    // Optional: Keep the http_build_query method for reference
    public static function buildDsnFromConfig(array $config)
    {
        // This is the tutorial method, but it has issues
        return 'mysql:' . str_replace('&', ';', http_build_query($config, '', ';'));
    }
}