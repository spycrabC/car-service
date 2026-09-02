<?php
$host = 'MySQL-8.4';
$db = 'Car service';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Включает выброс исключений при ошибках SQL
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Результаты запросов возвращаются в виде ассоциативных массивов
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Отключает эмуляцию подготовленных выражений (безопаснее)
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
