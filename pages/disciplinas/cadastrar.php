<?php
require_once '../../config/conexao.php';
require_once '../../classes/professor.php';

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Conexao();
    $db = $database->conectar();

    $professor = new Professor($db);
    $professor->nome = $_POST['nome'];
    $professor->email = $_POST['email'];
    $professor->telefone = $_POST['telefone'];
    $professor->disciplina = $_POST['disciplina'];

    if ($professor->cadastrar()) {
        header("Location: listar.php?status=sucesso");
        exit();
    } else {
        $mensagem = "Erro ao cadastrar o professor.";
    }
}
?>

<h2>Cadastrar Professor</h2>

<?php if (!empty($mensagem)): ?>
    <p style="color: red;"><?= $mensagem ?></p>
<?php endif; ?>

<form method="POST" action="cadastrar.php">
    <label>Nome:</label><br>
    <input type="text" name="nome" required><br><br>

    <label>E-mail:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Telefone:</label><br>
    <input type="text" name="telefone"><br><br>

    <label>Disciplina:</label><br>
    <input type="text" name="disciplina" required><br><br>

    <button type="submit">Cadastrar</button>
    <a href="listar.php">Voltar</a>
</form>