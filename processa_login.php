<?php
session_start();
<<<<<<< HEAD
include("../db.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
=======
include("db.php"); // conexão com MariaDB

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
>>>>>>> f77853690fc431b619f7b714316b226df6bc3306
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($senha, $user['senha'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
<<<<<<< HEAD
                header("Location: ../admin/painel.php");
            } elseif ($user['role'] === 'candidato') {
                header("Location: ../candidato/dashboard.php");
            } elseif ($user['role'] === 'contratante') {
                header("Location: ../contratante/dashboard.php");
            } else {
                header("Location: ../index.php");
            }
            exit();
        } else {
            $erro = "Senha incorreta.";
        }
    } else {
        $erro = "Usuário não encontrado.";
=======
                header("Location: admin/painel_admin.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            echo "Senha incorreta.";
        }
    } else {
        echo "Usuário não encontrado.";
>>>>>>> f77853690fc431b619f7b714316b226df6bc3306
    }
}
?>

<<<<<<< HEAD
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Login - Recrutta Fácil</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="assets/css/bootstrap.min.css" rel="stylesheet">
  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
</head>
<body class="bg-light d-flex flex-column" style="min-height: 100vh;">

<!-- Navbar -->
<?php include("includes/navbar.php"); ?>


<!-- Conteúdo -->
<div class="container my-5 flex-grow-1">
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white text-center">
          <h4 class="mb-0">🔐 Login</h4>
        </div>
        <div class="card-body">
          <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($erro); ?></div>
          <?php endif; ?>
          <form method="POST">
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required autofocus>
            </div>
            <div class="mb-3">
              <label for="senha" class="form-label">Senha</label>
              <input type="password" name="senha" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Entrar</button>
          </form>
          <p class="text-center mt-3">
            <a href="index.php" class="text-primary fw-bold">Voltar para a página inicial</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Rodapé -->
<footer class="bg-primary text-white text-center py-3 mt-auto shadow-sm">
  <p class="mb-1">© 2026 Recrutta Fácil - Todos os direitos reservados</p>
</footer>

<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
=======
>>>>>>> f77853690fc431b619f7b714316b226df6bc3306
