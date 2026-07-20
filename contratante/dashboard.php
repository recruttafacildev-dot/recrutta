<?php
session_start();
include("../db.php"); // Conexão via MySQLi ($conn) existente no seu projeto

// 🔐 TRAVA DE SEGURANÇA: Impede acessos diretos via URL por candidatos ou deslogados
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_role'] !== 'contratante') {
    header("Location: ../login.php?erro=acesso_negado");
    exit();
}

$usuario_id = $_SESSION['user_id'];
$sucesso = "";
$erro = "";

// 1. LÓGICA DE ALTERAÇÃO DE SENHA (Aba Segurança Corporativa)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['alterar_senha_empresa'])) {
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
        $sucesso = "A senha da empresa foi atualizada com sucesso!";
    } else {
        $erro = "A senha atual informada está incorreta.";
    }
}

// 2. CAPTURA DOS FILTROS DA BUSCA MULTIFACETADA (Aba Buscar Talentos)
$vaga = isset($_GET['vaga']) ? trim($_GET['vaga']) : '';
$salario = isset($_GET['salario']) ? floatval($_GET['salario']) : 0;
$cidade = isset($_GET['cidade']) ? trim($_GET['cidade']) : '';

// Query Dinâmica utilizando a inteligência geográfica indexada no MariaDB
$sql = "SELECT * FROM candidatos WHERE 1=1";

if (!empty($vaga)) { 
    $sql .= " AND profissao LIKE '%" . $conn->real_escape_string($vaga) . "%'"; 
}
if ($salario > 0) { 
    $sql .= " AND pretensao_salarial <= " . $salario; 
}
if (!empty($cidade)) { 
    $sql .= " AND cidade LIKE '%" . $conn->real_escape_string($cidade) . "%'"; 
}

$resultados = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Contratante - Recrutta Fácil</title>
    <link rel="stylesheet" href="https://jsdelivr.net">
    <link rel="stylesheet" href="https://cloudflare.com">
</head>
<body class="bg-light py-4">

<!-- Navbar Corporativa -->
<?php include("includes/navbar.php"); ?>


<div class="container">
    
    <!-- Alertas de Feedback -->
    <?php if(!empty($sucesso)) echo "<div class='alert alert-success shadow-sm'><i class='fa-solid fa-circle-check me-2'></i>$sucesso</div>"; ?>
    <?php if(!empty($erro)) echo "<div class='alert alert-danger shadow-sm'><i class='fa-solid fa-triangle-exclamation me-2'></i>$erro</div>"; ?>

    <div class="row g-4">
        
        <!-- MENU LATERAL CORPORATIVO (Abas Bootstrap 5) -->
        <div class="col-md-3">
            <div class="list-group shadow-sm border-0" id="painelContratanteAbas" role="tablist">
                <button class="list-group-item list-group-item-action active py-3 fw-semibold" data-bs-toggle="list" data-bs-target="#aba-buscar" type="button">
                    <i class="fa-solid fa-user-gear me-2 text-success"></i> Buscar Talentos
                </button>
                <button class="list-group-item list-group-item-action py-3 fw-semibold" data-bs-toggle="list" data-bs-target="#aba-vagas" type="button">
                    <i class="fa-solid fa-folder-plus me-2 text-primary"></i> Gerenciar Vagas
                </button>
                <button class="list-group-item list-group-item-action py-3 fw-semibold" data-bs-toggle="list" data-bs-target="#aba-seguranca-corp" type="button">
                    <i class="fa-solid fa-shield-halved me-2 text-warning"></i> Segurança e Senha
                </button>
            </div>
        </div>

        <!-- CONTEÚDO CENTRALIZADO DAS ABAS -->
        <div class="col-md-9">
            <div class="tab-content" id="nav-tabContentCorporativo">
                
                <!-- ABA 1: FILTRO MULTIFACETADO DE CANDIDATOS -->
                <div class="tab-pane fade show active" id="aba-buscar" role="tabpanel">
                    <!-- Painel de busca -->
                    <div class="card shadow-sm border-0 p-4 mb-4 rounded-3">
                        <h4 class="text-dark fw-bold mb-3"><i class="fa-solid fa-sliders text-success me-2"></i>Filtro Avançado de Profissionais</h4>
                        <form method="GET" action="" class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Vaga/Profissão Pretendida</label>
                                <input type="text" name="vaga" class="form-control" value="<?php echo htmlspecialchars($vaga); ?>" placeholder="Ex: Desenvolvedor, Motorista">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Localização (Cidade)</label>
                                <input type="text" name="cidade" class="form-control" value="<?php echo htmlspecialchars($cidade); ?>" placeholder="Ex: Porto Alegre">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Pretensão Salarial Máxima</label>
                                <input type="number" name="salario" class="form-control" value="<?php echo $salario > 0 ? $salario : ''; ?>" placeholder="Ex: 3500">
                            </div>
                            <div class="col-12 text-end mt-3">
                                <button type="submit" class="btn btn-success fw-bold px-4 shadow-sm"><i class="fa-solid fa-magnifying-glass me-2"></i>Executar Triagem</button>
                            </div>
                        </form>
                    </div>

                    <!-- Tabela de Resultados Otimizada -->
                    <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Profissional</th>
                                        <th>Cargos Pretendidos</th>
                                        <th>Localização</th>
                                        <th>Pretensão</th>
                                        <th class="text-center pe-4">Perfil</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($resultados && $resultados->num_rows > 0): ?>
                                        <?php while($row = $resultados->fetch_assoc()): ?>
                                            <tr>
                                                <td class="ps-4 fw-bold text-dark"><?php echo htmlspecialchars($row['nome']); ?></td>
                                                <td><span class="badge bg-secondary px-2 py-1.5"><?php echo htmlspecialchars($row['profissao']); ?></span></td>
                                                <td><i class="fa-solid fa-location-dot text-danger me-1 small"></i> <?php echo htmlspecialchars($row['cidade'] ?? 'Não informada') . " (" . htmlspecialchars($row['estado'] ?? '--') . ")"; ?></td>
                                                <td class="fw-semibold text-primary">R$ <?php echo number_format($row['pretensao_salarial'], 2, ',', '.'); ?></td>
                                                <td class="text-center pe-4">
                                                    <a href="ver_curriculo.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary btn-sm fw-bold">Abrir Currículo</a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted"><i class="fa-solid fa-user-slash fa-2x mb-2 d-block opacity-50"></i>Nenhum candidato localizado com estes critérios de busca.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- ABA 2: GERENCIAMENTO DE VAGAS DA EMPRESA -->
                <div class="tab-pane fade" id="aba-vagas" role="tabpanel">
                    <div class="card shadow-sm border-0 p-4 rounded-3">
                        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
                            <h4 class="text-primary fw-bold mb-0"><i class="fa-solid fa-briefcase me-2"></i>Minhas Vagas Anunciadas</h4>
