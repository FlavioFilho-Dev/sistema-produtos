<?php
// includes/funcoes.php — Funções auxiliares compartilhadas

require_once __DIR__ . '/config.php';

/**
 * Sanitiza saída para HTML, evitando XSS.
 */
function h(string $valor): string {
    return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Formata um valor decimal como moeda brasileira.
 */
function formatarPreco(float $valor): string {
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

/**
 * Valida e filtra os dados do formulário de produto.
 * Retorna array com ['dados' => [...], 'erros' => [...]]
 */
function validarProduto(array $post): array {
    $erros = [];

    $nome = trim($post['nome'] ?? '');
    $descricao = trim($post['descricao'] ?? '');
    $preco_raw = trim($post['preco'] ?? '');

    if ($nome === '') {
        $erros[] = 'O campo <strong>Nome</strong> é obrigatório.';
    } elseif (mb_strlen($nome) > 100) {
        $erros[] = 'O campo <strong>Nome</strong> deve ter no máximo 100 caracteres.';
    }

    if ($descricao === '') {
        $erros[] = 'O campo <strong>Descrição</strong> é obrigatório.';
    }

    // Aceita vírgula ou ponto como separador decimal
    $preco_raw = str_replace(',', '.', $preco_raw);
    if (!is_numeric($preco_raw) || (float)$preco_raw < 0) {
        $erros[] = 'O campo <strong>Preço</strong> deve ser um número válido e não negativo.';
        $preco = 0.0;
    } else {
        $preco = (float)$preco_raw;
    }

    return [
        'dados' => compact('nome', 'descricao', 'preco'),
        'erros' => $erros,
    ];
}

/**
 * Redireciona para uma URL com uma mensagem de feedback na query string.
 */
function redirecionar(string $url, string $tipo = '', string $mensagem = ''): void {
    if ($tipo && $mensagem) {
        $url .= (strpos($url, '?') === false ? '?' : '&')
              . 'msg_tipo=' . urlencode($tipo)
              . '&msg=' . urlencode($mensagem);
    }
    header('Location: ' . $url);
    exit;
}

/**
 * Exibe mensagem de feedback vinda da query string (após redirecionamento).
 */
function exibirMensagem(): void {
    $tipo = $_GET['msg_tipo'] ?? '';
    $msg  = $_GET['msg']      ?? '';
    if ($tipo && $msg) {
        $classe = ($tipo === 'sucesso') ? 'sucesso' : 'erro';
        echo '<p class="msg ' . h($classe) . '">' . h($msg) . '</p>';
    }
}
