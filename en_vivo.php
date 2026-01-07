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
    <link rel="stylesheet" href="css/footer.css">

    <link rel="icon" sizes=" 48x48"  href="img/logo/logo1p.jpg" />
</head>
<body>

     <?php include 'includes/header.php'; ?>


     <div class="container mt-5 py-5">
        <h2 class="text-center mb-4">🔴 Transmisión en Vivo</h2>

        <div class="ratio ratio-16x9">
            <iframe
            src="https://www.youtube.com/embed/live_stream?channel=UCw8TEw2FGknqvk8UI8I6_QQ"
            title="YouTube Live"
            allowfullscreen>
            </iframe>
        </div>
    </div>

    <!-- footer-->
    <?php include 'includes/footer.php'; ?>  
    

    <script  src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>