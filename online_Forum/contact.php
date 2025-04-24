<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <style>
      body {
      padding-bottom: 60px; /* height of footer */
      background-color: #f9f9f9;
    }
    .big-heading {
      font-size: 2.5rem;
      font-weight: bold;
      color: #333;
    }
    .contact-container {
      min-height: 80vh;
      padding: 60px 15px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      background-color: #f9f9f9;
      border: 1px solid #ddd; /* Outer container border */
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); /* Outer container box-shadow */
      border-radius: 10px;
    }
    .contact-form {
      max-width: 900px;  /* Increased from 600px */
      width: 100%;
      margin: auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .contact-info {
      text-align: center;
      margin-bottom: 40px;
    }
  </style>
</head>
<body>
    
    <!-- Header include -->
    <?php
      include "partials/db_connect.php";
      include "partials/_header.php";
    ?>

    <!-- Main content -->
    <div class="container contact-container bg-light my-4 flex-grow-1">
      <div class="contact-info">
        <h1 class="big-heading text-center"><b>Contact Us</b></h1>
        <p class="lead"><b>We'd love to hear from you! Please fill out the form below for any inquiries, feedback, or questions.</b></p>
      </div>
      <?php
        if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
          echo '
          <div class="contact-form my-3">
            <form action="contact_process.php" method="post">
              <div class="mb-3">
                <label for="name" class="form-label">Your Name</label>
                <input type="text" name="name" class="form-control" id="name" placeholder="Enter your name" required>
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">Your Email</label>
                <input type="email" name="email" class="form-control" id="email" placeholder="name@example.com" required>
              </div>
              <div class="mb-3">
                <label for="subject" class="form-label">Subject</label>
                <input type="text" name="subject" class="form-control" id="subject" placeholder="Subject" required>
              </div>
              <div class="mb-3">
                <label for="message" class="form-label">Your Message</label>
                <textarea class="form-control" name="message" id="message" rows="5" placeholder="Enter your message" required></textarea>
              </div>
              <button type="submit" class="btn btn-primary w-100">Send Message</button>
            </form>
          </div>
        </div>';
        } else {
          echo '<div class="container my-3">
                <h1 class="py-2 text-center">Feel Free to Contact us...</h1>
                <p class="lead text-center">You are not logged in. Please login to be able to Contact us</p>
                </div>';
        }
      ?>
    </div>

  <?php
      include "partials/_footer.php";
  ?>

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