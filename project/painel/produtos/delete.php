<?php
session_start();
require_once '../conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    die("ID do produto não informado.");
}

$stmt = $pdo->prepare("DELETE FROM produtos WHERE id = :id");
$stmt->execute([':id' => $id]);

header("Location: index.php?msg=Produto+excluído+com+sucesso");
exit;
