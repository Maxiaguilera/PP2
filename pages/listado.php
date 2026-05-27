<?php
require_once '../includes/conexion.php'; 


try {
    $sql = "SELECT id, nombre, email, dni, rol_id, activo, fecha_alta FROM usuarios";
    
    $resultado = $conexion->query($sql);

    if (!$resultado) {
        die("Error en la consulta: " . $conexion->error);
    }

    $usuarios = $resultado->fetch_all(MYSQLI_ASSOC);

    $resultado->free();

} 

catch (Exception $e) {
        die("Error al obtener los usuarios: " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">

</head>
<body>
    <main class="listado-main">
        <aside class="listado-sidebar">
            <section class="listado-menu">
                <h4>Admin System</h4>
                <ul>
                    <li><a href="#" class="active"><i class="bi bi-people"></i> Usuarios</a></li>
                    <li><a href="#"><i class="bi bi-shield-lock"></i> Roles</a></li>
                </ul>
            </section>
            <section class="listado-logout">
                <a href="login.html" class="listado-btn-logout">
                    <i class="bi bi-box-arrow-left"></i> Cerrar sesión
                </a>
            </section>
        </aside>
        
        <section class="listado-content">
            <section class="listado-header">
                <h1>Gestión de Usuarios</h1>
                <button class="listado-btn-nuevo"data-bs-toggle="modal" data-bs-target="#modalRegistroUsuario">
                    + Nuevo Usuario
                </button>
            </section>
            <section class="listado-table">

                <section class="listado-buscador-caja">
                    <i class="bi bi-search"></i>
                    <input type="text" placeholder="Buscar por nombre, email o DNI...">
                </section>

                <table >
                    <thead class="listado-table-head">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>DNI</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Fecha de alta</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $usuario): ?>
                            <tr>
                                <td><?= $usuario['id'] ?></td>
                                <td><?= $usuario['nombre'] ?></td>
                                <td><?= $usuario['email'] ?></td>
                                <td><?= $usuario['dni'] ?></td>
                                <td><?= $usuario['rol_id'] ?></td>
                                <td><?= $usuario['activo'] ?></td>
                                <td><?= date("d/m/Y", strtotime($usuario['fecha_alta'])) ?></td>
                                <td>
                                    <!-- Botón Ver Detalle -->
                                    <button class="listado-btn-accion listado-btn-ver" 
                                            title="Ver detalle" 
                                            data-id="<?= $usuario['id'] ?>"
                                            onclick="verDetalle(this)">
                                        <i class="bi bi-eye"></i>
                                    </button>

                                    <!-- Botón Editar -->
                                    <a href="editar_usuario.php?id=<?= $usuario['id'] ?>" 
                                      class="listado-btn-accion listado-btn-editar text-decoration-none" 
                                      title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <!-- Botón Eliminar -->
                                    <a href="eliminar_usuario.php?id=<?= $usuario['id'] ?>" 
                                        class="listado-btn-accion listado-btn-eliminar text-decoration-none" 
                                        title="Eliminar"
                                        onclick="return confirm('¿Estás seguro de que deseas eliminar definitivamente al usuario <?= htmlspecialchars($usuario['nombre']) ?>?');">
                                          <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>
        </section>
    </main>
    
<!-- MODAL + Nuevo Usuario -->

<div class="modal fade" id="modalRegistroUsuario" tabindex="-1" aria-labelledby="modalRegistroLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg"> <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title" id="modalRegistroLabel">Crear Nueva Cuenta</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form action="registro.php" method="POST">
        <div class="modal-body">
          <p class="text-muted mb-4">Por favor, complete el siguiente formulario para crear una nueva cuenta.</p>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Nombre completo</label>
              <input type="text" class="form-control" name="nombre" placeholder="Ej: Juan Pérez" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Correo electrónico</label>
              <input type="email" class="form-control" name="email" placeholder="ejemplo@correo.com" required>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">DNI</label>
              <input type="text" class="form-control" name="dni" placeholder="Ej: 12345678" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Fecha de nacimiento</label>
              <input type="date" class="form-control" name="fecha_nac">
            </div>
          </div>

          <div class="row">
            <div class="col-md-8 mb-3">
              <label class="form-label">Domicilio</label>
              <input type="text" class="form-control" name="domicilio" placeholder="Ej: Av. Siempreviva 742">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Código Postal</label>
              <input type="text" class="form-control" name="cod_postal" placeholder="Ej: 1714">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Observaciones</label>
            <textarea class="form-control" name="observacion" rows="2" placeholder="Agregue algún comentario..."></textarea>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Contraseña</label>
              <input type="password" class="form-control" name="password" placeholder="********" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Confirmar Contraseña</label>
              <input type="password" class="form-control" name="password_confirm" placeholder="********" required>
            </div>
          </div>

          <div class="row align-items-end">
            <div class="col-md-6 mb-3">
              <label class="form-label">Rol del Usuario</label>
              <select class="form-select" name="rol_id" required>
                <option value="" selected disabled>Seleccione un rol</option>
                <option value="1">Admin</option>
                <option value="2">Operador</option>
                <option value="3">Viewer</option>
              </select>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-check form-switch fs-5">
                <input class="form-check-input" type="checkbox" role="switch" name="activo" id="activoSwitch" checked>
                <label class="form-check-label fs-6" for="activoSwitch">Usuario Activo</label>
              </div>
            </div>
          </div>

        </div> <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Registrar Usuario</button>
        </div>
      </form>

    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>



</html>