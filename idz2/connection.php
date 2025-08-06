<?php
try {
    $dsn = "mysql:host=localhost;dbname=lb_pdo_lessons";
    $user = "root";
    $password = "";
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Помилка підключення до бази даних: " . $e->getMessage();
    exit();
}
?>