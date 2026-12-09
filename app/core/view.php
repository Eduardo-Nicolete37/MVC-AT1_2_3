<?php
declare(strict_types=1);
namespace App\Core;

class View{
    public static function render(string $view, array $dados = []): void{
        $caminho = __DIR__ . '/../Views/' . $view . '.php';
        if (!file_exists($caminho)) {
            throw new \RuntimeException("View não encontrada: {$view}");
        }
        extract($dados, EXTR_SKIP);
        require $caminho;
    }

    public static function escapar(string $valor): string{
        return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
    }
}