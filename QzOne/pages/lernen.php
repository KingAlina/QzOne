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
  <h1 class="page-heading">Lernen</h1>
  <p class="page-subtitle">Intelligente Lernmodi – übe effizient und behalte den Überblick über deinen Fortschritt.</p>

  <!-- LERNMODI -->
  <div class="row row-cols-1 row-cols-md-3 g-4">
    <!-- Modus 1 -->
    <div class="col">
      <div class="card feature-card feature-learn">
        <h5 class="feature-title">Schnellübung</h5>
        <p>Perfekt für zwischendurch: 5 zufällige Fragen aus deinem aktuellen Thema.</p>
        <form method="post" action="">
          <button type="submit" name="modus_schnell" class="btn-ja mt-2">Jetzt starten</button>
        </form>
      </div>
    </div>

    <!-- Modus 2 -->
    <div class="col">
      <div class="card feature-card feature-learn">
        <h5 class="feature-title">Fokustraining</h5>
        <p>Trainiere gezielt deine Schwächen anhand vorheriger Ergebnisse.</p>
        <form method="post" action="">
          <button type="submit" name="modus_fokus" class="btn-ja mt-2">Jetzt starten</button>
        </form>
      </div>
    </div>

    <!-- Modus 3 -->
    <div class="col">
      <div class="card feature-card feature-learn">
        <h5 class="feature-title">Langzeitmodus</h5>
        <p>Lerne mit Wiederholungsintervallen – basierend auf deinem bisherigen Fortschritt.</p>
        <form method="post" action="">
          <button type="submit" name="modus_langzeit" class="btn-ja mt-2">Jetzt starten</button>
        </form>
      </div>
    </div>
  </div>

  <hr class="my-5">

  <!-- Fortschrittsübersicht -->
  <section>
    <h2 class="page-heading" style="font-size: 1.8rem;">Dein Lernfortschritt</h2>
    <p class="page-subtitle">Hier kannst du sehen, wie du dich in den letzten Sitzungen verbessert hast.</p>

    <div class="inner-card mx-auto" style="max-width: 600px;">
      <p><strong>Letzte Übung:</strong> 7. November 2025</p>
      <p><strong>Richtige Antworten:</strong> 18 / 25</p>
      <p><strong>Verbesserung gegenüber letzter Sitzung:</strong> +12%</p>
      <div style="background-color: #e5e7eb; border-radius: 999px; height: 16px; margin-top: 10px;">
        <div style="width: 72%; background-color: var(--qz-green); height: 16px; border-radius: 999px;"></div>
      </div>
      <p style="margin-top: 8px; color: #444;">Fortschritt: <strong>72%</strong></p>
    </div>
  </section>
</main>

<?php include '../includes/footer.php'; ?>

</body>
</html>
