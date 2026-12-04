<?php
require 'conexao.php';
if (($_SESSION['tipo'] ?? '') != 'consumidor') {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html><html lang="pt-BR"><meta charset="UTF-8"><title>Consumidor</title>
<h1>Consumidor</h1>
<p>Olá, <?= htmlspecialchars($_SESSION['nome']) ?>!</p>
<p><a href="nova_entrega.php">Solicitar nova entrega</a></p>
<p><a href="minhas_solicitacoes.php">Minhas solicitações</a></p>
<p><a href="sair.php">Sair</a></p></html>
