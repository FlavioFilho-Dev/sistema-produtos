<?php
// excluir.php — Processador de exclusão de produto (sem interface visual própria)
require_once 'includes/funcoes.php';

// Aceita apenas requisições POST para evitar exclusão acidental via URL
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionar('index.php', 'erro', 'Método de requisição inválido.');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    redirecionar('index.php', 'erro', 'ID de produto inválido.');
}

$pdo = conectar();

// Confirma existência antes de excluir
$stmt = $pdo->prepare('SELECT nome FROM produtos WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$produto = $stmt->fetch();

if (!$produto) {
    redirecionar('index.php', 'erro', 'Produto não encontrado.');
}

$del = $pdo->prepare('DELETE FROM produtos WHERE id = :id');
$del->execute([':id' => $id]);

redirecionar('index.php', 'sucesso', 'Produto "' . $produto['nome'] . '" excluído com sucesso!');
