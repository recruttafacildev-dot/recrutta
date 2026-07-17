<?php
session_start();
include("../db.php");

// Verifica se é admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nova_senha = $_POST['nova_senha'];
    $confirmar_senha = $_POST['confirmar_senha'];

    if ($nova_senha !== $confirmar_senha) {
        $erro = "As senhas não coincidem!";
    } else {
        $hash = password_hash($nova_senha, PASSWORD_DEFAULT);

        $sql = "UPDATE usuarios SET senha=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $hash, $_SESSION['user_id']);

        if ($stmt->execute()) {
            $sucesso = "Senha atualizada com sucesso!";
        } else {
            $erro = "Erro ao atualizar senha.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Redefinir Senha - Capta+</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="recrutamento/assets/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" href="recrutamento/assets/img/favicon.ico" type="image/x-icon">
</head>
<body class="bg-light d-flex flex-column" style="min-height: 100vh;">

<!-- Navbar -->
<nav class="navbar navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">
      <img src="assets/img/recrutta_facil.png" alt="Recrutta Fácil" height="85">
    </a>
    <span class="text-white fw-bold">Painel Admin</span>
  </div>
</nav>

<!-- Conteúdo -->
<div class="container flex-grow-1 d-flex align-items-center">
  <div class="row justify-content-center w-100">
    <div class="col-md-5">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white text-center py-3">
          <h5 class="mb-0">🔐 Redefinir Senha</h5>
        </div>
        <div class="card-body p-4">
          <?php if(isset($erro)) echo "<div class='alert alert-danger'>$erro</div>"; ?>
          <?php if(isset($sucesso)) echo "<div class='alert alert-success'>$sucesso</div>"; ?>

          <form method="POST">
            <div class="mb-3">
              <label for="nova_senha" class="form-label">Nova Senha</label>
              <input type="password" name="nova_senha" id="nova_senha" class="form-control" required>
            </div>
            <div class="mb-3">
              <label for="confirmar_senha" class="form-label">Confirmar Senha</label>
              <input type="password" name="confirmar_senha" id="confirmar_senha" class="form-control" required>
            </div>
            <div class="d-flex justify-content-between">
              <a href="painel_admin.php" class="btn btn-secondary">Cancelar</a>
              <button type="submit" class="btn btn-primary">Atualizar Senha</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Rodapé -->
<footer class="bg-primary text-white text-center py-3 mt-auto shadow-sm">
  <p class="mb-1">© 2026 Recrutta Fácil - Todos os direitos reservados</p>
</footer>

<script src="recrutamento/js/bootstrap.bundle.min.js"></script>
</body>
</html>
