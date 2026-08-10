<?php
// db connection
$conn = new mysqli("localhost", "root", "", "heritage_hub");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch resources
$sql = "SELECT * FROM educational_resources ORDER BY upload_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Educational Resources - Heritage Hub</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #00274D;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .search-container {
            text-align: center;
            margin: 20px;
        }
        .search-container input {
            padding: 10px;
            width: 300px;
            font-size: 16px;
            border: 1px solid #aaa;
            border-radius: 8px;
        }
        .resources {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
            padding: 20px;
        }
        .resource-card {
            background-color: #fff;
            border: 1px solid #ddd;
            width: 300px;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: 0.3s;
        }
        .resource-card:hover {
            transform: scale(1.03);
        }
        .resource-title {
            font-size: 18px;
            font-weight: bold;
            color: #00274D;
        }
        .resource-description {
            margin: 10px 0;
            color: #333;
        }
        .resource-category {
            font-size: 14px;
            color: #555;
            font-style: italic;
        }
        .download-btn {
            background-color: #0077cc;
            color: white;
            padding: 10px;
            text-decoration: none;
            display: inline-block;
            border-radius: 6px;
            transition: 0.2s;
        }
        .download-btn:hover {
            background-color: #005fa3;
        }
    </style>
</head>
<body>

<header>
    <h1>Educational Resources</h1>
    <p>Explore our curated materials to learn more about India’s heritage</p>
</header>

<div class="search-container">
    <input type="text" id="searchBox" placeholder="Search by title or category...">
</div>

<div class="resources" id="resourceList">
    <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="resource-card" data-title="<?= strtolower($row['title']) ?>" data-category="<?= strtolower($row['category']) ?>">
                <div class="resource-title"><?= htmlspecialchars($row['title']) ?></div>
                <div class="resource-description"><?= htmlspecialchars($row['description']) ?></div>
                <div class="resource-category">Category: <?= htmlspecialchars($row['category']) ?></div>
                <a class="download-btn" href="<?= htmlspecialchars($row['file_url']) ?>" target="_blank">View / Download</a>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No educational resources found.</p>
    <?php endif; ?>
</div>

<script>
    const searchBox = document.getElementById("searchBox");
    const resources = document.querySelectorAll(".resource-card");

    searchBox.addEventListener("input", () => {
        const searchTerm = searchBox.value.toLowerCase();

        resources.forEach(resource => {
            const title = resource.getAttribute("data-title");
            const category = resource.getAttribute("data-category");
            const isVisible = title.includes(searchTerm) || category.includes(searchTerm);
            resource.style.display = isVisible ? "block" : "none";
        });
    });
</script>

</body>
</html>
