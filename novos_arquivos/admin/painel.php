<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

include("../db.php");

// Exibir erros em ambiente de desenvolvimento (remover em produção)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// AUTOGERENCIAMENTO: Deleta candidatos com mais de 90 dias
$sql_auto_clean = "DELETE FROM candidatos WHERE created_at < NOW() - INTERVAL 3 MONTH";
$conn->query($sql_auto_clean);

// Processa cadastro de vaga
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['profissao'])) {
    $profissao   = $conn->real_escape_string($_POST['profissao']);
    $experiencia = intval($_POST['experiencia']);
    $cbo         = $conn->real_escape_string($_POST['cbo']);
    $pcd         = isset($_POST['pcd']) ? 1 : 0;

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
  <title>Painel Administrativo - Recrutta Fácil</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="/recrutamento/assets/css/bootstrap.min.css" rel="stylesheet">
  <link href="/recrutamento/assets/css/bootstrap-icons.css" rel="stylesheet">
  <link rel="icon" href="recrutamento/assets/img/favicon.ico" type="image/x-icon">
</head>
<body class="bg-light">

<!-- Navbar -->
<?php include("../includes/navbar.php"); ?>


<div class="container my-5">
  <h2 class="text-primary mb-4">Painel Administrativo</h2>
  <?php if (isset($mensagem)) echo $mensagem; ?>

  <!-- Abas -->
  <ul class="nav nav-tabs" id="adminTabs">
    <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#cadastrar">Cadastrar Vaga</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#candidatos">Gerenciar Candidatos</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#config">Configurações</a></li>
  </ul>

  <div class="tab-content mt-3">
    <!-- Aba Cadastro de Vaga -->
    <div class="tab-pane fade show active" id="cadastrar">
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

    <!-- Aba Gerenciar Candidatos -->
    <div class="tab-pane fade" id="candidatos">
      <h2 class="text-dark mb-4">Gerenciar Candidatos</h2>
      <div class="table-responsive bg-white rounded shadow-sm border">
        <table class="table table-striped table-hover mb-0">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Nome</th>
              <th>CPF</th>
              <th>Profissão</th>
              <th>Data Cadastro</th>
              <th class="text-center">Ações</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $sql = "SELECT id, nome, cpf, profissao, created_at FROM candidatos ORDER BY id DESC";
              $result = $conn->query($sql);
              if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                  $data_cadastro = date('d/m/Y', strtotime($row['created_at']));
                  echo "<tr>
                          <td>{$row['id']}</td>
                          <td>".htmlspecialchars($row['nome'])."</td>
                          <td>".htmlspecialchars($row['cpf'])."</td>
                          <td>".htmlspecialchars($row['profissao'])."</td>
                          <td>{$data_cadastro}</td>
                          <td class='text-center'>
                            <a href='deletar_candidato.php?id={$row['id']}' 
                               class='btn btn-danger btn-sm fw-bold'
                               onclick=\"return confirm('Tem certeza que deseja deletar o candidato ".htmlspecialchars($row['nome'])."?');\">
                               🗑️ Excluir
                            </a>
                          </td>
                        </tr>";
                }
              } else {
                echo "<tr><td colspan='6' class='text-center text-muted py-4'>Nenhum candidato cadastrado.</td></tr>";
              }
            ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Aba Configurações -->
    <div class="tab-pane fade" id="config">
      <h2 class="text-dark mb-4">Configurações</h2>
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h5 class="mb-3">Trocar senha do administrador</h5>
          <form method="POST" action="alterar_senha_admin.php">
            <div class="mb-3 position-relative">
              <label for="nova_senha" class="form-label">Nova senha</label>
              <input type="password" name="nova_senha" id="nova_senha" class="form-control" required>
                          </div>
            <div class="mb-3">
              <label for="confirmar_senha" class="form-label">Confirmar nova senha</label>
              <input type="password" name="confirmar_senha" id="confirmar_senha" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-warning w-100">Alterar Senha</button>
          </form>
        </div>
      </div>
    </div>
  </div> <!-- fim tab-content -->
</div> <!-- fim container -->

<footer class="bg-primary text-white text-center py-4 mt-5 shadow-sm">
  <p class="mb-1">© 2026 Recrutta Fácil - Todos os direitos reservados</p>
  <small>Desenvolvido com 
    <a href="https://getbootstrap.com/" target="_blank" class="text-warning fw-bold">Bootstrap</a>
  </small>
</footer>

<script src="recrutamento/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>

