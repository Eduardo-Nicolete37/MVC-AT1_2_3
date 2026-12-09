<?php
declare(strict_types=1);
namespace App\Models;
use PDO;

class Tecnico{
    private PDO $conexao;
    public function __construct(){
        $this->conexao = require __DIR__ . '/../../config/database.php';
    }

    public function listarAtivos(): array{
        $sql = "SELECT * FROM tecnicos WHERE is_ativo = TRUE";
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function criar(string $nome, string $especialidade): bool{
        $sql = "INSERT INTO tecnicos (nome, especialidade, is_ativo) VALUES (:nome, :especialidade, TRUE)";
        $stmt = $this->conexao->prepare($sql);
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':especialidade', $especialidade);
        return $stmt->execute();
    }
}
