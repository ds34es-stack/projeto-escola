<?php
require_once '../../config/conexao.php';
require_once '../../classes/professor.php';

$database = new Conexao();
$db = $database->conectar();

$professor = new Professor($db);
$professor->id = isset($_GET['id']) ? $_GET['id'] : die('ID não informado.');

$professor->buscarPorId();

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $professor->nome = $_POST['nome'];
    $professor->email = $_POST['email'];
    $professor->telefone = $_POST['telefone'];
    $professor->disciplina = $_POST['disciplina'];

    if ($professor->editar()) {
        header("Location: listar.php?status=atualizado");
        exit();
    } else {
        $mensagem = "Não foi possível atualizar os dados.";
    }
}
?>

<h2>Editar Professor</h2>

<?php if (!empty($mensagem)): ?>
    <p style="color: red;"><?= $mensagem ?></p>
<?php endif; ?>

<form method="POST" action="editar.php?id=<?= $professor->id ?>">
    <label>Nome:</label><br>
    <input type="text" name="nome" value="<?= htmlspecialchars($professor->nome) ?>" required><br><br>

    <label>E-mail:</label><br>
    <input type="email" name="email" value="<?= htmlspecialchars($professor->email) ?>" required><br><br>

    <label>Telefone:</label><br>
    <input type="text" name="telefone" value="<?= htmlspecialchars($professor->telefone) ?>"><br><br>

    <label>Disciplina:</label><br>
    <input type="text" name="disciplina" value="<?= htmlspecialchars($professor->disciplina) ?>" required><br><br>

    <button type="submit">Salvar Alterações</button>
    <a href="listar.php">Cancelar</a>
</form>