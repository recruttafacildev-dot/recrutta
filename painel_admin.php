<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Inclui a conexão com o banco
include("db.php");

// Exibir erros em ambiente de desenvolvimento (remover em produção)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Painel Administrativo - RecrutaFácil</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/bootstrap-icons.css">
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

        <!-- Links restritos apenas para admin -->
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
          <li class="nav-item"><a class="nav-link" href="cadastro_vaga.php">Cadastro Vaga</a></li>
          <li class="nav-item"><a class="nav-link text-warning fw-bold active" href="painel_admin.php">⚙️ Painel Admin</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-5">
  <!-- Cabeçalho do Painel -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-primary mb-0">Gerenciar Vagas (Painel Admin)</h2>
    <a href="cadastro_vaga.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> Nova Vaga</a>
  </div>
  
  <!-- Filtro -->
  <form method="GET" class="row g-3 mb-4 p-3 bg-white rounded shadow-sm border">
    <div class="col-md-9">
      <label for="profissao" class="form-label">Filtrar por profissão ou CBO</label>
      <input type="text" name="profissao" id="profissao" class="form-control" placeholder="Ex: Desenvolvedor ou 3171-10">
    </div>
    <div class="col-md-3 d-flex align-items-end">
      <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Filtrar</button>
    </div>
  </form>
</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
