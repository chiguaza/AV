<!DOCTYPE html>
<html lang="en">

<?php include('GENERAL/head.php')  ?>

  <style></style>

  <body>

  <?php include('GENERAL/header.php')  ?>

      <div class="Correo">
      <form
        action="PHP/registrar.php"
        method="POST"
        onsubmit="return validar();"
      >
        <div class="form">
          <h1 class="form-titulo">
            ¡Haz tu reserva hoy y obtén un 10% de descuento!
          </h1>
          <div class="grupo">
            <input type="text" name="nombre" id="nombre" required /><span
              class="barra"
            ></span>
            <label class="GABY"
              >Nombre(s) y apellido(s) <b class="rojo">*</b></label
            >
          </div>
          <div class="grupo">
            <input type="email" name="correo" id="correo" required /><span
              class="barra"
            ></span>
            <label class="GABY">Correo electrónico <b class="rojo">*</b></label>
          </div>
          <div class="grupo">
            <input type="text" name="telefono" id="telefono" required /><span
              class="barra"
            ></span>
            <label class="GABY"
              >Celular (Más código de país) <b class="rojo">*</b></label
            >
          </div>

          <div class="grupo">
            <textarea name="mensaje" id="mensaje" rows="2"></textarea
            ><span class="barra"></span>
            <label class="GABY"
              >Mensaje: Detalla los servicios(máximo 350 palabras)</label
            >
          </div>
          <p><b class="rojo">* ==> Los datos son olibgatorios</b></p>
          <button type="submit">Enviar</button>
        </div>
      </form>
    </div>

<?php include('GENERAL/footer.php')  ?>

  </body>
</html>
