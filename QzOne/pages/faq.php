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
  <h1 class="page-heading">FAQ</h1>
  <p class="page-subtitle">Antworten auf häufig gestellte Fragen</p>

  <div class="accordion mx-auto text-start" style="max-width: 700px;">

    <!-- Frage 1 -->
    <div class="card mb-3">
      <div class="card-header feature-learn rounded-3">
        <strong>Wie kann ich ein neues Quiz erstellen?</strong>
      </div>
      <div class="card-body bg-white rounded-bottom">
        Gehe einfach oben auf <b>+ Erstellen</b>. Dort kannst du Titel, Beschreibung und Fragen eingeben und speichern.
      </div>
    </div>

    <!-- Frage 2 -->
    <div class="card mb-3">
      <div class="card-header feature-cards rounded-3">
        <strong>Was kann ich auf QzOne alles machen?</strong>
      </div>
      <div class="card-body bg-white rounded-bottom">
        Du kannst Quizze erstellen und spielen, Karteisets nutzen, eigene Lernpfade anlegen und deinen Lernfortschritt verfolgen.
      </div>
    </div>

    <!-- Frage 3 -->
    <div class="card mb-3">
      <div class="card-header feature-tests rounded-3">
        <strong>Was bringt mir es mir, ein Konto zu erstellen?</strong>
      </div>
      <div class="card-body bg-white rounded-bottom">
        Mit einem Konto kannst du deine Fortschritte speichern, eigene Inhalte erstellen und auf allen Geräten darauf zugreifen. Du hast nicht nur auf alle Quizze Zugriff, sondern kannst auch deine eigenen Lernmaterialien anlegen und verwalten.
      </div>
    </div>

    <!-- Frage 4 -->
    <div class="card mb-3">
      <div class="card-header feature-guides rounded-3">
        <strong>Welche Themen kann ich lernen?</strong>
      </div>
      <div class="card-body bg-white rounded-bottom">
        Es gibt zahlreiche Themen – von Sprachen und Naturwissenschaften bis hin zu Geschichte und Allgemeinwissen.
      </div>
    </div>

    <!-- Frage 5 -->
    <div class="card mb-3">
      <div class="card-header feature-pink rounded-3" style="background-color:#fce4ef;">
        <strong>Was ist QzOne?</strong>
      </div>
      <div class="card-body bg-white rounded-bottom">
        QzOne ist eine Plattform zum Lernen, Üben und Testen mit Karteikarten, Quizzes und Lernpfaden – alles kostenlos.
      </div>
    </div>

  </div>

</main>

<?php include '../includes/footer.php'; ?>

</body>
</html>
