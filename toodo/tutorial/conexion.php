<?php
// Configuración de la conexión
$user = "root";  // Nombre de usuario para acceder a la base de datos (en este caso es 'root')
$password = "";  // Contraseña para acceder a la base de datos (vacío en este caso)
$servidor = "localhost";  // Dirección del servidor donde se encuentra la base de datos (en este caso, se usa 'localhost' para referirse a la misma máquina)
$baseDatos = "tutorial";  // Nombre de la base de datos a la que se quiere conectar

// Conexión a la base de datos
$conexionDB = mysqli_connect($servidor, $user, $password, $baseDatos);
// La función mysqli_connect() establece una conexión con la base de datos MySQL.
// Parámetros:
// 1. El nombre del servidor de la base de datos (en este caso 'localhost')
// 2. El nombre de usuario ('root' en este caso)
// 3. La contraseña del usuario (vacío aquí)
// 4. El nombre de la base de datos que se desea usar ('tutorial' en este caso)
// Devuelve un recurso de conexión si es exitosa, o false si falla.

// Verificar si la conexión fue exitosa
if ($conexionDB === false) {  // Si la conexión es false, significa que hubo un error
    die("Error de conexión: " . mysqli_connect_error());  // Termina el script y muestra el error de la conexión
    // La función mysqli_connect_error() devuelve el mensaje de error generado por MySQL en caso de fallo de la conexión.
}
?>

<!-- Bibliografía de las funciones y palabras clave utilizadas:

1. mysqli_connect(): Establece una conexión con la base de datos MySQL.
   - PHP Manual: https://www.php.net/manual/en/mysqli.connect.php

2. mysqli_connect_error(): Devuelve el mensaje de error de la conexión si ocurre un fallo.
   - PHP Manual: https://www.php.net/manual/en/mysqli.connect-error.php

3. die(): Termina la ejecución del script inmediatamente, opcionalmente mostrando un mensaje de error.
   - PHP Manual: https://www.php.net/manual/en/function.die.php

4. if: Estructura condicional que ejecuta un bloque de código si se cumple una condición.
   - PHP Manual: https://www.php.net/manual/en/control-structures.if.php

5. Operador ===: Comparación estricta de valor y tipo de dato.
   - PHP Manual: https://www.php.net/manual/en/language.operators.comparison.php
*/
