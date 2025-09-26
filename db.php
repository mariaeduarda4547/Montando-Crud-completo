<?php
// Configurações do MySQL (Padrão Laragon)
$host = "localhost";
$usuario = "root"; // ALtere se o seu Laragon usar outro usuário
$senha = "";       // ALtere se o seu Laragon usar outra senha
$banco = "agenda";

// Abre a conexão (abordagem mysqli orientada a objetos)
$conexao = new mysqli($host, $usuario, $senha, $banco);

// Define o charset
$conexao->set_charset("utf8mb4");

// Tratamento de erro claro
if ($conexao->connect_error) {
    die(" Falha na conexão com o banco de dados! Erro: " . $conexao->connect_error);
}
?>