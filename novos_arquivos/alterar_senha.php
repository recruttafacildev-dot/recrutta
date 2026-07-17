<?php
session_start();

// 1. Correção: Verifica de forma segura se a sessão existe e se é admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include("db.php");

// Garante que o ID foi passado na URL para não quebrar o banco
if (!isset($_GET['id'])) {
    header("Location: listar_usuarios.php");
    exit();
}
$id = intval($_GET['id']); // intval previne injeção de SQL via URL

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $sql = "UPDATE usuarios SET senha=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $senha, $id);
    
    if ($stmt->execute()) {
        header("Location: listar_usuarios.php");
        exit(); // 2. Correção: Essencial para interromper o script após o redirecionamento
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Alterar Senha do Usuário - Painel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height: 100vh;">

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white text-center py-3">
          <h5 class="mb-0">🔐 Redefinir Senha do Usuário</h5>
        </div>
        <div class="card-body p-4">
          
          <form method="POST">
            <div class="mb-3">
              <label for="senha" class="form-label">Nova Senha para o ID: <?php echo $id; ?></label>
              <input type="password" name="senha" id="senha" class="form-control" required autofocus>
            </div>
            <div class="d-flex justify-content-between">
              <a href="listar_usuarios.php" class="btn btn-secondary">Cancelar</a>
              <button type="submit" class="btn btn-primary">Alterar Senha</button>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
