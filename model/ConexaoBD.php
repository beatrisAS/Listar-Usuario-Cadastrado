<?php
class ConexaoBD
{
    private $serverName = "localhost";
    private $userName = "root";
    private $password = "12345"; 
    private $dbName = "projeto_final";

    public function conectar()
    {
        $conn = new mysqli($this->serverName, $this->userName, $this->password, $this->dbName);
        
        // CORREÇÃO:
        // Trocamos 'die()' por 'throw new Exception()'
        // Isso permite que a página que chamou a função capture o erro
        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }
        
        return $conn;
    }
}
?>