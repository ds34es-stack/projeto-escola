<?php
 
require_once "config/conexao.php";
 
include "includes/header.php";
include "includes/menu.php";
 
$conexao = new Conexao();
$db = $conexao->conectar();
 
?>
 
<div class="container">
 
    <div class="card">
 
        <h1>Sistema Escolar</h1>
 
        <br>
 
        <p>
            Projeto desenvolvido utilizando:
        </p>
 
        <br>
 
        <ul>
            <li>PHP</li>
            <li>MySQL</li>
            <li>HTML</li>
            <li>CSS</li>
            <li>JavaScript</li>
        </ul>
 
        <br>
 
        <?php
 
        if($db){
            echo "<strong> Banco conectado com sucesso!</strong>";
        }
 
        ?>
 
    </div>
 
</div>
 
<?php
 
include "includes/footer.php";
 
?>