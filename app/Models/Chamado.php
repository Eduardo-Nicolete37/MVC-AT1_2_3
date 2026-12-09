<?php
declare(strict_types=1);
namespace App\Models;
use PDO;

class Chamado{
    private PDO $conexao;

    public function __construct(){
        $this->conexao = require __DIR__ . '/../../config/database.php';
    }

    public function listarPorStatus(string $status): array{
        $sql = "SELECT * FROM chamados WHERE status = :status";
        $stmt = $this->conexao->prepare($sql);
        $stmt->bindValue(':status', $status);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
