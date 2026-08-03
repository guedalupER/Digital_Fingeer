<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>DFA-Acceso Especial</title>
  <link rel="stylesheet" href="../../css/styles.css" />
  <link rel="stylesheet" href="../../css/styles_Formularios.css" />

  <link rel="icon" type="image/jpeg" href="../../DFA_IMG/logo.png" />
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Ultra&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Yinmar&display=swap" rel="stylesheet">
</head>
<body>
  <div class="sub-header"></div>
  <div class="header">
    <h1>Digital Finger Access V2</h1>
  </div>
  <div class="sub-header">UATX</div>
  <div class="background-garza"></div>

  <div class="main-content">
    <img src="../../DFA_IMG/escudo_uatx.png" alt="Escudo" class="logo" />
    <img src="../../DFA_IMG/escudo2.png" alt="FCByT" class="fcbiyt" />

    <h2>Acceso Especial</h2>

    <form action="verificar_nombre.php" method="POST" class="form-box">
      <div class="form-group">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required 
               pattern="^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$" 
               title="Solo se permiten letras y espacios">
      </div>

      <div class="form-group">
        <label for="motivo">Motivo:</label>
        <input type="text" id="motivo" name="motivo" required 
               pattern="^[A-Za-zÁÉÍÓÚáéíóúÑñ0-9\s.,!?\-]+$" 
               title="Solo se permiten letras, números, espacios y signos de puntuación básicos">
      </div>
      <div class="button-group">
        <button class="button" type="submit">Guardar</button>
        <button class="button" type="button" onclick="redirigir()">Cancelar</button>
      </div>
    </form>
  </div>

  <script>
    function redirigir() {
      window.location.href = "../menu.html";
    }
  </script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

  <?php if (isset($_GET['mensaje']) && isset($_GET['tipo'])): ?>
    <script>
      $(document).ready(function() {
        toastr.options = {
          "closeButton": true,
          "progressBar": true,
          "positionClass": "toast-top-right",
          "timeOut": "3000"
        };
        toastr["<?= $_GET['tipo'] ?>"]("<?= urldecode($_GET['mensaje']) ?>");
      });
    </script>
  <?php endif; ?>
    <img src="../../DFA_IMG/garza1.png" alt="garzaform" class="garzaform" />
</body>
</html>