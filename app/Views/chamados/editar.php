<?php
/** @var array $chamado */
?>

<h2>Editar chamado #<?= (int) $chamado['id'] ?></h2>

<form action="?url=chamado/atualizar" method="POST">

    <input
        type="hidden"
        name="id"
        value="<?= (int) $chamado['id'] ?>"
    >

    <label for="titulo">Título:</label>
    <input
        type="text"
        id="titulo"
        name="titulo"
        value="<?= \App\Core\View::escapar($chamado['titulo']) ?>"
        required
    >

    <br>

    <label for="descricao">Descrição:</label>
    <textarea
        id="descricao"
        name="descricao"
        required
    ><?= \App\Core\View::escapar($chamado['descricao']) ?></textarea>

    <br>

    <label for="prioridade">Prioridade:</label>
    <input
        type="text"
        id="prioridade"
        name="prioridade"
        value="<?= \App\Core\View::escapar($chamado['prioridade']) ?>"
        required
    >

    <br>

    <label for="status">Status:</label>
    <select name="status" id="status" required>

        <?php
        $statusPermitidos = [
            'Aberto',
            'Em Andamento',
            'Concluido'
        ];

        foreach ($statusPermitidos as $status):
            $selecionado = ($chamado['status'] === $status);
        ?>

            <option
                value="<?= \App\Core\View::escapar($status) ?>"
                <?= $selecionado ? 'selected' : '' ?>
            >
                <?= \App\Core\View::escapar($status) ?>
            </option>

        <?php endforeach; ?>

    </select>

    <br>

    <button type="submit">Salvar alterações</button>

</form>