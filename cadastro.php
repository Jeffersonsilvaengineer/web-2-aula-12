<?php
require 'conexao.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = hash('sha256', $_POST['senha']);
    $tipo = $_POST['tipo'];
    if ($nome != '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $_POST['senha'] != '' && in_array($tipo, ['consumidor', 'entregador'])) {
        $stm = $conexao->prepare('SELECT id FROM usuarios WHERE email = ?');
        $stm->execute([$email]);
        if ($stm->fetch()) {
            echo 'E-mail já cadastrado!';
        } else {
            $stm = $conexao->prepare('INSERT INTO usuarios (nome,email,senha,tipo) VALUES (?,?,?,?)');
            $stm->execute([$nome,$email,$senha,$tipo]);
            echo 'Usuário cadastrado!';
        }
    } else {
        echo 'Dados inválidos!';
    }
}
?>
<!DOCTYPE html><html lang="pt-BR"><meta charset="UTF-8"><title>Cadastro</title>
<h2>Cadastro</h2>
<form method="post">
<p>Nome: <input name="nome" required></p>
<p>E-mail: <input type="email" name="email" required></p>
<p>Senha: <input type="password" name="senha" required></p>
<p>Tipo: <select name="tipo"><option value="consumidor">Consumidor</option><option value="entregador">Entregador</option></select></p>
<button>Cadastrar</button>
</form>
<p><a href="login.php">Login</a></p></html>
