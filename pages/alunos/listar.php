<?php

error_reporting(E_ALL);
ini_set('display-errors', 1);

require_once "../../classes/aluno.php";

$aluno = new Aluno();

$dados = $aluno->listar();

include "../../includes/header.php";
include "../../includes/menu.php";

?>

<h2>Lista de Alunos</h2>

<a href="cadastrar.php">
    Cadastrar Novo Aluno
</a>

<br><br>

<table border="1">

    <tr>

        <th>ID</th>
        <th>Nome</th>
        <th>CPF</th>
        <th>Telefone</th>
        <th>Ações</th>

    </tr>

    <?php foreach ($dados as $linha): ?>

        <tr>

            <td><?= $linha['id_aluno'] ?></td>
            <td><?= $linha['nome'] ?></td>
            <td><?= $linha['cpf'] ?></td>
            <td><?= $linha['telefone'] ?></td>

            <td>
                <a href="editar.php?id=<?= $linha['id_aluno'] ?>">
                    Editar
                </a>


                <a
                    href="excluir.php?id=<?= $linha['id_aluno'] ?>"
                    onclick="return confirm('Deseja realmente excluir este aluno?')">
                    Excluir
                </a>

            </td>

        </tr>

    <?php endforeach; ?>

</table>

<?php

include "../../includes/footer.php";

?>