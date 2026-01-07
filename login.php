
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Iniciar sesión - Facturación Online" />
    <meta name="author" content="Tu Nombre" />
    <title>Iniciar Sesión -Nuevo Horizonte</title>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet" />
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <div class="login-container w-75  mt-5 rounded shadow">
        <!-- Imagen (lado derecho) -->
        <div class="image-container">
            <img src="img/logo/logosp.png" alt="Imagen del login" width="100%"> <!-- Ruta de la imagen actualizada -->
        </div>
        <!-- Formulario de inicio de sesión -->
        <div class="login-form">
            <h1 class="fw-bold text-center pt-4 mb-4">¡Bienvenido!</h1>
            <p class="text-center mb-4">Ingresa tus datos para poder acceder</p>
            <?php
                include "model/conexion.php";
                include "controllers/controller_login.php";
            ?>
            <form action="" method="post">
                <!-- Usuario -->
                <div class="mb-3">
                    <h5>USUARIO</h5>
                    <input type="text" class="input" id="usuario" name="txt_usuario">
                </div>
                <!-- Contraseña -->
                <div class="mb-3">
                    <h5>CONTRASEÑA</h5>
                    <input type="password" class="input" id="contrase" name="txt_contrase" >
                </div>
                
                <!-- Botón de inicio de sesión -->
                <div class="d-grid">
                    <input type="submit" class="btn btn-outline-primary btn-lg" name="btn_ingresar" value="INICIAR SESION">
                    
                </div>
                <!-- Enlaces adicionales -->
                <div class="my-3">
                    <span> ¿Aun no tienes una cuenta?<a href="crear_usuario.php" > Registrate</a></span><br>
                    <span><a href="">Recuperar Contraseña</a></span>
                

                </div>
            </form>
             
        </div>

        
    </div>
</body>
</html>
