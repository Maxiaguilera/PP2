<?php
require_once '../includes/conexion.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    
    $id = $_POST['id_usuario']; 
    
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

    
    if ($nombre == "" || $email == "" || $dni == "") {
        die("Error: Los campos Nombre, Email y DNI son obligatorios.");
    }
    
    $cambia_password = false;
    $password_encriptada = "";

    
    if (!empty($password)) {
        if ($password !== $password_confirm) {
            die("Error: Las contraseñas no coinciden. Por favor, verificalas.");
        } else {
            $cambia_password = true;
            $password_encriptada = password_hash($password, PASSWORD_BCRYPT);
        }
    }

    
    if ($cambia_password) {
        $sql_update = "UPDATE usuarios SET nombre=?, email=?, dni=?, domicilio=?, cod_postal=?, fecha_nac=?, observacion=?, rol_id=?, activo=?, password_hash=? WHERE id=?";
        $stmt_update = $conexion->prepare($sql_update);
       
        $stmt_update->bind_param("ssssssssisi", $nombre, $email, $dni, $domicilio, $cod_postal, $fecha_nac, $observacion, $rol_id, $activo, $password_encriptada, $id);
    } else {
        $sql_update = "UPDATE usuarios SET nombre=?, email=?, dni=?, domicilio=?, cod_postal=?, fecha_nac=?, observacion=?, rol_id=?, activo=? WHERE id=?";
        $stmt_update = $conexion->prepare($sql_update);
        
        $stmt_update->bind_param("sssssssiii", $nombre, $email, $dni, $domicilio, $cod_postal, $fecha_nac, $observacion, $rol_id, $activo, $id);
    }

   
    if ($stmt_update->execute()) {
        header("Location: listado.php");
        exit;
    } else {
        die("Error al actualizar: " . $stmt_update->error);
    }
}


if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: listado.php");
    exit();
}

$id_get = $_GET['id'];

$sql = "SELECT id, nombre, email, dni, domicilio, cod_postal, observacion, rol_id, fecha_nac, activo FROM usuarios WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_get);
$stmt->execute();
$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();

if (!$usuario) {
    die("Usuario no encontrado.");
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario - Admin System</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="styles.css">

    
</head>
<body class="editar-usuario-body d-flex align-items-center py-5">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                
                <div class="card shadow-lg border-0">
                    
                    <div class="card-header bg-dark text-white p-3">
                        <h4 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Editar Datos del Usuario</h4>
                    </div>

                    <form action="editar_usuario.php" method="POST">
                        <input type="hidden" name="id_usuario" id="edit_id_usuario" value="<?= $usuario['id'] ?>">
                        
                        <div class="card-body p-4">
                            <p class="text-muted small mb-4">Modifique los campos necesarios para actualizar la información en el sistema.</p>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Nombre completo</label>
                                    <input type="text" class="form-control" name="nombre" id="edit_nombre" value="<?= $usuario['nombre'] ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Correo electrónico</label>
                                    <input type="email" class="form-control" name="email" id="edit_email" value="<?= $usuario['email'] ?>" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">DNI</label>
                                    <input type="text" class="form-control" name="dni" id="edit_dni" value="<?= $usuario['dni'] ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Fecha de nacimiento</label>
                                    <input type="date" class="form-control" name="fecha_nac" id="edit_fecha_nac" value="<?= $usuario['fecha_nac'] ?>">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label class="form-label fw-bold">Domicilio</label>
                                    <input type="text" class="form-control" name="domicilio" id="edit_domicilio" value="<?= $usuario['domicilio'] ?>">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Código Postal</label>
                                    <input type="text" class="form-control" name="cod_postal" id="edit_cod_postal" value="<?= $usuario['cod_postal'] ?>">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Observaciones</label>
                                <textarea class="form-control" name="observacion" id="edit_observacion" rows="2"><?= $usuario['observacion'] ?></textarea>
                            </div>

                            <div class="row bg-light p-3 rounded-3 mb-4 mx-1 border">
                                <div class="col-12">
                                    <label class="form-label fw-bold text-primary">Seguridad</label>
                                    <p class="text-muted" style="font-size: 0.8rem;">Deje estos campos en blanco si no desea cambiar la contraseña actual.</p>
                                </div>
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <label class="form-label">Nueva Contraseña</label>
                                    <input type="password" class="form-control" name="password" placeholder="Mín. 8 caracteres">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Confirmar Nueva Contraseña</label>
                                    <input type="password" class="form-control" name="password_confirm">
                                </div>
                            </div>

                            <div class="row align-items-end">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Rol del Usuario</label>
                                    <select class="form-select" name="rol_id" id="edit_rol_id" value="<?= $usuario['rol_id'] ?>" required>
                                        <option value="1">Admin</option>
                                        <option value="2">Operador</option>
                                        <option value="3">Viewer</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch fs-5">
                                        <input class="form-check-input" type="checkbox" role="switch" name="activo" id="edit_activo" <?= $usuario['activo'] ? 'checked' : '' ?>>
                                        <label class="form-check-label fs-6" for="edit_activo">Estado Activo</label>
                                    </div>
                                </div>
                            </div>

                        </div>
                        
                        <div class="card-footer bg-light p-3 text-end">
                            <a href="listado.php" class="btn btn-secondary me-2">Cancelar</a>
                            <button type="submit" class="btn btn-success"><i class="bi bi-save me-2"></i>Guardar Cambios</button>
                        </div>
                    </form>

                </div>
                </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>