  <div id="encabezado">
    <h1>Contacto</h1>
  </div>

<?php include("includes/header.php"); ?>


<h2>Formulario de Contacto</h2>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = htmlspecialchars($_POST['nombre']);
    $email = htmlspecialchars($_POST['email']);
    $mensaje = htmlspecialchars($_POST['mensaje']);

    if (!empty($nombre) && !empty($email) && !empty($mensaje)) {
        echo "<p class='success'>Gracias $nombre, hemos recibido tu mensaje.</p>";
    } else {
        echo "<p class='error'>Por favor llena todos los campos.</p>";
    }
}
?>
<form method="post" action="">
  <label>Nombre:</label>
  <input type="text" name="nombre" required>
  
  <label>Email:</label>
  <input type="email" name="email" required>
  
  <label>Mensaje:</label>
  <textarea name="mensaje" required></textarea>
  
  <button type="submit">Enviar</button>
</form>

<?php include("includes/footer.php"); ?>
