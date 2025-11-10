<?php
function s($v){ return htmlspecialchars(trim($v)); }

$nome = s($_POST['nome'] ?? '');
$idade = s($_POST['idade'] ?? '');
$profissao = s($_POST['profissao'] ?? '');
$resumo = nl2br(s($_POST['resumo'] ?? ''));

$email = s($_POST['email'] ?? '');
$telefone = s($_POST['telefone'] ?? '');
$cidade = s($_POST['cidade'] ?? '');
$estado = s($_POST['estado'] ?? '');
$pais = s($_POST['pais'] ?? '');

$exp_empresas = $_POST['experiencia_empresa'] ?? [];
$exp_cargos = $_POST['experiencia_cargo'] ?? [];
$exp_periodos = $_POST['experiencia_periodo'] ?? [];
$exp_descs = $_POST['experiencia_desc'] ?? [];

$ref_nomes = $_POST['ref_nome'] ?? [];
$ref_contatos = $_POST['ref_contato'] ?? [];
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Currículo - <?= $nome ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style/style.css">
  <style>
    @media print { .no-print{ display:none !important; } }
  </style>
</head>
<body>
<div class="container my-4">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1 class="mb-0"><?= $nome ?></h1>
      <p class="text-muted mb-0"><?= $profissao ?> • <?= $idade ?> anos</p>
      <p class="mb-0 small"><?= $cidade ?> <?= $estado ?> <?= $pais ?></p>
    </div>
    <div class="no-print">
      <button class="btn btn-success" onclick="window.print()">Imprimir / Baixar (Ctrl+P)</button>
      <a class="btn btn-secondary" href="index.php">Editar</a>
    </div>
  </div>

  <hr>

  <h5>Resumo</h5>
  <p><?= $resumo ?></p>

  <h5 class="mt-3">Experiência</h5>
  <?php
  for($i=0; $i<count($exp_empresas); $i++):
    $empresa = s($exp_empresas[$i] ?? '');
    if(empty($empresa)) continue;
    $cargo = s($exp_cargos[$i] ?? '');
    $periodo = s($exp_periodos[$i] ?? '');
    $desc = nl2br(s($exp_descs[$i] ?? ''));
  ?>
    <div class="mb-3">
      <h6 class="mb-0"><?= $cargo ?> — <?= $empresa ?></h6>
      <small class="text-muted"><?= $periodo ?></small>
      <p class="mt-1"><?= $desc ?></p>
    </div>
  <?php endfor; ?>

  <h5 class="mt-3">Contatos</h5>
  <p class="mb-1"><?= $email ?> • <?= $telefone ?></p>

  <h5 class="mt-3">Referências</h5>
  <ul>
  <?php
  for($i=0;$i<count($ref_nomes);$i++):
    $rnome = s($ref_nomes[$i] ?? '');
    $rcont = s($ref_contatos[$i] ?? '');
    if(empty($rnome)) continue;
  ?>
    <li><?= $rnome ?> — <?= $rcont ?></li>
  <?php endfor; ?>
  </ul>
</div>
</body>
</html>
