<?php
// includes/navbar.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Garante que as variáveis de sessão não quebrem o código se não existirem
$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm py-3">
  <div class="container">
    
    <!-- LOGO COMPARTILHADA COM CAMINHO ABSOLUTO OFFLINE -->
    <a class="navbar-brand fw-bold" href="/recrutamento/index.php">
      <img src="/recrutamento/assets/img/recrutta_facil.png" alt="Recrutta Fácil" height="50" class="me-2">
    </a>

    <!-- BOTÃO MOBILE -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuGlobal">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- LINKS -->
    <div class="collapse navbar-collapse" id="menuGlobal">
      <ul class="navbar-nav ms-auto fw-semibold">
        <?php if ($role !== null): ?>
          <?php if ($role === 'candidato'): ?>
         
            <!-- MENU DO CANDIDATO -->
            <li class="nav-item"><a class="nav-link" href="/recrutamento/index.php">Início</a></li>
            <li class="nav-item"><a class="nav-link" href="/recrutamento/candidato/listar_vagas.php">Vagas Abertas</a></li>
            <li class="nav-item"><a class="nav-link text-warning fw-bold" href="/recrutamento/candidato/dashboard.php">Meu Painel</a></li>

          <?php elseif ($role === 'contratante'): ?>
            <!-- MENU DO CONTRATANTE -->
            <li class="nav-item"><a class="nav-link" href="/recrutamento/contratante/dashboard.php">Buscar Talentos</a></li>
            <li class="nav-item"><a class="nav-link" href="/recrutamento/contratante/cadastro_vaga.php">Publicar Vaga</a></li>
            <li class="nav-item"><a class="nav-link" href="/recrutamento/contratante/listar_vagas.php">Minhas Vagas</a></li>
            <li class="nav-item"><a class="nav-link text-warning fw-bold" href="/recrutamento/contratante/dashboard.php">Painel Empresa</a></li>

          <?php elseif ($role === 'admin'): ?>
            <!-- MENU DO ADMIN -->
            <li class="nav-item"><a class="nav-link" href="/recrutamento/index.php">Ver Site</a></li>
            <!-- Ajustado para painel.php conforme estrutura de pastas real -->
            <li class="nav-item"><a class="nav-link text-warning fw-bold" href="/recrutamento/admin/painel.php">Painel Admin</a></li>
            <li class="nav-item"><a class="nav-link" href="/recrutamento/admin/listar_vagas.php">Gerenciar Vagas</a></li>
          <?php endif; ?>

          <!-- BOTÃO SAIR -->
          <li class="nav-item">
            <a class="nav-link text-light bg-danger rounded px-2 ms-lg-2 mt-2 mt-lg-0 text-center" href="/recrutamento/logout.php">Sair</a>
          </li>

        <?php else: ?>
          <!-- MENU PÚBLICO -->
          <li class="nav-item"><a class="nav-link" href="/recrutamento/index.php">Início</a></li>
          <li class="nav-item"><a class="nav-link" href="/recrutamento/candidato/cadastro_candidato.php">Cadastro</a></li>
          <!-- CORREÇÃO AQUI: Visitantes buscam vagas na pasta do candidato -->
          <li class="nav-item"><a class="nav-link" href="/recrutamento/candidato/listar_vagas.php">Vagas</a></li>
          <li class="nav-item">
            <a class="nav-link btn btn-outline-light btn-sm px-3 ms-lg-3 mt-2 mt-lg-0 text-white" href="/recrutamento/login.php">Entrar</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>

  </div>
</nav>

