<?php
session_start();
require_once '../conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    die("ID da categoria não informado.");
}

$stmt = $pdo->prepare("DELETE FROM categorias WHERE id = :id");
$stmt->execute([':id' => $id]);

header("Location: index.php?msg=Categoria+excluída+com+sucesso");
exit;
