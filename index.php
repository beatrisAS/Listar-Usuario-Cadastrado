<?php
// Este bloco PHP agora é para definir qual usuário estamos editando.
// Em um app real, você pegaria isso da sessão após o login.
session_start();
$idusuario = 1; // Vamos "fingir" que estamos logados como Usuário 1 (Ana Oliveira)
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil Profissional - Edição de Formações</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
        }
        input[type="date"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
            filter: invert(0.5);
        }
        /* Correção para o X do modal do Bootstrap no Tailwind */
        .modal-header .btn-close {
            filter: invert(0.3) grayscale(100%) brightness(200%);
            opacity: 1;
        }
        .modal-header .btn-close:hover {
             filter: invert(0) grayscale(0%) brightness(0%);
        }
    </style>
</head>
<body class="min-h-screen">

    <div class="max-w-4xl mx-auto p-4 sm:p-8">
        
        <header class="mb-8 p-4 bg-white rounded-xl shadow-lg">
            <h1 class="text-3xl font-bold text-gray-800">Edição de Perfil Profissional</h1>
            <p class="text-gray-500 mt-1">Gerenciando Formações Adicionais (Conectado ao BD)</p>
        </header>

        <div id="outrasFormacoesDiv" class="p-6 bg-white rounded-xl shadow-lg border-t-4 border-green-500">
            <h2 class="text-2xl font-semibold text-green-700 mb-6">Outras Formações</h2>
            
            <form id="formOF" class="bg-green-50 p-4 rounded-lg shadow-inner mb-6 space-y-4">
                <h3 class="text-xl font-medium text-green-800 mb-4">Adicionar Nova Formação</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="txtInstituicaoOF" class="block text-sm font-medium text-gray-700">Instituição</label>
                        <input type="text" id="txtInstituicaoOF" name="txtInstituicaoOF" required
                               class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 p-2 border"
                               placeholder="Ex: Alura, Udemy, etc.">
                    </div>
                    <div>
                        <label for="txtDescOF" class="block text-sm font-medium text-gray-700">Descrição/Título do Curso</label>
                        <input type="text" id="txtDescOF" name="txtDescOF" required
                               class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 p-2 border"
                               placeholder="Ex: Certificação em Cloud Computing">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="txtInicioOF" class="block text-sm font-medium text-gray-700">Início</label>
                        <input type="date" id="txtInicioOF" name="txtInicioOF" required
                               class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 p-2 border">
                    </div>
                    <div>
                        <label for="txtFimOF" class="block text-sm font-medium text-gray-700">Fim</label>
                        <input type="date" id="txtFimOF" name="txtFimOF" required
                               class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 p-2 border">
                    </div>
                </div>

                <div class="pt-4 flex justify-end">
                    <button type="submit" id="btnAddOF"
                            class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-150 ease-in-out">
                        Adicionar Formação
                    </button>
                </div>
            </form>

            <div id="feedbackMessage" class="hidden p-3 mb-4 rounded-lg text-sm font-medium" role="alert"></div>

            <h3 class="text-xl font-medium text-gray-800 mb-4 mt-8">Formações Adicionadas</h3>
            
            <div class="overflow-x-auto rounded-lg shadow-md">
                <table id="tabelaOF" class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descrição</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Instituição</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Período</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                        </tr>
                    </thead>
                    <tbody id="tabelaCorpo" class="bg-white divide-y divide-gray-200">
                        </tbody>
                </table>
            </div>

            <div id="emptyState" class="hidden p-6 text-center text-gray-500 border border-dashed rounded-lg mt-4">
                Nenhuma formação adicional cadastrada.
            </div>

        </div>
    </div>

    <div class="modal fade" id="modalConfirmacaoExclusao" tabindex="-1" aria-labelledby="modalConfirmacaoExclusaoLabel" aria-hidden="true">
      <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header bg-red-600 text-white p-3">
            <h5 class="modal-title font-semibold" id="modalConfirmacaoExclusaoLabel">Confirmar Exclusão</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body p-4">
            <p class="text-gray-700">Tem certeza que deseja apagar a formação: <strong id="deleteItemDescription"></strong>?</p>
            <small class="text-red-500">Esta ação não pode ser desfeita.</small>
          </div>
          <div class="modal-footer flex justify-end space-x-2 p-3 border-t border-gray-200">
            <button type="button" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-lg transition" data-bs-dismiss="modal">Cancelar</button>
            <button type="button" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg transition" id="btnConfirmarExclusao">Apagar</button>
          </div>
        </div>
      </div>
    </div>
    
    <div class="modal fade" id="modalEdicaoOF" tabindex="-1" aria-labelledby="modalEdicaoOFLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-xl shadow-2xl">
          <div class="modal-header bg-green-600 text-white p-4">
            <h5 class="modal-title font-bold text-xl" id="modalEdicaoOFLabel">Editar Formação</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form id="formEdicao" class="p-6 space-y-4">
            <input type="hidden" id="editId">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="editInstituicao" class="block text-sm font-medium text-gray-700">Instituição</label>
                    <input type="text" id="editInstituicao" required
                           class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 p-2 border">
                </div>
                <div>
                    <label for="editDescricao" class="block text-sm font-medium text-gray-700">Descrição/Título do Curso</label>
                    <input type="text" id="editDescricao" required
                           class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 p-2 border">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="editInicio" class="block text-sm font-medium text-gray-700">Início</label>
                    <input type="date" id="editInicio" required
                           class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 p-2 border">
                </div>
                <div>
                    <label for="editFim" class="block text-sm font-medium text-gray-700">Fim</label>
                    <input type="date" id="editFim" required
                           class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 p-2 border">
                </div>
            </div>
            <div class="pt-4 flex justify-end space-x-2 border-t border-gray-200">
              <button type="button" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-lg transition" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-150 ease-in-out">
                Salvar Alterações
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // --- Configuração Global ---
        const API_URL = 'api_outrasformacoes.php';
        const USER_ID = <?php echo $idusuario; ?>; // Pega o ID do usuário do PHP

        // --- Elementos da UI ---
        const tabelaCorpo = document.getElementById('tabelaCorpo');
        const form = document.getElementById('formOF');
        const formEdicao = document.getElementById('formEdicao');
        const emptyState = document.getElementById('emptyState');
        const feedback = document.getElementById('feedbackMessage');
        
        // --- Instâncias dos Modais ---
        let deleteModal, editModal;
        const deleteModalElement = document.getElementById('modalConfirmacaoExclusao');
        const editModalElement = document.getElementById('modalEdicaoOF');
        
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            deleteModal = new bootstrap.Modal(deleteModalElement);
            editModal = new bootstrap.Modal(editModalElement);
        }

        // --- Variáveis de Estado ---
        let itemToDeleteId = null;
        let itemToEditId = null; 

        /**
         * Função de utilidade para formatar data (YYYY-MM-DD -> DD/MM/AAAA)
         */
        const formatarData = (dataString) => {
            if (!dataString) return '';
            const [ano, mes, dia] = dataString.split('-');
            return `${dia}/${mes}/${ano}`;
        };

        /**
         * Exibe uma mensagem de feedback na UI.
         */
        function showFeedback(message, type) {
            feedback.textContent = message;
            feedback.classList.remove('hidden', 'bg-red-100', 'text-red-800', 'bg-green-100', 'text-green-800');
            
            if (type === 'success') {
                feedback.classList.add('bg-green-100', 'text-green-800');
            } else if (type === 'error') {
                feedback.classList.add('bg-red-100', 'text-red-800');
            }

            setTimeout(() => {
                feedback.classList.add('hidden');
            }, 5000);
        }
        
        /**
         * Busca os dados da API e renderiza a tabela.
         */
        async function renderTable() {
            tabelaCorpo.innerHTML = '<tr><td colspan="4" class="p-6 text-center text-gray-500">Carregando...</td></tr>';
            
            try {
                const response = await fetch(`${API_URL}?action=listar&idusuario=${USER_ID}`);
                const result = await response.json();

                if (result.status !== 'success') {
                    throw new Error(result.message);
                }

                const formacoes = result.data;
                tabelaCorpo.innerHTML = ''; // Limpa a tabela

                if (formacoes.length === 0) {
                    emptyState.classList.remove('hidden');
                    document.getElementById('tabelaOF').classList.add('hidden');
                    return;
                }
                
                emptyState.classList.add('hidden');
                document.getElementById('tabelaOF').classList.remove('hidden');

                formacoes.forEach(formacao => {
                    const row = document.createElement('tr');
                    row.id = `row-${formacao.idoutrasformacoes}`;
                    row.classList.add('hover:bg-gray-50');

                    row.innerHTML = `
                        <td class="px-4 py-3">${formacao.descricao}</td>
                        <td class="px-4 py-3">${formacao.instituicao}</td>
                        <td class="px-4 py-3 whitespace-nowrap">${formatarData(formacao.inicio)} - ${formatarData(formacao.fim)}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-center space-x-2">
                            <button onclick="prepararEdicao(${formacao.idoutrasformacoes})"
                                    class="text-indigo-600 hover:text-indigo-900 font-medium p-1 rounded-full hover:bg-indigo-100 transition duration-150">
                                Editar
                            </button>
                            <button onclick="prepararExclusao(${formacao.idoutrasformacoes}, '${formacao.descricao.replace(/'/g, "\\'")}')"
                                    class="text-red-600 hover:text-red-900 font-medium p-1 rounded-full hover:bg-red-100 transition duration-150">
                                Apagar
                            </button>
                        </td>
                    `;
                    tabelaCorpo.appendChild(row);
                });

            } catch (error) {
                showFeedback(`Erro ao carregar dados: ${error.message}`, 'error');
                tabelaCorpo.innerHTML = `<tr><td colspan="4" class="p-6 text-center text-red-500">Falha ao carregar dados.</td></tr>`;
            }
        }

        /**
         * (Ação: ADICIONAR) Manipulador do formulário de Adicionar.
         */
        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            const inicio = document.getElementById('txtInicioOF').value;
            const fim = document.getElementById('txtFimOF').value;
            const descricao = document.getElementById('txtDescOF').value.trim();
            const instituicao = document.getElementById('txtInstituicaoOF').value.trim();

            if (new Date(inicio) > new Date(fim)) {
                showFeedback('A data de Início não pode ser maior que a data de Fim.', 'error');
                return;
            }
            if (descricao === '' || instituicao === '') {
                showFeedback('Instituição e Descrição não podem estar vazios.', 'error');
                return;
            }

            const dados = {
                action: 'adicionar',
                idusuario: USER_ID,
                inicio: inicio,
                fim: fim,
                descricao: descricao,
                instituicao: instituicao
            };

            try {
                const response = await fetch(API_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(dados)
                });
                const result = await response.json();

                if (result.status === 'success') {
                    showFeedback('Formação adicionada com sucesso!', 'success');
                    form.reset();
                    renderTable(); // Recarrega a tabela
                } else {
                    throw new Error(result.message);
                }
            } catch (error) {
                showFeedback(`Erro ao salvar: ${error.message}`, 'error');
            }
        });

        
        /**
         * (Ação: EXCLUIR) Prepara o modal de exclusão.
         */
        window.prepararExclusao = (id, descricao) => {
            itemToDeleteId = id;
            document.getElementById('deleteItemDescription').textContent = `"${descricao}"`;
            if (deleteModal) deleteModal.show();
        };

        /**
         * (Ação: EXCLUIR) Confirma a exclusão.
         */
        async function confirmarRemocao() {
            if (itemToDeleteId === null) return;

            const dados = {
                action: 'excluir',
                id: itemToDeleteId
            };

            try {
                const response = await fetch(API_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(dados)
                });
                const result = await response.json();

                if (result.status === 'success') {
                    showFeedback('Formação removida com sucesso.', 'success');
                    renderTable(); // Recarrega a tabela
                } else {
                    throw new Error(result.message);
                }
            } catch (error) {
                showFeedback(`Erro ao remover: ${error.message}`, 'error');
            } finally {
                itemToDeleteId = null; 
                if (deleteModal) deleteModal.hide();
            }
        }
        deleteModalElement.querySelector('#btnConfirmarExclusao')?.addEventListener('click', confirmarRemocao);

        
        /**
         * (Ação: EDITAR) Busca dados e prepara o modal de edição.
         */
        window.prepararEdicao = async (id) => {
            itemToEditId = id; // Guarda o ID para o 'submit'
            
            try {
                const response = await fetch(`${API_URL}?action=buscar&id=${id}`);
                const result = await response.json();

                if (result.status === 'success') {
                    const formacao = result.data;
                    document.getElementById('editId').value = formacao.idoutrasformacoes;
                    document.getElementById('editInicio').value = formacao.inicio;
                    document.getElementById('editFim').value = formacao.fim;
                    document.getElementById('editDescricao').value = formacao.descricao;
                    document.getElementById('editInstituicao').value = formacao.instituicao;
                    
                    if (editModal) editModal.show();
                } else {
                    throw new Error(result.message);
                }
            } catch (error) {
                showFeedback(`Erro ao buscar dados: ${error.message}`, 'error');
            }
        };

        /**
         * (Ação: EDITAR) Salva as alterações do modal de edição.
         */
        formEdicao.addEventListener('submit', async function(e) {
            e.preventDefault();

            const id = itemToEditId;
            const inicio = document.getElementById('editInicio').value;
            const fim = document.getElementById('editFim').value;
            const descricao = document.getElementById('editDescricao').value.trim();
            const instituicao = document.getElementById('editInstituicao').value.trim();

            if (new Date(inicio) > new Date(fim)) {
                showFeedback('A data de Início não pode ser maior que a data de Fim.', 'error');
                return;
            }
            if (descricao === '' || instituicao === '') {
                 showFeedback('Instituição e Descrição não podem estar vazios.', 'error');
                return;
            }

            const dados = {
                action: 'editar',
                id: id,
                inicio: inicio,
                fim: fim,
                descricao: descricao,
                instituicao: instituicao
            };

            try {
                const response = await fetch(API_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(dados)
                });
                const result = await response.json();

                if (result.status === 'success') {
                    showFeedback(`Formação "${descricao}" atualizada com sucesso.`, 'success');
                    renderTable(); // Recarrega a tabela
                } else {
                    throw new Error(result.message);
                }
            } catch (error) {
                showFeedback(`Erro ao salvar: ${error.message}`, 'error');
            } finally {
                itemToEditId = null; 
                if (editModal) editModal.hide();
            }
        });

        // (Filtro do lado do cliente - o seu código original, que está ótimo)
        document.getElementById('filtroOF').addEventListener('keyup', function() {
            const filterValue = this.value.toLowerCase();
            const rows = tabelaCorpo.querySelectorAll('tr');

            rows.forEach(row => {
                const descriptionCell = row.children[0]; 
                
                if (descriptionCell) {
                    const text = descriptionCell.textContent.toLowerCase();
                    row.style.display = text.includes(filterValue) ? '' : 'none';
                }
            });
        });

        // Carrega os dados do banco quando a página é aberta
        window.onload = renderTable;
    </script>
</body>
</html>