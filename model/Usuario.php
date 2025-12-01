<?php
class Usuario
{
    private $id;
    private $nome;
    private $cpf;
    private $email;
    private $dataNascimento;
    private $senha;

    // --- Getters e Setters ---
    public function setID($id) { $this->id = $id; }
    public function getID() { return $this->id; }
    public function setNome($nome) { $this->nome = $nome; }
    public function getNome() { return $this->nome; }
    public function setCPF($cpf) { $this->cpf = $cpf; }
    public function getCPF() { return $this->cpf; }
    public function setEmail($email) { $this->email = $email; }
    public function getEmail() { return $this->email; }
    public function setDataNascimento($dataNascimento) { $this->dataNascimento = $dataNascimento; }
    public function getDataNascimento() { return $this->dataNascimento; }
    public function setSenha($senha) { $this->senha = $senha; }
    public function getSenha() { return $this->senha; }

    
    public function inserirBD()
    {
        require_once 'ConexaoBD.php';
        $con = new ConexaoBD();
        $conn = $con->conectar();
        
        $sql = "INSERT INTO usuario (nome, cpf, email, senha, dataNascimento) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        
        // =======================================================
        // LINHA CORRIGIDA (a ordem agora está correta)
        // =======================================================
        $stmt->bind_param("sssss", $this->nome, $this->cpf, $this->email, $this->senha, $this->dataNascimento);
        
        if ($stmt->execute()) {
            $this->id = $stmt->insert_id;
            $stmt->close();
            $conn->close();
            return TRUE;
        } else {
            $stmt->close();
            $conn->close();
            return FALSE;
        }
    }

    
    public function carregarUsuario($cpf)
    {
        require_once 'ConexaoBD.php';
        $con = new ConexaoBD();
        $conn = $con->conectar();
        
        $sql = "SELECT * FROM usuario WHERE cpf = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $cpf);
        $stmt->execute();
        $re = $stmt->get_result();
        $r = $re->fetch_object();
        
        if ($r != null) {
            $this->id = $r->idusuario;
            $this->nome = $r->nome;
            $this->email = $r->email;
            $this->cpf = $r->cpf;
            $this->dataNascimento = $r->dataNascimento;
            $this->senha = $r->senha;
            $stmt->close();
            $conn->close();
            return true;
        } else {
            $stmt->close();
            $conn->close();
            return false;
        }
    }

    
    public function atualizarBD()
    {
        require_once 'ConexaoBD.php';
        $con = new ConexaoBD();
        $conn = $con->conectar();
        
        $sql = "UPDATE usuario SET nome = ?, cpf = ?, dataNascimento = ?, email = ? WHERE idusuario = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $this->nome, $this->cpf, $this->dataNascimento, $this->email, $this->id);
        
        $success = $stmt->execute();
        $stmt->close();
        $conn->close();
        return $success;
    }
    
    
    public function excluirBD($id)
    {
        require_once 'ConexaoBD.php';
        $con = new ConexaoBD();
        $conn = $con->conectar();
        $conn->begin_transaction();

        try {
            $stmt_form = $conn->prepare("DELETE FROM formacaoacademica WHERE idusuario = ?");
            $stmt_form->bind_param("i", $id);
            $stmt_form->execute();
            $stmt_form->close();
            
            $stmt_exp = $conn->prepare("DELETE FROM experienciaprofissional WHERE idusuario = ?");
            $stmt_exp->bind_param("i", $id);
            $stmt_exp->execute();
            $stmt_exp->close();
            
            $stmt_outras = $conn->prepare("DELETE FROM outrasformacoes WHERE idusuario = ?");
            $stmt_outras->bind_param("i", $id);
            $stmt_outras->execute();
            $stmt_outras->close();

            $stmt_user = $conn->prepare("DELETE FROM usuario WHERE idusuario = ?");
            $stmt_user->bind_param("i", $id);
            $stmt_user->execute();
            $stmt_user->close();
            
            $conn->commit();
            $conn->close();
            return true;

        } catch (Exception $e) {
            $conn->rollback();
            $conn->close();
            return false;
        }
    }
    
    
    /**
     * FUNÇÃO PRINCIPAL CORRIGIDA (Busca Completa v2)
     */
    public function listarTodos($nome = '', $dataInicio = '', $dataFim = '', $cursoNome = '')
    {
        require_once 'ConexaoBD.php';
        $con = new ConexaoBD();
        $conn = $con->conectar();
        
        $params = [];
        $types = '';
        $where = [];
        
        // SQL Base
        $sql = "SELECT DISTINCT u.idusuario, u.nome, u.cpf, u.email 
                FROM usuario u";
        
        // --- LÓGICA DO JOIN ATUALIZADA ---
        // Se Cursos ou Datas forem filtrados, precisamos dos JOINs
        if (!empty($cursoNome) || !empty($dataInicio) || !empty($dataFim)) {
             // Usamos INNER JOIN para garantir que SÓ usuários COM cursos sejam avaliados
            $sql .= " LEFT JOIN formacaoacademica fa ON u.idusuario = fa.idusuario";
            $sql .= " LEFT JOIN outrasformacoes of ON u.idusuario = of.idusuario";
        }
        
        // 1. Filtro de NOME DE USUÁRIO
        if (!empty($nome)) {
            $where[] = "u.nome LIKE ?";
            $params[] = "%" . $nome . "%";
            $types .= 's';
        }

        // --- LÓGICA DE FILTRO DE CURSO/DATA CORRIGIDA ---
        $filtroCurso = [];
        
        // 2. FILTRO DE NOME DE CURSO
        if (!empty($cursoNome)) {
            $filtroCurso[] = "(fa.descricao LIKE ? OR of.descricao LIKE ?)";
            $params[] = "%" . $cursoNome . "%";
            $params[] = "%" . $cursoNome . "%";
            $types .= 'ss';
        }
        
        // 3. FILTRO DE DATA DE INÍCIO
        if (!empty($dataInicio)) {
            $filtroCurso[] = "(fa.inicio >= ? OR of.inicio >= ?)";
            $params[] = $dataInicio;
            $params[] = $dataInicio;
            $types .= 'ss';
        }

        // 4. FILTRO DE DATA DE FIM
        if (!empty($dataFim)) {
            $filtroCurso[] = "(fa.fim <= ? OR of.fim <= ?)";
            $params[] = $dataFim;
            $params[] = $dataFim;
            $types .= 'ss';
        }
        
        // Se houver qualquer filtro de curso/data, agrupa-os com AND
        if (!empty($filtroCurso)) {
            $where[] = "(" . implode(" AND ", $filtroCurso) . ")";
        }
        // --- FIM DA CORREÇÃO ---
        
        
        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }
        
        $sql .= " ORDER BY u.nome ASC";
        
        $stmt = $conn->prepare($sql);
        
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        $stmt->execute();
        $re = $stmt->get_result();
        
        return $re;
    }

    
    /**
     * FUNÇÃO SEGURA (Prepared Statements)
     */
    public function carregarUsuarioPorId($id)
    {
        require_once 'ConexaoBD.php';
        $con = new ConexaoBD();
        $conn = $con->conectar();
        
        $sql = "SELECT * FROM usuario WHERE idusuario = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $re = $stmt->get_result();
        $r = $re->fetch_object();
        
        if ($r != null) {
            $this->id = $r->idusuario;
            $this->nome = $r->nome;
            $this->email = $r->email;
            $this->cpf = $r->cpf;
            $this->dataNascimento = $r->dataNascimento;
            $this->senha = $r->senha;
            $stmt->close();
            $conn->close();
            return true;
        } else {
            $stmt->close();
            $conn->close();
            return false;
        }
    }
}
?>