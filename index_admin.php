<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Panel de administración - Facturación a Crédito" />
    <meta name="author" content="Tu Nombre" />
    <title>Panel de Administración - ICCCC</title>

    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <!-- Google Fonts -->
    <link  href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet"/>
    <!-- Bootstrap icons-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet" />
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/index_admin.css">
    <link rel="stylesheet" href="css/footer.css">  </head>

    <link rel="icon" sizes=" 48x48"  href="img/logo/logo1p.jpg" />

  
  <body>

    <?php include 'includes/header_admin.php'; ?>

  


      <!-- Contenido Principal -->
      <section class="content mt-5 py-3">
        <div class="container mt-5">
                <div class="row">
                    <!-- Profile Image -->
                    <div class=" col-md-4  ">
                      <div class="card card-primary card-outline ">
                        <div class="card-body text-center">
                            <div class="text-center">
                                <img class="profile-user-img img-fluid img-circle"
                                    src="img/admin/usuario.png">
                            </div>
                            <h3 class="profile-username text-center">Nuevo </h3>
                            <p class="text-muted text-center">Usuario</p>
                            <a href="crear_empleado.php" class="btn btn-outline-success "><b>Crear Usuario</b></a>
                        </div>
                        <!-- /.card-body -->
                      </div>
                    </div>
                    <div class=" col-md-4  ">
                      <div class="card card-primary card-outline ">
                        <div class="card-body text-center">
                            <div class="text-center">
                                <img class="profile-user-img img-fluid img-circle"
                                    src="img/admin/listado_usuario.png">
                            </div>
                            <h3 class="profile-username text-center">Listado </h3>
                            <p class="text-muted text-center">Usuario</p>
                            <a href="listado_empleado.php" class="btn btn-outline-warning"><b>Ver Usuario</b></a>
                        </div>
                        <!-- /.card-body -->
                      </div>
                    </div>
                    <div class=" col-md-4  ">
                      <div class="card card-primary card-outline ">
                        <div class="card-body text-center">
                            <div class="text-center">
                                <img class="profile-user-img img-fluid img-circle"
                                    src="img/admin/iglesia.png">
                            </div>
                            <h3 class="profile-username text-center">Nuevo </h3>
                            <p class="text-muted text-center">servicio</p>
                            <a href="asistencia.php" class="btn btn-outline-success "><b>Crear Asistencias</b></a>
                        </div>
                        <!-- /.card-body -->
                      </div>
                    </div>
                    <div class=" col-md-4  ">
                      <div class="card card-primary card-outline ">
                        <div class="card-body text-center">
                            <div class="text-center">
                              <img class="profile-user-img img-fluid img-circle"
                                  src="img/admin/reporte1.png"    >
                            </div>
                            <h3 class="profile-username text-center">Reporte De: </h3>
                            <p class="text-muted text-center">Servicios</p>
                            <a href="reporte_empleado.php" class="btn btn-outline-warning"><b>Ver Reporte</b></a>
                        </div>
                      </div>
                    </div>
                    <div class=" col-md-4  ">
                      <div class="card card-primary card-outline ">
                        <div class="card-body text-center">
                            <div class="text-center">
                              <img class="profile-user-img img-fluid img-circle"
                                  src="img/admin/reporte2.png"    >
                            </div>
                            <h3 class="profile-username text-center">Reporte De: </h3>
                            <p class="text-muted text-center">Formularios</p>
                            <a href="reporte_empleado.php" class="btn btn-outline-warning"><b>Ver Reporte</b></a>
                        </div>
                      </div>
                    </div>
                </div>
        </div>
      </section>

      <!-- Footer -->
      <?php include 'includes/footer_admin.php'; ?>
    </div>

    <!-- Bootstrap JS -->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js">
    </script>

    <!-- Custom JS -->
 
  </body>
</html>
