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

$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = :id");
$stmt->execute([':id' => $id]);
$produto = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$produto) {
    die("Produto não encontrado.");
}

$categorias = $pdo->query("SELECT id, nome FROM categorias ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $preco = $_POST['preco'] ?? '';
    $categoria_id = $_POST['categoria_id'] ?? '';

    if ($nome === '' || $preco === '' || $categoria_id === '') {
        $erro = "Todos os campos são obrigatórios.";
    } else {
        $stmt = $pdo->prepare("UPDATE produtos SET nome = :nome, preco = :preco, categoria_id = :categoria_id WHERE id = :id");
        if ($stmt->execute([':nome' => $nome, ':preco' => $preco, ':categoria_id' => $categoria_id, ':id' => $id])) {
            header("Location: index.php?msg=Produto+atualizado+com+sucesso");
            exit;
        } else {
            $erro = "Erro ao atualizar produto.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8" />
<title>Editar Produto</title>
<link rel="stylesheet" href="../style.css">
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
    color: #fff;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 50px 20px;
}

/* Container do formulário */
.container {
    width: 100%;
    max-width: 500px;
    background-color: #35354e;
    padding: 30px 30px 40px 30px;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
}

/* Título */
h2 {
    text-align: center;
    margin-bottom: 25px;
    font-family: 'Courier New', Courier, monospace;
    color: #ffffff;
}

/* Formulário */
form {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

form label {
    font-weight: bold;
    margin-bottom: 5px;
    color: #ddd;
}

/* Inputs e select */
form input,
form select {
    padding: 12px;
    border-radius: 6px;
    border: 1px solid #555;
    background-color: #2b2c3d;
    color: white;
    font-size: 16px;
    transition: border-color 0.3s ease;
}

form input:focus,
form select:focus {
    outline: none;
    border-color: #567af0;
}

/* Botão salvar */
button {
    margin-top: 10px;
    padding: 12px;
    background-color: #224e23;
    border: none;
    border-radius: 6px;
    color: white;
    font-weight: bold;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #173519;
}

/* Link para voltar */
.back-link {
    display: inline-block;
    margin-top: 15px;
    text-align: center;
    width: 100%;
    color: #7fa7ff;
    text-decoration: none;
    font-weight: 600;
}

.back-link:hover {
    text-decoration: underline;
}

</style>

</head>
<body>
    <h2>Editar Produto</h2>

    <?php if ($erro): ?>
        <p style="color:red;"><?php echo htmlspecialchars($erro); ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="nome" value="<?php echo htmlspecialchars($produto['nome']); ?>" required><br><br>
        <input type="number" step="0.01" name="preco" value="<?php echo htmlspecialchars($produto['preco']); ?>" required><br><br>
        <select name="categoria_id" required>
            <?php foreach ($categorias as $cat): ?>
                <option value="<?php echo $cat['id']; ?>" <?php if ($cat['id'] == $produto['categoria_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($cat['nome']); ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>
        <button type="submit">Atualizar</button>
    </form>

    <p><a href="index.php">Voltar para produtos</a></p>
</body>
</html>
