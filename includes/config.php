<?php
// includes/config.php — Configuração de conexão com o banco de dados

define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Altere conforme seu ambiente
define('DB_PASS', '');           // Altere conforme seu ambiente
define('DB_NAME', 'sistema_produtos');
define('DB_CHARSET', 'utf8mb4');

function conectar(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
        $opcoes = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $opcoes);
        } catch (PDOException $e) {
            // Em produção, nunca exiba detalhes do erro ao usuário
            die('<p class="msg erro">Falha na conexão com o banco de dados. Verifique as configurações em <code>includes/config.php</code>.</p>');
        }
    }
    return $pdo;
}
