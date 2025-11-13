<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <title>Tarea 1</title>
</head>
<body>  <?php 
  include ("arriba.php");
 ?>
  <?php 
  include ("menu.php");
?>
  <div class="titulo  centrar margen"><h1 class="ancho">Request now</h1></div>
  <div class="info ancho margen centrar">
    <h2>Beautifully designed, print-ready massage gift certificate</h2>
    <h3>Leave your personal data,phone, select the desirable service <br>  and suitable time. Leave a request and check the email.</h3>
  </div>
  <div class="formulario ancho margen centrar">
    <form class=" formulario1 ancho margen centrar"
      action="loquesea.html"
      method="get"
      name="formulario_datos"
      id="formulario_datos"> 
      <div class="inputs">
         <input
          type="email"
          id="email"
          name="email"
          placeholder="Enter your email:"
          required
        /><input
            type="text"
            id="serivces"
            name="services"
            placeholder="Select services:"
            required
          />  
        </div> 
        <div class="inputs2">
         <input
          type="tel"
          id="phone"
          name="phone"
          pattern="[0-9]{10}"
          placeholder="Enter your phone:"
          required
        />  <input
            type="text"
            id="time"
            name="time"
            placeholder="Select time:"
            required
          />
        </div>
        <button type="button" id="btn_validar">Leave a Request</button>
  </div>
      </form>
  
  <script type="text/javascript">
      $("#btn_validar").click(function () {
        if (!$("#email")[0].checkValidity() || $("#email").val().trim() == "") {
          alert("Escribe tu correo");
          $("#email").focus();
          return false;
        }
        if (!$("#phone")[0].checkValidity() || $("#phone").val().trim() == "") {
          alert("Escribe un telefono valido");
          $("#phone").focus();
          return false;
        }
        alert("Formulario validado");
        document.getElementById("formulario_datos").submit();
      });
    </script>
    <?php 
    include("abajo.php");
    ?>
</body>
</html>
