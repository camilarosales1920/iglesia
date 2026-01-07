<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="	https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/ministerios.css">
    <link rel="stylesheet" href="css/footer.css">

    <link rel="icon" sizes=" 48x48"  href="img/logo/logo1p.jpg" />

</head>
<body>

     <?php include 'includes/header.php'; ?>

     <main>
        <section class="hero-section text-white text-center">
            <div class="hero-overlay"></div>
            <div class="container d-flex flex-column justify-content-center align-items-center h-100">
                <h1 class="display-3 fw-bold">Ministerio de Alabanza</h1>
                <p class="lead my-4">"Un corazón que adora en espíritu y en verdad" (Juan 4:24)</p>
                <p class="mb-4">Nuestra pasión es guiar a la congregación a la presencia de Dios a través de la música.</p>
            </div>
        </section>

        <section id="equipo" class="py-5">
                <div class="container">
                    <h2 class="text-center fw-bold mb-5">Conoce al Equipo</h2>
                    <div class="row g-4 justify-content-center">
                        <!-- Líder de Alabanza -->
                        <div class="col-sm-6 col-md-4 col-lg-3 fade-in">
                            <div class="card team-card h-100 shadow-sm">
                                <img src="img/grupos/1.1.jpg" class="card-img-top" alt="Foto del líder">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Sofía Mendoza</h5>
                                    <p class="card-text text-muted">Líder de Alabanza</p>
                                </div>
                            </div>
                        </div>
                        <!-- Guitarrista -->
                        <div class="col-sm-6 col-md-4 col-lg-3 fade-in">
                            <div class="card team-card h-100 shadow-sm">
                                <img src="img/grupos/4.1.jpg" class="card-img-top" alt="Foto del guitarrista">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Javier Rojas</h5>
                                    <p class="card-text text-muted">Guitarrista Principal</p>
                                </div>
                            </div>
                        </div>
                        <!-- Baterista -->
                        <div class="col-sm-6 col-md-4 col-lg-3 fade-in">
                            <div class="card team-card h-100 shadow-sm">
                                <img src="img/grupos/5.1.jpg" class="card-img-top" alt="Foto del baterista">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Miguel Ángel</h5>
                                    <p class="card-text text-muted">Baterista</p>
                                </div>
                            </div>
                        </div>
                        <!-- Sonido -->
                        <div class="col-sm-6 col-md-4 col-lg-3 fade-in">
                            <div class="card team-card h-100 shadow-sm">
                                <img src="img/grupos/3.1.jpg" class="card-img-top" alt="Foto del técnico de sonido">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Lucía Ramírez</h5>
                                    <p class="card-text text-muted">Dirección de Audio</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </section>

        <!-- Sección Galería -->
        <section id="galeria" class="section-galery bg-light">
            <div class="container">
                <div class="section-title">
                    <h2>Galería</h2>
                    <p></p>
                </div>
                
                <div class="row g-3">
                    <div class="col-lg-4 col-md-6">
                        <div class="gallery-item">
                            <img src="https://picsum.photos/seed/gallery1/600/400.jpg" alt="Galería" class="gallery-img">
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="gallery-item">
                            <img src="https://picsum.photos/seed/gallery2/600/400.jpg" alt="Galería" class="gallery-img">
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="gallery-item">
                            <img src="https://picsum.photos/seed/gallery3/600/400.jpg" alt="Galería" class="gallery-img">
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="gallery-item">
                            <img src="https://picsum.photos/seed/gallery4/600/400.jpg" alt="Galería" class="gallery-img">
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="gallery-item">
                            <img src="https://picsum.photos/seed/gallery5/600/400.jpg" alt="Galería" class="gallery-img">
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="gallery-item">
                            <img src="https://picsum.photos/seed/gallery6/600/400.jpg" alt="Galería" class="gallery-img">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- === SECCIÓN ÚNETE AL EQUIPO === -->
        <section id="unete" class="py-5">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="card border-0 shadow-lg">
                                <div class="card-body p-5">
                                    <h2 class="text-center fw-bold mb-4">¿Tienes un talento para la música?</h2>
                                    <p class="text-center text-muted mb-4">¡Nos encantaría conocerte! Si eres músico, cantante o tienes habilidades en producción de audio, completa el formulario para una audición.</p>
                                    
                                    <form id="join-form">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label for="name" class="form-label">Nombre Completo</label>
                                                <input type="text" class="form-control" id="name" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="email" class="form-label">Correo Electrónico</label>
                                                <input type="email" class="form-control" id="email" required>
                                            </div>
                                            <div class="col-12">
                                                <label for="talent" class="form-label">Tu Talento</label>
                                                <select class="form-select" id="talent" required>
                                                    <option value="" selected disabled>Selecciona una opción...</option>
                                                    <option value="vocalista">Vocalista</option>
                                                    <option value="guitarra">Guitarra</option>
                                                    <option value="bajo">Bajo</option>
                                                    <option value="bateria">Batería</option>
                                                    <option value="teclado">Teclado / Piano</option>
                                                    <option value="audio">Técnico de Audio</option>
                                                    <option value="otro">Otro</option>
                                                </select>
                                            </div>
                                            <div class="col-12">
                                                <label for="message" class="form-label">Cuéntanos sobre tu experiencia</label>
                                                <textarea class="form-control" id="message" rows="3"></textarea>
                                            </div>
                                            <div class="col-12 text-center">
                                                <button type="submit" class="btn btn-primary btn-lg">Enviar Solicitud</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </section>

        
     </main>

    <!-- footer-->
    <?php include 'includes/footer.php'; ?>  
    

    
    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    
    <!-- Tu JS Personalizado -->
    <script src="js/ministerios.js"></script>
</body>
</html>