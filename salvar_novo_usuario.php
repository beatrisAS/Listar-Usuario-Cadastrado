<?php
require_once 'Model/Usuario.php';
$usuarioModel = new Usuario();
$mensagem = "";

// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuarioModel->setNome($_POST['nome']);
    $usuarioModel->setCPF($_POST['cpf']);
    $usuarioModel->setEmail($_POST['email']);
    $usuarioModel->setDataNascimento($_POST['dataNascimento']);
    
    $senha = $_POST['senha'];
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
    $usuarioModel->setSenha($senhaHash); 

    if ($usuarioModel->inserirBD()) {
        $msg = "sucesso_add";
    } else {
        $msg = "erro_add";
    }
    // Redireciona de volta para a lista com uma mensagem
    header("Location: ADMListarCadastrado.php?msg=" . $msg);
    exit;
}
?>