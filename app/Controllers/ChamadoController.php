<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Models\Chamado;

class ChamadoController{
    private Chamado $chamadoModel;
    public function __construct(){
        $this->chamadoModel = new Chamado();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function redirecionar(string $rota): void{
        header("Location: /chamado/{$rota}");
        exit;
    }

    private function mensagem(string $mensagem): void{
        $_SESSION['mensagem'] = $mensagem;
    }

    private function exibirMensagem(): void{
        if (isset($_SESSION['mensagem'])) {
            echo "<p>" . htmlspecialchars($_SESSION['mensagem']) . "</p>";
            unset($_SESSION['mensagem']);
        }
    }

    public function index(): void{
        $this->exibirMensagem();

        echo "<h2>LogiTech Sistemas - Listagem de Chamados</h2>";
    }

    public function editar(string $id = '0'): void{
        $id = (int) $id;
        $chamado = $this->chamadoModel->buscarPorId($id);
        if (!$chamado) {
            $this->mensagem("Chamado não encontrado");
            $this->redirecionar('index');
        }

        $this->exibirMensagem();
        echo "<h2>Editar chamado #{$id}</h2>";
        echo "<form action='/chamado/atualizar' method='POST'>";
        echo "<input type='hidden' name='id' value='" . htmlspecialchars((string) $chamado['id']) . "'>";
        echo "<label>Título:</label>";
        echo "<input type='text' name='titulo' required value='" . htmlspecialchars($chamado['titulo']) . "'>";
        echo "<br><label>Descrição:</label>";
        echo "<textarea name='descricao' required>" . htmlspecialchars($chamado['descricao']) . "</textarea>";
        echo "<br><label>Prioridade:</label>";
        echo "<input type='text' name='prioridade' required value='" . htmlspecialchars($chamado['prioridade']) . "'>";
        echo "<br><label>Status:</label>";
        echo "<select name='status'>";

        $statusPermitidos = ['Aberto', 'Em Andamento', 'Concluido'];

        foreach ($statusPermitidos as $status) {
            $selecionado = ($chamado['status'] === $status) ? 'selected' : '';
            echo "<option value='" . htmlspecialchars($status) . "' {$selecionado}>";
            echo htmlspecialchars($status);
            echo "</option>";
        }

        echo "</select>";
        echo "<br><button type='submit'>Salvar alterações</button>";
        echo "</form>";
    }

    public function atualizar(): void{
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('index');
        }

        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        $titulo = trim($_POST['titulo'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $prioridade = trim($_POST['prioridade'] ?? '');
        $status = $_POST['status'] ?? '';
        $statusPermitidos = ['Aberto', 'Em Andamento', 'Concluido'];

        $chamadoAtual = $this->chamadoModel->buscarPorId($id);

    if (!$chamadoAtual) {
        $this->mensagem("Chamado não encontrado.");
        $this->redirecionar('index');
    }

    if ($chamadoAtual['status'] === 'Concluido') {
        $this->mensagem("Este chamado está concluído e não pode ser alterado.");
        $this->redirecionar('index');
    }

        $resultado = $this->chamadoModel->atualizar($id, $titulo, $descricao, $prioridade, $status);

        if ($resultado) {
            $this->mensagem("Chamado atualizado com sucesso!");
        } else {
            $this->mensagem("Não foi possível atualizar o chamado.");
        }

        $this->redirecionar('index');
    }

    public function excluir(string $id): void{
    $id = (int) $id;
    $chamado = $this->chamadoModel->buscarPorId($id);
    if (!$chamado) {
        $this->mensagem("Chamado não encontrado.");
        $this->redirecionar('index');
    }

    if ($chamado['status'] === 'Concluido') {
        $this->mensagem("Este chamado está concluído e não pode ser excluído por motivos de auditoria.");
        $this->redirecionar('index');
    }

    if ($this->chamadoModel->excluir($id)) {
        $this->mensagem("Chamado excluído com sucesso!");
    } else {
        $this->mensagem("Não foi possível excluir o chamado.");
    }
    $this->redirecionar('index');
}
}
