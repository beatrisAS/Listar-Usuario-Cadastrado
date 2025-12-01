<?php
class FormacaoAcad
{
    private $conn;

    // Construtor para iniciar a conexão
    public function __construct() {
        require_once 'ConexaoBD.php';
        $con = new ConexaoBD();
        try {
            $this->conn = $con->conectar();
        } catch (Exception $e) {
            // Em um app real, você trataria esse erro de forma mais elegante
            die("Erro de conexão: ". $e->getMessage());
        }
    }

    /**
     * Lista todas as formações de um usuário (usado no ADMVisualizarCadastro.php)
     */
    public function listaFormacoes($idusuario) {
        $sql = "SELECT * FROM formacaoacademica WHERE idusuario = ? ORDER BY inicio DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idusuario);
        $stmt->execute();
        $result = $stmt->get_result();
        // Não fechamos a conexão aqui, pois o ADMVisualizarCadastro.php precisa do $result
        return $result;
    }

    /**
     * Adiciona uma nova formação no banco (usado pelo script de popular)
     */
    public function adicionar($idusuario, $inicio, $fim, $descricao, $instituicao) {
        $sql = "INSERT INTO formacaoacademica (idusuario, inicio, fim, descricao, instituicao) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
             // Lidar com erro na preparação
             error_log("Erro ao preparar statement: " . $this->conn->error);
             return false;
        }
        
        $stmt->bind_param("issss", $idusuario, $inicio, $fim, $descricao, $instituicao);
        
        $success = $stmt->execute();
        if (!$success) {
            // Lidar com erro na execução
            error_log("Erro ao executar statement: " . $stmt->error);
        }
        $stmt->close();
        return $success;
    }

    // Destrutor para fechar a conexão
    public function __destruct() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
?>