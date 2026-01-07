<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donaciones</title>
    <link rel="stylesheet" href="	https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/footer.css">

    <link rel="icon" sizes=" 48x48"  href="img/logo/logo1p.jpg" />
</head>
<body>

  <?php include 'includes/header.php'; ?>


      
      <!-- HERO -->
      <section class="hero text-center mt-5 pt-5">
        <div class="container">
          <img src="img/logo/logosp.png" alt="Logo Iglesia" class="mb-4">
          <h1 class="fw-bold">Diezmos y Ofrendas</h1>
          <p class="mt-3 fs-5">
            “Honra al Señor con tus bienes” – Proverbios 3:9
          </p>
        </div>
      </section>

      <!-- CONTENIDO -->
      <section class="container my-5">
        <div class="row g-4">

          <!-- TRANSFERENCIA -->
          <div class="col-md-4">
            <div class="card h-100 shadow">
              <div class="card-body text-center">
                <img src="https://cdn-icons-png.flaticon.com/512/5531/5531960.png" width="300" height="200" alt="Logo Iglesia" class="mb-4">
                <h5 class="card-title">Transferencia Bancaria</h5>
                <p>
                  Banco: Bancolombia <br>
                  Cuenta Ahorros <br>
                  Nº 123456789 <br>
                  A nombre de: ICCC
                </p>
              </div>
            </div>
          </div>

          <!-- NEQUI -->
          <div class="col-md-4">
            <div class="card h-100 shadow">
              <div class="card-body text-center">
                <img src="https://pongasealdia.desdebogota.com/wp-content/uploads/2025/10/Daviplata-Nequi.png" width="300" height="200"  alt="Logo Iglesia" class="mb-4">
                <h5 class="card-title">Nequi / Daviplata</h5>
                <p>
                  📱 300 000 0000 <br>
                  Nombre: ICCC
                </p>
              </div>
            </div>
          </div>

          <!-- PAYPAL -->
          <div class="col-md-4">
            <div class="card h-100 shadow">
              <div class="card-body text-center">
                <img src="https://upload.wikimedia.org/wikipedia/commons/a/a4/Paypal_2014_logo.png" width="300" height="200"  alt="Logo Iglesia" class="mb-4">
                <h5 class="card-title">Donar en Línea</h5>
                <p>Haz tu donación de forma segura</p>
                <a href="https://www.paypal.me/tuiglesia" target="_blank" class="btn btn-primary">
                  Donar ahora
                </a>
              </div>
            </div>
          </div>

        </div>
      </section>


    <!-- footer-->
    <?php include 'includes/footer.php'; ?>  
    

    <script  src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>