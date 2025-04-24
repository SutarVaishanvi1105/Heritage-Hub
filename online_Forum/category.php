<!-- Adding load More button on the comments keeping limit upto 10 then showing next 10 and so on -->
<!-- Adding pagination to the Browse Questions so that user may be able to read it -->
<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

  <title>Heritage-Hub</title>
  <style>
    body {
      padding-bottom: 60px;
      /* Height of the footer */
      background-color: #f9f9f9;
    }

    /* Outer Category Container Styling */
    #category-container {
      border: 1px solid #ddd;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      border-radius: 10px;
      background-color: #fff;
      margin: 20px auto;
      padding: 40px;
    }

    /* Section Background (Optional: if you want a subtle background) */
    #category-container section {
      background-color: transparent;
      padding: 0;
    }

    /* Category Image Styling */
    .category-image {
      width: 100%;
      max-width: 45rem;
      /* You can adjust the max-width as needed */
      height: auto;
      display: block;
      margin: 0 auto 20px auto;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    /* Inner Text Styling */
    .category-text h1 {
      font-size: 2.5rem;
      color: #333;
      margin-bottom: 20px;
      text-align: center;
    }

    .category-text p.lead {
      font-size: 1.125rem;
      color: #555;
    }

    .card {
    overflow: visible; 
    }

    .card-img-top {
        transition: all 0.3s ease-in-out;
        position: relative;
        z-index: 1;
    }

    .card:hover .card-img-top {
        transform: scale(1.3); /* Enlarges the image */
        z-index: 10; /* Brings the image above other elements */
    }

    h5 a {
      text-decoration: none;
    }

    .btn-sm {
      display: inline-block !important;
      /* Ensure it's visible */
    }
  </style>
</head>

<body>

  <?php
  include "partials/db_connect.php";
  $current_page = basename($_SERVER['PHP_SELF']);
  include "partials/_header.php";
  ?>

  <?php
  $catid = $_GET['category_id'];
  $sql = "SELECT * FROM `categories` WHERE category_id=$catid";
  $result = mysqli_query($conn, $sql);
  if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
      $catimg = $row['category_image'];
      $catname = $row['category_name'];
      $catdesc = $row['category_description'];
    }
  } else {
    echo '<div class="alert alert-danger">Error fetching category details.</div>';
  }
  ?>

  <!-- Category Container Starts Here -->
  <div class="container my-4" id="category-container">
    <section class="bg-light py-5">
      <div class="category-text">
        <?php
        echo '<img src="' . $catimg . '" class="category-image" alt="Category Image">';
        ?>
        <h1 class="display-4"><b><?php echo $catname; ?></b></h1>
        <p class="lead"><b><?php echo $catdesc; ?></b></p>
      </div>
    </section>
  </div>

  <div class="container my-3">
        <h2 class="text-center">Welcome to <?php echo  $catname;?> : Categories</h2>
        <div class="row">
            <?php
            $catid2 = $_GET['category_id'];
            $sql2 = "SELECT * FROM `category_items` WHERE category_id=$catid2";
            $result = mysqli_query($conn, $sql2);
            while ($row = mysqli_fetch_assoc($result)) {
                $cat_item_id = $row['category_item_id'];
                $cat_item_name = $row['category_item_name'];
                $cat_item_desc = $row['category_item_description'];
                $cat_item_img = $row['category_item_image']; 
                echo '<div class="category_items col-md-3 my-3" >
                        <div class="card" style="width: 18rem;">
                            <img src="' . $cat_item_img . '" class="card-img-top" alt="' . $cat_item_name . '" style="height: 250px;  object-fit: cover;"> 
                            <div class="card-body">
                                <h5 class="card-title"><a href="category.php?category_id='. $cat_item_id . '" class="title">' . $cat_item_name . '</a></h5>
                                <p class="card-text">' . substr($cat_item_desc, 0, 90) . '...</p>
                                <a href="category_thread.php?category_item_id='.$cat_item_id.'" class="btn btn-primary">Explore</a>
                            </div>
                        </div>
                    </div>';
            }
            ?>
        </div>
    </div>

<?php include "partials/_footer.php"; ?>

  <!-- Bootstrap Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
  </script>
</body>

</html>