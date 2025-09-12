<?php
$faculdade = "Fatec Jahu";
?>

<!-- JAMAIS REALIZE ECHO ANTES DO <!DOCTYPE html> -->

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTML + PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<h1>PHP + HTML</h1>

<a href="https://fatecjahu.edu.br/" target="_blank" class ="btn btn-danger">
    <?php echo $faculdade; ?>
</a>

<?php 
$local = "Rua Frei Galvão, s/n - Jaú, SP";
$foto = "https://bkpsitecpsnew.blob.core.windows.net/uploadsitecps/sites/1/2020/10/fatec-jahu.jpg";
$telefone = "(14) 3624-8000";
$email = "contato@fatecjahu.edu.br";
$html = "<div class='alert alert-danger mx-5' role='alert'>  $faculdade</div>";
echo $html;
?>

<div class="card" style="width: 18rem;">
  <img src="<?= $foto ?>" class="card-img-top" alt="<?php echo $faculdade; ?>">
  <div class="card-body">
    <h5 class="card-title"><?php echo $faculdade; ?></h5>
    <p class="card-text"><?= $local ?></p>
    <a href="local:<?= $local ?>"><?= $local ?></a>
    
    <p class="card-text"><?= $telefone ?></p>
    <a href="tel:<?= $telefone ?>"><?= $telefone ?></a>
    
    <p class="card-text"><?= $email ?></p>
    <a href="email:<?= $email ?>"><?= $email ?></a>

    <a href="#" class="btn btn-primary">Go somewhere</a>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>

</body>

</html>