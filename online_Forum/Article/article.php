<?php
include "C:/xampp/htdocs/php_practice/online_Forum/partials/db_connect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heritage Hub</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            text-align: center;
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        .box {
            width: 300px;
            margin: 15px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            padding: 15px;
        }

        .box img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .content {
            padding: 10px;
        }

        .info a {
            text-decoration: none;
            background-color: #007BFF;
            color: white;
            padding: 10px;
            display: inline-block;
            border-radius: 5px;
            margin: 10px;
        }

        .info a:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

    <h1>World Heritage Articles</h1>

    <div class="container" id="articleContainer">
        <!-- Articles will be loaded dynamically -->
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        fetch("php/get_articles.php")
            .then(response => response.json())
            .then(data => {
                let container = document.getElementById("articleContainer");
                container.innerHTML = ""; 

                if (data.length === 0) {
                    container.innerHTML = "<p>No articles found.</p>";
                    return;
                }

                data.forEach(article => {
                    let box = document.createElement("div");
                    box.classList.add("box");

                    box.innerHTML = `
                        <img src="${article.image}" alt="${article.title}">
                        <div class="content">
                            <h3>${article.title}</h3>
                            <p>${article.content.substring(0, 100)}...</p>
                        </div>
                        <div class="info">
                            <a href="${article.link}" target="_blank">Read More</a>
                        </div>
                    `;

                    container.appendChild(box);
                });
            })
            .catch(error => {
                console.error("Error fetching articles:", error);
                document.getElementById("articleContainer").innerHTML = "<p>Error loading articles.</p>";
            });
    });
    </script>

</body>
</html>
