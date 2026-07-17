<?php
session_start();
include("db.php");

// Verifica se é admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$sql = "SELECT id, nome, email, role, created_at FROM usuarios";
$result = $conn->query($sql);

// Mensagem de sucesso ao excluir/editar
$sucesso = isset($_GET['sucesso']) ? intval($_GET['sucesso']) : 0;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Listar Usuários - Recrutta Fácil</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="assets/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
</head>
<body class="bg-light d-flex flex-column" style="min-height: 100vh;">

<!-- Navbar -->
<?php include("includes/navbar.php"); ?>


<!-- Conteúdo -->
<div class="container my-5 flex-grow-1">
  <h3 class="text-primary mb-4">Usuários cadastrados</h3>

  <?php if($sucesso == 1): ?>
    <div class="alert alert-success">✅ Operação realizada com sucesso!</div>
  <?php endif; ?>

  <table class="table table-striped table-hover shadow-sm">
    <thead class="table-primary">
      <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Email</th>
        <th>Role</th>
        <th>Criado em</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['id']) ?></td>
        <td><?= htmlspecialchars($row['nome']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['role']) ?></td>
        <td><?= htmlspecialchars($row['created_at']) ?></td>
        <td>
          <a href="editar_usuario.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
          <a href="deletar_usuario.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza que deseja excluir este usuário?')">Excluir</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<!-- Rodapé -->
<footer class="bg-primary text-white text-center py-3 mt-auto shadow-sm">
  <p class="mb-1">© 2026 Recrutta Fácil - Todos os direitos reservados</p>
</footer>

<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
