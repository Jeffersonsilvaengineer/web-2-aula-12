<?php
require 'conexao.php';
if (($_SESSION['tipo'] ?? '') != 'gerente') {
    header('Location: login.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int) $_POST['id'];
    if ($_POST['acao'] == 'cancelar') {
        $stm = $conexao->prepare("UPDATE entregas SET status = 'cancelado' WHERE id = ? AND status IN ('disponivel','em_rota')");
        $stm->execute([$id]);
    }
    if ($_POST['acao'] == 'excluir') {
        $stm = $conexao->prepare('DELETE FROM entregas WHERE id = ?');
        $stm->execute([$id]);
    }
    header('Location: gerente.php');
    exit;
}
$status = $_GET['status'] ?? '';
$sql = 'SELECT entregas.*, c.nome AS consumidor, e.nome AS entregador FROM entregas JOIN usuarios c ON entregas.id_consumidor = c.id LEFT JOIN usuarios e ON entregas.id_entregador = e.id';
if (in_array($status,['disponivel','em_rota','entregue','cancelado'])) {
    $stm = $conexao->prepare($sql . ' WHERE entregas.status = ? ORDER BY entregas.id DESC');
    $stm->execute([$status]);
} else {
    $stm = $conexao->query($sql . ' ORDER BY entregas.id DESC');
}
?>
<!DOCTYPE html><html lang="pt-BR"><meta charset="UTF-8"><title>Gerente</title>
<h1>Painel do gerente</h1><p>Olá, <?= htmlspecialchars($_SESSION['nome']) ?>!</p>
<p><a href="sair.php">Sair</a></p>
<form method="get">Status: <select name="status">
<option value="">Todos</option>
<?php foreach (['disponivel','em_rota','entregue','cancelado'] as $opcao) { ?>
<option value="<?= $opcao ?>" <?= $status == $opcao ? 'selected' : '' ?>><?= $opcao ?></option>
<?php } ?></select> <button>Filtrar</button></form>
<h2>Todas as entregas</h2>
<?php while ($p = $stm->fetch(PDO::FETCH_ASSOC)) { ?>
<p>Pedido: <?= $p['id'] ?></p>
<p>Consumidor: <?= htmlspecialchars($p['consumidor']) ?></p>
<p>Entregador: <?= htmlspecialchars($p['entregador'] ?? 'Ainda não aceito') ?></p>
<p>Dimensões: <?= $p['largura'] ?> x <?= $p['altura'] ?> x <?= $p['profundidade'] ?> cm</p>
<p>Peso: <?= $p['peso'] ?> kg</p>
<p>Sensível: <?= $p['sensivel'] ? 'Sim' : 'Não' ?></p>
<p>Status: <?= $p['status'] ?></p>
<form method="post"><input type="hidden" name="id" value="<?= $p['id'] ?>">
<?php if (in_array($p['status'], ['disponivel','em_rota'])) { ?><button name="acao" value="cancelar">Cancelar pedido</button><?php } ?>
<button name="acao" value="excluir">Excluir pedido</button></form><hr>
<?php } ?></html>
