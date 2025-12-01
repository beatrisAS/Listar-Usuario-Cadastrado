<?php
// 1. Carrega os models
require_once 'Model/Usuario.php';
$usuarioModel = new Usuario();
$toastScript = "";

// FUNÇÃO PARA CRIAR INICIAIS DO AVATAR
function getInitials($name) {
    $parts = explode(' ', $name);
    $initials = '';
    $initials .= isset($parts[0][0]) ? strtoupper($parts[0][0]) : '';
    $initials .= isset($parts[count($parts) - 1][0]) && count($parts) > 1 ? strtoupper($parts[count($parts) - 1][0]) : '';
    return $initials;
}

// Lógica para preparar o Toast de feedback
if (isset($_GET['msg'])) {
    // ... (código do switch para $toastScript - não precisa colar, o seu está certo)
}

// =======================================================
// NOVA LÓGICA DE FILTRO
// =======================================================
// Captura os valores do filtro (se existirem)
$search_nome = $_GET['search_nome'] ?? '';
$search_data_inicio = $_GET['search_data_inicio'] ?? '';
$search_data_fim = $_GET['search_data_fim'] ?? '';

// Lógica de 'try...catch' para carregar a lista
try {
    // Passa os filtros para a função
    $listaUsuarios = $usuarioModel->listarTodos($search_nome, $search_data_inicio, $search_data_fim);

} catch (Exception $e) {
    $erro_conexao = "
        <div class='admin-content'><div class='alert alert-danger'>
            <strong>Erro de Conexão:</strong> Não foi possível carregar os dados.
        </div></div>";
}
// =======================================================
// FIM DA LÓGICA DE FILTRO
// =======================================================

// 2. Inclui o header e o menu
require_once 'admin_header.php';
?>

<script>document.getElementById('page-title-header').innerHTML = 'Gestão de Usuários';</script>

<div class="admin-content mb-4">
    <form action="ADMListarCadastrado.php" method="GET">
        <div class="row g-3">
            <div class="col-md-5">
                <label for="search_nome" class="form-label">Buscar por Nome</label>
                <input type="text" class="form-control" id="search_nome" name="search_nome" placeholder="Digite o nome..." 
                       value="<?php echo htmlspecialchars($search_nome); ?>">
            </div>
            <div class="col-md-3">
                <label for="search_data_inicio" class="form-label">Data Início do Curso</label>
                <input type="date" class="form-control" id="search_data_inicio" name="search_data_inicio"
                       value="<?php echo htmlspecialchars($search_data_inicio); ?>">
            </div>
            <div class="col-md-3">
                <label for="search_data_fim" class="form-label">Data Fim do Curso</label>
                <input type="date" class="form-control" id="search_data_fim" name="search_data_fim"
                       value="<?php echo htmlspecialchars($search_data_fim); ?>">
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100" title="Buscar"><i class="bi bi-search"></i></button>
            </div>
        </div>
        <?php if (!empty($search_nome) || !empty($search_data_inicio) || !empty($search_data_fim)): ?>
        <div class="row mt-3">
            <div class="col-12">
                <a href="ADMListarCadastrado.php" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-x-lg me-2"></i>
                    Limpar Filtros
                </a>
            </div>
        </div>
        <?php endif; ?>
    </form>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="page-title-header mb-0">Lista de Usuários</h3>
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAdicionar">
        <i class="bi bi-plus-lg me-2"></i>
        Cadastrar Novo Usuário
    </button>
</div>

<?php
// Se houver um erro de conexão, mostra e para
if (!empty($erro_conexao)) {
    echo $erro_conexao;
} else {
    // Se não houver erro, continua e mostra a tabela
?>
<div class="admin-content">
    <table class="table table-hover align-middle">
        <thead class="admin-table-header">
            <tr>
                <th>Código</th>
                <th>Nome</th>
                <th>CPF</th>
                <th class="text-center">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($listaUsuarios && $listaUsuarios->num_rows > 0) {
                while ($user = $listaUsuarios->fetch_assoc()) {
                    $initials = getInitials($user['nome']);
                    $avatarColor = 'avatar-color-' . (($user['idusuario'] % 5) + 1);
            ?>
                <tr>
                    <td><?php echo $user['idusuario']; ?></td>
                    <td>
                        <div class="user-cell">
                            <div class="avatar-circle avatar-circle-sm <?php echo $avatarColor; ?>">
                                <?php echo $initials; ?>
                            </div>
                            <div class="user-info">
                                <a href="ADMVisualizarCadastro.php?id=<?php echo $user['idusuario']; ?>" class="user-name">
                                    <?php echo htmlspecialchars($user['nome']); ?>
                                </a>
                                <div class="user-email">
                                    <?php echo htmlspecialchars($user['email']); ?>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td><?php echo htmlspecialchars($user['cpf']); ?></td>
                    
                    <td class="text-center">
                        <span data-bs-toggle="tooltip" data-bs-placement="top" title="Visualizar">
                            <a href="ADMVisualizarCadastro.php?id=<?php echo $user['idusuario']; ?>" class="btn btn-acao">
                                <i class="bi bi-eye-fill"></i>
                            </a>
                        </span>
                        
                        <span data-bs-toggle="tooltip" data-bs-placement="top" title="Editar">
                            <button type="button" class="btn btn-acao btn-editar" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalEditar"
                                    data-id="<?php echo $user['idusuario']; ?>">
                                <i class="bi bi-pencil-fill"></i>
                            </button>
                        </span>
                        
                        <span data-bs-toggle="tooltip" data-bs-placement="top" title="Excluir">
                            <button type="button" class="btn btn-acao btn-excluir" 
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalExcluir"
                                    data-id="<?php echo $user['idusuario']; ?>"
                                    data-nome="<?php echo htmlspecialchars(addslashes($user['nome'])); ?>">
                                <i class="bi bi-trash3-fill"></i>
                            </button>
                        </span>
                    </td>
                </tr>
            <?php
                }
            } else {
                // Mensagem inteligente se não houver resultados
                if (!empty($search_nome) || !empty($search_data_inicio) || !empty($search_data_fim)) {
                    echo "<tr><td colspan='4' class='text-center'>Nenhum usuário encontrado com os filtros aplicados.</td></tr>";
                } else {
                    echo "<tr><td colspan='4' class='text-center'>Nenhum usuário cadastrado.</td></tr>";
                }
            }
            ?>
        </tbody>
    </table>
</div>
<?php
} // Fecha o 'else' do 'erro_conexao'
?>


<div class="modal fade" id="modalAdicionar" tabindex="-1" aria-labelledby="modalAdicionarLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="salvar_novo_usuario.php" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalAdicionarLabel">Cadastrar Novo Usuário</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nome" class="form-label">Nome Completo</label>
                            <input type="text" class="form-control" name="nome" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="cpf" class="form-label">CPF</label>
                            <input type="text" class="form-control" name="cpf" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="dataNascimento" class="form-label">Data de Nascimento</label>
                            <input type="date" class="form-control" name="dataNascimento">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="senha" class="form-label">Senha</label>
                            <input type="password" class="form-control" name="senha" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Salvar Usuário</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditar" tabindex="-1" aria-labelledby="modalEditarLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="atualizar_usuario.php" method="POST">
                <input type="hidden" name="idusuario" id="edit_idusuario">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditarLabel">Editar Usuário</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_nome" class="form-label">Nome Completo</label>
                            <input type="text" class="form-control" id="edit_nome" name="nome" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="edit_email" name="email" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_cpf" class="form-label">CPF</label>
                            <input type="text" class="form-control" id="edit_cpf" name="cpf" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_dataNascimento" class="form-label">Data de Nascimento</label>
                            <input type="date" class="form-control" id="edit_dataNascimento" name="dataNascimento">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Salvar Alterações</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalExcluir" tabindex="-1" aria-labelledby="modalExcluirLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalExcluirLabel">Confirmar Exclusão</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Você tem certeza que deseja excluir o usuário <strong id="excluir_nome_usuario"></strong>?</p>
                <p class="text-danger"><strong>Atenção:</strong> Esta ação é irreversível e excluirá todas as formações e experiências associadas a este usuário.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a href="#" id="btn_confirmar_exclusao" class="btn btn-danger">Confirmar Exclusão</a>
            </div>
        </div>
    </div>
</div>


<div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header">
            <i class="bi bi-check-circle-fill me-2" id="toastIcon"></i>
            <strong class="me-auto" id="toastTitle"></strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body" id="toastMessage">
            </div>
    </div>
</div>


<?php
// 3. Inclui o rodapé
require_once 'admin_footer.php';
?>

<script>
// Função para mostrar o TOAST
function showToast(type, title, message) {
    var toastEl = document.getElementById('liveToast');
    var toast = new bootstrap.Toast(toastEl);
    
    var toastTitle = document.getElementById('toastTitle');
    var toastMessage = document.getElementById('toastMessage');
    var toastIcon = document.getElementById('toastIcon');

    toastTitle.textContent = title;
    toastMessage.textContent = message;

    toastIcon.classList.remove('text-success', 'text-danger');
    if (type === 'success') {
        toastIcon.classList.add('text-success');
    } else if (type === 'danger') {
        toastIcon.classList.add('text-danger');
    }
    
    toast.show();
}


// Aguarda o documento carregar
document.addEventListener("DOMContentLoaded", function() {
    
    document.getElementById('page-title-header').innerHTML = 'Gestão de Usuários';

    // 1. Inicializa todos os TOOLTIPS da página
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    
    // 2. JavaScript para o Modal de EDITAR
    var modalEditar = document.getElementById('modalEditar');
    if(modalEditar) {
        modalEditar.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var usuarioId = button.getAttribute('data-id');
            
            var modalTitle = modalEditar.querySelector('.modal-title');
            var inputId = modalEditar.querySelector('#edit_idusuario');
            var inputNome = modalEditar.querySelector('#edit_nome');
            var inputEmail = modalEditar.querySelector('#edit_email');
            var inputCpf = modalEditar.querySelector('#edit_cpf');
            var inputDataNascimento = modalEditar.querySelector('#edit_dataNascimento');

            modalTitle.textContent = 'Carregando...';
            
            fetch('get_usuario_details.php?id=' + usuarioId)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        modalTitle.textContent = 'Erro ao carregar';
                    } else {
                        modalTitle.textContent = 'Editar: ' + data.nome;
                        inputId.value = data.idusuario;
                        inputNome.value = data.nome;
                        inputEmail.value = data.email;
                        inputCpf.value = data.cpf;
                        inputDataNascimento.value = data.dataNascimento;
                    }
                })
                .catch(error => {
                    console.error('Erro na requisição:', error);
                    modalTitle.textContent = 'Erro de conexão';
                });
        });
    }
    
    // 3. JavaScript para o Modal de EXCLUIR
    var modalExcluir = document.getElementById('modalExcluir');
    if(modalExcluir) {
        modalExcluir.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var usuarioId = button.getAttribute('data-id');
            var usuarioNome = button.getAttribute('data-nome');

            var modalBodyNome = modalExcluir.querySelector('#excluir_nome_usuario');
            var btnConfirmar = modalExcluir.querySelector('#btn_confirmar_exclusao');

            modalBodyNome.textContent = usuarioNome;
            btnConfirmar.href = 'excluir_usuario.php?id=' + usuarioId;
        });
    }

    // 4. CHAMA O TOAST (se houver script para ele)
    <?php echo $toastScript; ?>
    
});
</script>