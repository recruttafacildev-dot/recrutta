<?php
// Configurações de conexão
$host = "localhost";
<<<<<<< HEAD
$user = "recruttafacil_user";   // Usuário atualizado
$pass = "nutrinubia";           // Senha definida
$db   = "recrutamento";         // Nome do banco
=======
$user = "recrutafacil_user";   // Usuário específico do sistema
$pass = "rhsolucoes";        // Senha definida para esse usuário
$db   = "recrutamento";
>>>>>>> f77853690fc431b619f7b714316b226df6bc3306

// Conexão com o banco
$conn = new mysqli($host, $user, $pass, $db);

// Verifica falha
if ($conn->connect_error) {
<<<<<<< HEAD
=======
    // Mensagem amigável + log interno
>>>>>>> f77853690fc431b619f7b714316b226df6bc3306
    error_log("Erro na conexão: " . $conn->connect_error);
    die("<div class='alert alert-danger text-center'>⚠️ Não foi possível conectar ao banco de dados. Tente novamente mais tarde.</div>");
}

// Charset para acentos e caracteres especiais
$conn->set_charset("utf8mb4");
?>
<<<<<<< HEAD
=======

>>>>>>> f77853690fc431b619f7b714316b226df6bc3306
