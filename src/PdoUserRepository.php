<?php

declare(strict_types=1);

final class PdoUserRepository implements UserRepository
{
    public function __construct(private PDO $pdo) {}

    public function migrate(): void
    {
        $this->pdo->exec(<<<SQL
            CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                email VARCHAR(150) NOT NULL UNIQUE,
                role ENUM('user','admin') NOT NULL DEFAULT 'user',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        SQL);
    }

    public function add(Person $person): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO users (name, email, role) VALUES (:name, :email, :role)');
        $role = $person instanceof Admin ? 'admin' : 'user';
        $stmt->execute([
            ':name' => $person->getName(),
            ':email' => $person->getEmail(),
            ':role' => $role,
        ]);
    }

    /** @return Person[] */
    public function all(): array
    {
        $rows = $this->pdo->query('SELECT * FROM users ORDER BY id')->fetchAll();
        return array_map(static function (array $row): Person {
            return $row['role'] === 'admin'
                ? new Admin($row['name'], $row['email'])
                : new User($row['name'], $row['email']);
        }, $rows);
    }
}
