<?php
include("db.php");

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$id_candidato = isset($_GET['id']) ? intval($_GET['id']) : 0;
$profissao = isset($_GET['profissao']) ? htmlspecialchars($_GET['profissao']) : '';

$nome_candidato = "Candidato";
if ($id_candidato > 0) {
<<<<<<< HEAD
    $stmt = $conn->prepare("SELECT nome FROM candidatos WHERE id = ?");
    $stmt->bind_param("i", $id_candidato);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $row = $result->fetch_assoc()) {
        $nome_candidato = $row['nome'];
    }
    $stmt->close();
=======
    $result = $conn->query("SELECT nome FROM candidatos WHERE id = $id_candidato");
    if ($result && $row = $result->fetch_assoc()) {
        $nome_candidato = $row['nome'];
    }
>>>>>>> f77853690fc431b619f7b714316b226df6bc3306
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
<<<<<<< HEAD
  <title>Checkout de Pagamento - Recrutta Fácil</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/bootstrap-icons.css">
  <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
</head>
<body class="bg-light">

<?php include("includes/navbar.php"); ?>

=======
  <title>Checkout de Pagamento - RecrutaFácil</title>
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
    <span class="navbar-text text-white">
      Olá, <strong><?php echo htmlspecialchars($nome_candidato); ?></strong>
    </span>
  </div>
</nav>
>>>>>>> f77853690fc431b619f7b714316b226df6bc3306

<div class="container my-5">
  <div class="card shadow-sm border-0">
    <div class="card-body">
      <div class="text-center mb-4">
        <span class="badge bg-warning text-dark mb-2 fw-bold">ETAPA FINAL DO CADASTRO</span>
        <h2 class="text-primary fw-bold">Checkout de Pagamento</h2>
        <p class="text-muted">Ative o seu perfil para visualizar as vagas de <strong><?php echo $profissao; ?></strong></p>
      </div>

      <!-- Resumo do Valor -->
      <div class="p-3 bg-light rounded border mb-4 d-flex justify-content-between align-items-center">
        <div>
          <span class="fw-bold d-block">Taxa de Inscrição Única</span>
          <small class="text-muted">Acesso ilimitado por 3 meses</small>
        </div>
        <div class="text-end">
          <span class="fs-3 fw-bold text-success">R$ 4,99</span>
        </div>
      </div>

      <!-- Abas de Pagamento -->
      <ul class="nav nav-pills mb-3" id="paymentTabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="pix-tab" data-bs-toggle="pill" data-bs-target="#pix" type="button">⚡ Pix</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="card-tab" data-bs-toggle="pill" data-bs-target="#card" type="button">💳 Cartão</button>
        </li>
      </ul>

      <div class="tab-content">
        <!-- Pix -->
        <div class="tab-pane fade show active text-center" id="pix">
          <p class="text-muted small">Escaneie o QR Code abaixo para pagar instantaneamente</p>
          <div class="bg-white p-3 d-inline-block border rounded mb-3 shadow-sm">
<<<<<<< HEAD
=======
            <!-- Aqui você pode integrar um QR Code real -->
>>>>>>> f77853690fc431b619f7b714316b226df6bc3306
            <span class="text-secondary">[QR Code Pix]</span>
          </div>
          <button class="btn btn-outline-secondary btn-sm fw-bold mb-3">📋 Copiar Código Pix</button>
          <div class="alert alert-info small">🔄 O sistema identificará o pagamento automaticamente após a transferência.</div>
        </div>

        <!-- Cartão -->
        <div class="tab-pane fade" id="card">
          <form>
            <div class="mb-3">
              <label class="form-label">Número do Cartão</label>
              <input type="text" class="form-control" placeholder="0000 0000 0000 0000" required>
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Validade</label>
                <input type="text" class="form-control" placeholder="MM/AA" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">CVV</label>
                <input type="text" class="form-control" placeholder="123" required>
              </div>
            </div>
            <button type="submit" class="btn btn-success w-100">Pagar</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Rodapé -->
<footer class="bg-primary text-white text-center py-4 mt-5 shadow-sm">
<<<<<<< HEAD
  <p class="mb-1">© 2026 Recrutta Fácil - Todos os direitos reservados</p>
=======
  <p class="mb-1">© 2026 🚀 RecrutaFácil - Todos os direitos reservados</p>
>>>>>>> f77853690fc431b619f7b714316b226df6bc3306
  <small>Desenvolvido com <a href="https://getbootstrap.com/" target="_blank" class="text-warning fw-bold">Bootstrap</a></small>
</footer>

<script src="assets/js/bootstrap.bundle.min.js"></script>
<<<<<<< HEAD
</body>
</html>
=======

</body>
</html>

>>>>>>> f77853690fc431b619f7b714316b226df6bc3306
