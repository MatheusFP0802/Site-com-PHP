<?php
session_start();
require_once('conexao.php');

// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obter e limpar os dados do formulário
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    // Validação básica
    if (empty($nome) || empty($email) || empty($senha)) {
        $erro = "Todos os campos são obrigatórios!";
    } else {
        try {
            // Verifica se o e-mail já está cadastrado
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            if ($stmt->fetchColumn()) {
                $erro = "Este e-mail já está cadastrado!";
            } else {
                // Gerar o hash da senha
                $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

                // Inserir novo usuário
                $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)");
                $stmt->bindParam(':nome', $nome);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':senha', $senha_hash);

                if ($stmt->execute()) {
                    $sucesso = "Cadastro realizado com sucesso!";
                } else {
                    $erro = "Erro ao cadastrar usuário.";
                }
            }
        } catch (PDOException $e) {
            $erro = "Erro de banco de dados: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
    <h2>Cadastro</h2>

    <!-- Mensagens de erro ou sucesso -->
    <?php if (!empty($erro)): ?>
        <p style="color: red;"><?= htmlspecialchars($erro) ?></p>
    <?php elseif (!empty($sucesso)): ?>
        <p style="color: green;"><?= htmlspecialchars($sucesso) ?></p>
    <?php endif; ?>

    <form action="cadastro.php" method="POST">
        <input type="text" name="nome" placeholder="Nome" required value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>">
        <input type="email" name="email" placeholder="Digite seu email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        <input type="password" name="senha" placeholder="Sua senha" required>
        <button type="submit">Cadastrar</button>
        <p>Já possui uma conta? <a href="login.php" class="redirect-link">Login</a></p>
    </form>
</div>
</body>
</html>
