<?php
// Define que a resposta será sempre JSON
header('Content-Type: application/json');

// Inclui o "cérebro" que criamos no passo anterior
require_once 'model/OutrasFormacoes.php';

// Simulação de Login: Em um app real, você pegaria isso da sessão.
// Por enquanto, vamos "fingir" que estamos editando o usuário ID 1.
session_start();
$idusuario = 1; // Mude isso para testar com outros usuários

// Inicializa o model
$model = new OutrasFormacoes();
$response = ['status' => 'error', 'message' => 'Ação inválida.'];

// Pega os dados enviados pelo JavaScript (seja GET ou POST com JSON)
$input = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
} else {
    $input = $_GET;
}

// Determina qual ação executar
$action = $input['action'] ?? '';

try {
    switch ($action) {
        
        // AÇÃO: Listar todas as formações do usuário
        case 'listar':
            $id = intval($input['idusuario']);
            $formacoes = $model->listarPorUsuario($id);
            $response = ['status' => 'success', 'data' => $formacoes];
            break;

        // AÇÃO: Buscar UMA formação (para o modal de edição)
        case 'buscar':
            $id = intval($input['id']);
            $formacao = $model->buscarPorId($id);
            if ($formacao) {
                $response = ['status' => 'success', 'data' => $formacao];
            } else {
                $response['message'] = 'Formação não encontrada.';
            }
            break;

        // AÇÃO: Adicionar uma nova formação
        case 'adicionar':
            $id = intval($input['idusuario']);
            $newId = $model->adicionar(
                $id,
                $input['inicio'],
                $input['fim'],
                $input['descricao'],
                $input['instituicao'] // Passando a instituição
            );
            if ($newId) {
                $novoItem = $model->buscarPorId($newId); // Busca o item recém-criado
                $response = ['status' => 'success', 'data' => $novoItem, 'message' => 'Formação adicionada!'];
            } else {
                $response['message'] = 'Erro ao adicionar formação.';
            }
            break;
            
        // AÇÃO: Atualizar uma formação existente
        case 'editar':
            $id = intval($input['id']);
            $success = $model->editar(
                $id,
                $input['inicio'],
                $input['fim'],
                $input['descricao'],
                $input['instituicao'] // Passando a instituição
            );
            if ($success) {
                $itemAtualizado = $model->buscarPorId($id); // Busca o item atualizado
                $response = ['status' => 'success', 'data' => $itemAtualizado, 'message' => 'Formação atualizada!'];
            } else {
                $response['message'] = 'Erro ao atualizar formação.';
            }
            break;

        // AÇÃO: Excluir uma formação
        case 'excluir':
            $id = intval($input['id']);
            if ($model->excluir($id)) {
                $response = ['status' => 'success', 'message' => 'Formação excluída!'];
            } else {
                $response['message'] = 'Erro ao excluir formação.';
            }
            break;
    }
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

// Retorna a resposta (seja sucesso ou erro) para o JavaScript
echo json_encode($response);
exit;
?>