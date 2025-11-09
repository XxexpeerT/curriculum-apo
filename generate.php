<?php
session_start();
function esc($v){ return htmlspecialchars(trim($v)); }
date_default_timezone_set('America/Sao_Paulo');

$errors = [];
$nome = esc($_POST['nome'] ?? ($_SESSION['user_name'] ?? ''));
$email = esc($_POST['email'] ?? ($_SESSION['user_email'] ?? ''));
$telefone = esc($_POST['telefone'] ?? '');
if(!$nome) $errors[] = 'Nome é obrigatório.';
if(!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'E-mail inválido.';
if(!$telefone) $errors[] = 'Telefone é obrigatório.';

// photo upload handling
$photo_url = '';
if(isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE){
    $f = $_FILES['foto'];
    if($f['error'] !== UPLOAD_ERR_OK){
        $errors[] = 'Erro no upload da foto.';
    } else {
        $allowed = ['image/jpeg'=>'jpg','image/png'=>'png'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mtype = finfo_file($finfo, $f['tmp_name']);
        finfo_close($finfo);
        if(!array_key_exists($mtype, $allowed)){
            $errors[] = 'Tipo de arquivo não permitido. Use JPEG ou PNG.';
        } elseif($f['size'] > 2 * 1024 * 1024){
            $errors[] = 'Arquivo muito grande. Máx 2MB.';
        } else {
            $ext = $allowed[$mtype];
            $uploads_dir = __DIR__ . '/uploads';
            if(!is_dir($uploads_dir)) mkdir($uploads_dir, 0755, true);
            $name = 'photo_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
            $dest = $uploads_dir . '/' . $name;
            if(!move_uploaded_file($f['tmp_name'], $dest)){
                $errors[] = 'Falha ao salvar a foto.';
            } else {
                $photo_url = 'uploads/' . $name;
            }
        }
    }
}

if(count($errors) > 0){
    ?><!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Erros</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="p-4"><div class="container"><div class="alert alert-danger"><h5>Foram encontrados erros:</h5><ul><?php foreach($errors as $e) echo '<li>'.esc($e).'</li>'; ?></ul><a href="index.php" class="btn btn-secondary">Voltar</a></div></div></body></html><?php exit; }
$generated_at = date('d/m/Y H:i');
// Personal block
$personal = [
 'Data de Nascimento' => esc($_POST['nascimento'] ?? ''),
 'Estado Civil' => esc($_POST['estado_civil'] ?? ''),
 'Nacionalidade' => esc($_POST['nacionalidade'] ?? ''),
 'Nome da Mãe' => esc($_POST['mae'] ?? ''),
 'Nome do Pai' => esc($_POST['pai'] ?? ''),
 'CPF' => esc($_POST['cpf'] ?? ''),
 'RG' => esc($_POST['rg'] ?? ''),
 'CEP' => esc($_POST['cep'] ?? ''),
 'Endereço' => esc($_POST['endereco'] ?? ''),
 'Escolaridade' => esc($_POST['escolaridade'] ?? ''),
 'Gênero' => esc($_POST['genero'] ?? ''),
 'E-mail' => $email,
 'Telefone' => $telefone,
 'Título Profissional' => esc($_POST['titulo'] ?? '')
];
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Currículo — <?php echo $nome;?></title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/css/style.css" rel="stylesheet"><style>@media print{body{background:white} .no-print{display:none}}</style></head><body class="p-4"><div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div class="d-flex align-items-center">
      <?php if($photo_url): ?><img src="<?php echo $photo_url;?>" alt="Foto" class="me-3 cv-photo"><?php endif; ?>
      <div>
        <h1 class="mb-0"><?php echo $nome ?: 'Nome'; ?></h1>
        <div class="text-muted"><?php echo $personal['Título Profissional']; ?></div>
      </div>
    </div>
    <div class="text-end text-muted small"><?php echo $generated_at; ?></div>
  </div>

  <section class="mb-3">
    <div class="card p-3">
      <h5 class="mb-2">Informações Pessoais</h5>
      <div class="row">
        <?php foreach($personal as $k=>$v){ if($v) echo '<div class="col-md-6"><strong>'.$k.':</strong> '.$v.'</div>'; } ?>
      </div>
    </div>
  </section>

  <?php if(!empty($_POST['resumo'])): ?><section class="mb-3"><h5>Resumo Profissional</h5><p><?php echo nl2br(esc($_POST['resumo'])); ?></p></section><?php endif; ?>

  <section class="mb-3"><h5>Formação</h5><?php if(!empty($_POST['edu_instituicao'])){ for($i=0;$i<count($_POST['edu_instituicao']);$i++){ $nivel = esc($_POST['edu_nivel'][$i] ?? ''); $inst = esc($_POST['edu_instituicao'][$i] ?? ''); $per = esc($_POST['edu_periodo'][$i] ?? ''); if($inst||$nivel) echo '<div class="mb-2"><strong>'.$nivel.' — '.$inst.'</strong><div class="text-muted small">'.$per.'</div></div>'; } } ?></section>

  <section class="mb-3"><h5>Experiência</h5><?php if(!empty($_POST['exp_cargo'])){ for($i=0;$i<count($_POST['exp_cargo']);$i++){ $cargo = esc($_POST['exp_cargo'][$i] ?? ''); $empresa = esc($_POST['exp_empresa'][$i] ?? ''); $per = esc($_POST['exp_periodo'][$i] ?? ''); $desc = esc($_POST['exp_desc'][$i] ?? ''); if($cargo||$empresa) echo '<div class="mb-3"><strong>'.$cargo.' — '.$empresa.'</strong><div class="text-muted small">'.$per.'</div><div>'.$desc.'</div></div>'; } } ?></section>

  <section class="mb-3"><h5>Habilidades</h5><p><?php echo nl2br(esc($_POST['habilidades'] ?? '')); ?></p>
  <?php if(!empty($_POST['idioma_nome'])){ echo '<h6 class="mt-2">Idiomas</h6>'; for($i=0;$i<count($_POST['idioma_nome']);$i++){ $iNome = esc($_POST['idioma_nome'][$i] ?? ''); $iNivel = esc($_POST['idioma_nivel'][$i] ?? ''); if($iNome) echo '<div>'.$iNome.' — '.$iNivel.'</div>'; } } ?>
  <?php if(!empty($_POST['cert_nome'])){ echo '<h6 class="mt-2">Certificações</h6>'; for($i=0;$i<count($_POST['cert_nome']);$i++){ $cNome = esc($_POST['cert_nome'][$i] ?? ''); $cInst = esc($_POST['cert_inst'][$i] ?? ''); $cAno = esc($_POST['cert_ano'][$i] ?? ''); if($cNome) echo '<div>'.$cNome.' — '.$cInst.' ('.$cAno.')</div>'; } } ?>
  <?php if(!empty($_POST['links'])) echo '<h6 class="mt-2">Links</h6><p>'.nl2br(esc($_POST['links'])).'</p>'; ?>
  </section>

  <div class="mt-4 no-print d-flex justify-content-between align-items-center">
    <div class="text-muted small">Gerado em <?php echo $generated_at; ?></div>
    <div><button onclick="window.print()" class="btn btn-cyan">Imprimir / Salvar como PDF</button> <a href="index.php" class="btn btn-link">Voltar</a></div>
  </div>

</div></body></html>
