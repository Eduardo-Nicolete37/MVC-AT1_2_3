<?php 
declare(strict_types=1);
namespace App\Controllers;
use App\Models\Chamado;
use App\Models\Tecnico;
class ChamadoController{
    
public function index(): void {
    echo "<h2>LogiTech Sistemas - Listagem de Chamados </h2>";
    echo "<p> Rota padrão adicionada com sucesso</p>";
}

public function criar(): void{
    echo "<h1>Fomulário para novo chamado</h1>";
}

public function exibir(string $id = '0'): void{
    echo "<h2>Detalhes do chamado técnico #{$id}</h2>";
}

public function filtrar(string $status): void{
    $model = new Chamado();
    $chamados = $model->listarPorStatus($status);
    echo "<h2>Chamados: " . htmlspecialchars($status) . "</h2>";
    echo "<pre>";
    print_r($chamados);
    echo "</pre>";
}

public function tecnicos(): void
{
    $model = new Tecnico();

    $tecnicos = $model->listarAtivos();

    echo "<h2>Técnicos ativos</h2>";

    echo "<pre>";
    print_r($tecnicos);
    echo "</pre>";
}

public function buscar(string $id): void
{
    $model = new Chamado();
    $resultado = $model->buscarPorId((int) $id);

    echo "<pre>";
    print_r($resultado);
    echo "</pre>";
}

public function excluir(string $id): void
{
    $model = new Chamado();

    if ($model->excluir((int) $id)) {
        echo "Chamado excluído com sucesso!";
    } else {
        echo "Chamado não encontrado.";
    }
}

}

?>