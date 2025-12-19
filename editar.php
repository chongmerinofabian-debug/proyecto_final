<?php
$host = 'localhost';
$dbname = 'proyecto_final';
$username = 'root';
$password = '';

try {
    $conexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id'];
        $nombre = $_POST['nombre'];
        $email = $_POST['email'];

        $sql = "UPDATE usuarios SET nombre = :nombre, email = :email WHERE id = :id";
        $statement = $conexion->prepare($sql);
        $statement->execute([
            'nombre' => $nombre,
            'email' => $email,
            'id' => $id
        ]);
    }
} catch (PDOException $error) {
    echo "Error: " . $error->getMessage();
}

header("Location: index.php"); // Regresa a la lista
?>