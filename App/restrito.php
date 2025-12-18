<?php
ob_start();
if(($_SESSION['nome_usuario'] == "") || ($_SESSION['senha_usuario'] == "")) {
    $_SESSION['secury'] = "Login obrigatório";
    header('Location: /../app-farmacia/index.php');
}
?>