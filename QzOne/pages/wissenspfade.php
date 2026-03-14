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
  <h1 class="page-heading">Wissenspfade</h1>
  <p class="page-subtitle">Fachübersichten & Zusammenfassungen</p>

  <div class="row row-cols-1 row-cols-md-3 g-4">
    <!-- Physik -->
    <div class="col">
      <div class="card feature-card feature-guides">
        <h5 class="feature-title">Physik Grundlagen</h5>
        <p>Mechanik, Energie, Kräfte und Bewegung – kompakt erklärt und mit Beispielen.</p>
        <form method="post" action="">
          <button type="submit" name="pfad_physik" class="btn-ja mt-2">Ansehen</button>
        </form>
      </div>
    </div>

    <!-- Chemie -->
    <div class="col">
      <div class="card feature-card feature-guides">
        <h5 class="feature-title">Chemie Überblick</h5>
        <p>Atome, Moleküle, Reaktionen – alle Grundlagen zum Nachlesen.</p>
        <form method="post" action="">
          <button type="submit" name="pfad_chemie" class="btn-ja mt-2">Ansehen</button>
        </form>
      </div>
    </div>

    <!-- Geschichte -->
    <div class="col">
      <div class="card feature-card feature-guides">
        <h5 class="feature-title">Geschichte Europas</h5>
        <p>Von der Antike bis zur Neuzeit – chronologische Übersicht mit Kernpunkten.</p>
        <form method="post" action="">
          <button type="submit" name="pfad_geschichte" class="btn-ja mt-2">Ansehen</button>
        </form>
      </div>
    </div>
  </div>

  <hr class="my-5">

  <!-- Eigenen Wissenspfad anlegen -->
  <section>
    <h2 class="page-heading" style="font-size: 1.8rem;">Eigenen Wissenspfad hinzufügen</h2>
    <p class="page-subtitle">Erstelle eine kompakte Themenübersicht oder Zusammenfassung.</p>

    <form method="post" action="" class="mx-auto" style="max-width: 500px;">
      <input type="text" name="pfad_titel" class="eingabeFeld" placeholder="Titel des Wissenspfads" required>
      <textarea name="pfad_inhalt" class="eingabeFeld" rows="6" placeholder="Inhalte oder Gliederung deines Wissenspfads..."></textarea>
      <button type="submit" name="pfad_speichern" class="btn-ja mt-2">Speichern</button>
    </form>
  </section>
</main>

<?php include '../includes/footer.php'; ?>

</body>
</html>
