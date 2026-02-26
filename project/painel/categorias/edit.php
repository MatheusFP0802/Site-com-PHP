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

$stmt = $pdo->prepare("SELECT * FROM categorias WHERE id = :id");
$stmt->execute([':id' => $id]);
$categoria = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$categoria) {
    die("Categoria não encontrada.");
}

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    if ($nome === '') {
        $erro = "O nome da categoria é obrigatório.";
    } else {
        $stmt = $pdo->prepare("UPDATE categorias SET nome = :nome WHERE id = :id");
        if ($stmt->execute([':nome' => $nome, ':id' => $id])) {
            header("Location: index.php?msg=Categoria+atualizada+com+sucesso");
            exit;
        } else {
            $erro = "Erro ao atualizar categoria.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8" />
<title>Editar Categoria</title>

 <style>
 /* Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Corpo da página */
body {
    font-family: Arial, sans-serif;
    background-color: #363447;
    color: white;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px 20px;
}

/* Container principal centralizado */
.container {
    width: 100%;
    max-width: 800px;
    background-color: #35354e;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.4);
}

/* Títulos */
h1, h2, h3 {
    text-align: center;
    margin-bottom: 20px;
    font-family: 'Courier New', Courier, monospace;
    color: white;
}

/* Formulário */
form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

form .form-group {
    display: flex;
    flex-direction: column;
}

form label {
    margin-bottom: 5px;
    font-weight: bold;
    color: #ddd;
}

form input,
form select {
    padding: 10px;
    border-radius: 5px;
    border: 1px solid #555;
    background-color: #2b2c3d;
    color: white;
    font-size: 16px;
}

/* Botão principal */
button, .btn {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    background-color: #224e23;
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.3s ease;
    text-align: center;
    text-decoration: none;
    display: inline-block;
}

button:hover, .btn:hover {
    background-color: #173519;
}

/* Botões de ação */
.btn-edit {
    background-color: #3b6df1;
}
.btn-edit:hover {
    background-color: #284bc2;
}

.btn-delete {
    background-color: #c0392b;
}
.btn-delete:hover {
    background-color: #922b21;
}

/* Tabela estilizada */
table {
    width: 100%;
    margin-top: 20px;
    border-collapse: collapse;
    background-color: #2b2c3d;
    border-radius: 6px;
    overflow: hidden;
}

th, td {
    padding: 12px 10px;
    text-align: center;
    border-bottom: 1px solid #444;
}

th {
    background-color: #3e3e5c;
}

tr:hover {
    background-color: #44445f;
}

/* Link */
a {
    color: #7fa7ff;
}

a:hover {
    text-decoration: underline;
}

/* Mensagem */
.message {
    margin-top: 20px;
    background-color: #2a2a40;
    border-left: 4px solid #567af0;
    padding: 12px;
    border-radius: 4px;
    text-align: center;
}
</style>

</head>
<body>
    <h2>Editar Categoria</h2>

    <?php if ($erro): ?>
        <p style="color:red;"><?php echo htmlspecialchars($erro); ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="nome" value="<?php echo htmlspecialchars($categoria['nome']); ?>" required>
        <button type="submit">Atualizar</button>
    </form>

    <p><a href="index.php">Voltar para categorias</a></p>
</body>
</html>
