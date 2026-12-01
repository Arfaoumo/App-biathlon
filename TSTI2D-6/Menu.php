<?php
session_start();
$profil = $_SESSION['profil'] ?? null;
if ($profil === null) {
    header('Location: connexion.php', true, 303);
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="Menu.css">
  <title>Sessions</title>
</head>
<body>
  <h1>Bienvenue <?= htmlspecialchars($profil['prenom'] . ' ' . $profil['nom'], ENT_QUOTES, 'UTF-8') ?></h1>
  <center>
    <label for="sessionSelect">Choisir une session</label>
    <select class="box" id="sessionSelect" data-profil="<?= $profil['id'] ?>">
      <option value="">Choisir une date</option>
    </select>
    <button type="button" id="Session">Nouvelle session</button>
    <button type="button" id="ouvrirSession" disabled>Ouvrir la session</button>
  </center>

  <script>
    const select = document.getElementById('sessionSelect');
    const ouvrir = document.getElementById('ouvrirSession');
    const cle = 'biathlon:sessions:' + select.dataset.profil;
    const format = new Intl.DateTimeFormat('fr-FR');
    const sessions = new Set((localStorage.getItem(cle) || '').split(',').filter(Boolean));

    function ajouterDate(date) {
      select.add(new Option(date, date));
    }

    sessions.forEach(ajouterDate);
    select.addEventListener('change', () => { ouvrir.disabled = !select.value; });
    document.getElementById('Session').addEventListener('click', () => {
      const date = format.format(new Date());
      if (!sessions.has(date)) {
        sessions.add(date);
        localStorage.setItem(cle, [...sessions].join(','));
        ajouterDate(date);
      }
      select.value = date;
      ouvrir.disabled = false;
    });
    ouvrir.addEventListener('click', () => {
      if (select.value) {
        location.href = 'session.html?' + new URLSearchParams({ date: select.value });
      }
    });
  </script>
</body>
</html>
