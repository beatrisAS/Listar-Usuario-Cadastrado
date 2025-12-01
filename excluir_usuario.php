<?php
require_once 'Model/Usuario.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $usuarioModel = new Usuario();
    
    if ($usuarioModel->excluirBD($id)) {
        // MENSAGEM DE SUCESSO MODIFICADA
        header("Location: ADMListarCadastrado.php?msg=sucesso_del");
    } else {
        header("Location: ADMListarCadastrado.php?msg=erro");
    }
} else {
    header("Location: ADMListarCadastrado.php");
}
exit;
?>