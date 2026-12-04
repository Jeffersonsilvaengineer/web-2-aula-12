<?php
require 'conexao.php';
if (($_SESSION['tipo'] ?? '') != 'entregador') {
    header('Location: login.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int) $_POST['id'];
    if ($_POST['acao'] == 'aceitar') {
        $stm = $conexao->prepare("UPDATE entregas SET id_entregador = ?, status = 'em_rota' WHERE id = ? AND status = 'disponivel' AND id_entregador IS NULL");
        $stm->execute([$_SESSION['id_usuario'],$id]);
    }
    if ($_POST['acao'] == 'entregar') {
        $stm = $conexao->prepare("UPDATE entregas SET status = 'entregue' WHERE id = ? AND id_entregador = ? AND status = 'em_rota'");
        $stm->execute([$id,$_SESSION['id_usuario']]);
    }
    header('Location: entregador.php');
    exit;
}
$disponiveis = $conexao->query("SELECT * FROM entregas WHERE status = 'disponivel' ORDER BY id DESC");
$minhas = $conexao->prepare('SELECT * FROM entregas WHERE id_entregador = ? ORDER BY id DESC');
$minhas->execute([$_SESSION['id_usuario']]);
?>
<!DOCTYPE html><html lang="pt-BR"><meta charset="UTF-8"><title>Entregador</title>
<h1>Entregador</h1><p>Olá, <?= htmlspecialchars($_SESSION['nome']) ?>!</p>
<p><a href="sair.php">Sair</a></p>
<h2>Entregas disponíveis</h2>
<?php while ($e = $disponiveis->fetch(PDO::FETCH_ASSOC)) { ?>
<p>Pedido: <?= $e['id'] ?></p>
<p>Dimensões: <?= $e['largura'] ?> x <?= $e['altura'] ?> x <?= $e['profundidade'] ?> cm</p>
<p>Peso: <?= $e['peso'] ?> kg</p>
<?php if ($e['sensivel']) { ?><p style="color:red"><b>Atenção: conteúdo sensível!</b></p><?php } ?>
<form method="post"><input type="hidden" name="id" value="<?= $e['id'] ?>"><button name="acao" value="aceitar">Aceitar Entrega</button></form><hr>
<?php } ?>
<h2>Minhas Entregas</h2>
<?php while ($e = $minhas->fetch(PDO::FETCH_ASSOC)) { ?>
<p>Pedido: <?= $e['id'] ?></p>
<p>Dimensões: <?= $e['largura'] ?> x <?= $e['altura'] ?> x <?= $e['profundidade'] ?> cm</p>
<p>Peso: <?= $e['peso'] ?> kg</p>
<p>Status: <?= $e['status'] ?></p>
<?php if ($e['sensivel']) { ?><p style="color:red"><b>Atenção: conteúdo sensível!</b></p><?php } ?>
<?php if ($e['status'] == 'em_rota') { ?>
<form method="post"><input type="hidden" name="id" value="<?= $e['id'] ?>"><button name="acao" value="entregar">Marcar como entregue</button></form>
<?php } ?><hr><?php } ?></html>
