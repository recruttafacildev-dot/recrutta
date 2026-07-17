<?php 
// 1. Abre a sessão e faz a conexão centralizada na linha 1 absoluta do arquivo
session_start();

// REGRA DA ADVOGADA: Bloqueia candidatos ou acessos não autenticados
// Ajuste os nomes das chaves de sessão conforme o seu sistema de login
if (!isset($_SESSION['usuario_logado']) || !in_array($_SESSION['tipo_usuario'], ['contratante', 'admin'])) {
    // Redireciona para o login geral na raiz se tentar acessar direto pela URL
    header("Location: ../login.php");
    exit();
}

// Como este arquivo agora está na pasta 'contratante', usamos '../' para buscar o banco na raiz
include("../db.php"); 

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Painel do Contratante - Listagem de Vagas</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Suas chamadas absolutas com '/' continuam funcionando perfeitamente de qualquer pasta -->
  <link rel="stylesheet" href="/recrutamento/assets/css/bootstrap.min.css">
  <link rel="icon" href="/recrutamento/assets/img/recrutta_facil.png" type="image/png">
</head>
<body class="bg-light">

<!-- Componente da Navbar voltando uma pasta para achar o includes -->
<?php include("../includes/navbar.php"); ?>

<div class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-primary fw-bold mb-0">Painel Corporativo - Gerenciamento de Vagas</h2>
    <span class="badge bg-dark px-3 py-2">Ambiente Restrito</span>
  </div>
  
  <!-- Formulário de Filtro de Vagas -->
  <form method="GET" class="row g-3 mb-4 p-3 bg-white rounded shadow-sm border">
    <div class="col-md-9">
      <label for="profissao" class="form-label small fw-semibold">Filtrar por profissão ou CBO</label>
      <input type="text" name="profissao" id="profissao" class="form-control" 
             placeholder="Ex: Desenvolvedor ou 3171-10" 
             value="<?php echo isset($_GET['profissao']) ? htmlspecialchars($_GET['profissao']) : ''; ?>">
      <div class="form-text text-muted">
        Consulte a lista oficial de profissões no <a href="https://www.salario.com.br/ocupacao/cargos/" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-bold">Portal Salário (CBO) <i class="fa-solid fa-arrow-up-right-from-square small"></i></a>.
      </div>
    </div>
    <div class="col-md-3 d-flex align-items-end">
      <button type="submit" class="btn btn-primary me-2 flex-fill fw-bold">Filtrar</button>
      <!-- Ajustado o link para limpar o filtro mantendo o usuário na pasta correta -->
      <a href="listar_vagas.php" class="btn btn-secondary flex-fill small">Limpar</a>
    </div>
  </form>

 
<!-- Tabela de Resultados -->
<div class="table-responsive bg-white rounded shadow-sm border">
  <table class="table table-striped table-hover align-middle mb-0">
    <thead class="table-dark">
      <tr>
        <th class="ps-3">Profissão / Cargo</th>
        <th>Experiência Requerida</th>
        <?php if (in_array($_SESSION['tipo_usuario'], ['contratante', 'admin'])): ?>
          <th>Conceito Tempo</th>
        <?php endif; ?>
        <th class="pe-3">Vaga PCD</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $filtro = isset($_GET['profissao']) ? trim($_GET['profissao']) : '';

      if ($filtro !== '') {
          $sql = "SELECT * FROM vagas WHERE profissao LIKE ? OR cbo LIKE ? ORDER BY profissao ASC";
          $stmt = $conn->prepare($sql);
          $pesquisa = "%$filtro%";
          $stmt->bind_param("ss", $pesquisa, $pesquisa);
          $stmt->execute();
          $result = $stmt->get_result();
      } else {
          $sql = "SELECT * FROM vagas ORDER BY profissao ASC";
          $result = $conn->query($sql);
      }

      if ($result && $result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {
              $exp = intval($row['experiencia'] ?? 0);
              $conceito = (!empty($row['conceito'])) ? $row['conceito'] : ($exp >= 10 ? "A" : ($exp >= 5 ? "B" : "C"));
              $badgeClass = $conceito === "A" ? "bg-success" : ($conceito === "B" ? "bg-warning text-dark" : "bg-secondary");
              $pcdStatus = (!empty($row['pcd']) && $row['pcd'] != 0);
              $expTexto = $exp > 0 ? $exp . " anos" : "Não especificado";

              echo "<tr>
                      <td class='ps-3 fw-semibold text-dark'>" . htmlspecialchars($row['profissao']) . "</td>
                      <td>" . $expTexto . "</td>";

              // Só mostra o conceito se for admin ou contratante
              if (in_array($_SESSION['tipo_usuario'], ['contratante', 'admin'])) {
                  echo "<td><span class='badge {$badgeClass} px-3 py-1.5 fs-6'>Conceito {$conceito}</span></td>";
              }

              echo "<td class='pe-3'>" . ($pcdStatus ? "<span class='badge bg-info text-dark px-2.5 py-1.5'>Sim</span>" : "Não") . "</td>
                    </tr>";
          }
      } else {
          echo "<tr><td colspan='4' class='text-center text-muted py-5'>Nenhuma vaga localizada em nosso banco MariaDB.</td></tr>";
      }

      if (isset($stmt)) $stmt->close();
      ?>
    </tbody>
  </table>
</div>

</div>

<!-- Rodapé -->
<footer class="bg-primary text-white text-center py-4 mt-5 shadow-sm">
  <p class="mb-1">© 2026 Recrutta Fácil - Todos os direitos reservados</p>
  <small>Desenvolvido com <a href="https://getbootstrap.com" target="_blank" class="text-warning fw-bold">Bootstrap</a></small>
</footer>

<!-- Script Absoluto Offline Corrigido do Bootstrap -->
<script src="/recrutamento/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
