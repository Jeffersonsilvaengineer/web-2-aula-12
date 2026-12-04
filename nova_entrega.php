<?php
require 'conexao.php';
if (($_SESSION['tipo'] ?? '') != 'consumidor') {
    header('Location: login.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $largura = $_POST['largura'];
    $altura = $_POST['altura'];
    $profundidade = $_POST['profundidade'];
    $peso = $_POST['peso'];
    $sensivel = $_POST['sensivel'];
    if (is_numeric($largura) && is_numeric($altura) && is_numeric($profundidade) && is_numeric($peso) && $largura > 0 && $altura > 0 && $profundidade > 0 && $peso > 0 && in_array($sensivel, ['0','1'], true)) {
        $stm = $conexao->prepare("INSERT INTO entregas (id_consumidor,id_entregador,largura,altura,profundidade,peso,sensivel,status) VALUES (?,NULL,?,?,?,?,?,'disponivel')");
        $stm->execute([$_SESSION['id_usuario'],$largura,$altura,$profundidade,$peso,$sensivel]);
        header('Location: minhas_solicitacoes.php');
        exit;
    } else {
        echo 'Informe valores válidos!';
    }
}
?>
<!DOCTYPE html><html lang="pt-BR"><meta charset="UTF-8"><title>Nova entrega</title>
<h2>Solicitar entrega</h2>
<form method="post">
<p>Largura (cm): <input type="number" name="largura" min="0.01" step="0.01" required></p>
<p>Altura (cm): <input type="number" name="altura" min="0.01" step="0.01" required></p>
<p>Profundidade (cm): <input type="number" name="profundidade" min="0.01" step="0.01" required></p>
<p>Peso (kg): <input type="number" name="peso" min="0.01" step="0.01" required></p>
<p>Conteúdo sensível: <select name="sensivel"><option value="0">Não</option><option value="1">Sim</option></select></p>
<button>Solicitar entrega</button></form><p><a href="consumidor.php">Voltar</a></p></html>
