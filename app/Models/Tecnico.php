<?php
declare(strict_types=1);
namespace App\Models;
use PDO;

class Tecnico extends BaseModel{
    protected string $tabela = 'tecnicos';
    public function listarAtivos(): array{
        $sql = "SELECT * FROM tecnicos WHERE is_ativo = TRUE";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function criar(string $nome, string $especialidade): bool{
        $sql = "INSERT INTO tecnicos (nome, especialidade, is_ativo) VALUES (:nome, :especialidade, TRUE)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':especialidade', $especialidade);
        return $stmt->execute();
    }
}

?>
