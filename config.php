<?php
$host = 'localhost';
$db = 'jhenylinda';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO('mysql:host=$host;dbname=$db;charset=utf8', $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    print("conexão com db - $db - realizado com sucesso.");
} catch (PDOException $e) {
    die('Erro na conexão com DB $db' . $e->getMessage());
}
?>