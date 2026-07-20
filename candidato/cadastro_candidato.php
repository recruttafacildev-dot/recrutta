<?php 
// /srv/http/recrutamento/cadastro_candidato.php
session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include("../db.php"); 

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $senha_pura = $_POST['senha'];
    $cep = $conn->real_escape_string($_POST['cep']);
    $cidade = $conn->real_escape_string($_POST['cidade']);
    $estado = $conn->real_escape_string($_POST['estado']);

    $nome = $conn->real_escape_string($_POST['nome_completo']);
    $cpf = preg_replace('/\D/', '', $_POST['cpf']);
    $profissao = $conn->real_escape_string($_POST['profissao']);
    $inicio_funcao = $conn->real_escape_string($_POST['inicio_funcao']);
    $empresas_atuou = intval($_POST['empresas_atuou']);
    $formacao = $conn->real_escape_string($_POST['formacao']);
    $pretensao = $conn->real_escape_string($_POST['pretensao']);
    $disponibilidade = $conn->real_escape_string($_POST['disponibilidade']);
    $turnos = isset($_POST['turnos']) ? 1 : 0;
    $consentimento = isset($_POST['lgpd_consent']) ? 1 : 0;

    if (!empty($nome) && !empty($cpf) && !empty($email) && !empty($senha_pura) && !empty($profissao) && !empty($disponibilidade) && $consentimento) {
        
        $stmt_check = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt_check->bind_param("s", $email);
        $stmt_check->execute();
        $result_email = $stmt_check->get_result();

        $stmt_cpf = $conn->prepare("SELECT id FROM candidatos WHERE cpf = ?");
        $stmt_cpf->bind_param("s", $cpf);
        $stmt_cpf->execute();
        $result_cpf = $stmt_cpf->get_result();

        if ($result_email->num_rows > 0) {
            $erro = "Este endereço de e-mail já está cadastrado.";
        } elseif ($result_cpf->num_rows > 0) {
            $erro = "Este CPF já está cadastrado em nossa plataforma.";
        } else {
            $conn->begin_transaction();

            try {
                $senha_hash = password_hash($senha_pura, PASSWORD_DEFAULT);
                $stmt_user = $conn->prepare("INSERT INTO usuarios (nome, email, senha, role) VALUES (?, ?, ?, 'candidato')");
                $stmt_user->bind_param("sss", $nome, $email, $senha_hash);
                $stmt_user->execute();
                
                $usuario_id = $conn->insert_id;

                $stmt_insert = $conn->prepare("INSERT INTO candidatos 
                    (usuario_id, nome, cpf, profissao, inicio_funcao, empresas_atuou, formacao, pretensao_salarial, disponibilidad, turnos, cep, cidade, estado, consentimento_lgpd) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                
                $stmt_insert->bind_param("issssssssisssi", 
                    $usuario_id, $nome, $cpf, $profissao, $inicio_funcao, $empresas_atuou, $formacao, $pretensao, $disponibilidade, $turnos, $cep, $cidade, $estado, $consentimento
                );
                $stmt_insert->execute();

                $conn->commit();

                $id_candidato = $stmt_insert->insert_id;
                $primeira_profissao = explode(',', $profissao)[0];
                header("Location: /recrutamento/checkout.php?id=" . $id_candidato . "&profissao=" . urlencode(trim($primeira_profissao)));
                exit();

            } catch (Exception $e) {
                $conn->rollback();
                $erro = "Erro ao processar o cadastro: " . $e->getMessage();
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
  <title>Cadastro de Candidato - Recrutta Fácil</title>
  <!-- Links Absolutos Offline do Bootstrap Corrigidos -->
  <link rel="stylesheet" href="/recrutamento/assets/css/bootstrap.min.css">
</head>
<body class="bg-light">

<?php include("../includes/navbar.php"); ?>

<div class="container my-5">
  <div class="card shadow-sm border-0 rounded-3">
    <div class="card-body p-4 p-md-5">
      <h2 class="text-primary fw-bold mb-4">Cadastro de Candidato</h2>
      
      <?php if(!empty($erro)) echo "<div class='alert alert-danger shadow-sm'>$erro</div>"; ?>

      <form action="" method="POST" id="formCadastro" class="row g-3">
        
        <div class="col-12 mt-2">
            <h5 class="text-secondary border-bottom pb-2 fw-bold">Dados de Acesso (Para futuras alterações ou exclusão)</h5>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">E-mail para Login</label>
          <input type="email" name="email" class="form-control" required placeholder="exemplo@email.com">
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Senha de Acesso</label>
          <input type="password" name="senha" class="form-control" required placeholder="Mínimo 6 caracteres">
        </div>

        <div class="col-12 mt-4">
            <h5 class="text-secondary border-bottom pb-2 fw-bold">Perfil e Informações Profissionais</h5>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Nome completo</label>
          <input type="text" name="nome_completo" class="form-control" required placeholder="Seu nome completo">
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">CPF</label>
          <input type="text" name="cpf" class="form-control" required placeholder="Apenas números" maxlength="11">
        </div>
        
        <div class="col-12">
          <label for="profissao" class="form-label small fw-semibold">Profissão (pode informar mais de uma)</label>
          <input type="text" name="profissao" id="profissao" class="form-control" placeholder="Ex: Analista de Sistemas, Desenvolvedor" required>
        </div>

        <div class="col-md-6">
          <label class="form-label small fw-semibold">Início na função</label>
          <input type="date" name="inicio_funcao" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Nº de empresas que atuou</label>
          <input type="number" name="empresas_atuou" class="form-control" placeholder="0">
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Formação Acadêmica</label>
          <input type="text" name="formacao" class="form-control" placeholder="Ex: Graduação">
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Pretensão salarial (R$)</label>
          <input type="number" step="0.01" name="pretensao" class="form-control" placeholder="Ex: 3000.00">
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Disponibilidade</label>
          <select name="disponibilidade" class="form-select" required>
            <option value="">Selecione...</option>
            <option value="imediato">Imediato</option>
            <option value="30dias">30 dias</option>
          </select>
        </div>
        <div class="col-md-6 d-flex align-items-center">
          <div class="form-check mt-4">
            <input class="form-check-input" type="checkbox" name="turnos" id="turnos">
            <label class="form-check-label small fw-semibold" for="turnos">Disponível para turnos de trabalho</label>
          </div>
        </div>

        <div class="col-12 mt-4">
            <h5 class="text-secondary border-bottom pb-2 fw-bold">Inteligência de Localização</h5>
        </div>
        <div class="col-md-3">
          <label class="form-label small fw-semibold" for="cep">CEP</label>
          <input type="text" id="cep" name="cep" class="form-control" placeholder="00000000" maxlength="8" onblur="buscaCEP()" required>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Cidade</label>
          <input type="text" id="cidade" name="cidade" class="form-control bg-white" readonly required placeholder="Preenchido automaticamente pelo CEP">
        </div>
        <div class="col-md-3">
          <label class="form-label small fw-semibold">Estado (UF)</label>
          <input type="text" id="estado" name="estado" class="form-control bg-white" readonly required placeholder="Ex: RS" maxlength="2">
        </div>

        <div class="col-12 mt-4 bg-light p-3 rounded">
          <p class="mb-2 small text-muted">
            Leia nossa <a href="/recrutamento/politica_privacidade.php" target="_blank" id="linkPolitica" class="fw-bold text-primary text-decoration-none">Política de Privacidade</a>  para liberar o seu cadastro.
          </p>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="lgpd_consent" name="lgpd_consent" disabled>
            <label class="form-check-label small fw-semibold text-dark" for="lgpd_consent">
              Declaro que li e aceito os termos da Política de Privacidade e LGPD.
            </label>
          </div>
        </div>

        <div class="col-12 mt-3">
          <button type="submit" id="btnCadastrar" class="btn btn-primary w-100 py-2.5 fw-bold shadow-sm" disabled>
            Finalizar Cadastro e Ir para o Pagamento (R$ 4,99)
          </button>
        </div>
      </form>

    </div>
  </div>
</div>

<script>
function buscaCEP() {
    let cep = document.getElementById('cep').value.replace(/\D/g, '');

    if (cep.length === 8) {
        document.getElementById('cidade').value = "Buscando...";
        document.getElementById('estado').value = "...";

        // Consulta ao ViaCEP
        fetch(`https://viacep.com.br/ws/${cep}/json/`)
            .then(response => response.json())
            .then(data => {
                if (!data.erro) {
                    document.getElementById('cidade').value = data.localidade;
                    document.getElementById('estado').value = data.uf;
                } else {
                    alert("CEP não localizado.");
                    limparCamposCEP();
                }
            })
            .catch(() => {
                alert("Falha ao consultar o CEP. Informe Cidade e Estado manualmente.");

                document.getElementById('cidade').removeAttribute('readonly');
                document.getElementById('estado').removeAttribute('readonly');

                limparCamposCEP();
            });
    }
}

function limparCamposCEP() {
    document.getElementById('cidade').value = "";
    document.getElementById('estado').value = "";
}

// Liberação dos termos da LGPD
document.getElementById("linkPolitica").addEventListener("click", function () {
    setTimeout(function () {
        document.getElementById("lgpd_consent").disabled = false;
    }, 1000);
});

// Habilita o botão somente após aceitar a LGPD
document.getElementById("lgpd_consent").addEventListener("change", function () {
    document.getElementById("btnCadastrar").disabled = !this.checked;
});
</script>

<script src="/recrutamento/assets/js/bootstrap.bundle.min.js"></script>
<footer class="bg-primary text-white text-center py-4 mt-5 shadow-sm">
  <p class="mb-1">© 2026 Recrutta Fácil - Todos os direitos reservados</p>
  <small>Desenvolvido com <a href="https://getbootstrap.com" target="_blank" class="text-warning fw-bold">Bootstrap</a></small>
</footer>


</body>
</html>
