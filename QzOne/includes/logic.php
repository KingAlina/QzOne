<?php
// Navbar-Button "Anmelden" oder "Hier anmelden" aus Register
if (isset($_POST['login']) && !isset($_POST['passwort']) && !isset($_POST['reg_passwort'])) {
    $zeigeLoginFenster = true;
    $zeigeRegisterFenster = false;
}

// "Jetzt registrieren" aus Login
if (isset($_POST['register']) && !isset($_POST['reg_passwort'])) {
    $zeigeRegisterFenster = true;
    $zeigeLoginFenster = false;
}

// Login-Fenster schließen
if (isset($_POST['close_login'])) {
    $zeigeLoginFenster = false;
}

// Registrier-Fenster schließen
if (isset($_POST['close_register'])) {
    $zeigeRegisterFenster = false;
}

// Login abgeschickt
if (isset($_POST['passwort']) && isset($_POST['nutzername']) && !isset($_POST['register'])) {
    $zeigeLoginFenster = true;
    $zeigeRegisterFenster = false;

    $eingabe  = $_POST['nutzername'];
    $passwort = $_POST['passwort'];

    if (strpos($eingabe, '@') !== false) {
        $meldung = "Du hast dich mit deiner <b>E-Mail</b> angemeldet: " . htmlspecialchars($eingabe);
    } else {
        $meldung = "Du hast dich mit deinem <b>Benutzernamen</b> angemeldet: " . htmlspecialchars($eingabe);
    }
}

// Registrierung abgeschickt
if (isset($_POST['reg_email']) && isset($_POST['reg_passwort'])) {
    $zeigeRegisterFenster = true;
    $zeigeLoginFenster = false;

    $reg_email = $_POST['reg_email'];
    $meldung = "Registrierung erfolgreich! Willkommen, <b>" . htmlspecialchars($reg_email) . "</b>.";
}
?>
