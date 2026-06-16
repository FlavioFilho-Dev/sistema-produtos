<?php
// editar.php — Formulário de edição de produto existente
require_once 'includes/funcoes.php';

$pdo = conectar();

// Obtém ID e carrega produto
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    redirecionar('index.php', 'erro', 'ID de produto inválido.');
}

$stmt = $pdo->prepare('SELECT id, nome, descricao, preco FROM produtos WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$produto = $stmt->fetch();

if (!$produto) {
    redirecionar('index.php', 'erro', 'Produto não encontrado.');
}

$erros = [];
$dados = [
    'nome'      => $produto['nome'],
    'descricao' => $produto['descricao'],
    'preco'     => $produto['preco'],
];

// Processa o formulário de edição
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = validarProduto($_POST);
    $erros = $resultado['erros'];
    $dados = $resultado['dados'];

    if (empty($erros)) {
        $upd = $pdo->prepare(
            'UPDATE produtos SET nome = :nome, descricao = :descricao, preco = :preco WHERE id = :id'
        );
        $upd->execute([
            ':nome'      => $dados['nome'],
            ':descricao' => $dados['descricao'],
            ':preco'     => $dados['preco'],
            ':id'        => $id,
        ]);

        redirecionar('index.php', 'sucesso', 'Produto atualizado com sucesso!');
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto — Sistema de Gerenciamento</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

<header>
    <span class="logo">🛒</span>
    <h1>Sistema de Gerenciamento de Produtos</h1>
</header>

<nav>
    <a href="index.php">📋 Listar Produtos</a>
    <a href="cadastrar.php">➕ Cadastrar Produto</a>
</nav>

<main>
    <div class="card">
        <h2>✏️ Editar Produto <span style="font-size:.9rem;color:#6c757d">#<?= (int)$id ?></span></h2>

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

        <form method="POST" action="editar.php?id=<?= (int)$id ?>" novalidate>
            <div class="form-grupo">
                <label for="nome">Nome do Produto <span style="color:red">*</span></label>
                <input type="text" id="nome" name="nome"
                       maxlength="100"
                       value="<?= h($dados['nome']) ?>"
                       required>
            </div>

            <div class="form-grupo">
                <label for="descricao">Descrição <span style="color:red">*</span></label>
                <textarea id="descricao" name="descricao"
                          required><?= h($dados['descricao']) ?></textarea>
            </div>

            <div class="form-grupo">
                <label for="preco">Preço (R$) <span style="color:red">*</span></label>
                <input type="number" id="preco" name="preco"
                       min="0" step="0.01"
                       value="<?= h((string)$dados['preco']) ?>"
                       required>
            </div>

            <div class="form-acoes">
                <button type="submit" class="btn btn-primario">💾 Atualizar Produto</button>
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
