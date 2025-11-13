<?php
require_once "../code.php";
  if ($_SERVER['REQUEST_METHOD'] === 'POST') 
  {
    session_start();
    if (!empty($_POST['nom'])) 
    {
      $_SESSION['nom'] = $_POST['nom'];
    }
    session_write_close();
  }
  elseif (isset($_COOKIE[session_name()])) 
  {
    // Permettre la lecture d'une session existante sans en créer une nouvelle
    session_start();
  }

  if (isset($_SESSION['nom']))
  {
    $nom = $_SESSION['nom'];
  }

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Serveur</title>
</head>

<body>
  <h1>Serveur 1</h1>

  <?php if (isset($nom)) : ?>
    <h2>Votre couleur préférée est : <?= $nom ?></h2>
  <?php endif; ?>

  <form method="post">
    <input type="text" name="nom" />
    <input type="submit" value="Envoyer">
  </form>
</body>

</html>