<?php
$host = 'localhost';
$dbname = 'proyecto_final';
$username = 'root';
$password = '';

try {
    $conexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $sql = "DELETE FROM usuarios WHERE id = :id";
        $statement = $conexion->prepare($sql);
        $statement->execute(['id' => $id]);
    }
} catch (PDOException $error) {
    echo "Error: " . $error->getMessage();
}

header("Location: index.php"); // Regresa a la lista
?>