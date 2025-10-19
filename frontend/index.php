<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Shop Homepage - Start Bootstrap Template</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Bootstrap icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />
        <style>
    /* Umum */
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f5f6fa;
    }

    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
      transition: all 0.3s ease-in-out;
    }

    .card:hover {
      transform: translateY(-3px);
    }

    /* Breadcrumb */
    .breadcrumb {
      background-color: #fff !important;
      border-radius: 10px;
      font-size: 0.9rem;
      padding: 12px 20px;
    }

    .breadcrumb-item a {
      color: #007bff;
      text-decoration: none;
    }

    .breadcrumb-item.active {
      color: #6c757d;
    }

    /* Gambar profil */
    .card-body.text-center img {
      border: 5px solid #fff;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
    }

    /* Nama dan posisi */
    .card-body.text-center h5 {
      font-weight: 600;
      color: #333;
    }

    .card-body.text-center p {
      font-size: 0.95rem;
    }

    /* Tombol */
    .btn-primary {
      background-color: #4e73df;
      border-color: #4e73df;
      font-weight: 500;
    }

    .btn-outline-primary {
      border-color: #4e73df;
      color: #4e73df;
    }

    .btn-outline-primary:hover {
      background-color: #4e73df;
      color: white;
    }

    /* List media sosial */
    .list-group-item {
      background-color: #fff;
      font-size: 0.9rem;
      padding: 15px 20px;
      border: none;
      border-bottom: 1px solid #f0f0f0;
    }

    .list-group-item i {
      margin-right: 10px;
    }

    /* Informasi user */
    .card .row p.mb-0 {
      font-weight: 500;
      color: #555;
    }

    .text-muted {
      color: #888 !important;
    }

    /* Progress bar */
    .progress {
      background-color: #e9ecef;
    }

    .progress-bar {
      background-color: #4e73df;
    }

    /* Responsive tweak */
    @media (max-width: 767.98px) {
      .breadcrumb {
        font-size: 0.8rem;
      }

      .list-group-item {
        font-size: 0.85rem;
      }
    }
  </style>
    </head>
    <body>
        <!-- Navigation-->
    <main class="main" id="top">
        <?php define ('aktif',true);?>
        <?php include ("menu.php");?>
        <?php include ("judul.php");?>
        <?php include ("produk.php");?>





        <!-- Header-->
        
        <!-- Section-->
        
        <!-- Footer-->
        <footer class="py-5 bg-dark">
            <div class="container"><p class="m-0 text-center text-white">Copyright &copy; Your Website 2023</p></div>
        </footer>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
    </body>
</html>
