<?php
// Este script é APENAS um populador de banco.
// Ele não deve exibir HTML.

require_once 'Model/ConexaoBD.php';
require_once 'Model/Usuario.php';
require_once 'Model/FormacaoAcad.php';
require_once 'Model/OutrasFormacoes.php';
require_once 'Model/ExperienciaProfissional.php';

// Dados de exemplo
$baseUsers = [
    ['nome' => 'Ana Oliveira', 'cpf' => '11122233344', 'email' => 'ana.oliveira@email.com', 'dataNascimento' => '1995-05-15'],
    ['nome' => 'Pedro Martins', 'cpf' => '22233344455', 'email' => 'pedro.martins@email.com', 'dataNascimento' => '1990-11-30'],
    ['nome' => 'Maria Costa', 'cpf' => '33344455566', 'email' => 'maria.costa@email.com', 'dataNascimento' => '1998-02-20'],
    ['nome' => 'Gabriel Ferreira', 'cpf' => '44455566677', 'email' => 'gabriel.ferreira@email.com', 'dataNascimento' => '1988-07-10']
];

$fullData = [
    '11122233344' => [ 
        'experiencias' => [['inicio' => '2022-01-10', 'fim' => '2024-05-20', 'empresa' => 'Agência Criativa', 'descricao' => 'Designer Gráfico Pleno']],
        'formacoes' => [['inicio' => '2017-02-01', 'fim' => '2021-12-10', 'descricao' => 'Bacharelado em Design Gráfico', 'instituicao' => 'Universidade Belas Artes']],
        'cursos' => [
            ['inicio' => '2022-03-01', 'fim' => '2022-05-20', 'descricao' => 'Curso de UI/UX para Aplicativos Móveis', 'instituicao' => 'UX Academy'],
            ['inicio' => '2022-07-10', 'fim' => '2022-09-15', 'descricao' => 'Workshop de Branding e Identidade Visual', 'instituicao' => 'Escola Britânica de Artes']
        ]
    ],
    '22233344455' => [
        'experiencias' => [['inicio' => '2020-07-01', 'fim' => '2024-10-01', 'empresa' => 'Tech Solutions', 'descricao' => 'Desenvolvedor Backend Sênior']],
        'formacoes' => [['inicio' => '2016-01-20', 'fim' => '2020-06-30', 'descricao' => 'Engenharia de Software', 'instituicao' => 'Universidade de São Paulo (USP)']],
        'cursos' => [
            ['inicio' => '2021-02-15', 'fim' => '2021-04-25', 'descricao' => 'Certificação em Metodologias Ágeis (Scrum)', 'instituicao' => 'Scrum.org'],
            ['inicio' => '2022-06-01', 'fim' => '2022-08-30', 'descricao' => 'Curso Avançado de Cloud Computing (AWS)', 'instituicao' => 'Alura Cursos Online']
        ]
    ],
    '33344455566' => [ 
        'experiencias' => [['inicio' => '2023-08-01', 'fim' => '2025-01-15', 'empresa' => 'Growth Co.', 'descricao' => 'Analista de Marketing Digital']],
        'formacoes' => [['inicio' => '2019-02-01', 'fim' => '2023-07-01', 'descricao' => 'Graduação em Marketing Digital', 'instituicao' => 'ESPM']],
        'cursos' => [
            ['inicio' => '2023-08-01', 'fim' => '2023-10-30', 'descricao' => 'Especialização em SEO e Google Analytics', 'instituicao' => 'Google Academy'],
            ['inicio' => '2024-01-10', 'fim' => '2024-02-28', 'descricao' => 'Curso de Gestão de Mídias Sociais', 'instituicao' => 'Udemy']
        ]
    ],
    '44455566677' => [ 
        'experiencias' => [['inicio' => '2020-04-01', 'fim' => '2025-02-20', 'empresa' => 'Inova Sistemas', 'descricao' => 'Arquiteto de Software']],
        'formacoes' => [['inicio' => '2015-08-01', 'fim' => '2020-03-15', 'descricao' => 'Ciência da Computação', 'instituicao' => 'UNICAMP']],
        'cursos' => [
            ['inicio' => '2020-09-01', 'fim' => '2020-12-20', 'descricao' => 'Bootcamp de Desenvolvimento Full-Stack', 'instituicao' => 'Le Wagon'],
            ['inicio' => '2021-05-01', 'fim' => '2021-08-01', 'descricao' => 'Curso Avançado de Segurança da Informação', 'instituicao' => 'Coursera']
        ]
    ]
];


// Instancia os models
$usuarioModel = new Usuario();
$formacaoModel = new FormacaoAcad();
$outrasFormacoesModel = new OutrasFormacoes();
$experienciaModel = new ExperienciaProfissional();
$conexao = new ConexaoBD();
$conn = $conexao->conectar();

echo "Iniciando script de população do banco...<br>";

// --- RESET FORÇADO ---
$conn->query("SET FOREIGN_KEY_CHECKS=0");
$conn->query("TRUNCATE TABLE experienciaprofissional");
$conn->query("TRUNCATE TABLE outrasformacoes");
$conn->query("TRUNCATE TABLE formacaoacademica");
$conn->query("TRUNCATE TABLE usuario");
$conn->query("SET FOREIGN_KEY_CHECKS=1");
echo "Tabelas limpas.<br>";


foreach ($baseUsers as $baseUser) {
    if (!$usuarioModel->carregarUsuario($baseUser['cpf'])) {
        $usuarioModel->setNome($baseUser['nome']);
        $usuarioModel->setCPF($baseUser['cpf']);
        $usuarioModel->setEmail($baseUser['email']);
        $usuarioModel->setSenha(password_hash('senhaPadrao123', PASSWORD_DEFAULT)); // Salva senha com HASH
        $usuarioModel->setDataNascimento($baseUser['dataNascimento']);
        
        $usuarioModel->inserirBD();
        echo "Usuário " . $baseUser['nome'] . " criado.<br>";
    }
    
    $idUsuario = $usuarioModel->getID();
    
    if (isset($fullData[$baseUser['cpf']])) {
        $userData = $fullData[$baseUser['cpf']];

        // =======================================================
        // CÓDIGO COMPLETO PARA EXPERIÊNCIAS
        // =======================================================
        if(isset($userData['experiencias'])) {
            foreach($userData['experiencias'] as $exp) {
                $experienciaModel->adicionar(
                    $idUsuario,
                    $exp['inicio'],
                    $exp['fim'],
                    $exp['empresa'],
                    $exp['descricao']
                );
            }
        }
        
        // =======================================================
        // CÓDIGO COMPLETO PARA FORMAÇÕES
        // =======================================================
        if(isset($userData['formacoes'])) {
            foreach($userData['formacoes'] as $formacao) {
                $formacaoModel->adicionar(
                    $idUsuario,
                    $formacao['inicio'],
                    $formacao['fim'],
                    $formacao['descricao'],
                    $formacao['instituicao']
                );
            }
        }

        // =======================================================
        // CÓDIGO COMPLETO PARA CURSOS (Outras Formações)
        // =======================================================
        if(isset($userData['cursos'])) {
            foreach($userData['cursos'] as $curso) {
                $outrasFormacoesModel->adicionar(
                    $idUsuario,
                    $curso['inicio'],
                    $curso['fim'],
                    $curso['descricao'],
                    $curso['instituicao']
                );
            }
            echo "Cursos para " . $baseUser['nome'] . " adicionados.<br>";
        }
    }
}

// Fechamos a conexão principal (os models fecham as suas próprias)
$conn->close();
echo "<hr>Script finalizado com sucesso!";
?>
