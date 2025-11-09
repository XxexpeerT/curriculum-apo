<?php
session_start();
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    if($name && filter_var($email, FILTER_VALIDATE_EMAIL)){
        $_SESSION['user_name'] = htmlspecialchars($name);
        $_SESSION['user_email'] = htmlspecialchars($email);
        header('Location: index.php');
        exit;
    } else {
        $error = 'Por favor informe nome e e-mail válido.';
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login — Gerador de Currículos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center" style="min-height:100vh; background:linear-gradient(135deg,#021328 0%,#002b4d 70%);">
<main class="container">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card p-4 shadow-lg">
        <h2 class="mb-3 text-center">Bem-vindo</h2>
        <p class="text-muted text-center">Informe seu nome e e-mail para começar a criar seu currículo.</p>
        <?php if(!empty($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
        <form method="post" class="mt-3">
          <div class="mb-3"><label class="form-label">Nome completo</label><input name="name" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">E-mail</label><input name="email" type="email" class="form-control" required></div>
          <div class="d-flex justify-content-between align-items-center">
            <button class="btn btn-cyan">Entrar</button>
            <small class="text-muted">Sem conta — uso local</small>
          </div>
        </form>
      </div>
      <div class="text-center text-light mt-3 small">Gerador de Currículos — Tema Azul Ciano</div>
    </div>
  </div>
</main>
</body>
</html>
