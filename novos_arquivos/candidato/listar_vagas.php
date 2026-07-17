<?php
// Inicia a sessão
session_start();

// Controle de acesso: apenas candidatos podem entrar aqui
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'candidato') {
    header("Location: ../login.php");
    exit();
}

// Conexão centralizada com o banco
include("../db.php");

// Captura filtro de profissão/CBO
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
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Painel do Candidato - Vagas Disponíveis</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap -->
  <link rel="stylesheet" href="/recrutamento/assets/css/bootstrap.min.css">
  <link rel="icon" href="/recrutamento/assets/img/recrutta_facil.png" type="image/png">
</head>
<body class="bg-light">

<!-- Navbar -->
<?php include("../includes/navbar.php"); ?>

<div class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-primary fw-bold mb-0">Painel do Candidato - Vagas Disponíveis</h2>
    <span class="badge bg-dark px-3 py-2">Ambiente do Candidato</span>
  </div>

  <!-- Formulário de Filtro -->
  <form method="GET" class="row g-3 mb-4 p-3 bg-white rounded shadow-sm border">
    <div class="col-md-9">
      <label for="profissao" class="form-label small fw-semibold">Filtrar por profissão ou CBO</label>
      <input type="text" name="profissao" id="profissao" class="form-control" 
             placeholder="Ex: Desenvolvedor ou 3171-10" 
             value="<?php echo isset($_GET['profissao']) ? htmlspecialchars($_GET['profissao']) : ''; ?>">
    </div>
    <div class="col-md-3 d-flex align-items-end">
      <button type="submit" class="btn btn-primary me-2 flex-fill fw-bold">Filtrar</button>
      <a href="listar_vagas.php" class="btn btn-secondary flex-fill small">Limpar</a>
    </div>
  </form>

  <!-- Tabela de Vagas -->
  <div class="table-responsive bg-white rounded shadow-sm border">
    <table class="table table-striped table-hover align-middle mb-0">
      <thead class="table-dark">
        <tr>
          <th class="ps-3">Profissão / Cargo</th>
          <th>Experiência Requerida</th>
          <th class="pe-3">Vaga PCD</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $exp = intval($row['experiencia'] ?? 0);
                $expTexto = $exp > 0 ? $exp . " anos" : "Não especificado";
                $pcdStatus = (!empty($row['pcd']) && $row['pcd'] != 0);

                echo "<tr>
                        <td class='ps-3 fw-semibold text-dark'>" . htmlspecialchars($row['profissao']) . "</td>
                        <td>" . $expTexto . "</td>
                        <td class='pe-3'>" . ($pcdStatus ? "<span class='badge bg-info text-dark px-2.5 py-1.5'>Sim</span>" : "Não") . "</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='3' class='text-center text-muted py-5'>Nenhuma vaga localizada em nosso banco MariaDB.</td></tr>";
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

<script src="/recrutamento/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
