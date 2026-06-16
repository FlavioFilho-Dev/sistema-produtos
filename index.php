<?php
// index.php — Listagem de produtos
require_once 'includes/funcoes.php';

$pdo = conectar();
$stmt = $pdo->query('SELECT id, nome, descricao, preco FROM produtos ORDER BY id DESC');
$produtos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos — Sistema de Gerenciamento</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

<header>
    <span class="logo">🛒</span>
    <h1>Sistema de Gerenciamento de Produtos</h1>
</header>

<nav>
    <a href="index.php" class="ativo">📋 Listar Produtos</a>
    <a href="cadastrar.php">➕ Cadastrar Produto</a>
</nav>

<main>
    <?php exibirMensagem(); ?>

    <div class="card">
        <h2>Produtos Cadastrados</h2>

        <?php if (empty($produtos)): ?>
            <div class="vazio">
                <div class="icone">📦</div>
                <p>Nenhum produto cadastrado ainda.</p>
                <a href="cadastrar.php" class="btn btn-primario" style="margin-top:.8rem">Cadastrar primeiro produto</a>
            </div>
        <?php else: ?>
            <div class="tabela-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nome</th>
                            <th>Descrição</th>
                            <th>Preço</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtos as $p): ?>
                        <tr>
                            <td data-label="ID"><?= h((string)$p['id']) ?></td>
                            <td data-label="Nome"><strong><?= h($p['nome']) ?></strong></td>
                            <td data-label="Descrição"><?= h(mb_strimwidth($p['descricao'], 0, 80, '…')) ?></td>
                            <td data-label="Preço" class="preco"><?= formatarPreco((float)$p['preco']) ?></td>
                            <td data-label="Ações">
                                <div class="td-acoes">
                                    <a href="editar.php?id=<?= (int)$p['id'] ?>"
                                       class="btn btn-primario btn-sm">✏️ Editar</a>

                                    <form method="POST" action="excluir.php"
                                          onsubmit="return confirm('Tem certeza que deseja excluir o produto «<?= h(addslashes($p['nome'])) ?>»?');"
                                          style="display:inline">
                                        <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                        <button type="submit" class="btn btn-perigo btn-sm">🗑️ Excluir</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</main>

<footer>
    <p>Sistema de Gerenciamento de Produtos &mdash; PHP + MySQL</p>
</footer>

</body>
</html>
