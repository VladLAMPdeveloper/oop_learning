<?php

declare(strict_types=1);

final class DatabaseConnection{
    public function __construct(
        private string $host,
        private int $port,
        private string $db,
        private string $user,
        private string $password,
    )
    {}
    public function pdo():PDO{
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $this->host, $this->port, $this->db);
        return new PDO($dsn, $this->user, $this->password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
}