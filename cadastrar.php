<?php
// cadastrar.php — Formulário de cadastro de novo produto
require_once 'includes/funcoes.php';

$erros = [];
$dados = ['nome' => '', 'descricao' => '', 'preco' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = validarProduto($_POST);
    $erros = $resultado['erros'];
    $dados = $resultado['dados'];

    if (empty($erros)) {
        $pdo  = conectar();
        $stmt = $pdo->prepare(
            'INSERT INTO produtos (nome, descricao, preco) VALUES (:nome, :descricao, :preco)'
        );
        $stmt->execute([
            ':nome'      => $dados['nome'],
            ':descricao' => $dados['descricao'],
            ':preco'     => $dados['preco'],
        ]);

        redirecionar('index.php', 'sucesso', 'Produto cadastrado com sucesso!');
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Produto — Sistema de Gerenciamento</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

<header>
    <span class="logo">🛒</span>
    <h1>Sistema de Gerenciamento de Produtos</h1>
</header>

<nav>
    <a href="index.php">📋 Listar Produtos</a>
    <a href="cadastrar.php" class="ativo">➕ Cadastrar Produto</a>
</nav>

<main>
    <div class="card">
        <h2>➕ Cadastrar Novo Produto</h2>

        <?php if (!empty($erros)): ?>
            <div class="erros-lista">
                <strong>Corrija os erros abaixo:</strong>
                <ul>
                    <?php foreach ($erros as $e): ?>
                        <li><?= $e ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="cadastrar.php" novalidate>
            <div class="form-grupo">
                <label for="nome">Nome do Produto <span style="color:red">*</span></label>
                <input type="text" id="nome" name="nome"
                       maxlength="100"
                       value="<?= h($dados['nome']) ?>"
                       placeholder="Ex.: Notebook Dell Inspiron"
                       required>
            </div>

            <div class="form-grupo">
                <label for="descricao">Descrição <span style="color:red">*</span></label>
                <textarea id="descricao" name="descricao"
                          placeholder="Descreva o produto com detalhes relevantes…"
                          required><?= h($dados['descricao']) ?></textarea>
            </div>

            <div class="form-grupo">
                <label for="preco">Preço (R$) <span style="color:red">*</span></label>
                <input type="number" id="preco" name="preco"
                       min="0" step="0.01"
                       value="<?= h((string)$dados['preco']) ?>"
                       placeholder="0.00"
                       required>
            </div>

            <div class="form-acoes">
                <button type="submit" class="btn btn-primario">💾 Salvar Produto</button>
                <a href="index.php" class="btn btn-secundario">✖ Cancelar</a>
            </div>
        </form>
    </div>
</main>

<footer>
    <p>Sistema de Gerenciamento de Produtos &mdash; PHP + MySQL</p>
</footer>

</body>
</html>
