<?php 
include("db.php"); 

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Listagem de Vagas - RecrutaFácil</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap local ou CDN -->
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
        <li class="nav-item"><a class="nav-link active" href="listar_vagas.php">Vagas</a></li>
        <li class="nav-item"><a class="nav-link" href="cadastro_vaga.php">Cadastro Vaga</a></li>
        <li class="nav-item"><a class="nav-link text-warning fw-bold" href="painel_admin.php">⚙️ Painel Admin</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-5">
  <h2 class="text-primary mb-4">Vagas Disponíveis</h2>
  
  <!-- Filtro -->
  <form method="GET" class="row g-3 mb-4 p-3 bg-white rounded shadow-sm border">
    <div class="col-md-9">
      <label for="profissao" class="form-label">Filtrar por profissão ou CBO</label>
      <input type="text" name="profissao" id="profissao" class="form-control" 
             placeholder="Ex: Desenvolvedor ou 3171-10" 
             value="<?php echo isset($_GET['profissao']) ? htmlspecialchars($_GET['profissao']) : ''; ?>">
      <div class="form-text">
        Consulte a lista oficial de profissões no 
        <a href="https://www.gov.br/trabalho/pt-br/assuntos/cbo" target="_blank">site do CBO</a>.
      </div>
    </div>
    <div class="col-md-3 d-flex align-items-end">
  <button type="submit" class="btn btn-primary me-2 flex-fill">Filtrar</button>
  <a href="listar_vagas.php" class="btn btn-secondary flex-fill">Limpar</a>
</div>


  </form>

  <!-- Tabela -->
  <div class="table-responsive bg-white rounded shadow-sm border">
    <table class="table table-striped table-hover align-middle">
      <thead class="table-dark">
        <tr>
          <th>Profissão</th>
          <th>Experiência</th>
          <th>Conceito</th>
          <th>PCD</th>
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
                $conceito = $row['conceito'] ?: ($exp >= 10 ? "A" : ($exp >= 5 ? "B" : "C"));
                $badgeClass = $conceito === "A" ? "bg-success" : ($conceito === "B" ? "bg-warning text-dark" : "bg-secondary");
                $pcdStatus = (!empty($row['pcd']) && $row['pcd'] != 0);
                $expTexto = $exp > 0 ? $exp . " anos" : "Não especificado";

                echo "<tr>
                        <td>" . htmlspecialchars($row['profissao']) . "</td>
                        <td>" . $expTexto . "</td>
                        <td><span class='badge {$badgeClass}'>{$conceito}</span></td>
                        <td>" . ($pcdStatus ? "<span class='badge bg-info text-dark'>Sim</span>" : "Não") . "</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4' class='text-center text-muted py-4'>Nenhuma vaga encontrada.</td></tr>";
        }

        if (isset($stmt)) $stmt->close();
        ?>
      </tbody>
    </table>
  </div>
</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>

