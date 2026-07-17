<?php
session_start();
include("../db.php"); // Certifique-se de que a conexão $conn está correta

// Proteção de segurança: impede acessos diretos por URL
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_role'] !== 'candidato') {
    header("Location: ../login.php?erro=acesso_negado");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$sucesso = "";
$erro = "";

// 1. LÓGICA DE ALTERAÇÃO DE SENHA (Aba Segurança)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['alterar_senha'])) {
    $senha_atual = $_POST['senha_atual'];
    $nova_senha = $_POST['nova_senha'];

    $stmt_senha = $conn->prepare("SELECT senha FROM usuarios WHERE id = ?");
    $stmt_senha->bind_param("i", $user_id);
    $stmt_senha->execute();
    $res_senha = $stmt_senha->get_result()->fetch_assoc();

    if (password_verify($senha_atual, $res_senha['senha'])) {
        $nova_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
        $update_senha = $conn->prepare("UPDATE usuarios SET senha = ? WHERE id = ?");
        $update_senha->bind_param("si", $nova_hash, $usuario_id);
        $update_senha->execute();
        $sucesso = "Sua senha de acesso foi atualizada com sucesso!";
    } else {
        $erro = "A senha atual informada está incorreta.";
    }
}

// 2. LÓGICA DE EXCLUSÃO DE CONTA (Modal de Confirmação)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['excluir_conta'])) {
    $stmt_del = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt_del->bind_param("i", $usuario_id);
    if ($stmt_del->execute()) {
        session_destroy();
        header("Location: ../index.php?conta=excluida");
        exit();
    } else {
        $erro = "Erro crítico ao remover seus dados do banco.";
    }
}

// 3. CAPTURA DE DADOS ATUAIS (Preenchimento automático do formulário do currículo)
$stmt_dados = $conn->prepare("SELECT * FROM candidatos WHERE usuario_id = ?");
$stmt_dados->bind_param("i", $usuario_id);
$stmt_dados->execute();
$dados = $stmt_dados->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Controle - Candidato</title>
    <link href="/recrutamento/assets/css/bootstrap.min.css" rel="stylesheet">
<link href="/recrutamento/assets/css/bootstrap-icons.css" rel="stylesheet">

</head>
<body class="bg-light py-4">

<?php include("includes/navbar.php"); ?>


<div class="container">
    
    <!-- Alertas Globais de Sucesso ou Erro -->
    <?php if(!empty($sucesso)) echo "<div class='alert alert-success shadow-sm'><i class='fa-solid fa-circle-check me-2'></i>$sucesso</div>"; ?>
    <?php if(!empty($erro)) echo "<div class='alert alert-danger shadow-sm'><i class='fa-solid fa-triangle-exclamation me-2'></i>$erro</div>"; ?>

    <div class="row g-4">
        
        <!-- MENU LATERAL DE ABAS (BOOTSTRAP) -->
        <div class="col-md-3">
            <div class="list-group shadow-sm border-0" id="painelAbas" role="tablist">
                <button class="list-group-item list-group-item-action active py-3 fw-semibold" data-bs-toggle="list" data-bs-target="#aba-curriculo" type="button">
                    <i class="fa-solid fa-file-signature me-2 text-primary"></i> Meu Currículo
                </button>
                <button class="list-group-item list-group-item-action py-3 fw-semibold" data-bs-toggle="list" data-bs-target="#aba-seguranca" type="button">
                    <i class="fa-solid fa-shield-halved me-2 text-success"></i> Segurança e Senha
                </button>
                <button class="list-group-item list-group-item-action py-3 fw-semibold text-danger" data-bs-toggle="list" data-bs-target="#aba-privacidade" type="button">
                    <i class="fa-solid fa-user-shield me-2"></i> Privacidade (LGPD)
                </button>
            </div>
        </div>

        <!-- PAINEL CENTRAL DE CONTEÚDO -->
        <div class="col-md-9">
            <div class="tab-content" id="nav-tabContent">
                
                <!-- ABA 1: MEU CURRÍCULO (MESCLADO COM SEU PROJETO ORIGINAL) -->
                <div class="tab-pane fade show active" id="aba-curriculo" role="tabpanel">
                    <div class="card shadow-sm border-0 p-4 rounded-3">
                        <h4 class="text-primary fw-bold mb-3"><i class="fa-solid fa-address-card me-2"></i>Alterar Meu Perfil Profissional</h4>
                        <form action="atualizar_perfil.php" method="POST" class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Nome Completo</label>
                                <input type="text" name="nome" class="form-control" value="<?php echo htmlspecialchars($dados['nome']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Profissão Principal</label>
                                <input type="text" name="profissao" class="form-control" value="<?php echo htmlspecialchars($dados['profissao']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Pretensão Salarial</label>
                                <input type="number" step="0.01" name="pretensao" class="form-control" value="<?php echo htmlspecialchars($dados['pretensao_salarial']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Cidade Atual</label>
                                <input type="text" class="form-control bg-light" value="<?php echo htmlspecialchars($dados['cidade'] . ' - ' . $dados['estado']); ?>" readonly>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary fw-bold px-4">Salvar Alterações</button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- ABA 2: SEGURANÇA INTERNA (MUDANÇA DE SENHA) -->
                <div class="tab-pane fade" id="aba-seguranca" role="tabpanel">
                    <div class="card shadow-sm border-0 p-4 rounded-3">
                        <h4 class="text-success fw-bold mb-3"><i class="fa-solid fa-key me-2"></i>Gerenciar Minha Senha</h4>
                        <p class="text-muted small">Mantenha seus dados protegidos atualizando sua senha periodicamente.</p>
                        
                        <form method="POST" action="" class="row g-3 max-width-form" style="max-width: 500px;">
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Senha Atual do Sistema</label>
                                <input type="password" name="senha_atual" class="form-control" placeholder="Digite sua senha atual" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Nova Senha de Acesso</label>
                                <input type="password" name="nova_senha" class="form-control" placeholder="Mínimo 6 caracteres" required>
                            </div>
                            <div class="col-12 mt-3">
                                <button type="submit" name="alterar_senha" class="btn btn-success fw-bold px-4">Modificar Senha</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- ABA 3: PRIVACIDADE E EXCLUSÃO DE CONTA (LGPD) -->
                <div class="tab-pane fade" id="aba-privacidade" role="tabpanel">
                    <div class="card shadow-sm border-0 p-4 rounded-3 border-top border-danger border-4">
                        <h4 class="text-danger fw-bold mb-3"><i class="fa-solid fa-user-slash me-2"></i>Direito de Exclusão de Dados (LGPD)</h4>
                        <p class="text-dark fw-semibold mb-2">Deseja remover seu perfil da nossa plataforma?</p>
                        <p class="text-muted small mb-4">Em conformidade com a Lei Geral de Proteção de Dados, ao clicar no botão abaixo, sua conta de login, currículo, pagamentos e candidatura serão **permanentemente destruídos** do nosso banco MariaDB.</p>
                        
                        <button type="button" class="btn btn-outline-danger fw-bold" data-bs-toggle="modal" data-bs-target="#modalConfirmarExclusao">
                            Excluir Meu Registro Definitivamente
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- MODAL BOOTSTRAP DE CONFIRMAÇÃO SEGURO -->
<div class="modal fade" id="modalConfirmarExclusao" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title fw-bold">
          <i class="fa-solid fa-triangle-exclamation me-2"></i>Aviso de Segurança Crítico
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Tem certeza que deseja excluir sua conta? Esta ação é irreversível.</p>
      </div>
      <div class="modal-footer">
        <form method="POST">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" name="excluir_conta" class="btn btn-danger">Excluir Conta</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="/recrutamento/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>

