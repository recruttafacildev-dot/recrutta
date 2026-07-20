<?php
session_start();
include("db.php");

<<<<<<< HEAD
// Ativa exibição de erros para diagnóstico rápido offline
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
=======
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    echo password_hash("minhasenha123", PASSWORD_DEFAULT);
>>>>>>> f77853690fc431b619f7b714316b226df6bc3306

    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($senha, $user['senha'])) {
<<<<<<< HEAD
            
            // GRAVA AS SESSÕES EXATAS QUE A NAVBAR PRECISA LER
            $_SESSION['usuario_id']   = $user['id'];
            $_SESSION['usuario_nome'] = $user['nome'];
            $_SESSION['usuario_role'] = $user['role']; // 'candidato', 'contratante' ou 'admin'

            // REDIRECIONAMENTO INTELIGENTE PARA AS NOVAS PASTAS
            if ($user['role'] === 'admin') {
                header("Location: painel_admin.php");
            } elseif ($user['role'] === 'contratante') {
                header("Location: contratante/dashboard.php");
            } else {
                header("Location: candidato/dashboard.php");
=======
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header("Location: painel_admin.php");
            } else {
                header("Location: index.php");
>>>>>>> f77853690fc431b619f7b714316b226df6bc3306
            }
            exit();
        } else {
            $erro = "Senha incorreta.";
        }
    } else {
        $erro = "Usuário não encontrado.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
<<<<<<< HEAD
  <title>Login - Recrutta Fácil</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Chamada Absoluta Offline Corrigida do Bootstrap -->
  <link href="/recrutamento/assets/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" href="/recrutamento/assets/img/recrutta_facil.png" type="image/png">
</head>
<body class="bg-light d-flex flex-column" style="min-height: 100vh;">

<!-- Componente Central da Navbar Unificada -->
<?php include("includes/navbar.php"); ?>

<!-- Conteúdo -->
<div class="container my-5 flex-grow-1">
  <div class="row justify-content-center align-items-center mt-4">
    <div class="col-md-5">
      <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-dark text-white text-center py-3 rounded-top-3">
          <h4 class="mb-0 fw-bold">🔐 Acesso ao Sistema</h4>
        </div>
        <div class="card-body p-4 p-md-5">
          <?php if (!empty($erro)): ?>
            <div class="alert alert-danger shadow-sm small"><?php echo htmlspecialchars($erro); ?></div>
          <?php endif; ?>
          
          <form method="POST" action="">
            <div class="mb-3">
              <label for="email" class="form-label small fw-semibold">E-mail Cadastrado</label>
              <input type="email" name="email" class="form-control" placeholder="exemplo@email.com" required autofocus>
            </div>
            <div class="mb-4">
              <label for="senha" class="form-label small fw-semibold">Sua Senha</label>
              <input type="password" name="senha" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm">Entrar no Painel</button>
          </form>
          
          <p class="text-center mt-4 mb-0">
            <a href="index.php" class="text-secondary small text-decoration-none">← Voltar para a página inicial</a>
          </p>
=======
  <title>Login Admin</title>
  <link href="assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card shadow">
        <div class="card-header text-center">
          <h4>Login Administrador</h4>
        </div>
        <div class="card-body">
          <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($erro); ?></div>
          <?php endif; ?>
          <form method="POST">
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
              <label for="senha" class="form-label">Senha</label>
              <input type="password" name="senha" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Entrar</button>
          </form>
>>>>>>> f77853690fc431b619f7b714316b226df6bc3306
        </div>
      </div>
    </div>
  </div>
</div>

<<<<<<< HEAD
<!-- Rodapé -->
<footer class="bg-primary text-white text-center py-4 mt-5 shadow-sm">
  <p class="mb-1">© 2026 Recrutta Fácil - Todos os direitos reservados</p>
  <small>Desenvolvido com <a href="https://getbootstrap.com" target="_blank" class="text-warning fw-bold">Bootstrap</a></small>
</footer>


<!-- Script Absoluto Offline Corrigido do Bootstrap -->
<script src="/recrutamento/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
=======
<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>

>>>>>>> f77853690fc431b619f7b714316b226df6bc3306
