<?php
include "cn.php";
$destino = "romulogalarza@gmail.com";
$destino2 = "maxgalarza@hotmail.com";

ini_set('date.timezone', 'America/Guayaquil');

// Datos del formulario (ejemplo)
$nombre = $_POST["nombre"];
$correo = $_POST["correo"];
$telefono = $_POST["telefono"];
$mensaje = $_POST["mensaje"];
// $fecha = date("d/m/y");
$fecha = date('Y-m-d, H:i:s', time());

$contenido = "Nombre: " . $nombre . "\nCorreo: " . $correo . "\nTelefono: " . $telefono . "\nmensaje: " . $mensaje . "\nFecha: " . $fecha;
mail($destino, "Contacto", $contenido);
mail($destino2, "Contacto", $contenido);

$agarrar = "INSERT INTO contactos(NomApellidos, Email, Telefono, Mensaje, FechaReg) VALUES ('$nombre', '$correo', '$telefono', '$mensaje', '$fecha' )";

// Mensaje personalizado
$mensaje = "Hola, me registré en la landing de Amazinia Viajes.\n\nNombre: $nombre\nTeléfono: $telefono\nEmail: $correo\nMensaje: $mensaje";

// Codificar el mensaje para la URL (¡esto es clave!)
$mensaje_codificado = urlencode($mensaje);

// Tu número de WhatsApp en formato internacional SIN el símbolo "+", pero incluyendo el código de país
// Ecuador: +593 → número: 593995006282 (correcto)
$whatsapp_url = "https://wa.me/593995006282?text=" . $mensaje_codificado;

// Opcional: enviar copia por correo
mail("romulogalarza@gmail.com", "Nuevo registro - Amazinia", $mensaje);

// Redirigir al usuario a WhatsApp
header("Location: $whatsapp_url");
exit();
?>