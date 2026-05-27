<?php
require_once '../includes/conexion.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $dni = trim($_POST['dni']);
    $fecha_nac = $_POST['fecha_nac'];
    $domicilio = trim($_POST['domicilio']);
    $cod_postal = trim($_POST['cod_postal']);
    $observacion = trim($_POST['observacion']);
    $password = trim($_POST['password']);
    $password_confirm = trim($_POST['password_confirm']);
    $rol_id = $_POST['rol_id'];
    $activo = isset($_POST['activo']) ? 1 : 0;

    if ($nombre == "" || $email == "" || $dni == "" || $password == "" || $password_confirm == "") {
        echo "Error: Todos los campos son obligatorios.";
        exit;
    }
    
    if (!preg_match("/^\d{8}$/", $dni)) {
        echo "Error: El DNI debe contener exactamente 8 dígitos.";
        mysqli_stmt_close($stmt_check);
        mysqli_close($conexion);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "El formato del correo NO es válido.";
        exit;
    }

    if ($password !== $password_confirm) {
        echo "Error: Las contraseñas no coinciden.";
        exit;
    }
    
    $sql_check = "SELECT id FROM usuarios WHERE email = ? LIMIT 1";
    $stmt_check = mysqli_prepare($conexion, $sql_check);
    mysqli_stmt_bind_param($stmt_check, "s", $email);
    mysqli_stmt_execute($stmt_check);
    mysqli_stmt_store_result($stmt_check);

    if (mysqli_stmt_num_rows($stmt_check) > 0) {
        echo "Error: El correo electrónico ya está registrado.";
        mysqli_stmt_close($stmt_check);
        exit;
    } 
    
    mysqli_stmt_close($stmt_check);

    $sql_check_dni = "SELECT id FROM usuarios WHERE dni = ? LIMIT 1";
    $stmt_check_dni = mysqli_prepare($conexion, $sql_check_dni);
    mysqli_stmt_bind_param($stmt_check_dni, "s", $dni);
    mysqli_stmt_execute($stmt_check_dni);
    mysqli_stmt_store_result($stmt_check_dni);

    if (mysqli_stmt_num_rows($stmt_check_dni) > 0) {
        echo "Error: El DNI ya está registrado.";
        mysqli_stmt_close($stmt_check_dni);
        exit;
    } 
    
    mysqli_stmt_close($stmt_check_dni);

    $password_hash = password_hash($password, PASSWORD_BCRYPT);

    $sql_insert = "INSERT INTO usuarios (nombre, dni, email, fecha_nac, domicilio, cod_postal, observacion, password_hash, rol_id, activo) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt_insert = mysqli_prepare($conexion, $sql_insert);
    
        mysqli_stmt_bind_param($stmt_insert, "ssssssssii", 
        $nombre, $dni, $email, $fecha_nac, $domicilio, $cod_postal, $observacion, $password_hash, $rol_id, $activo
    );

    if (mysqli_stmt_execute($stmt_insert)) {
        header("Location: listado.php");
        exit;
    } else {
        echo "Error al registrar: " . mysqli_error($conexion);
    }

    mysqli_stmt_close($stmt_insert);
}

mysqli_close($conexion);

?>