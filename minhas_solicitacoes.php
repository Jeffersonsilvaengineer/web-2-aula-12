<?php
require 'conexao.php';
if (($_SESSION['tipo'] ?? '') != 'consumidor') {
    header('Location: login.php');
    exit;
}
$stm = $conexao->prepare('SELECT entregas.*, usuarios.nome AS entregador FROM entregas LEFT JOIN usuarios ON entregas.id_entregador = usuarios.id WHERE id_consumidor = ? ORDER BY entregas.id DESC');
$stm->execute([$_SESSION['id_usuario']]);
?>
<!DOCTYPE html><html lang="pt-BR"><meta charset="UTF-8"><title>Minhas solicitações</title>
<h2>Minhas solicitações</h2>
<?php while ($e = $stm->fetch(PDO::FETCH_ASSOC)) { ?>
<p>Pedido: <?= $e['id'] ?></p>
<p>Dimensões: <?= $e['largura'] ?> x <?= $e['altura'] ?> x <?= $e['profundidade'] ?> cm</p>
<p>Peso: <?= $e['peso'] ?> kg</p>
<p>Sensível: <?= $e['sensivel'] ? 'Sim' : 'Não' ?></p>
<p>Status: <?= $e['status'] ?></p>
<p>Entregador: <?= htmlspecialchars($e['entregador'] ?? 'Ainda não aceito') ?></p><hr>
<?php } ?>
<p><a href="consumidor.php">Voltar</a></p></html>
