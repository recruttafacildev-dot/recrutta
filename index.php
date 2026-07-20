<<<<<<< HEAD
<?php
// ATIVE ESTE BLOCO NO TOPO ABSOLUTO DO INDEX.PHP
session_start();
include("db.php"); // Sua conexão com o banco MariaDB
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <link rel="icon" type="image/png" href="assets/img/recrutta_facil.png" height="30">
  <meta charset="UTF-8">
  <title>Recrutta Fácil</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body class="bg-light">

<!-- Navbar Dinâmica -->
<?php include("includes/navbar.php"); ?>

<!-- O resto do seu conteúdo original continua aqui perfeitamente igual... -->



<!DOCTYPE html>
<html lang="pt-br">
<head>
  <link rel="icon" type="image/png" href="assets/img/recrutta_facil.png" height="30">
  <meta charset="UTF-8">
  <title>Recrutta Fácil</title>
=======
<!DOCTYPE html>
<html lang="pt-br">
<head>
<link rel="icon" type="image/png" href="assets/img/recrutafacil-icon.png">

  <meta charset="UTF-8">
  <title>Recrutamento & Seleção - RecrutaFácil</title>
>>>>>>> f77853690fc431b619f7b714316b226df6bc3306
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap local ou CDN -->
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body class="bg-light">

<<<<<<< HEAD


<!-- Conteúdo principal -->

<div class="container py-5">
  <div class="p-5 mb-4 bg-white rounded-3 shadow-sm border">
    <div class="container-fluid py-5 text-center">
   
      <h1 class="display-5 fw-bold text-primary">Bem-vindo ao Recrutta Fácil</h1>
      <p class="fs-5 text-secondary">
=======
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

<!-- Conteúdo principal -->
<div class="container py-5">
  <div class="p-5 mb-4 bg-white rounded-3 shadow-sm border">
    <div class="container-fluid py-5 text-center">
      <h1 class="display-5 fw-bold text-primary">Bem-vindo ao RecrutaFácil</h1>
      <p class="fs-4 text-secondary">
>>>>>>> f77853690fc431b619f7b714316b226df6bc3306
        Conectando contratantes e candidatos de forma simples, rápida e 100% eficiente — com ou sem internet.
      </p>
    </div>
  </div>
</div>

<<<<<<< HEAD
<!-- Seção Sobre -->
<section id="sobre" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4 text-primary"><strong>Sobre</strong></h2>
    <p class="fs-5 text-secondary text-center">Conheça mais sobre o Recrutta Fácil e nossos princípios.</p>

    <!-- Primeira Linha: Missão e Quem Somos -->
    <div class="row mt-4">
      <div class="col-md-6 mb-4">
        <h4 class="text-primary"><strong>Missão</strong></h4>
        <p class="text-secondary">Transformar o serviço de recrutamento em uma experiência ágil, justa e acessível, conectando as empresas aos melhores talentos por meio da tecnologia e da humanização dos processos.</p>
      </div>
      <div class="col-md-6 mb-4">
        <h4 class="text-primary"><strong>Quem Somos</strong></h4>
        <p class="text-secondary">Somos uma plataforma dedicada a conectar contratantes e candidatos de forma simples, rápida e eficiente.</p>
      </div>
    </div>

    <!-- Segunda Linha: Valores e Ética -->
    <div class="row">
      <div class="col-md-6 mb-4">
        <h4 class="text-primary"><strong>Valores</strong></h4>
        <ul class="text-secondary">
          <li>Ética e transparência</li>
          <li>Respeito às pessoas</li>
          <li>Compromisso com resultados</li>
        </ul>
      </div>
      <div class="col-md-6 mb-4">
        <h4 class="text-primary"><strong>Ética</strong></h4>
        <p class="text-secondary">Prezamos pela integridade em todos os processos, garantindo igualdade de oportunidades e respeito às diferenças.</p>
      </div>
    </div>

    <!-- Terceira Linha: Criadores -->
    <div class="row">
      <div class="col-md-6 mb-4">
        <h4 class="text-primary"><strong>Criadores</strong></h4>
        <p class="text-secondary">O Recrutta Fácil foi desenvolvido por profissionais apaixonados por tecnologia e gestão de pessoas, com foco em inovação e inclusão.</p>
      </div>
    </div>
  </div>
</section>


<!-- Rodapé -->
<footer class="bg-primary text-white text-center py-4 mt-5 shadow-sm">
  <p class="mb-1">© 2026 Recrutta Fácil - Todos os direitos reservados</p>
=======
<!-- Rodapé -->
<footer class="bg-primary text-white text-center py-4 mt-5 shadow-sm">
  <p class="mb-1">© 2026 🚀 RecrutaFácil - Todos os direitos reservados</p>
>>>>>>> f77853690fc431b619f7b714316b226df6bc3306
  <small>Desenvolvido com <a href="https://getbootstrap.com" target="_blank" class="text-warning fw-bold">Bootstrap</a></small>
</footer>

<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<<<<<<< HEAD
=======

>>>>>>> f77853690fc431b619f7b714316b226df6bc3306
