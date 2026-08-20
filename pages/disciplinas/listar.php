<?php
require_once '../../config/conexao.php';
require_once '../../classes/professor.php';

$database = new Conexao();
$db = $database->conectar(); 

$professor = new Professor($db);
$stmt = $professor->listar();
?>

<h2>Lista de Professores</h2>
<a href="cadastrar.php">Cadastrar Novo Professor</a>
<br><br>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Telefone</th>
            <th>Disciplina</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['nome']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['telefone']) ?></td>
                <td><?= htmlspecialchars($row['disciplina']) ?></td>
                <td>
                    <a href="editar.php?id=<?= $row['id'] ?>">Editar</a> | 
                    <a href="excluir.php?id=<?= $row['id'] ?>" onclick="return confirm('Deseja realmente excluir?')">Excluir</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>