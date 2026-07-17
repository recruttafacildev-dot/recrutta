<?php
session_start();

// Apenas contratante e admin podem acessar
if (!isset($_SESSION['usuario_logado']) || !in_array($_SESSION['tipo_usuario'], ['contratante','admin'])) {
    header("Location: ../login.php");
    exit();
}

include("../db.php");

// Consulta diferenciada por perfil
if ($_SESSION['tipo_usuario'] === 'contratante') {
    // Contratante vê apenas candidatos inscritos nas suas vagas
    $sql = "SELECT u.id, u.nome, u.email, u.tipo_usuario
            FROM usuarios u
            JOIN candidaturas c ON u.id = c.candidato_id
            JOIN vagas v ON c.vaga_id = v.id
            WHERE v.contratante_id = ?
            ORDER BY u.nome ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
} elseif ($_SESSION['tipo_usuario'] === 'admin') {
    // Admin vê todos os usuários
    $sql = "SELECT id, nome, email, tipo_usuario FROM usuarios ORDER BY nome ASC";
    $result = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Painel Corporativo - Listagem de Usuários</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap offline -->
  <link rel="stylesheet" href="/recrutamento/assets/css/bootstrap.min.css">
  <link rel="icon" href="/recrutamento/assets/img/recrutta_facil.png" type="image/png">
</head>
<body class="bg-light">

<!-- Navbar -->
<?php include("../includes/navbar.php"); ?>

<div class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-primary fw-bold mb-0">Painel Corporativo - Gestão de Usuários</h2>
    <span class="badge bg-dark px-3 py-2">Ambiente Restrito</span>
  </div>

  <!-- Tabela de Usuários -->
  <div class="table-responsive bg-white rounded shadow-sm border">
    <table class="table table-striped table-hover align-middle mb-0">
      <thead class="table-dark">
        <tr>
          <th class="ps-3">Nome</th>
          <th>Email</th>
          <th>Tipo de Usuário</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $tipo = ucfirst($row['tipo_usuario']); // Exibe 'Candidato', 'Contratante' ou 'Admin'

                echo "<tr>
                        <td class='ps-3 fw-semibold text-dark'>" . htmlspecialchars($row['nome']) . "</td>
                        <td>" . htmlspecialchars($row['email']) . "</td>
                        <td><span class='badge bg-info text-dark px-3 py-1.5'>" . $tipo . "</span></td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='3' class='text-center text-muted py-5'>Nenhum usuário localizado.</td></tr>";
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

<!-- Bootstrap offline -->
<script src="/recrutamento/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
