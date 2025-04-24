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

    /* Footer Styling */
    .footer {
      position: fixed;
      bottom: 0;
      width: 100%;
      background-color: #f8f9fa;
      padding: 10px 0;
      text-align: center;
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

    /* Comment Container Styling */
    #comment_container {
      border: 1px solid #ddd;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      border-radius: 10px;
      background-color: #fff;
      padding: 20px;
      margin: 20px auto;
      max-width: 800px;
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
  if (isset($_GET['thread_id'])) {
    $id = $_GET['thread_id'];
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
  $method = $_SERVER['REQUEST_METHOD'];
  $showAlert = false;
  if ($method == 'POST') {
    $comment = trim($_POST['comment']);
    if (empty($comment)) {
      // Optionally, show an error message or simply don't insert.
      echo '<div class="alert alert-warning" role="alert">
                Comment cannot be empty.
              </div>';
    } else {
      // Insert into comment db
      $comment = $_POST['comment'];
      $comment = str_replace("<", "&lt;", $comment);
      $comment = str_replace(">", "&gt;", $comment);
      $sno = $_POST['sno'];
      $sql = "INSERT INTO comments ( comment_content, thread_id, comment_time, comment_by) VALUES ('$comment', '$id', current_timestamp(), '$sno')";
      $result = mysqli_query($conn, $sql);
      $showAlert = true;
      if ($showAlert) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> Your comment has been added successfully.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
      } else {
        echo '<div class="alert alert-danger" role="alert">Error adding comment.</div>';
      }
    }
  }
  ?>

  <!-- Thread Container Starts Here -->
  <div class="container my-3" id="thread-container">
    <section class="thread-header">
      <h1><?php echo $title; ?></h1>
      <p class="lead"><?php echo $description; ?></p>
      <hr class="my-4">
      <!-- <p>This is a peer-to-peer forum for sharing knowledge with each other.</p> -->
      <?php
      // Fetch the user who posted the thread
      $user_sql = "SELECT thread_user_id FROM threads WHERE thread_id=$id";
      $user_result = mysqli_query($conn, $user_sql);
      $user_row = mysqli_fetch_assoc($user_result);
      $thread_user_id = $user_row['thread_user_id'];

      // Get the email of the user who posted the thread
      $user_email_sql = "SELECT user_Email FROM iforum_login WHERE sno='$thread_user_id'";
      $user_email_result = mysqli_query($conn, $user_email_sql);
      $user_email_row = mysqli_fetch_assoc($user_email_result);
      $posted_by = $user_email_row['user_Email'] ?? "Unknown";

      // Display the "Posted by" section
      echo '<p>Posted by <b>' . htmlspecialchars($posted_by) . '</b></p>';
      ?>
    </section>
  </div>
  <!-- Thread Container Ends Here -->

  <?php
  if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
    echo '
        <div class="container my-3" id="comment_container">
          <h1 class="py-2">Post a Comment</h1>
          <form action="' . $_SERVER["REQUEST_URI"] . '" method="post">
            <div class="form-floating">
              <textarea class="form-control" placeholder="Type Your Comment" id="comment" name="comment" rows="3"></textarea>
              <label for="floatingTextarea">Type Your Comment</label>
              <input type="hidden" name="sno" value="' . $_SESSION['sno'] . '">
            </div>
            <br>
            <button type="submit" class="btn btn-success">Post Comment</button>
          </form>
        </div>';
  } else {
    echo '<div class="container my-3">
          <h1 class="py-2">Post a Comment</h1>
          <p class="lead">You are not logged in. Please login to be able to Post a Comment</p>
          </div>';
  }
  ?>

  <div class="container my-3">
    <h1 class="py-2">Comments</h1>
    <?php
    if (isset($_GET['thread_id'])) {
      $catid = $_GET['thread_id'];
      $sql = "SELECT * FROM comments WHERE thread_id=$catid LIMIT 10";
      $result = mysqli_query($conn, $sql);
      $noResult = true;
      if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
          $noResult = false;
          $id = $row['comment_id'];
          $content = $row['comment_content'];
          $comment_by = $row['comment_by'];
          $sql2 = "SELECT user_Email FROM iforum_login WHERE sno='$comment_by'";
          $result2 = mysqli_query($conn, $sql2);
          $row2 = mysqli_fetch_assoc($result2);

          if ($row2) {
            $user_Email = $row2['user_Email'];
          } else {
            $user_Email = "Unknown";
          }

          $comment_time = date('F j Y, g:i a', strtotime($row['comment_time'])); // Format the date and time
          echo '<div class="d-flex align-items-center my-3">
                        <img src="img/user_default_image.png" width="50px" class="me-3" alt="User Image">
                        <div class="media-body">
                          <p class="my-0" style="font-weight:bold">' . $user_Email . ' at ' . $comment_time . '</p>
                          ' . $content . '
                        </div>
                      </div>';
        }
      }

      // If no comments found
      if ($noResult) {
        echo '<div class="alert alert-warning" role="alert">
                    No comments found in this discussion.
                  </div>';
      }
    } else {
      echo '<div class="alert alert-danger" role="alert">No thread ID provided.</div>';
    }
    ?>
    <button id="loadMore" class="btn btn-primary mt-3">Load More</button>
  </div>

  <?php
  include "partials/_footer.php";
  ?>

<script>
document.addEventListener("DOMContentLoaded", function() {
  let commentOffset = 10; // Start from the 10th comment
  document.getElementById("loadMore").addEventListener("click", function() {
    fetch(`load_comments.php?thread_id=<?php echo $thread_id; ?>&offset=${commentOffset}`)
      .then(response => response.text())
      .then(data => {
        document.getElementById("comments-container").innerHTML += data;
        commentOffset += 10;
      });
  });
});
</script>


  <!-- Bootstrap Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
  </script>
</body>

</html>
