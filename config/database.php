<?php
declare(strict_types=1);

$host = "localhost";
$dbname = "logitechdb";
$user = "logitechsu";
$password = "123456";

try {
    $conexao = new PDO(
        "pgsql:host=$host;dbname=$dbname",
        $user,
        $password
    );
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $conexao;
} catch (PDOException $e) {
    throw new RuntimeException(
        "Erro na conexão com o banco de dados.",
        0,
        $e
    );
}
?>
