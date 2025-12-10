<?php

declare(strict_types=1);

require_once __DIR__ . '/src/bootstrap.php';
// $peoples = [
//     new User('Iryna', 'user@example.com'),
//     new Admin('Olga', 'admin@example.com')
// ];
// foreach ($peoples as $peaple){
//     echo '<p>' . htmlspecialchars($peaple->getName()) . ' (' . htmlspecialchars($peaple->getEmail()). ') role - '.htmlspecialchars($peaple->describeRole()).'</p>';
// }

// echo '<h1>Інкапсуляція</h1>';
// echo '<p>' . htmlspecialchars($user->getName()) . ' (' . htmlspecialchars($user->getEmail()) . ')</p>';

$connection = new DatabaseConnection('db', 3306, 'app', 'app', 'secret');

try {
    $pdo = $connection->pdo();
    $pdo->beginTransaction();
    $repo = new PdoUserRepository($pdo);
    // $repo->migrate();
    $repo->add(new User('Iryna', 'user@example.com'));
    $repo->add(new Admin('Olga', 'admin@example.com'));

    $pdo->commit();
} catch (\Exception | Throwable $e) {
    $pdo->rollBack();
    throw $e;
}
echo '<h1>Інтерфейс + реалізація</h1>';
echo '<ul>';
foreach ($repo->all() as $person) {
    echo '<li>' . htmlspecialchars($person->getName()) . ' — ' . htmlspecialchars($person->describeRole()) . '</li>';
}
echo '</ul>';
