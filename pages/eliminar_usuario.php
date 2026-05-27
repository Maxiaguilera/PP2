<?php
require_once '../includes/conexion.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    
    $id = $_GET['id'];
    
    $sql = "DELETE FROM usuarios WHERE id = ?";
    $stmt = $conexion->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("i", $id);
           
        if ($stmt->execute()) {
            header("Location: listado.php");
            exit;
        } else {
            echo "Error al eliminar el usuario: " . $stmt->error;
        }
        
        $stmt->close();
    } else {
        echo "Error al preparar la consulta de eliminación.";
    }

} else {
   
    header("Location: listado.php");
    exit;
}
?>