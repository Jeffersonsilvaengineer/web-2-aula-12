<?php
require 'conexao.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $senha = hash('sha256', $_POST['senha']);
    $stm = $conexao->prepare('SELECT * FROM usuarios WHERE email = ? AND senha = ?');
    $stm->execute([$email,$senha]);
    $usuario = $stm->fetch(PDO::FETCH_ASSOC);
    if ($usuario) {
        session_regenerate_id(true);
        $_SESSION['id_usuario'] = $usuario['id'];
        $_SESSION['nome'] = $usuario['nome'];
        $_SESSION['tipo'] = $usuario['tipo'];
        header('Location: ' . $usuario['tipo'] . '.php');
        exit;
    } else {
        echo 'E-mail ou senha incorretos!';
    }
}
?>
<!DOCTYPE html><html lang="pt-BR"><meta charset="UTF-8"><title>Login</title>
<h1>Sistema de Entregas</h1><h2>Login</h2>
<form method="post">
<p>E-mail: <input type="email" name="email" required></p>
<p>Senha: <input type="password" name="senha" required></p>
<button>Entrar</button>
</form><p><a href="cadastro.php">Cadastro</a></p></html>
