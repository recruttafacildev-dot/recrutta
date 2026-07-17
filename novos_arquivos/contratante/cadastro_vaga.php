<?php 
session_start();

// Verifica se é admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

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

    $stmt = $conn->prepare("INSERT INTO vagas (profissao, experiencia, conceito, pcd, cbo) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sisis", $profissao, $experiencia, $conceito, $pcd, $cbo);

    if ($stmt->execute()) {
        $mensagem = "<div class='alert alert-success'>✅ Vaga cadastrada com sucesso! Conceito atribuído: <strong>$conceito</strong></div>";
    } else {
        $mensagem = "<div class='alert alert-danger'>❌ Erro: " . $conn->error . "</div>";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastrar Vaga - Recrutta Fácil</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
</head>
<body class="bg-light">

<?php include("includes/navbar.php"); ?>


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
  <p class="mb-1">© 2026 Recrutta Fácil - Todos os direitos reservados</p>
  <small>Desenvolvido com <a href="https://getbootstrap.com" target="_blank" class="text-warning fw-bold">Bootstrap</a></small>
</footer>

<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
