<?php

// $conexion = mysqli_connect("193.203.175.136", "u529228440_Romulo", "PerritoMax2585", "u529228440_chiguazaDB");

// $conexion=mysqli_connect("193.203.175.136", "u529228440_RomuloAT", "PerritoMax@2585", "u529228440_cumbreAT") or die("error de la conexion");

// $conexion=mysqli_connect("193.203.175.136", "u529228440_jechi", "Ibelia2585", "u529228440_prueba") or die("error de la conexion");

// $conexion = mysqli_connect("193.203.175.136", "u529228440_uav", "Ibelia2585", "u529228440_av");
$conexion = mysqli_connect("localhost", "root", "", "av");
mysqli_set_charset($conexion, "utf8");

echo "La conexion fue un exito desde AMAZONIA VIAJES";

if(!$conexion) {
    echo '<script> alert("No se puede hacer la conexion, existe un error")</script>';
}
else {
    // echo '<script> alert("La conexion a la base de datos fue un exito")</script>';
}

?> 