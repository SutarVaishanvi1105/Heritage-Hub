<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <title>IForum</title>
     <style>
        body {
            background-color: #f8f9fa;
        }
        .about-section {
            text-align: center;
            padding: 50px 0;
        }
        .about-section img {
            width: 100%;
            border-radius: 10px;
        }
        .stats-box {
            background: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .why-us {
            padding: 50px 0;
        }
        .btn-custom {
            background-color: #007bff;
            color: white;
            border-radius: 20px;
            padding: 10px 20px;
        }
    </style>
</head>
<body>
<?php
    // include "C:\xampp\htdocs\php_practice\online_Forum\partials\db_connect.php";
    // include "C:/xampp/htdocs/php_practice/online_Forum/partials/_header.php";
?>

    <!-- About Us Section -->
    <section class="about-section container">
        <h2>About Us</h2>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer eget metus arcu.</p>
        <button class="btn btn-custom">Learn More</button>
        <div class="mt-4">
            <img src="your-image.jpg" alt="Heritage Hub Team">
        </div>
    </section>

    <!-- Branding Section -->
    <section class="text-center container py-5">
        <h3>We are a branding and design agency</h3>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut volutpat sapien molestie.</p>
        <button class="btn btn-custom">Learn More</button>
    </section>

    <!-- Statistics Section -->
    <section class="container">
        <div class="row text-center">
            <div class="col-6 col-md-3 mb-3">
                <div class="stats-box">
                    <h4>10k</h4>
                    <p>Projects</p>
                </div>
            </div>
            <div class="col-6 col-md-3 mb-3">
                <div class="stats-box">
                    <h4>50+</h4>
                    <p>Team</p>
                </div>
            </div>
            <div class="col-6 col-md-3 mb-3">
                <div class="stats-box">
                    <h4>10+</h4>
                    <p>Years</p>
                </div>
            </div>
            <div class="col-6 col-md-3 mb-3">
                <div class="stats-box">
                    <h4>30k</h4>
                    <p>Design Community</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Us Section -->
    <section class="why-us container">
        <div class="row">
            <div class="col-md-6">
                <h4>Why Us</h4>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer bibendum felis.</p>
                <button class="btn btn-custom">Learn More</button>
            </div>
        </div>
    </section>

    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
    -->
  </body>
</html>