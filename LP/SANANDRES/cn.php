<?php

$conexion = mysqli_connect("localhost", "root", "", "sanandres");
echo "La conexion fue un exito";
mysqli_set_charset($conexion, "utf8");
?>