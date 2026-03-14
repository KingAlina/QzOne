<!-- LOGIN-FENSTER -->
<div class="anmelde-hintergrund <?php if (!$zeigeLoginFenster) echo 'unsichtbar'; ?>">
  <div class="popup-fenster">
    <form method="post" action="" class="schliessen-form">
      <button type="submit" name="close_login" class="schliessen-btn">&times;</button>
    </form>
    <form method="post" action="">
      <h2>Login</h2>
      <p>Melde dich mit deinem Benutzernamen oder deiner E-Mail an:</p>
      <input type="text" name="nutzername" placeholder="E-Mail oder Benutzername" class="eingabeFeld" required>
      <input type="password" name="passwort" placeholder="Passwort" class="eingabeFeld" required>
      <button type="submit" class="btn-ja">Einloggen</button>
      <div class="untertext">
        Kein Konto?
        <button type="submit" name="register">Jetzt registrieren</button>
      </div>
    </form>
  </div>
</div>

<!-- REGISTRIER-FENSTER -->
<div class="anmelde-hintergrund <?php if (!$zeigeRegisterFenster) echo 'unsichtbar'; ?>">
  <div class="popup-fenster">
    <form method="post" action="" class="schliessen-form">
      <button type="submit" name="close_register" class="schliessen-btn">&times;</button>
    </form>
    <form method="post" action="">
      <h2>Registrieren</h2>
      <p>Erstelle dein kostenloses QzOne-Konto:</p>
      <input type="text" name="reg_name" placeholder="Vollständiger Name" class="eingabeFeld" required>
      <input type="email" name="reg_email" placeholder="E-Mail-Adresse" class="eingabeFeld" required>
      <input type="password" name="reg_passwort" placeholder="Passwort" class="eingabeFeld" required>
      <button type="submit" class="btn-ja">Konto erstellen</button>
      <div class="untertext">
        Schon ein Konto?
        <button type="submit" name="login">Hier anmelden</button>
      </div>
    </form>
  </div>
</div>
