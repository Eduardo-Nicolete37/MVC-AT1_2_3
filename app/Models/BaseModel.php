<?php
declare(strict_types=1);
namespace App\Models;
use PDO;

abstract class BaseModel{
    protected PDO $pdo;
    protected string $tabela;

    public function __construct(){
        $this->pdo = require __DIR__ . '/../../config/database.php';
    }

    public function buscarPorId(int $id): ?array{
        $sql = "SELECT * FROM {$this->tabela} WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        return $resultado ?: null;
    }

    public function excluir(int $id): bool{
        $sql = "DELETE FROM {$this->tabela} WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }
}
?>
