<?php
$meldung = null;

// Wenn das Formular abgeschickt wurde
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $quiz_titel = htmlspecialchars($_POST['quiz_titel']);
    $quiz_beschreibung = htmlspecialchars($_POST['quiz_beschreibung']);
    $quiz_fragen = htmlspecialchars($_POST['quiz_fragen']);

    // Hier könnte man später eine Speicherung in DB hinzufügen
    $meldung = "Quiz <b>„$quiz_titel“</b> wurde erfolgreich erstellt!";
}
?>
<!doctype html>
<html lang="de">
<head>
  <?php include '../includes/header.php'; ?>
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<main class="container py-5">
  <h1 class="page-heading">Eigenes Quiz erstellen</h1>
  <p class="page-subtitle">Erstelle dein individuelles Quiz mit Fragen und Antworten.</p>

  <form method="post" action="" class="mx-auto" style="max-width: 600px;">
    <input type="text" name="quiz_titel" class="eingabeFeld" placeholder="Titel des Quizzes" required>

    <textarea name="quiz_beschreibung" class="eingabeFeld" rows="3" placeholder="Kurze Beschreibung (optional)"></textarea>

    <textarea name="quiz_fragen" class="eingabeFeld" rows="8"
      placeholder="Fragen und Antworten im Format:
Frage 1 - Antwort 1
Frage 2 - Antwort 2
Frage 3 - Antwort 3"></textarea>

    <button type="submit" class="btn-ja mt-3">Quiz speichern</button>
  </form>

  <?php if ($meldung): ?>
    <p class="meldung"><?= $meldung ?></p>
  <?php endif; ?>

  <hr class="my-5">

  <section>
    <h2 class="page-heading" style="font-size: 1.8rem;">Tipp</h2>
    <p class="page-subtitle">
      Du kannst deine erstellten Quizzes später unter <b>Tests & Auswertungen</b> aufrufen und spielen.
    </p>
  </section>
</main>

<?php include '../includes/footer.php'; ?>

</body>
</html>
