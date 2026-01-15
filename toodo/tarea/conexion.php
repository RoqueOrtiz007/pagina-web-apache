<?php
$user ="root";
$password = "";
$servidor = "127.0.0.1";
$baseDatos = "cinedb";

$conexionBD = mysqli_connect($servidor, $user, $password, $baseDatos);

if($conexionBD == false){
echo "No se puede conectar a la Base de Datos";
}
?>
