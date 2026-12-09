<?php
declare(strict_types=1);
namespace App\Models;
use PDO;

class Chamado extends BaseModel{
    protected string $tabela = 'chamados';
    public function listarPorStatus(string $status): array{
        $sql = "SELECT * FROM chamados WHERE status = :status";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':status', $status);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarTodos(): array{
        $sql = "SELECT c.*, t.nome AS tecnico_nome FROM chamados c LEFT JOIN tecnicos t ON c.tecnico_id = t.id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>