<?php
$meldung = null;
?>
<!doctype html>
<html lang="de">
<head>
  <?php include '../includes/header.php'; ?>
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<main class="container py-5">
  <h1 class="page-heading">Karteisets</h1>
  <p class="page-subtitle">Lernen mit System</p>

  <div class="row row-cols-1 row-cols-md-3 g-4">
    <!-- Beispiel-Set 1 -->
    <div class="col">
      <div class="card feature-card feature-cards">
        <h5 class="feature-title">Spanisch Basics</h5>
        <p>150 Vokabeln mit Bildern und Sprachausgabe.</p>
        <form method="post" action="">
          <button type="submit" name="lernen" class="btn-ja mt-2">Set öffnen</button>
        </form>
      </div>
    </div>

    <!-- Beispiel-Set 2 -->
    <div class="col">
      <div class="card feature-card feature-cards">
        <h5 class="feature-title">Mathematik Formeln</h5>
        <p>Alle wichtigen Formeln mit Beispielen und Erklärungen.</p>
        <form method="post" action="">
          <button type="submit" name="lernen" class="btn-ja mt-2">Set öffnen</button>
        </form>
      </div>
    </div>

    <!-- Beispiel-Set 3 -->
    <div class="col">
      <div class="card feature-card feature-cards">
        <h5 class="feature-title">Biologie Grundlagen</h5>
        <p>Zellaufbau, DNA, Fotosynthese – alles kompakt erklärt.</p>
        <form method="post" action="">
          <button type="submit" name="lernen" class="btn-ja mt-2">Set öffnen</button>
        </form>
      </div>
    </div>
  </div>

  <hr class="my-5">

  <!-- Formular: Eigenes Set erstellen -->
  <section>
    <h2 class="page-heading" style="font-size: 1.8rem;">Eigenes Karteiset erstellen</h2>
    <p class="page-subtitle">Gib deinem Set einen Namen und füge Karten hinzu.</p>

    <form method="post" action="" class="mx-auto" style="max-width: 500px;">
      <input type="text" name="set_titel" class="eingabeFeld" placeholder="Titel des Sets" required>
      <textarea name="set_inhalt" class="eingabeFeld" rows="5" placeholder="Frage - Antwort Paare (jeweils durch Zeilen getrennt)"></textarea>
      <button type="submit" name="erstellen" class="btn-ja mt-2">Set speichern</button>
    </form>
  </section>
</main>

<?php include '../includes/footer.php'; ?>

</body>
</html>
