<?php
require_once 'Model/Usuario.php';
$usuarioModel = new Usuario();

// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuarioModel->setID($_POST['idusuario']);
    $usuarioModel->setNome($_POST['nome']);
    $usuarioModel->setCPF($_POST['cpf']);
    $usuarioModel->setEmail($_POST['email']);
    $usuarioModel->setDataNascimento($_POST['dataNascimento']);

    if ($usuarioModel->atualizarBD()) {
        $msg = "sucesso_edit";
    } else {
        $msg = "erro_edit";
    }
    // Redireciona de volta para a lista com uma mensagem
    header("Location: ADMListarCadastrado.php?msg=" . $msg);
    exit;
}
?>