<?php
session_name('AULA12');
session_start();
$conexao = new PDO('mysql:host=localhost;dbname=sistema_entregas;charset=utf8mb4', 'root', '');
$conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>
