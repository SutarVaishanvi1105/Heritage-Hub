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
    }

    .footer {
        position: fixed;
        bottom: 0;
        width: 100%;
        background-color: #f8f9fa;
        padding: 10px 0;
        text-align: center;
    }
    .title {
        text-decoration: none;
        margin-top:10px;
        margin-bottom:10px;
        padding:10px 10px 20px 0px;
    }
    .search_image {
        width: 400px;
        height: 400px;
        object-fit: cover;
        border-radius: 10px;
        margin-right: 50px;
    }
    .row {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
    }
    .card-img-top {
    width: 100%; /* Ensures the image takes full width of the card */
    max-height: 250px; /* Limits height to maintain a smaller size */
    object-fit: contain; /* Ensures the full image is visible without cropping */
    padding: 5px; /* Adds spacing inside the border */
    background-color: white; /* Keeps the background clean */
    }
    .card {
        border: 2px solid #ccc; /* Adds a border around the card */
        border-radius: 10px;
        padding: 10px;
        box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1); /* Light shadow for depth */
        height: 100%; /* Ensures uniform height */
        display: flex;
        flex-direction: column;
    }
    .card-body {
        flex-grow: 1;
    }
    .card-title {
        text-align: center; /* Centers the title */
        margin-bottom: 10px;
    }
    .card-text {
        text-align: left; /* Ensures description remains left-aligned */
    }
    
    </style>
</head>

<body>

    <?php
    include "partials/db_connect.php";
    ?>
    <?php
    include "partials/_header.php";
    ?>


    <!--  Search Results -->

    <div class="container my-3">
        <div class="row">
        <?php
            // Retrieve and sanitize the search query from URL parameters
            $query = mysqli_real_escape_string($conn, $_GET['search']);

            // Initialize the extra condition string
            $extraCondition = "";

            // Get all category names from the categories table
            $catQuery = "SELECT category_item_name FROM `category_items`";
            $catResult = mysqli_query($conn, $catQuery);

            // Loop through each category name
            while ($catRow = mysqli_fetch_assoc($catResult)) {
                $categoryName = $catRow['category_item_name'];
                // Check if the search query includes the category name (case-insensitive)
                if (stripos($query, $categoryName) !== false) {
                    // Append the extra condition forcing the exact category name to appear in either field
                    $extraCondition = " AND (category_item_name LIKE '%$categoryName%' OR category_item_description LIKE '%$categoryName%')";
                    // If you want to force only one category match, you can break the loop here.
                    break;
                }
            }

            // Build the SQL query using NATURAL LANGUAGE MODE for flexible matching and add the extra condition if needed
            $sql = "SELECT * FROM `category_items`
                    WHERE MATCH (category_item_name, category_item_description)
                    AGAINST ('$query' IN NATURAL LANGUAGE MODE)
                    $extraCondition";

            // Execute the query
            $result = mysqli_query($conn, $sql);
            $noResult = true;

            // Loop through and display the search results

            $count = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                $count++;
            }
            mysqli_data_seek($result, 0); // Reset the result pointer
            
            while ($row = mysqli_fetch_assoc($result)) {
                $img = $row['category_item_image'];
                $name = $row['category_item_name'];
                $desc = $row['category_item_description'];
                $category_id = $row['category_item_id'];
                $url = "category.php?categoryid=" . $category_id;
                $noResult = false;
            
                // If only one result, make it full width; otherwise, use half-width
                $colSize = ($count == 1) ? "col-md-12" : "col-md-6";
            
                echo '<div class="' . $colSize . ' mb-4">
                        <div class="card">
                            <img src="' . $img . '" alt="' . $name . '" class="card-img-top">
                            <div class="card-body">
                                <h5 class="card-title"><a href="' . $url . '" class="title">' . $name . '</a></h5>
                                <p class="card-text">' . $desc . '</p>
                            </div>
                        </div>
                    </div>';
            }                     
            

            // If no results were found, display a friendly message with suggestions
            if ($noResult) {
                echo '<div class="jumbotron jumbotron-fluid">
                        <div class="container">
                        <p class="display-4">No Results Found</p>
                        <p class="lead">Suggestions:
                            <ul>
                            <li>Make sure that all words are spelled correctly.</li>
                            <li>Try different keywords.</li>
                            <li>Try more general keywords.</li>
                            </ul>
                        </p>
                </div>
            </div>';
        }
        ?>
        </div>
    </div>    

    <div class="container my-3">
    <div class="row">
    <?php
        // Retrieve and sanitize the search query from URL parameters
        $query = mysqli_real_escape_string($conn, $_GET['search']);

        // Initialize the extra condition string
        $extraCondition = "";

        // Get all category names from the categories table
        $catQuery = "SELECT category_item_name FROM `category_items`";
        $catResult = mysqli_query($conn, $catQuery);

        // Loop through each category name
        while ($catRow = mysqli_fetch_assoc($catResult)) {
            $categoryName = $catRow['category_item_name'];
            // Check if the search query includes the category name (case-insensitive)
            if (stripos($query, $categoryName) !== false) {
                $extraCondition = " AND (upload_title LIKE '%$categoryName%' OR upload_description LIKE '%$categoryName%')";
                break;
            }
        }
    ?>
    </div>
</div>

            
    <?php
    include "partials/_footer.php";
    ?>

    

    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
    -->
</body>

</html>