<?php
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gerador de Currículo - UNIPAR</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Currículo UNIPAR</a>
  </div>
</nav>

<main class="container my-5">
  <form id="cvForm" method="post" action="gerar.php" target="_blank">
    <div class="row">
      <div class="col-md-8">
        <h4>Dados Pessoais</h4>
        <div class="mb-3">
          <label class="form-label">Nome completo</label>
          <input name="nome" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Data de nascimento</label>
          <input name="nascimento" id="nascimento" type="date" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Idade</label>
          <input id="idade" name="idade" class="form-control" readonly>
        </div>

        <div class="mb-3">
          <label class="form-label">Profissão / Área</label>
          <input name="profissao" class="form-control">
        </div>

        <h5 class="mt-4">Experiências Profissionais</h5>
        <div id="experiencias">
          <div class="experience-item mb-2">
            <input name="experiencia_empresa[]" class="form-control mb-1" placeholder="Empresa">
            <input name="experiencia_cargo[]" class="form-control mb-1" placeholder="Cargo">
            <input name="experiencia_periodo[]" class="form-control mb-1" placeholder="Período (ex: Jan 2020 - Atual)">
            <textarea name="experiencia_desc[]" class="form-control mb-3" placeholder="Descrição (responsabilidades)"></textarea>
          </div>
        </div>
        <button id="addExperience" type="button" class="btn btn-sm btn-outline-primary mb-3">+ Adicionar experiência</button>

        <h5 class="mt-3">Referências</h5>
        <div id="referencias">
          <div class="ref-item mb-2">
            <input name="ref_nome[]" class="form-control mb-1" placeholder="Nome da referência">
            <input name="ref_contato[]" class="form-control mb-1" placeholder="Contato (email/telefone)">
          </div>
        </div>
        <button id="addRef" type="button" class="btn btn-sm btn-outline-secondary mb-3">+ Adicionar referência</button>

        <div class="mb-3">
          <label class="form-label">Resumo profissional</label>
          <textarea name="resumo" class="form-control" rows="4"></textarea>
        </div>

        <button class="btn btn-primary" type="submit">Gerar Currículo (abrir em nova aba)</button>
      </div>

      <aside class="col-md-4">
        <h5>Contatos</h5>
        <div class="mb-3">
          <input name="email" class="form-control mb-1" placeholder="Email">
          <input name="telefone" class="form-control" placeholder="Telefone">
        </div>

        <h5 class="mt-4">Localização</h5>
        <input name="cidade" class="form-control mb-1" placeholder="Cidade">
        <input name="estado" class="form-control mb-1" placeholder="Estado">
        <input name="pais" class="form-control" placeholder="País">
      </aside>
    </div>
  </form>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>
