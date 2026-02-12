<?php
$host = 'db';
$user = 'user';
$pass = 'user_password';
$db   = 'my_database';

echo "<h1>Środowisko AMP działa!</h1>";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    echo "<p style='color: green;'>Połączenie z bazą danych MySQL zakończone sukcesem!</p>";
} catch (PDOException $e) {
    echo "<p style='color: red;'>Błąd połączenia z bazą danych: " . $e->getMessage() . "</p>";
}