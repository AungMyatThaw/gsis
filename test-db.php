<?php

try {
    $pdo = new PDO(
        "mysql:host=127.0.0.1;port=3306;dbname=gsis",
        "gsis",
        "1234"
    );

    echo "PHP MySQL connection successful!" . PHP_EOL;

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage() . PHP_EOL;
}