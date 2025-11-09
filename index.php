<?php
session_start();
if(empty($_SESSION['user_name']) || empty($_SESSION['user_email'])){
    header('Location: login.php');
    exit;
}
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Criador de Currículo — <?php echo $user_name; ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark py-2">
  <div class="container">
    <span class="navbar-text text-light">Gerador de Currículos</span>
    <div class="text-light">Olá, <?php echo $user_name; ?> — <a href="logout.php" class="text-decoration-none text-warning">Sair</a></div>
  </div>
</nav>
<main class="container py-5">
  <section id="landing" class="vh-100 d-flex flex-column justify-content-center align-items-center text-center text-light">
    <h1 class="display-5 fw-bold mb-3">Criador de Currículos</h1>
    <p class="lead mb-4 text-light">Tema Azul Ciano • 3 etapas • Moderno</p>
    <button id="startBtn" class="btn btn-cyan btn-lg">Iniciar Criação de Currículo</button>
    <div class="mt-3 text-muted small">Logado como: <?php echo $user_email; ?></div>
  </section>

  <section id="wizard" class="d-none">
    <div class="card shadow-lg p-4">
      <div class="d-flex align-items-center mb-3">
        <h3 class="mb-0">Criador de Currículo</h3>
        <div class="progress flex-grow-1 ms-4" style="height:10px">
          <div id="progressBar" class="progress-bar" style="width:33%"></div>
        </div>
      </div>

      <form id="cvForm" method="post" action="generate.php" target="_blank" enctype="multipart/form-data" novalidate>
        <!-- Step 1 -->
        <div class="step" data-step="1">
          <h5>1 — Informações Pessoais</h5>
          <div class="row g-3 mt-2">
            <div class="col-md-8"><label class="form-label">Nome completo*</label><input required id="nome" name="nome" class="form-control" value="<?php echo htmlspecialchars($user_name); ?>"></div>
            <div class="col-md-4"><label class="form-label">Foto (JPEG/PNG)</label><input id="foto" name="foto" type="file" accept="image/jpeg,image/png" class="form-control"></div>

            <div class="col-md-4"><label class="form-label">Data de Nascimento</label><input name="nascimento" type="date" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Estado Civil</label><select name="estado_civil" class="form-select"><option value="">--</option><option>Solteiro(a)</option><option>Casado(a)</option><option>Divorciado(a)</option><option>Viúvo(a)</option></select></div>
            <div class="col-md-4"><label class="form-label">Nacionalidade</label><input name="nacionalidade" class="form-control" placeholder="Ex: Brasileira"></div>

            <div class="col-md-6"><label class="form-label">Nome da Mãe</label><input name="mae" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Nome do Pai</label><input name="pai" class="form-control"></div>

            <div class="col-md-4"><label class="form-label">CPF</label><input name="cpf" id="cpf" class="form-control" placeholder="000.000.000-00"></div>
            <div class="col-md-4"><label class="form-label">RG</label><input name="rg" class="form-control" placeholder="MG-12.345.678"></div>
            <div class="col-md-4"><label class="form-label">CEP</label><input name="cep" id="cep" class="form-control" placeholder="00000-000"></div>

            <div class="col-md-6"><label class="form-label">Endereço Completo</label><input name="endereco" class="form-control" placeholder="Rua, nº, Bairro, Cidade - UF"></div>
            <div class="col-md-6"><label class="form-label">Título Profissional</label><input name="titulo" class="form-control" placeholder="Ex: Analista Contábil"></div>

            <div class="col-md-6"><label class="form-label">Escolaridade</label><select name="escolaridade" class="form-select"><option value="">--</option><option>Fundamental</option><option>Médio</option><option>Técnico</option><option>Superior</option><option>Pós-graduação</option><option>Mestrado</option><option>Doutorado</option></select></div>
            <div class="col-md-6"><label class="form-label">Gênero</label><select name="genero" class="form-select"><option value="">--</option><option>Masculino</option><option>Feminino</option><option>Prefiro não informar</option></select></div>

            <div class="col-md-6"><label class="form-label">E-mail*</label><input required id="email" name="email" type="email" class="form-control" value="<?php echo htmlspecialchars($user_email); ?>"></div>
            <div class="col-md-6"><label class="form-label">Telefone*</label><input required id="telefone" name="telefone" class="form-control" placeholder="+55 (21) 9XXXX-XXXX"></div>

            <div class="col-12"><label class="form-label">Resumo profissional</label><textarea name="resumo" maxlength="800" class="form-control" rows="3"></textarea></div>
            <div class="col-12"><div id="step1Error" class="alert alert-danger d-none"></div></div>
          </div>
        </div>

        <!-- Step 2 -->
        <div class="step d-none" data-step="2">
          <h5>2 — Formação & Experiência</h5>
          <div class="mt-3">
            <h6>Formação</h6>
            <div id="educations">
              <div class="education entry border rounded p-3 mb-2">
                <div class="row g-2">
                  <div class="col-md-4"><input name="edu_nivel[]" class="form-control" placeholder="Nível (Ex: Superior)"></div>
                  <div class="col-md-5"><input name="edu_instituicao[]" class="form-control" placeholder="Instituição"></div>
                  <div class="col-md-3"><input name="edu_periodo[]" class="form-control" placeholder="Período"></div>
                </div>
                <div class="text-end mt-2"><button type="button" class="btn btn-sm btn-danger removeBtn">Remover</button></div>
              </div>
            </div>
            <button id="addEdu" type="button" class="btn btn-outline-light btn-sm mt-2">Adicionar formação</button>

            <h6 class="mt-4">Experiência</h6>
            <div id="experiences">
              <div class="experience entry border rounded p-3 mb-2">
                <div class="row g-2">
                  <div class="col-md-4"><input name="exp_cargo[]" class="form-control" placeholder="Cargo"></div>
                  <div class="col-md-4"><input name="exp_empresa[]" class="form-control" placeholder="Empresa"></div>
                  <div class="col-md-4"><input name="exp_periodo[]" class="form-control" placeholder="Período"></div>
                  <div class="col-12 mt-2"><textarea name="exp_desc[]" class="form-control" rows="2" placeholder="Responsabilidades / conquistas"></textarea></div>
                </div>
                <div class="text-end mt-2"><button type="button" class="btn btn-sm btn-danger removeBtn">Remover</button></div>
              </div>
            </div>
            <button id="addExp" type="button" class="btn btn-outline-light btn-sm mt-2">Adicionar experiência</button>
          </div>
        </div>

        <!-- Step 3 -->
        <div class="step d-none" data-step="3">
          <h5>3 — Habilidades, Idiomas & Certificações</h5>
          <div class="mt-3">
            <label class="form-label">Habilidades (separe por vírgula)</label><input name="habilidades" class="form-control" placeholder="Ex: Excel, Power BI">
            <div class="mt-3">
              <h6>Idiomas</h6>
              <div id="idiomas">
                <div class="d-flex gap-2 mb-2">
                  <input name="idioma_nome[]" class="form-control" placeholder="Idioma (Ex: Inglês)">
                  <select name="idioma_nivel[]" class="form-select" style="max-width:180px"><option>Básico</option><option>Intermediário</option><option>Avançado</option></select>
                </div>
              </div>
              <button id="addIdioma" type="button" class="btn btn-outline-light btn-sm mt-2">Adicionar idioma</button>
            </div>

            <div class="mt-3">
              <h6>Certificações</h6>
              <div id="certs">
                <div class="d-flex gap-2 mb-2">
                  <input name="cert_nome[]" class="form-control" placeholder="Nome da certificação">
                  <input name="cert_inst[]" class="form-control" placeholder="Instituição">
                  <input name="cert_ano[]" class="form-control" placeholder="Ano" style="max-width:100px">
                </div>
              </div>
              <button id="addCert" type="button" class="btn btn-outline-light btn-sm mt-2">Adicionar certificação</button>
            </div>

            <div class="mt-3">
              <h6>Modelo Visual</h6>
              <div class="d-flex gap-2">
                <label class="card p-2" style="cursor:pointer"><input type="radio" name="modelo" value="modern" checked> Modern — Coluna lateral</label>
                <label class="card p-2" style="cursor:pointer"><input type="radio" name="modelo" value="clean"> Clean — Clássico</label>
              </div>
            </div>
          </div>
        </div>

        <div class="d-flex justify-content-between mt-4">
          <button type="button" id="prevBtn" class="btn btn-outline-light d-none">Voltar</button>
          <div><button type="button" id="nextBtn" class="btn btn-cyan">Próximo</button> <button type="submit" id="generateBtn" class="btn btn-success d-none">Gerar Currículo</button></div>
        </div>

      </form>
    </div>
  </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
