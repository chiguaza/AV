<?php

$destino = "romulogalarza@gmail.com";

$contenido= "Saludos desde Amazinia Viajes";

mail($destino, "Contacto", "$contenido");


$whatsapp_url = "https://wa.me/593995006282?text=$$contenido";

echo "<script>
    alert('Registro exitoso. ¡Gracias!');
    window.open('$whatsapp_url', '_blank');
    setTimeout(function(){ location.href='../inicio.php'; }, 1500);
</script>";

//Cerrar conexion
mysqli_close($conexion);

?>