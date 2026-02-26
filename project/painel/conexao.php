<?php
// Defina as variáveis da sua string de conexão
$host = 'ep-green-resonance-acu0yakh-pooler.sa-east-1.aws.neon.tech';
$user = 'neondb_owner';
$password = 'npg_NkuhPxW4rK8Y';
$dbname = 'neondb';
$endpoint_id = 'ep-green-resonance-acu0yakh-pooler';

// Montando a string de conexão
$dsn = "pgsql:host=$host;dbname=$dbname;sslmode=require;options='endpoint=$endpoint_id'";

try {
    // Estabelecendo a conexão com PostgreSQL
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}
?>
