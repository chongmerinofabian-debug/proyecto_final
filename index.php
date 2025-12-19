<?php 

$host = 'localhost';
$dbname = 'proyecto_final';
$username='root';
$password = '';

try{

  $conexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

  // Agregar un usuario
  if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // VERIFICA si el metodo de la solicitud es POST
    // se guarda en la bd
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];

    $sql = "INSERT INTO usuarios VALUES(null, :nombre, :email)";
    $statement = $conexion->prepare($sql);
    // prepara la consulta SQL para qque se pueda ejecutar de forma segura

    $statement->execute(['nombre' => $nombre, 'email' => $email ]);
    // ejeccuta la consulta donde los valores de :nombre e :email se pasan en un arreglo asociativo.
    // el valor de nombre y email sera reemplazado por las variables $nombre y $email que se obtuvo del formulario.

  }

  // obtener todos los usuarios
  // El $stateent llega actualizado con los nuevos datos
  // en el ccaso no entre al if, se ejecuta esto primero
  $statement = $conexion->query("SELECT * FROM usuarios");
  $usuarios = $statement->fetchAll();
  // obtiene todos los resultados de la consulta y los almacena en el arreglo $usuarios 


} catch(PDOException $error){
  echo "Error al conectar a la base de datos " . $error->getMessage();
}

require "index.view.php"
?>