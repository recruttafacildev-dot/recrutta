<?php
// 1. Inicia a sessão antes de qualquer saída de dados
session_start();

// 2. Verifica se o usuário tem a permissão de administrador necessária
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 3. Inclui a conexão com o banco de dados após validar o acesso
include("db.php");

// Ativa exibição de erros (apenas em desenvolvimento)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $profissao   = $conn->real_escape_string($_POST['profissao']);
    $experiencia = intval($_POST['experiencia']);
    $cbo         = $conn->real_escape_string($_POST['cbo']);
    $pcd         = isset($_POST['pcd']) ? 1 : 0;

    // Define conceito automaticamente
    if ($experiencia >= 10) {
        $conceito = 'A';
    } elseif ($experiencia >= 5) {
        $conceito = 'B';
    } else {
        $conceito = 'C';
    }

    $sql = "INSERT INTO vagas (profissao, experiencia, conceito, pcd, cbo) 
            VALUES ('$profissao', $experiencia, '$conceito', $pcd, '$cbo')";

    if ($conn->query($sql) === TRUE) {
        $mensagem = "<div class='alert alert-success'>✅ Vaga cadastrada com sucesso! Conceito atribuído: <strong>$conceito</strong></div>";
    } else {
        $mensagem = "<div class='alert alert-danger'>❌ Erro: " . $conn->error . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastrar Vaga - RecrutaFácil</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap local ou CDN -->
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">🚀 RecrutaFácil</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menuNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Início</a></li>
        <li class="nav-item"><a class="nav-link" href="cadastro_candidato.php">Cadastro</a></li>
        <li class="nav-item"><a class="nav-link" href="listar_vagas.php">Vagas</a></li>
        <li class="nav-item"><a class="nav-link active" href="cadastro_vaga.php">Cadastro Vaga</a></li>
        <li class="nav-item"><a class="nav-link text-warning fw-bold" href="painel_admin.php">⚙️ Painel Admin</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Conteúdo -->
<div class="container mt-5">
  <h2 class="text-primary mb-4">Cadastrar Nova Vaga</h2>

  <?php if (isset($mensagem)) echo $mensagem; ?>

  <div class="card shadow-sm border-0">
    <div class="card-body">
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Profissão *</label>
          <input type="text" name="profissao" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Experiência (anos)</label>
          <input type="number" name="experiencia" class="form-control" min="0" required>
          <div class="form-text">O conceito será atribuído automaticamente.</div>
        </div>

        <div class="mb-3">
          <label class="form-label">CBO</label>
          <input type="text" name="cbo" class="form-control" placeholder="Ex: 3171-10">
          <div class="form-text">
            Consulte códigos oficiais no 
            <a href="https://www.gov.br" target="_blank">site do CBO</a>.
          </div>
        </div>

        <div class="form-check mb-3">
          <input type="checkbox" name="pcd" class="form-check-input" id="pcdCheck">
          <label class="form-check-label" for="pcdCheck">Vaga destinada a PCD</label>
        </div>

        <button type="submit" class="btn btn-primary w-100">Cadastrar Vaga</button>
      </form>
    </div>
  </div>
</div>

<!-- Rodapé -->
<footer class="bg-primary text-white text-center py-4 mt-5 shadow-sm">
  <p class="mb-1">© 2026 🚀 RecrutaFácil - Todos os direitos reservados</p>
  <small>Desenvolvido com <a href="https://getbootstrap.com" target="_blank" class="text-warning fw-bold">Bootstrap</a></small>
</footer>

<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
