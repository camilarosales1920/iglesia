<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="	https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/contacto.css">
    <link rel="stylesheet" href="css/footer.css">

    <link rel="icon" sizes=" 48x48"  href="img/logo/logo1p.jpg" />
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <!-- Contenido Principal -->
    <main class="contact-main">
        <div class="container my-5 py-5">
            <div class="row">
                <!-- Columna del Formulario -->
                <div class="col-lg-7 mb-4">
                    <div class="p-5 bg-white rounded shadow-sm form-container">
                        <h1 class="mb-4 fw-bold text-center">Contacta con Nosotros</h1>
                        <p class="text-center text-muted mb-4">Estamos aquí para ayudarte. Envíanos un mensaje y te responderemos a la brevedad.</p>
                        
                        <!-- Alertas dinámicas -->
                        <div id="formAlert"></div>

                        <form id="contactForm" novalidate>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Nombre Completo</label>
                                    <input type="text" class="form-control" id="name" required>
                                    <div class="invalid-feedback">
                                        Por favor, introduce tu nombre.
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Correo Electrónico</label>
                                    <input type="email" class="form-control" id="email" required>
                                    <div class="invalid-feedback">
                                        Por favor, introduce un correo válido.
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="subject" class="form-label">Asunto</label>
                                <input type="text" class="form-control" id="subject" required>
                                <div class="invalid-feedback">
                                    Por favor, introduce un asunto.
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="message" class="form-label">Mensaje</label>
                                <textarea class="form-control" id="message" rows="5" required></textarea>
                                <div class="invalid-feedback">
                                    Por favor, escribe tu mensaje.
                                </div>
                            </div>
                            <div class="d-grid">
                                <button class="btn btn-primary btn-lg" type="submit">Enviar Mensaje</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Columna de Información de Contacto -->
                <div class="col-lg-5 mb-4">
                    <div class="p-4 bg-light rounded shadow-sm h-100">
                        <h3 class="mb-4 fw-bold">Información de Contacto</h3>
                        <div class="d-flex mb-3">
                            <div class="flex-shrink-0">
                                <i class="fas fa-map-marker-alt fa-2x text-primary"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5>Dirección</h5>
                                
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <div class="flex-grow-1 ms-3">
                                <div class="map-container">
                                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15665.507329116459!2d-74.2733824253082!3d11.010327659012212!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8ef455005f3593db%3A0x624470dfb0eee156!2sIglesia%20Cuadrangular%20Casa%20de%20Dios!5e0!3m2!1ses-419!2sco!4v1764604818088!5m2!1ses-419!2sco" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <div class="flex-shrink-0">
                                <i class="fas fa-phone-alt fa-2x text-primary"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5>Teléfono</h5>
                                <p class="text-muted">+1 (234) 567-890</p>
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <div class="flex-shrink-0">
                                <i class="fas fa-envelope fa-2x text-primary"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5>Correo</h5>
                                <p class="text-muted">contacto@miempresa.com</p>
                            </div>
                        </div>
                        
                        <hr>

                        
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- footer-->
    <?php include 'includes/footer.php'; ?>  
    

    <script  src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Nuestro JS personalizado -->
    <script src="contact.js"></script>
</body>
</html>