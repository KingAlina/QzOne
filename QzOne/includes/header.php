<?php
// Dynamischer Basis-Pfad: funktioniert sowohl in / als auch in /pages/
$basePath = (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../' : '';
?>
<meta charset="utf-8">
<title>QzOne</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Haupt-Stil -->
<link href="<?= $basePath ?>assets/css/style.css" rel="stylesheet">
