<?php
$zeigeLoginFenster = false;
$zeigeRegisterFenster = false;
$meldung = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    include 'includes/logic.php';
}
?>
<!doctype html>
<html lang="de">
<head>
  <?php include 'includes/header.php'; ?>
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<?php include 'includes/hero.php'; ?>

<?php include 'includes/features.php'; ?>

<?php include 'includes/popups.php'; ?>

<?php include 'includes/footer.php'; ?>

</body>
</html>
