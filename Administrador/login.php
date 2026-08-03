<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>DFA_Iniciar Sesión</title>
  <link rel="stylesheet" href="../css/styles.css" />
  <link rel="stylesheet" href="../css/styles_login.css" />
  <link rel="stylesheet" href="../css/styles_Formularios.css" />
  <link rel="icon" type="image/jpeg" href="DFA_IMG/logo.png" />
</head>
<body>
  <div class="sub-header"></div>
  <div class="header"><h1>Digital Finger Access V2</h1></div>
  <div class="sub-header">UATX</div>

  <div class="main-content">
    <h2>Inicio de Sesión</h2>

    <?php if (!empty($_SESSION['login_error'])): ?>
      <div class="alert error" style="margin:10px auto;max-width:420px;color:#b00020;">
        <?php echo htmlspecialchars($_SESSION['login_error'], ENT_QUOTES, 'UTF-8'); unset($_SESSION['login_error']); ?>
      </div>
    <?php endif; ?>

    <div class="background-garza"></div>

    <main class="form-box">
      <form action="loginL.php" method="post" autocomplete="off">
        <div class="form-group">
          <label for="matricula">Usuario:</label>
          <input type="text" id="matricula" name="matricula" required />
        </div>
        <div class="form-group">
          <label for="contrasena">Contraseña:</label>
          <input type="password" id="contrasena" name="contrasena" required />
        </div>
        <div class="button-group">
          <button type="submit" class="button">Ingresar</button>
        </div>
      </form>
    </main>
  </div>

  <img src="../DFA_IMG/garza2.png" alt="Garza" style="
    position:absolute; bottom:-150px; left:50%; transform:translateX(-50%);
    height:250px; opacity:1;" />
</body>
</html>
