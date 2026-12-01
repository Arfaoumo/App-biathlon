<?php
session_start();

$creation = ($_GET['mode'] ?? '') === 'creation' || ($_POST['mode'] ?? '') === 'creation';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prenom = is_string($_POST['prenom'] ?? null) ? trim($_POST['prenom']) : '';
    $nom = is_string($_POST['nom'] ?? null) ? trim($_POST['nom']) : '';
    $format = "/\A[\p{L}\p{M}][\p{L}\p{M} '\x{2019}-]{0,59}\z/u";

    if (!preg_match($format, $prenom) || !preg_match($format, $nom)) {
        $erreur = 'Saisis un prénom et un nom valides.';
    } else {
        $dossier = dirname(__DIR__) . '/.local';
        $id = hash('sha256', $prenom . "\n" . $nom);
        $profil = $dossier . '/' . $id;

        if ($creation) {
            if (!is_dir($dossier) && !@mkdir($dossier, 0700) && !is_dir($dossier)) {
                $erreur = 'Le dossier des profils est inaccessible.';
            } else {
                $fichier = @fopen($profil, 'x');
                if ($fichier !== false) {
                    fclose($fichier);
                } else {
                    $erreur = is_file($profil) ? 'Ce profil existe déjà.' : 'Impossible de créer le profil.';
                }
            }
        } elseif (!is_file($profil)) {
            $erreur = 'Ce profil est introuvable.';
        }

        if ($erreur === '') {
            session_regenerate_id(true);
            $_SESSION['profil'] = ['id' => $id, 'prenom' => $prenom, 'nom' => $nom];
            header('Location: Menu.php', true, 303);
            exit;
        }
    }
}

$titre = $creation ? 'Créer un nouveau profil' : 'Se connecter à son profil';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $titre ?></title>
  <link rel="stylesheet" href="connexion.css">
</head>
<body>
  <div class="c">
    <p class="item"><?= $titre ?></p>
    <?php if ($erreur !== ''): ?>
      <p role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <form action="connexion.php" method="post">
      <?php if ($creation): ?><input type="hidden" name="mode" value="creation"><?php endif; ?>
      <input type="text" name="prenom" class="prenom" aria-label="Prénom" placeholder="Ton prénom..." maxlength="60" required>
      <br>
      <input type="text" name="nom" class="nom" aria-label="Nom" placeholder="Ton nom..." maxlength="60" required>
      <br><br>
      <button type="submit"><?= $creation ? 'Créer' : 'Se connecter' ?></button>
    </form>
    <a href="<?= $creation ? 'connexion.php' : 'connexion.php?mode=creation' ?>"><?= $creation ? 'Se connecter' : 'Créer un profil' ?></a>
  </div>
  <a href="index.html" class="back-button">Retour</a>
</body>
</html>
