<?php
session_start();
require_once '../conexao.php';

// Proteção de acesso
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit;
}

// Receber parâmetros de busca e ordenação
$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
$ordem = isset($_GET['ordem']) && in_array($_GET['ordem'], ['asc', 'desc']) ? $_GET['ordem'] : 'asc';

// Montar query
$sql = "SELECT p.id, p.nome, p.preco, c.nome AS categoria 
        FROM produtos p 
        JOIN categorias c ON p.categoria_id = c.id ";

$params = [];

if ($busca !== '') {
    $sql .= "WHERE p.nome ILIKE :busca ";
    $params[':busca'] = "%$busca%";
}

$sql .= "ORDER BY p.preco $ordem";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Produtos</title>
    <style>
    /* Reset básico */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Corpo da página */
body {
    font-family: Arial, sans-serif;
    background-color: #363447;
    color: #fff;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 40px 20px;
}

/* Container central */
.container {
    width: 100%;
    max-width: 900px;
    background-color: #35354e;
    padding: 30px 30px 40px 30px;
    border-radius: 10px;
    box-shadow: 0 0 18px rgba(0, 0, 0, 0.4);
}

/* Título */
h2 {
    text-align: center;
    margin-bottom: 25px;
    font-family: 'Courier New', Courier, monospace;
}

/* Formulário de busca e ordenação */
form {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-bottom: 20px;
}

form input[type="text"],
form select {
    padding: 8px 12px;
    border-radius: 6px;
    border: 1px solid #555;
    background-color: #2b2c3d;
    color: white;
    font-size: 15px;
    min-width: 180px;
}

form button, form .btn {
    padding: 9px 18px;
    background-color: #224e23;
    border: none;
    border-radius: 6px;
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

form button:hover, form .btn:hover {
    background-color: #173519;
}

/* Tabela */
table {
    width: 100%;
    border-collapse: collapse;
    background-color: #2b2c3d;
    border-radius: 8px;
    overflow: hidden;
}

th, td {
    padding: 14px 12px;
    text-align: center;
    border-bottom: 1px solid #444;
}

th {
    background-color: #3e3e5c;
    color: white;
    font-weight: bold;
}

tr:hover {
    background-color: #44445f;
}

/* Botões da tabela */
.btn-edit {
    background-color: #3b6df1;
    padding: 7px 14px;
    border-radius: 5px;
    color: white;
    text-decoration: none;
    font-weight: 600;
}

.btn-edit:hover {
    background-color: #284bc2;
}

.btn-delete {
    background-color: #c0392b;
    padding: 7px 14px;
    border-radius: 5px;
    color: white;
    text-decoration: none;
    font-weight: 600;
}

.btn-delete:hover {
    background-color: #922b21;
}

/* Mensagem quando nada encontrado */
td[colspan="4"] {
    font-style: italic;
    color: #bbb;
}

/* Link padrão */
a {
    color: #7fa7ff;
}

a:hover {
    text-decoration: underline;
}

</style>
</head>
<body>
<div class="container">
    <h2>Lista de Produtos</h2>

    <form method="GET" action="index.php" style="margin-bottom: 20px; text-align: center;">
        <input 
            type="text" 
            name="busca" 
            placeholder="Buscar por nome..." 
            value="<?= htmlspecialchars($busca) ?>" 
            style="padding:8px; width: 250px; border-radius:5px; border:1px solid #555; background:#2b2c3d; color:white;"
        >

        <select name="ordem" style="padding:8px; border-radius:5px; border:1px solid #555; background:#2b2c3d; color:white;">
            <option value="asc" <?= $ordem === 'asc' ? 'selected' : '' ?>>Preço Crescente</option>
            <option value="desc" <?= $ordem === 'desc' ? 'selected' : '' ?>>Preço Decrescente</option>
        </select>

        <button type="submit" class="btn">Filtrar</button>
        <a href="create.php" class="btn" style="background-color:#224e23; margin-left:10px;">Adicionar Produto</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Preço</th>
                <th>Categoria</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($produtos) === 0): ?>
                <tr><td colspan="4" style="text-align:center;">Nenhum produto encontrado.</td></tr>
            <?php else: ?>
                <?php foreach ($produtos as $produto): ?>
                    <tr>
                        <td><?= htmlspecialchars($produto['nome']) ?></td>
                        <td>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></td>
                        <td><?= htmlspecialchars($produto['categoria']) ?></td>
                        <td>
                            <a href="edit.php?id=<?= $produto['id'] ?>" class="btn btn-edit">Editar</a>
                            <a href="delete.php?id=<?= $produto['id'] ?>" class="btn btn-delete" 
                               onclick="return confirm('Tem certeza que deseja excluir este produto?');">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    <a href="../painel.php" class="btn-back">← Voltar para o Painel</a>
</div>
</body>
</html>
