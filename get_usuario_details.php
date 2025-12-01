<?php
// Define o cabeçalho como JSON
header('Content-Type: application/json');
require_once 'Model/Usuario.php';

$usuarioModel = new Usuario();

// Verifica se um ID foi passado
if (isset($_GET['id'])) {
    $idUsuario = $_GET['id'];
    
    // Carrega o usuário
    if ($usuarioModel->carregarUsuarioPorId($idUsuario)) {
        // Cria um array com os dados do usuário
        $userData = [
            'idusuario' => $usuarioModel->getID(),
            'nome' => $usuarioModel->getNome(),
            'cpf' => $usuarioModel->getCPF(),
            'email' => $usuarioModel->getEmail(),
            'dataNascimento' => $usuarioModel->getDataNascimento()
        ];
        // Retorna o array como JSON
        echo json_encode($userData);
    } else {
        // Retorna um erro como JSON
        echo json_encode(['error' => 'Usuário não encontrado']);
    }
} else {
    // Retorna um erro como JSON
    echo json_encode(['error' => 'Nenhum ID fornecido']);
}
exit;
?>