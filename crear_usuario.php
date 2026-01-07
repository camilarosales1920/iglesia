<?php 
  session_start();
  require ("model/conexion.php");
  date_default_timezone_set("America/Bogota");
 
 ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Registro de Usuario - Facturación Online" />
    <meta name="author" content="Tu Nombre" />
    <title>Crear usuarios ICCC</title>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet" />
    <!-- Bootstrap icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet" />
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/crear_usuario.css">
</head>
<body>

<div class="main-content">
        <!-- Header -->
        <header class="header">
           
        </header>

        <!-- Formulario de registro de cliente -->
        <section class="py-6">
            <div class="container">
                <div class="row  justify-content-center">
                    <div class="col-md-9">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title ">Crear una cuenta</h3>
                            </div>

                            <?php 
                                if(isset($_POST["txt_nombre"])){//verificar la existencia de envio de datos
                            
                                $nombre = $_POST["txt_nombre"];
                                $apellido = $_POST["txt_apellido"];
                                $telefo = $_POST["txt_telefo"];
                                $correo = $_POST["txt_correo"];
                                $usuari = $_POST["txt_usuari"];
                                $contra = $_POST["txt_contra"];
                                $repcon = $_POST["txt_repcon"];
                                

                                $objDBO = new DBConfig();
                                $objDBO->config();
                                $objDBO->conexion();

                                $ejecucion = $objDBO->Operaciones("INSERT INTO usuario (nombres, apellidos, telefono, correo, usuario, contrase, repcontrase)
                                                                        values('$nombre', '$apellido', $telefo, '$correo', '$usuari',  '$contra', '$repcon')");

                                if($ejecucion){ // todo se ejecuto correctamente
                                    echo "<div class='alert alert-success'>
                                        usuario registrado exitosamente
                                        </div>";
                                }else{ // algo salio mal
                                    echo "<div class='alert alert-danger'>
                                        ha ocurrido un error inesperado
                                        </div>";
                                }
                                }
                            ?>


                            <form action="crear_usuario.php" method="post" name="frm_regist" id="frm_regist" >
                                <!-- Mostrar el mensaje de error si el límite de usuarios ha sido alcanzado -->
                                <?php
                                if (isset($_GET['error']) && $_GET['error'] == 'limite_usuarios') {
                                    echo "<p class='text-danger text-center'>El límite de 3 usuarios registrados ha sido alcanzado.</p>";
                                }
                                ?>
                               <div class="row">
                                    <!-- Nombre Completo -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                             <label for="txt_nombre" class="form-label">Nombre Completo</label>
                                             <input type="text" class="form-control" id="txt_nombre" name="txt_nombre" required>
                                         </div>
                                     </div>
                                     <div class="col-md-6">
                                        <div class="form-group">
                                             <label for="txt_apellido" class="form-label">Apellido Completo</label>
                                             <input type="text" class="form-control" id="txt_apellido" name="txt_apellido" required>
                                         </div>
                                     </div>
                                     <!-- Nombre de Usuario -->
                                     <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="txt_usuari" class="form-label">Nombre de Usuario</label>
                                            <input type="user" class="form-control" id="txt_usuari" name="txt_usuari" required>
                                         </div>
                                     </div>
                                    
                                     <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="txt_correo" class="form-label">Correo Electrónico</label>
                                            <input type="correo" class="form-control" id="txt_correo" name="txt_correo" required>
                                         </div>
                                     </div>
                                      <!-- Telefono -->
                                     <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="txt_telefo" class="form-label">Telefono</label>
                                            <input type="telefo" class="form-control" id="txt_telefo" name="txt_telefo" required>
                                         </div>
                                     </div>
                                      <!-- Contraseña -->
                                     <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="txt_contra" class="form-label">Contraseña</label>
                                            <input type="contra" class="form-control" id="txt_contra" name="txt_contra" required>
                                         </div>
                                     </div>
                                     <!-- Repetir Contraseña -->
                                     <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="txt_repcon" class="form-label">Contraseña</label>
                                            <input type="repcon" class="form-control" id="txt_repcon" name="txt_repcon" required>
                                         </div>
                                     </div>
                                     <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="txt_repcon" class="form-label"></label>
                                        </div>
                                     </div>
                                     <!-- Botón de registro -->
                                     <div class="d-grid col-md-6 mt-3">
                                         <button type="submit" class="btn  btn-outline-success">Crear cuenta</button>
                                     </div>
                                     <div class="d-grid col-md-6 mt-3" >
                                        <a href="index.php" class="btn btn-outline-danger" >Cancelar</a>
                                    </div>

                                </div>
                              
                                
                                <!-- Enlaces adicionales -->
                                <div class="text-center mt-3">
                                    <a href="login.php" class="text-light">¿Ya tienes una cuenta? Inicia sesion</a>
                                </div>
                               

                               </div>
                            </form>
                            
                        </div>
                    </div>
                </div>
                
            </div>
            
        </section>
   
             <!-- Footer -->
             <footer class="footer">
                <p>&copy; 2025 BookLink. Todos los derechos reservados.</p>
             </footer>
                           
       
    </div>
  
</body>
</html>
