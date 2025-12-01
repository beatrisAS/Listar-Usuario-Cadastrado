<?php
// 1. Lógica da Página
require_once 'Model/Usuario.php';
require_once 'Model/FormacaoAcad.php';
require_once 'Model/ExperienciaProfissional.php';
require_once 'Model/OutrasFormacoes.php'; // Inclui o novo model

// FUNÇÃO PARA CRIAR INICIAIS DO AVATAR
function getInitials($name) {
    $parts = explode(' ', $name);
    $initials = '';
    $initials .= isset($parts[0][0]) ? strtoupper($parts[0][0]) : '';
    $initials .= isset($parts[count($parts) - 1][0]) && count($parts) > 1 ? strtoupper($parts[count($parts) - 1][0]) : '';
    return $initials;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "Usuário não encontrado.";
    exit;
}
$idUsuario = $_GET['id'];

$usuarioModel = new Usuario();
$formacaoModel = new FormacaoAcad();
$experienciaModel = new ExperienciaProfissional();
$outrasFormacoesModel = new OutrasFormacoes(); // Instancia o novo model

if (!$usuarioModel->carregarUsuarioPorId($idUsuario)) {
    echo "Erro ao carregar usuário.";
    exit;
}

// Carrega as listas de dados do usuário
$listaFormacoes = $formacaoModel->listaFormacoes($idUsuario);
$listaExperiencias = $experienciaModel->listaExperiencias($idUsuario);

// =======================================================
// CORREÇÃO DO ERRO FATAL (ANTIGA LINHA 35)
// Trocamos 'listaOutrasFormacoes' por 'listarPorUsuario'
// =======================================================
$listaOutras = $outrasFormacoesModel->listarPorUsuario($idUsuario); // Retorna um array


// 2. Inclui o header
require_once 'admin_header.php';
?>

<script>document.getElementById('page-title-header').innerHTML = 'Perfil de <?php echo htmlspecialchars(addslashes($usuarioModel->getNome())); ?>';</script>

<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="ADMListarCadastrado.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i> Voltar para Lista
    </a>
    <div>
        <span data-bs-toggle="tooltip" data-bs-placement="top" title="Editar Perfil">
            <button type="button" class="btn btn-warning"
                    data-bs-toggle="modal" 
                    data-bs-target="#modalEditar"
                    data-id="<?php echo $idUsuario; ?>">
                <i class="bi bi-pencil-fill me-2"></i> Editar
            </button>
        </span>

        <span data-bs-toggle="tooltip" data-bs-placement="top" title="Excluir Usuário">
            <button type="button" class="btn btn-danger" 
                    data-bs-toggle="modal" 
                    data-bs-target="#modalExcluir"
                    data-id="<?php echo $idUsuario; ?>"
                    data-nome="<?php echo htmlspecialchars(addslashes($usuarioModel->getNome())); ?>">
                <i class="bi bi-trash3-fill me-2"></i> Excluir
            </button>
        </span>
    </div>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card shadow-sm mb-4 profile-card">
            <div class="card-body text-center">
                <?php 
                    $initials = getInitials($usuarioModel->getNome());
                    $avatarColor = 'avatar-color-' . (($idUsuario % 5) + 1);
                ?>
                <div class="avatar-circle <?php echo $avatarColor; ?>">
                    <?php echo $initials; ?>
                </div>
                
                <h5 class="my-3"><?php echo htmlspecialchars($usuarioModel->getNome()); ?></h5>
                <p class="text-muted mb-1"><?php echo htmlspecialchars($usuarioModel->getEmail()); ?></p>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between">
                    <strong>CPF:</strong>
                    <span><?php echo htmlspecialchars($usuarioModel->getCPF()); ?></span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <strong>Nascimento:</strong>
                    <span>
                        <?php 
                            if ($usuarioModel->getDataNascimento()) {
                                echo date("d/m/Y", strtotime($usuarioModel->getDataNascimento()));
                            } else {
                                echo "Não informado";
                            }
                        ?>
                    </span>
                </li>
            </ul>
        </div>
    </div>

    <div class="col-lg-8">
        
        <section class="admin-content-view mb-4">
            <h4 class="section-title">Formação Acadêmica</h4>
            <table class="table table-sm table-striped">
                <thead class="admin-table-header">
                    <tr> <th>Início</th> <th>Fim</th> <th>Descrição</th> <th>Instituição</th> </tr>
                </thead>
                <tbody>
                    <?php if ($listaFormacoes && $listaFormacoes->num_rows > 0): ?>
                        <?php while($row = $listaFormacoes->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo date("d/m/Y", strtotime($row['inicio'])); ?></td>
                            <td><?php echo date("d/m/Y", strtotime($row['fim'])); ?></td>
                            <td><?php echo htmlspecialchars($row['descricao']); ?></td>
                            <td><?php echo htmlspecialchars($row['instituicao']); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center text-muted">Nenhuma formação acadêmica encontrada.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>

        <section class="admin-content-view mb-4">
            <h4 class="section-title">Experiência Profissional</h4>
            <table class="table table-sm table-striped">
                <thead class="admin-table-header">
                    <tr> <th>Início</th> <th>Fim</th> <th>Empresa</th> <th>Descrição</th> </tr>
                </thead>
                <tbody>
                    <?php if ($listaExperiencias && $listaExperiencias->num_rows > 0): ?>
                        <?php while($row = $listaExperiencias->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo date("d/m/Y", strtotime($row['inicio'])); ?></td>
                            <td><?php echo date("d/m/Y", strtotime($row['fim'])); ?></td>
                            <td><?php echo htmlspecialchars($row['empresa']); ?></td>
                            <td><?php echo htmlspecialchars($row['descricao']); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center text-muted">Nenhuma experiência profissional encontrada.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>

        <section class="admin-content-view mb-4">
            <h4 class="section-title">Outras Formações e Cursos</h4>
            <table class="table table-sm table-striped">
                <thead class="admin-table-header">
                    <tr> <th>Início</th> <th>Fim</th> <th>Descrição</th> <th>Instituição</th> </tr>
                </thead>
                <tbody>
                    <?php if (!empty($listaOutras) && count($listaOutras) > 0): ?>
                        <?php foreach($listaOutras as $row): ?>
                        <tr>
                            <td><?php echo date("d/m/Y", strtotime($row['inicio'])); ?></td>
                            <td><?php echo date("d/m/Y", strtotime($row['fim'])); ?></td>
                            <td><?php echo htmlspecialchars($row['descricao']); ?></td>
                            <td><?php echo htmlspecialchars($row['instituicao']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center text-muted">Nenhum curso adicional encontrado.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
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
                <p class="text-danger"><strong>Atenção:</strong> Esta ação é irreversível.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a href="#" id="btn_confirmar_exclusao" class="btn btn-danger">Confirmar Exclusão</a>
            </div>
        </div>
    </div>
</div>


<?php
// 4. Inclui o rodapé
require_once 'admin_footer.php';
?>

<script>
document.addEventListener("DOMContentLoaded", function() {
    
    // 1. Inicializa todos os TOOLTIPS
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
            
            // Busca os dados do usuário para preencher o modal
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
});
</script>