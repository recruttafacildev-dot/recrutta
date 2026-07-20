<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include("db.php"); 

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $conn->real_escape_string($_POST['nome_completo']);
    $cpf = $conn->real_escape_string($_POST['cpf']);
    $profissao = $conn->real_escape_string($_POST['profissao']);
    $inicio_funcao = $conn->real_escape_string($_POST['inicio_funcao']);
    $empresas_atuou = intval($_POST['empresas_atuou']);
    $formacao = $conn->real_escape_string($_POST['formacao']);
    $pretensao = $conn->real_escape_string($_POST['pretensao']);
    $disponibilidade = $conn->real_escape_string($_POST['disponibilidade']);
    $turnos = isset($_POST['turnos']) ? 1 : 0;
    $consentimento = isset($_POST['lgpd_consent']) ? 1 : 0;

    if (!empty($nome) && !empty($cpf) && !empty($profissao) && !empty($disponibilidade) && $consentimento) {
        $cpf = preg_replace('/\D/', '', $cpf);

        $stmt_check = $conn->prepare("SELECT id FROM candidatos WHERE cpf = ?");
        $stmt_check->bind_param("s", $cpf);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        if ($result_check->num_rows > 0) {
            $erro = "Este CPF já está cadastrado em nossa plataforma.";
            $stmt_check->close();
        } else {
            $stmt_check->close();

            $sql = "INSERT INTO candidatos (nome, cpf, profissao, inicio_funcao, empresas_atuou, formacao, pretensao_salarial, disponibilidade, turnos, consentimento_lgpd) 
                    VALUES ('$nome', '$cpf', '$profissao', '$inicio_funcao', $empresas_atuou, '$formacao', '$pretensao', '$disponibilidade', $turnos, $consentimento)";

            if ($conn->query($sql) === TRUE) {
                $id_candidato = $conn->insert_id;
                $lista_profissoes = explode(',', $profissao);
                $primeira_profissao = isset($lista_profissoes[0]) ? trim($lista_profissoes[0]) : $profissao;
                
                header("Location: checkout.php?id=" . $id_candidato . "&profissao=" . urlencode($primeira_profissao));
                exit();
            } else {
                $erro = "Erro ao cadastrar no banco: " . $conn->error;
            }
        }
    } else {
        $erro = "Por favor, preencha todos os campos obrigatórios e aceite a Política de Privacidade.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro de Candidato - RecrutaFácil</title>
  <style>
    body { font-family: system-ui, -apple-system, sans-serif; background-color: #f8f9fa; margin: 0; padding: 0; color: #212529; }
    .navbar { background-color: #0d6efd; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    .navbar-brand { color: #fff; font-size: 1.5rem; font-weight: bold; text-decoration: none; }
    .navbar-nav { list-style: none; display: flex; margin: 0; padding: 0; gap: 1.5rem; }
    .nav-link { color: rgba(255,255,255,0.8); text-decoration: none; font-size: 1rem; }
    .nav-link:hover, .nav-link.active { color: #fff; font-weight: bold; }
    .text-warning { color: #ffc107 !important; font-weight: bold; }
    .container { max-width: 650px; margin: 3rem auto; padding: 0 1rem; box-sizing: border-box; }
    .card { background-color: #fff; padding: 2rem; border-radius: 0.375rem; box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075); border: 1px solid #dee2e6; }
    .text-primary { color: #0d6efd !important; }
    .text-muted { color: #6c757d !important; }
    h2 { font-size: 2rem; font-weight: 700; margin-top: 0; margin-bottom: 1.5rem; }
    .row { display: flex; flex-wrap: wrap; margin-right: -0.5rem; margin-left: -0.5rem; }
    .col-md-6 { flex: 0 0 auto; width: 50%; padding: 0 0.5rem; box-sizing: border-box; }
    .mb-3 { margin-bottom: 1rem !important; }
    .mb-4 { margin-bottom: 1.5rem !important; }
    .form-label { margin-bottom: 0.5rem; font-weight: 700; display: inline-block; font-size: 0.95rem; }
    .form-control, .form-select { display: block; width: 100%; padding: 0.375rem 0.75rem; font-size: 1rem; font-weight: 400; line-height: 1.5; color: #212529; background-color: #fff; border: 1px solid #ced4da; border-radius: 0.25rem; box-sizing: border-box; }
    .form-select { background-image: url("data:image/svg+xml,%3csvg xmlns='http://w3.org' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e"); background-repeat: no-repeat; background-position: right 0.75rem center; background-size: 16px 12px; appearance: none; }
    .form-text { margin-top: 0.25rem; font-size: 0.875rem; color: #6c757d; }
    .form-check { display: flex; align-items: flex-start; gap: 0.4rem; margin-bottom: 1rem; }
    .form-check-input { width: 1.15em; height: 1.15em; margin-top: 0.15rem; flex-shrink: 0; background-color: #fff; border: 1px solid rgba(0,0,0,.25); border-radius: .25em; appearance: none; cursor: pointer; }
    .form-check-input:checked { background-color: #0d6efd; border-color: #0d6efd; background-image: url("data:image/svg+xml,%3csvg xmlns='http://w3.org' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='m6 10 3 3 6-6'/%3e%3c/svg%3e"); background-repeat: no-repeat; background-position: center; background-size: contain; }
    .form-check-label { font-size: 1rem; cursor: pointer; }
    .alert { padding: 1rem 1.5rem; margin-bottom: 1.5rem; border: 1px solid transparent; border-radius: 0.375rem; }
    .alert-danger { color: #842029; background-color: #f8d7da; border-color: #f5c2c7; }
    .btn { display: inline-block; font-weight: 700; line-height: 1.5; text-align: center; text-decoration: none; vertical-align: middle; cursor: pointer; border: 1px solid transparent; padding: 0.375rem 0.75rem; font-size: 1rem; border-radius: 0.25rem; box-sizing: border-box; }
    .btn-primary { color: #fff; background-color: #0d6efd; border-color: #0d6efd; }
    .btn-primary:hover { background-color: #0b5ed7; border-color: #0a58ca; }
    .w-100 { width: 100% !important; }
    a { color: #0d6efd; text-decoration: underline; }
    * { box-sizing: border-box; }
    footer { background-color: #0d6efd; color: #fff; text-align: center; padding: 1.5rem 0; margin-top: 5rem; }
    footer p { margin: 0; }
  </style>
</head>
<body class="bg-light">

<nav class="navbar">
  <a class="navbar-brand" href="index.php">🚀 RecrutaFácil</a>
  <ul class="navbar-nav">
    <li><a class="nav-link" href="index.php">Início</a></li>
    <li><a class="nav-link active" href="cadastro_candidato.php">Cadastro</a></li>
    <li><a class="nav-link" href="listar_vagas.php">Vagas</a></li>
    <li><a class="nav-link" href="cadastro_vaga.php">Cadastro Vaga</a></li>
    <li><a class="nav-link text-warning" href="painel_admin.php">⚙️ Painel Admin</a></li>
  </ul>
</nav>

<div class="container mb-5">
    <div class="card">
        <h2 class="text-primary mb-4">Cadastro de Candidato</h2>
        
        <?php if(!empty($erro)) echo "<div class='alert alert-danger'>$erro</div>"; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label">Nome Completo *</label>
                <input type="text" name="nome_completo" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">CPF *</label>
                <input type="text" name="cpf" class="form-control" placeholder="Apenas números" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Profissões desejadas *</label>
                <input type="text" name="profissao" class="form-control" placeholder="Ex: Desenvolvedor, Suporte, Analista" required>
                <div class="form-text">Você pode inserir várias profissões separadas por vírgula.</div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Data de Início na Função</label>
                    <input type="date" name="inicio_funcao" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Qtd. de Empresas que Atuou</label>
                    <input type="number" name="empresas_atuou" class="form-control" min="0" value="0">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Formação Acadêmica</label>
                <input type="text" name="formacao" class="form-control" placeholder="Ex: Ensino Médio, Graduação em TI">
            </div>

            <div class="mb-3">
                <label class="form-label">Pretensão Salarial Mínima</label>
                <input type="number" step="0.01" name="pretensao" class="form-control" placeholder="Ex: 2500.00">
            </div>

            <div class="mb-3">
                <label class="form-label">Disponibilidade para Início *</label>
                <select name="disponibilidade" class="form-select" required>
                    <option value="" disabled selected>Selecione...</option>
                    <option value="imediato">Imediato</option>
                    <option value="30dias">30 Dias</option>
                </select>
            </div>

            <div class="mb-4 form-check">
                <input type="checkbox" name="turnos" class="form-check-input" id="turnosCheck">
                <label class="form-check-label" style="font-weight:600;" for="turnosCheck">Aceita trabalhar em turnos?</label>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" name="lgpd_consent" class="form-check-input" id="lgpdConsent" required>

                <label class="form-check-label text-muted" for="lgpdConsent" style="font-size: 0.9rem;">
                    Declaro que li e concordo com a <a href="politica_privacidade.php" target="_blank">Política de Privacidade</a> e autorizo o uso dos meus dados.
                </label>
            </div>
            <div class="mb-4 text-muted" style="font-size: 0.85rem; padding-left: 1.5rem; line-height: 1.4;">
                Seus dados serão utilizados exclusivamente para processos de recrutamento e seleção, conforme a Lei Geral de Proteção de Dados (LGPD).
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2">Cadastrar (R$ 4,99)</button>
        </form>
    </div>
</div>

<footer>
  <div class="container" style="margin: 0 auto;">
    <p>© 2026 🚀 RecrutaFácil - Todos os direitos reservados</p>
  </div>
</footer>

</body>
</html>



