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
      padding-bottom: 100px;
      /* Space for the footer */
      background-color: #f9f9f9;
    }

    /* Outer Category Container Styling */
    #category-item-container {
      border: 1px solid #ddd;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      border-radius: 10px;
      background-color: #fff;
      margin: 20px auto;
      padding: 40px;
    }

    /* Section Background (Optional: if you want a subtle background) */
    #category-item-container section {
      background-color: transparent;
      padding: 0;
    }

    /* Category Image Styling */
    .category-item-image {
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

    /* Thread Header Container Styling */
    #thread-container {
      border: 1px solid #ddd;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      border-radius: 10px;
      background-color: #fff;
      margin: 20px auto;
      overflow: hidden;
    }

    /* Thread Header Section */
    .thread-header {
      padding: 40px 20px;
      text-align: center;
    }

    .thread-header h1 {
      font-size: 2.5rem;
      margin-bottom: 20px;
    }

    .thread-header p.lead {
      font-size: 1.125rem;
    }

    .thread-header hr {
      border-top: 1px solid rgba(255, 255, 255, 0.5);
      width: 50%;
      margin: 20px auto;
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

        /* Footer Styling */
    .footer {
      position: fixed;
      bottom: 0;
      width: 100%;
      background-color: #f8f9fa;
      padding: 10px 0;
      text-align: center;
    }


    a{
      text-decoration: none;
    }
  </style>
</head>

<body>

  <?php
  include "partials/db_connect.php";
  include "partials/_header.php";
  ?>

<?php
  $catid = $_GET['category_item_id'];
  $sql = "SELECT * FROM `category_items` WHERE category_item_id=$catid";
  $result = mysqli_query($conn, $sql);
  if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
      $catimg = $row['category_item_image'];
      $catname = $row['category_item_name'];
      $catdesc = $row['category_item_description'];
    }
  } else {
    echo '<div class="alert alert-danger">Error fetching category details.</div>';
  }
  ?>
  
  <?php
    $showAlert = false;
    $method = $_SERVER['REQUEST_METHOD'];
  
    if ($method == 'POST') {

      if (empty($_POST['title'])) {
        echo '';
    } else {
      $thread_title = mysqli_real_escape_string($conn, $_POST['title']);
      $thread_title = str_replace("<", "&lt;", $thread_title);
      $thread_title = str_replace(">", "&gt;", $thread_title);
      $thread_description = mysqli_real_escape_string($conn, $_POST['description']);
      $thread_description = str_replace("<", "&lt;", $thread_description);
      $thread_description = str_replace(">", "&gt;", $thread_description);
      $thread_user_id = $_SESSION['sno'];  // Logged in user's ID
  
      $sql = "INSERT INTO `threads` (`thread_title`, `thread_description`, `thread_category_id`, `thread_user_id`, `timestamp`) 
              VALUES ('$thread_title', '$thread_description', '$catid', '$thread_user_id', current_timestamp())";
      $result = mysqli_query($conn, $sql);
  
      if ($result) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> Your Question has been added successfully.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
      } else {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> Unable to add Question. Please try again.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
      }
    }
  }
    ?>

<div class="container my-4" id="category-item-container">
<section class="bg-light py-5">
      <div class="category-text">
        <?php
        echo '<img src="' . $catimg . '" class="category-item-image" alt="Category Image">';
        ?>
        <h1 class="display-4"><b><?php echo $catname; ?></b></h1>
        <p class="lead"><b><?php echo $catdesc; ?></b></p>
      </div>
    </section>
  </div>

  <?php
  if (isset($_GET['category_item_id'])) {
    $id = $_GET['category_item_id'];
    // $id = $_GET['category_id'];
    $sql = "SELECT * FROM threads WHERE thread_id=$id";
    $result = mysqli_query($conn, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
      while ($row = mysqli_fetch_assoc($result)) {
        $title = $row['thread_title'];
        $description = $row['thread_description'];
      }
    } else {
      echo '<div class="alert alert-danger" role="alert">Thread not found.</div>';
      exit();
    }
  } else {
    echo '<div class="alert alert-danger" role="alert">No thread ID provided.</div>';
    exit();
  }
  ?>

<?php

  if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
    echo '
      <div class="container">
        <h1 class="py-2">Start a Discussion</h1>
        <form action="' . $_SERVER["REQUEST_URI"] . '" method="post">
          <div class="mb-3">
            <label for="exampleInputtitle" class="form-label">Problem Title</label>
            <input type="text" class="form-control" id="title" name="title" aria-describedby="titleHelp" required>
            <div id="titleHelp" class="form-text">Keep your title short and crisp as possible</div>
          </div>
          <input type="hidden" name="sno" value="' . $_SESSION['sno'] . '">
          <div class="form-floating">
            <textarea class="form-control" placeholder="" id="description" name="description" rows="3"></textarea>
            <label for="floatingTextarea">Elaborate Your Concern</label>
          </div>
          <br>
          <button type="submit" class="btn btn-success">Submit</button>
        </form>
      </div>';
  } else {
    echo '<div class="container">
            <h1 class="py-2">Start a Discussion</h1>
            <p class="lead">You are not logged in. Please login to be able to start a Discussion</p>
          </div>';
  }
  ?>

<div class="container">
    <h1 class="py-2">Browse Questions</h1>
    <?php
    $limit = 5;  // Number of questions per page
    $page = isset($_GET['page']) ? $_GET['page'] : 1;
    $offset = ($page - 1) * $limit;
    
    $sql = "SELECT * FROM `threads` WHERE `thread_category_id`=$catid LIMIT $limit OFFSET $offset";
    $result = mysqli_query($conn, $sql);
    $noResult = true;
  
    while ($row = mysqli_fetch_assoc($result)) {
      $noResult = false;
      $id = $row['thread_id'];
      $title = $row['thread_title'];
      $description = $row['thread_description'];
      $thread_user_id = $row['thread_user_id'];
      $thread_time = $row['timestamp'];

      $sql2 = "SELECT user_Email FROM `iforum_login` WHERE sno='$thread_user_id'";
      $result2 = mysqli_query($conn, $sql2);
      $row2 = mysqli_fetch_assoc($result2);

      echo '<div class="d-flex align-items-center my-3">
              <img src="img/user_default_image.png" width="50px" class="me-3" alt="User Image">
              <div>
                <h5 class="mt-0"><a href="thread.php?thread_id=' . $id . '">' . $title . '</a></h5>
                ' . $description . '
                <p class="my-0" style="font-weight:bold">' . $row2['user_Email'] . ' at ' . $thread_time . '</p>';

      // Show Edit and Delete buttons only if the logged-in user owns the question
      if (isset($_SESSION['sno']) && intval($_SESSION['sno']) === intval($thread_user_id)) {
        echo '
        <button class="btn btn-sm btn-primary edit-btn" 
                data-id="' . htmlspecialchars($id) . '" 
                data-title="' . htmlspecialchars($title) . '" 
                data-description="' . htmlspecialchars($description) . '">
                Edit
        </button>
        <form method="post" style="display:inline;">
            <input type="hidden" name="delete_thread_id" value="' . htmlspecialchars($id) . '">
            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
        </form>';
      }
      echo '
              </div>
            </div>';
    }

    if ($noResult) {
      echo '<div class="Browse-Questions text-center">
              <div class="container">
                <h4 class="display-4">No Questions Found</h4>
                <p class="lead">Be the first person to add the question</p>
              </div>
            </div>';
    }

    $totalQuestionsQuery = "SELECT COUNT(*) FROM `threads` WHERE `thread_category_id`=$catid";
    $totalResult = mysqli_query($conn, $totalQuestionsQuery);
    $totalQuestions = mysqli_fetch_array($totalResult)[0];
    $totalPages = ceil($totalQuestions / $limit);

    echo '<nav><ul class="pagination justify-content-center">';
    for ($i = 1; $i <= $totalPages; $i++) {
      echo '<li class="page-item ' . ($i == $page ? "active" : "") . '">
              <a class="page-link" href="?category_item_id=' . $catid . '&page=' . $i . '">' . $i . '</a>
            </li>';
    }
    echo '</ul></nav>';
    ?>
  </div>

    <!-- Edit Question Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
      <form method="post" class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Question</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="edit_thread_id" id="edit_thread_id">
          <input type="text" class="form-control my-2" name="edit_title" id="edit_title" required>
          <textarea class="form-control my-2" name="edit_description" id="edit_description" rows="3" required></textarea>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Save Changes</button>
        </div>
      </form>
    </div>
  </div>

<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function () {
      // Restore scroll position after page load
      if (sessionStorage.getItem("scrollPosition") !== null) {
        window.scrollTo(0, sessionStorage.getItem("scrollPosition"));
      }

      // Save scroll position before navigating to another page
      const paginationLinks = document.querySelectorAll(".pagination .page-link");

      paginationLinks.forEach(link => {
        link.addEventListener("click", function () {
          sessionStorage.setItem("scrollPosition", window.scrollY);
        });
      });
    });

    document.addEventListener("DOMContentLoaded", function () {
      const editButtons = document.querySelectorAll(".edit-btn");
      editButtons.forEach(button => {
        button.addEventListener("click", function () {
          const threadId = this.getAttribute("data-id");
          const threadTitle = this.getAttribute("data-title");
          const threadDescription = this.getAttribute("data-description");

          document.getElementById("edit_thread_id").value = threadId;
          document.getElementById("edit_title").value = threadTitle;
          document.getElementById("edit_description").value = threadDescription;
        });
      });
    });
  </script>

<?php
  include "partials/_footer.php";
  ?>

  <!-- Bootstrap Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
  </script>
</body>

</html>
