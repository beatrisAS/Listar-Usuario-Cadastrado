<?php
class OutrasFormacoes
{
    private $conn;

    // Construtor para iniciar a conexão
    public function __construct() {
        require_once 'ConexaoBD.php';
        $con = new ConexaoBD();
        try {
            $this->conn = $con->conectar();
        } catch (Exception $e) {
            die("Erro de conexão: " . $e->getMessage());
        }
    }

    /**
     * Lista todas as formações de um usuário específico.
     * @param int $idusuario O ID do usuário.
     * @return array Um array de formações.
     */
    public function listarPorUsuario($idusuario) {
        $sql = "SELECT * FROM outrasformacoes WHERE idusuario = ? ORDER BY inicio DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idusuario);
        $stmt->execute();
        $result = $stmt->get_result();
        $formacoes = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $formacoes;
    }

    /**
     * Busca os dados de UMA formação específica pelo seu ID.
     * @param int $idFormacao O ID da formação.
     * @return array|null Os dados da formação ou null.
     */
    public function buscarPorId($idFormacao) {
        $sql = "SELECT * FROM outrasformacoes WHERE idoutrasformacoes = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idFormacao);
        $stmt->execute();
        $result = $stmt->get_result();
        $formacao = $result->fetch_assoc();
        $stmt->close();
        return $formacao;
    }

    /**
     * Adiciona uma nova formação no banco.
     * @param int $idusuario
     * @param string $inicio
     * @param string $fim
     * @param string $descricao
     * @param string $instituicao
     * @return int|bool O ID da nova linha ou false em caso de falha.
     */
    public function adicionar($idusuario, $inicio, $fim, $descricao, $instituicao) {
        $sql = "INSERT INTO outrasformacoes (idusuario, inicio, fim, descricao, instituicao) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("issss", $idusuario, $inicio, $fim, $descricao, $instituicao);
        
        if ($stmt->execute()) {
            $newId = $stmt->insert_id;
            $stmt->close();
            return $newId;
        } else {
            $stmt->close();
            return false;
        }
    }

    /**
     * Atualiza uma formação existente no banco.
     * @param int $idFormacao O ID da formação a ser atualizada.
     * @param string $inicio
     * @param string $fim
     * @param string $descricao
     * @param string $instituicao
     * @return bool True se sucesso, false se falha.
     */
    public function editar($idFormacao, $inicio, $fim, $descricao, $instituicao) {
        $sql = "UPDATE outrasformacoes SET inicio = ?, fim = ?, descricao = ?, instituicao = ? WHERE idoutrasformacoes = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssi", $inicio, $fim, $descricao, $instituicao, $idFormacao);
        
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    /**
     * Exclui uma formação do banco.
     * @param int $idFormacao O ID da formação a ser excluída.
     * @return bool True se sucesso, false se falha.
     */
    public function excluir($idFormacao) {
        $sql = "DELETE FROM outrasformacoes WHERE idoutrasformacoes = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idFormacao);
        
        $success = $stmt->execute();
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