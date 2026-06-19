<?php
$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$texto = $_POST['texto'] ?? '';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Mensagem Recebida</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
        }

        nav {
            background-color: #003366;
            padding: 15px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
            font-weight: bold;
        }

        .container {
            width: 600px;
            margin: 30px auto;
            background: green;
            padding: 20px;
            border-radius: 8px;
        }

         body{
    background: #0f172a;
      color: white;
      font-family: Arial, Helvetica, sans-serif;
   }
    </style>
</head>
<body>

<nav>
    <a href="falecomigo.html">Fale Comigo</a>
    <a href="indique.php">Indique</a>
    <a href="redesocial.php">Rede social</a>
</nav>

<div class="container">
    <h2>Mensagem Recebida</h2>

    <p><strong>Nome:</strong> <?= htmlspecialchars($nome) ?></p>

    <p><strong>E-mail:</strong> <?= htmlspecialchars($email) ?></p>

    <p><strong>Mensagem:</strong> <?= nl2br(htmlspecialchars($texto)) ?></p>

    <hr>

    <p>Recebemos sua mensagem e entraremos em contato em breve.</p>
</div>

</body>
</html>