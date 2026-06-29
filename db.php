<?php
// Configurações de conexão
$host = "localhost";
$user = "recrutafacil_user";   // Usuário específico do sistema
$pass = "rhsolucoes";        // Senha definida para esse usuário
$db   = "recrutamento";

// Conexão com o banco
$conn = new mysqli($host, $user, $pass, $db);

// Verifica falha
if ($conn->connect_error) {
    // Mensagem amigável + log interno
    error_log("Erro na conexão: " . $conn->connect_error);
    die("<div class='alert alert-danger text-center'>⚠️ Não foi possível conectar ao banco de dados. Tente novamente mais tarde.</div>");
}

// Charset para acentos e caracteres especiais
$conn->set_charset("utf8mb4");
?>

