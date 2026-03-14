<?php
include '../includes/logic.php';

// -------------------- QUIZ-DATEN --------------------
$quizze = [
  "geschichte" => [
    "titel" => "Geschichte Europas",
    "fragen" => [
      ["frage" => "Wann begann der Erste Weltkrieg?",
       "antworten" => ["1912", "1914", "1918", "1920"],
       "korrekt" => "1914"],
      ["frage" => "Wer war der erste Bundeskanzler Deutschlands?",
       "antworten" => ["Konrad Adenauer", "Helmut Kohl", "Willy Brandt", "Angela Merkel"],
       "korrekt" => "Konrad Adenauer"],
      ["frage" => "In welchem Jahr fiel die Berliner Mauer?",
       "antworten" => ["1985", "1987", "1989", "1991"],
       "korrekt" => "1989"]
    ]
  ],
  "mathe" => [
    "titel" => "Mathematik Grundlagen",
    "fragen" => [
      ["frage" => "Was ist 8 × 7?",
       "antworten" => ["54", "56", "64", "49"],
       "korrekt" => "56"],
      ["frage" => "Was ist die Wurzel aus 81?",
       "antworten" => ["7", "8", "9", "10"],
       "korrekt" => "9"]
    ]
  ]
];

// -------------------- LOGIK --------------------
$ergebnis = null;
$ausgewaehltesQuiz = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  if (isset($_POST["quiz_wahl"])) {
    $ausgewaehltesQuiz = $_POST["quiz_wahl"];
  } elseif (isset($_POST["beantwortet"])) {
    $quizKey = $_POST["beantwortet"];
    $quiz = $quizze[$quizKey];
    $punkte = 0;
    foreach ($quiz["fragen"] as $index => $frage) {
      $antwort = $_POST["frage_$index"] ?? null;
      if ($antwort === $frage["korrekt"]) $punkte++;
    }
    $gesamt = count($quiz["fragen"]);
    $prozent = round(($punkte / $gesamt) * 100);
    $ergebnis = [
      "text" => "Du hast <b>$punkte von $gesamt</b> Fragen richtig beantwortet.",
      "prozent" => $prozent
    ];
  }
}
?>
<!doctype html>
<html lang="de">
<head>
  <?php include '../includes/header.php'; ?>
  <link href="../assets/css/style.css" rel="stylesheet">
  <style>
    .quiz-box {
      max-width: 700px;
      margin: 2rem auto;
      background: #fff;
      padding: 2rem;
      border-radius: 16px;
      box-shadow: 0 4px 14px rgba(0,0,0,0.05);
      text-align: left;
    }
    .quiz-box h2 {
      color: var(--qz-blue);
      margin-bottom: 1.5rem;
    }
    .quiz-fragen p {
      font-weight: 600;
      color: #333;
    }
    .quiz-fragen label {
      display: block;
      margin: .4rem 0;
      cursor: pointer;
    }
    .btn-quiz {
      background-color: var(--qz-blue);
      color: #fff;
      border: none;
      border-radius: 8px;
      padding: 10px 22px;
      font-size: 1rem;
      font-weight: 500;
      cursor: pointer;
      transition: background-color 0.2s;
    }
    .btn-quiz:hover {
      background-color: #1b6987;
    }
    .ergebnis-box {
      background: #fff;
      max-width: 600px;
      margin: 3rem auto;
      border-radius: 14px;
      padding: 2rem;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    .ergebnis-box h3 {
      color: var(--qz-green);
      font-size: 1.8rem;
      margin-bottom: 1rem;
    }
    .ergebnis-prozent {
      width: 100%;
      background: #eee;
      height: 18px;
      border-radius: 999px;
      overflow: hidden;
      margin: 1rem 0;
    }
    .ergebnis-prozent-inner {
      height: 100%;
      background: var(--qz-green);
      width: <?= isset($ergebnis['prozent']) ? $ergebnis['prozent'] : 0 ?>%;
      transition: width 0.5s;
    }
  </style>
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<div class="container py-5 text-center">
  <h1 class="page-heading">Tests & Auswertungen</h1>

  <?php if ($ergebnis === null && $ausgewaehltesQuiz === null): ?>
    <h2 class="page-subtitle">Wähle ein Quiz aus:</h2>
    <form method="post" class="mt-3">
      <?php foreach ($quizze as $key => $quiz): ?>
        <button type="submit" name="quiz_wahl" value="<?= $key ?>" class="btn-quiz m-2">
          <?= htmlspecialchars($quiz["titel"]) ?>
        </button>
      <?php endforeach; ?>
    </form>

  <?php elseif ($ausgewaehltesQuiz !== null && $ergebnis === null): ?>
    <?php $quiz = $quizze[$ausgewaehltesQuiz]; ?>
    <div class="quiz-box">
      <h2><?= htmlspecialchars($quiz["titel"]) ?></h2>
      <form method="post">
        <div class="quiz-fragen">
          <?php foreach ($quiz["fragen"] as $index => $frage): ?>
            <p><?= $frage["frage"] ?></p>
            <?php foreach ($frage["antworten"] as $antwort): ?>
              <label>
                <input type="radio" name="frage_<?= $index ?>" value="<?= htmlspecialchars($antwort) ?>" required>
                <?= htmlspecialchars($antwort) ?>
              </label>
            <?php endforeach; ?>
            <hr>
          <?php endforeach; ?>
        </div>
        <button type="submit" name="beantwortet" value="<?= $ausgewaehltesQuiz ?>" class="btn-quiz mt-3">Auswerten</button>
      </form>
    </div>

  <?php else: ?>
    <div class="ergebnis-box">
      <h3>Auswertung</h3>
      <p><?= $ergebnis["text"] ?></p>
      <div class="ergebnis-prozent">
        <div class="ergebnis-prozent-inner"></div>
      </div>
      <form method="post">
        <button type="submit" class="btn-quiz mt-3">Neues Quiz starten</button>
      </form>
    </div>
  <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
