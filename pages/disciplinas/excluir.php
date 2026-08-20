<?php
require_once '../../config/conexao.php';
require_once '../../classes/professor.php';

if (isset($_GET['id'])) {
    $database = new Conexao();
    $db = $database->conectar();

    $professor = new Professor($db);
    $professor->id = $_GET['id'];

    if ($professor->excluir()) {
        header("Location: listar.php?status=deletado");
        exit();
    } else {
        echo "Erro ao excluir o registro.";
    }
} else {
    header("Location: listar.php");
    exit();
}
?>