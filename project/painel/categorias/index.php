<?php
session_start();
require_once '../conexao.php';

// Proteger
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM categorias ORDER BY id DESC");
$categorias = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Categorias</title>
        <style>
    /* RESET */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* BODY GERAL */
body {
    font-family: Arial, sans-serif;
    background-color: #363447;
    color: white;
    min-height: 100vh;
}

/* NAVBAR */
nav {
    background-color: #2b2c3d;
    padding: 15px;
    text-align: center;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}
nav a {
    color: #a5b4fc;
    margin: 0 15px;
    text-decoration: none;
    font-weight: bold;
}
nav a:hover {
    text-decoration: underline;
}
nav a.active {
    color: #ffffff;
}

/* DASHBOARD */
.dashboard {
    display: flex;
    justify-content: center;
    gap: 30px;
    margin: 40px auto;
    max-width: 900px;
}
.dashboard .box {
    background-color: #35354e;
    padding: 30px;
    border-radius: 8px;
    text-align: center;
    width: 250px;
    box-shadow: 0 0 10px rgba(0,0,0,0.3);
}
.dashboard .box h3 {
    font-size: 2.5em;
    margin-bottom: 10px;
}
.dashboard .box p {
    font-size: 1.2em;
}

/* FORM CONTAINER */
.form-container {
    background-color: #35354e;
    padding: 30px;
    margin: 40px auto;
    max-width: 500px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.3);
}
.form-container h2 {
    text-align: center;
    margin-bottom: 20px;
    font-size: 28px;
    color: #ffffff;
}
label {
    display: block;
    margin-bottom: 8px;
}
input, select {
    width: 100%;
    padding: 10px;
    margin-bottom: 20px;
    background-color: #2b2c3d;
    border: 1px solid #444;
    border-radius: 4px;
    color: white;
}
button {
    width: 100%;
    padding: 12px;
    background-color: #224e23;
    color: white;
    border: none;
    border-radius: 4px;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.3s ease;
}
button:hover {
    background-color: #173519;
}
a {
    color: #7fa7ff;
}
a:hover {
    text-decoration: underline;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    background-color: #2b2c3d;
    color: white;
}
th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #444;
}
th {
    background-color: #3e3e5c;
}

/* FOOTER */
footer {
    text-align: center;
    padding: 15px;
    background-color: #2b2c3d;
    color: #ccc;
    margin-top: 40px;
}
</style>
</head>
<body>
    <div class="form-container">
        <h2>Categorias</h2>
        <a href="create.php">+ Nova Categoria</a><br><br>
        <table border="1" width="100%" cellpadding="8" style="background-color: #2b2c3d; color: white;">
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Ações</th>
            </tr>
            <?php foreach ($categorias as $categoria): ?>
            <tr>
                <td><?= $categoria['id'] ?></td>
                <td><?= $categoria['nome'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $categoria['id'] ?>">Editar</a> |
                    <a href="delete.php?id=<?= $categoria['id'] ?>" onclick="return confirm('Excluir categoria?')">Excluir</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <br><a href="../painel.php">← Voltar</a>
    </div>
</body>
</html>
