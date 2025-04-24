<?php
include 'language.php';
include 'navbar.php';
include 'dbConnect.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Interactive Heritage Explorer</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
    body {
        font-family: 'Poppins', sans-serif;
        overflow-x: hidden;
    }

    h1#heroTitle {
        font-size: 4rem;
        color: #f4f4f4;
        text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
        font-family: "Times New Roman", Times, serif;
        animation: slideDown 1s ease-out forwards;
        opacity: 0;
    }

    p#heroSubtitle {
        font-size: 1.5rem;
        color: rgb(18, 2, 2);
        font-weight: bold;
        font-family: "Times New Roman", Times, serif;
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
        animation: slideDown 1.5s ease-out forwards;
        opacity: 0;
    }

    @keyframes slideDown {
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    /* background video */

    .video-bg {
        position: fixed;
        top: 0;
        left: 0;
        min-width: 100%;
        min-height: 100%;
        object-fit: cover;
        z-index: -1;
    }


    /* language changer */
    .lang-selector {
        position: fixed;
        top: 80px;
        right: 10px;
        z-index: 9999;
        background-color: white;
        padding: 5px 10px;
        box-shadow: 0 0 8px rgba(0, 0, 0, 0.15);
        border-radius: 6px;
    }

    .lang-selector select {
        background-color: #f5f5f5;
        color: #333;
        padding: 8px 12px;
        font-size: 16px;
        border: 1px solid #ccc;
        border-radius: 6px;
        outline: none;
        cursor: pointer;
    }

    @media screen and (max-width: 768px) {
        h1#heroTitle {
            font-size: 2.5rem;
        }

        p#heroSubtitle {
            font-size: 1.2rem;
        }
    }

    /* Page Chnager */
    .page-container {
        height: 100vh;
        width: 100%;
        transition: transform 0.8s ease-in-out;
    }

    .page {
        height: 100vh;
        width: 100%;
        overflow: hidden;
        position: relative;
    }

    .page4.scrollable-page {
        overflow-y: auto;
        background-color: #fff;
    }

    .page2 {
        background-color: #2c3e50;
    }

    .page3 {
        background-color: #8e44ad;
    }

    .page4 {
        background-color: rgb(68, 173, 166);
    }

    .page5.scrollable-page {
        background-color: #3498db;
        overflow-y: auto;
        scroll-behavior: smooth;
    }

    .scroll-down-arrow {
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 2rem;
        color: #000;
        cursor: pointer;
        animation: bounce 1.5s infinite;
        z-index: 10;
    }

    @keyframes bounce {

        0%,
        100% {
            transform: translate(-50%, 0);
        }

        50% {
            transform: translate(-50%, 10px);
        }
    }


    /* cultural event */
    .blurred-event-wrapper {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 70px;
        width: 50%;
        z-index: 9999;
    }

    .blur-overlay-div1 {
        position: absolute;
        height: calc(100% - 50px);
        backdrop-filter: blur(10px);
        background-color: rgba(255, 255, 255, 0.2);
        z-index: 1;
    }

    .event-box {
        width: 90vw;
        max-width: 600px;
        background: transparent;
        backdrop-filter: blur(20px);
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        position: relative;
        text-align: center;
        z-index: 10000;
        color: #fff;
        font-family: "Times New Roman", Times, serif;
        font-weight: 500;
        font-size: 1.1rem;
    }

    .bounce-btn {
        animation: bounceBtn 1.5s infinite;
        font-weight: bold;
        font-family: "Times New Roman", Times, serif;
        font-size: 1.2rem;
        padding: 10px 20px;
        border-radius: 10px;
    }

    @keyframes bounceBtn {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-10px);
        }
    }



    .event-box h2 {
        font-size: 1.5rem;
        color: #000;
        font-weight: bold;
        -webkit-text-stroke: 0.5px white;
    }

    .event-box h3 {
        color: rgb(107, 24, 5);
        font-size: 1.3rem;
        margin-bottom: 10px;
        font-weight: bold;
    }

    .event-box p {
        font-size: 1rem;
        font-weight: bold;
        color: #fff;
    }

    /* Section2 */

    .carousel-wrapper-page2 {
        width: calc(100% - 40px);
        overflow: hidden;
        width: 100%;
        position: relative;
    }

    .card-grid {
        display: flex;
        transition: transform 0.5s ease-in-out;
        gap: 20px;
    }

    .attraction-card {
        width: 300px;
        height: 350px;
        flex-shrink: 0;
        border: 1px solid #ddd;
        border-radius: 8px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .attraction-card img {
        width: 100%;
        height: 400px;
        object-fit: cover;
    }

    .card-caption {
        padding: 10px;
        font-weight: bold;
        color: #333;
    }

    .nav-controls {
        margin: 5px 0;
        font-size: 2rem;
    }

    .nav-controls .arrow {
        cursor: pointer;
        margin: 0 10px;
        user-select: none;
    }

    @media (max-width: 600px) {
        .attraction-card {
            width: 200px;
        }
    }

    /* Button */
    .discover-btn {
        background-color: red;
        color: white;
        font-weight: bold;
        padding: 12px 30px;
        border-radius: 25px;
        text-decoration: none;
        transition: background-color 0.3s ease;
    }

    .discover-btn:hover {
        background-color: darkred;
    }

    /* Section 3 style */
    .page3 {
        background-color: rgb(135, 17, 17);
        padding: 40px 0;
        height: 100vh;
    }

    .carousel-wrapper-page3 {
        position: relative;
        width: 80%;
        max-width: 900px;
        height: 450px;
        overflow: hidden;
        border-radius: 20px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.5);
    }

    .carousel-item {
        display: none;
        position: absolute;
        width: 100%;
        height: 100%;
        background-size: cover;
        background-position: center;
        transition: opacity 0.6s ease-in-out;
        border-radius: 20px;
        opacity: 0;
        z-index: 0;
    }

    .carousel-item.active {
        display: block;
        opacity: 1;
        z-index: 1;
    }

    .carousel-content {
        width: 100%;
        height: 100%;
        position: relative;
        display: flex;
        align-items: flex-end;
        justify-content: flex-start;
        padding: 20px;
    }

    .carousel-caption-custom {
        background: rgba(0, 0, 0, 0.5);
        padding: 15px 25px;
        border-radius: 12px;
        color: white;
        max-width: 80%;
    }

    .carousel-caption-custom h3 {
        font-size: 28px;
        margin: 0 0 10px 0;
        font-weight: bold;
    }

    .carousel-caption-custom p {
        font-size: 18px;
        margin: 0;
    }

    .carousel-buttons {
        position: absolute;
        top: 50%;
        width: 100%;
        display: flex;
        justify-content: space-between;
        transform: translateY(-50%);
        padding: 0 20px;
        z-index: 2;
    }

    .carousel-buttons button {
        background-color: rgba(255, 255, 255, 0.3);
        border: none;
        color: white;
        font-size: 28px;
        padding: 10px 15px;
        border-radius: 50%;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .carousel-buttons button:hover {
        background-color: rgba(255, 255, 255, 0.6);
    }

    .section3-title{
        text-align: center;
        color: white;
        font-size: 2.5rem;
        font-weight: bold;
        margin-top: 25px;
        font-family: "Times New Roman", Times, serif;
    }
    </style>
</head>

<body>

    <!-- Background Video -->
    <video class="video-bg" autoplay loop muted>
        <source src="v1.mp4" type="video/mp4">
    </video>

    <!-- Language Dropdown -->
    <div class="lang-selector">
        <select id="languageDropdown" onchange="changeLang(this.value)">
            <option value="en">English</option>
            <option value="hi">हिंदी</option>
            <option value="te">తెలుగు</option>
            <option value="mr">मराठी</option>
            <option value="gu">ગુજરાતી</option>
            <option value="bn">বাংলা</option>
            <option value="kn">ಕನ್ನಡ</option>
            <option value="ml">മലയാളം</option>
            <option value="pa">ਪੰਜਾਬੀ</option>
            <option value="as">অসমীয়া</option>
            <option value="or">ଓଡ଼ିଆ</option>
        </select>
    </div>

    <div id="google_translate_element" style="display: none;"></div>

    <!-- Full Page Sections -->
    <div class="page-container">
        <div class="page page1">
            <!-- Hero Section -->
            <div class="d-flex align-items-center justify-content-center text-center h-100">
                <div>
                    <h1 id="heroTitle" style="transform: translateY(-100px);">Welcome to Heritage Hub</h1>
                    <p id="heroSubtitle" style="transform: translateY(-100px);">Explore the wonders of India.</p>

                    <!-- Bouncy Toggle Button -->
                    <button id="toggleEventBtn" class="btn btn-warning bounce-btn mt-3"> Today's Cultural
                        Event</button>
                </div>

                <div id="eventPopup" class="blurred-event-wrapper" style="display: none;">
                    <div class="blur-overlay-div1"></div>
                    <div class="event-box">
                        <?php
                        // Get today's date
                        $today = date('Y-m-d');

                        // Prepare and execute statement
                        $stmt = $conn->prepare("SELECT `event_name`, `description`, `location`, `state` FROM cultural_calendar WHERE event_date = ?");
                        $stmt->bind_param("s", $today);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        
                        // Fetch event if found
                        if ($result && $result->num_rows > 0) {
                            $event = $result->fetch_assoc();
                            echo "<h3>🌟 Today's Cultural Event 🌟</h3>";
                            echo "<h2>" . htmlspecialchars($event['event_name']) . "</h2>";
                            echo "<p>" . nl2br(htmlspecialchars($event['description'])) . "</p>";
                            echo "<p><strong> Location:</strong> " . htmlspecialchars($event['location']) . "</p>";
                            echo "<p><strong> State:</strong> " . htmlspecialchars($event['state']) . "</p>";
                        } else {
                            echo "<h3>😕 No Cultural Event Today</h3>";
                            echo "<p class='no-event'>Stay tuned for upcoming cultural highlights!</p>";
                        }
                        ?>
                    </div>
                </div>
            </div>

            <!-- Scroll Down Arrow -->
            <div class="scroll-down-arrow" onclick="scrollToNextPage()">
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>

        <!-- Section 2 -->
        <div class="page page2" id="attractions" style="padding: 60px 0; background: #f8f9fa;">
            <div class="container text-center">
                <h2
                    style="font-size: 2rem; font-weight: bold; color: #4a90e2; font-family: Times New Roman, Times, serif;">
                    ATTRACTIONS</h2>
                <p style="font-size: 3rem; color: #666; font-family: Times New Roman, Times, serif;">— Worth a thousand stories —</p>

                <?php
                    $sql = "SELECT `image_path`, `image_name`, `image_description` FROM upload_image";
                    $result = mysqli_query($conn, $sql);
                ?>

                <div class="carousel-wrapper-page2">
                    <div class="card-grid" id="carousel-track">
                        <?php
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $image_path = $row['image_path'];
                                    $image_name = htmlspecialchars($row['image_name']);
                                    $image_description = htmlspecialchars($row['image_description']);

                                    echo '<div class="attraction-card" style="border-radius: 10px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1); margin: 10px;">';
                                    echo '<img src="' . $image_path . '?t=' . time() . '" 
                                                alt="' . $image_name . '" 
                                                class="img-fluid" 
                                                style="width: 100%; height: 200px; object-fit: cover; border-radius: 10px 10px 0 0;">';
                                    echo '<div class="card-caption" style="padding: 10px; background-color: #f8f9fa; font-weight: bold;">' . $image_description . '</div>';
                                    echo '</div>';
                                }
                            } else {
                                echo "<p>No images found.</p>";
                            }
                        ?>
                    </div>
                </div>

                <!-- Arrows -->
                <div class="nav-controls">
                    <span class="arrow" id="prev">←</span>
                    <span class="arrow" id="next">→</span>
                </div>

                <a href="#" class="discover-btn">Discover more</a>
            </div>

            <!-- Scroll Down Arrow -->
            <div class="scroll-down-arrow" onclick="scrollToNextPage()">
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>

        <!-- Section 3 -->
        <div class="page page3">
            <div class="section3-title">
                <h2 >Traditional Cuisines</h2>
                <p>— A taste of India's rich culinary heritage —</p>
            </div>

            <div class="d-flex align-items-center justify-content-center text-center">
                <div class="carousel-wrapper-page3">
                <?php
                        $sql = "SELECT * FROM cuisines"; // Use your actual table name
                        $result = $conn->query($sql);

                        $index = 0;
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $class = ($index === 0) ? 'carousel-item active' : (($index === 1) ? 'carousel-item next' : 'carousel-item prev');
                                echo '<div class="' . $class . '">
                                        <div class="carousel-content" style="background-image: url(\'' . $row["image_url"] . '\');">
                                            <div class="carousel-caption-custom">
                                                <h3>' . htmlspecialchars($row["name"]) . '</h3>
                                                <p>' . htmlspecialchars($row["description"]) . ' - <strong>' . htmlspecialchars($row["state"]) . '</strong></p>
                                            </div>
                                        </div>
                                    </div>';
                                $index++;
                            }
                        } else {
                            echo '<p style="color: white;">No cuisine data available.</p>';
                        }
                    ?>

                    <div class="carousel-buttons">
                        <button onclick="moveSlide(-1)">⟨</button>
                        <button onclick="moveSlide(1)">⟩</button>
                    </div>

                    <!-- Add carousel indicators -->
                    <div class="carousel-indicators">
                        <?php
                if ($result->num_rows > 0) {
                    $result->data_seek(0); // Reset result pointer
                    for ($i = 0; $i < $result->num_rows; $i++) {
                        $activeClass = ($i === 0) ? 'active' : '';
                        echo '<div class="carousel-indicator ' . $activeClass . '" onclick="goToSlide(' . $i . ')"></div>';
                    }
                }
                ?>
                    </div>
                </div>
            </div>

            <!-- Scroll Down Arrow -->
            <div class="scroll-down-arrow" onclick="scrollToNextPage()">
                <i class="fas fa-chevron-down" style="color: white;"></i>
            </div>
        </div>


        <!-- Section 4 -->

        <div class="page page4">
            <div class="d-flex align-items-center justify-content-center text-center h-100">
                <h2 style="color: white;">Page 4 - Traditional Games</h2>
            </div>
            <!-- Scroll Down Arrow -->
            <div class="scroll-down-arrow" onclick="scrollToNextPage()">
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>


        <div class="page page5 scrollable-page">
            <div style="padding: 50px; color: black;">
                <h2>Page 5 - Scrollable Content</h2>
                <p>Lots of content...</p>
                <p style="height: 1500px;">Scroll to explore heritage in detail.</p>
            </div>
        </div>
    </div>

    <?php $conn->close(); ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Google Translate Integration -->
    <script type="text/javascript">
    function setCookie(name, value, days) {
        let expires = "";
        if (days) {
            let date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + (value || "") + expires + "; path=/";
    }

    function getCookie(name) {
        let nameEQ = name + "=";
        let ca = document.cookie.split(';');
        for (let i = 0; i < ca.length; i++) {
            let c = ca[i];
            while (c.charAt(0) === ' ') c = c.substring(1);
            if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
    }

    function changeLang(lang) {
        setCookie('googtrans', '/en/' + lang, 365);
        location.reload();
    }

    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'en',
            includedLanguages: 'en,hi,ta,mr,gu,te,ml,bn,kn,or,pa,as',
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
            autoDisplay: false
        }, 'google_translate_element');
    }

    window.addEventListener('load', () => {
        let lang = getCookie('googtrans');
        if (lang) {
            setTimeout(() => {
                const frame = document.querySelector("iframe.goog-te-banner-frame");
                if (frame) {
                    frame.style.display = "none";
                }
            }, 1000);
        }
    });

    // Scroll to Next Page Function
    function scrollToNextPage() {
        const currentScroll = window.scrollY;
        const windowHeight = window.innerHeight;
        window.scrollTo({
            top: currentScroll + windowHeight,
            behavior: 'smooth'
        });
    }

    const pages = document.querySelectorAll('.page');
    let currentPage = 0;
    let isScrolling = false;

    function showPage(index) {
        document.querySelector('.page-container').style.transform = `translateY(-${index * 100}vh)`;
    }

    // Fix for page navigation and scrollable section
    function goToSlide(index) {
        currentIndex = index;
        updateClasses();

        // Update indicators
        document.querySelectorAll('.carousel-indicator').forEach((indicator, i) => {
            if (i === currentIndex) {
                indicator.classList.add('active');
            } else {
                indicator.classList.remove('active');
            }
        });
    }

    // Fix for wheel event to properly handle page scrolling
    window.addEventListener('wheel', (e) => {
        const deltaY = e.deltaY;
        if (isScrolling) return;

        const isLastPage = currentPage === pages.length - 1;
        const lastPage = document.querySelector('.page5.scrollable-page');

        // If on last page (scrollable content)
        if (isLastPage) {
            const scrollTop = lastPage.scrollTop;
            const scrollHeight = lastPage.scrollHeight;
            const clientHeight = lastPage.clientHeight;

            const atTop = scrollTop <= 0;
            const atBottom = Math.abs(scrollHeight - scrollTop - clientHeight) < 5;

            // Scroll up from top → go back to previous page
            if (deltaY < 0 && atTop) {
                currentPage--;
                showPage(currentPage);
                isScrolling = true;
                setTimeout(() => isScrolling = false, 1000);
                e.preventDefault();
            }

            // Let the natural scroll happen within the scrollable page
            return;
        }

        // SCROLLING between pages 0 to 4
        if (deltaY > 50 && currentPage < pages.length - 1) {
            currentPage++;
            showPage(currentPage);
            isScrolling = true;
        } else if (deltaY < -50 && currentPage > 0) {
            currentPage--;
            showPage(currentPage);
            isScrolling = true;
        }

        setTimeout(() => isScrolling = false, 1000);
        e.preventDefault();
    }, {
        passive: false
    });

    // Add touch support for mobile devices
    let touchStartY = 0;

    window.addEventListener('touchstart', (e) => {
        touchStartY = e.touches[0].clientY;
    }, {
        passive: true
    });

    window.addEventListener('touchmove', (e) => {
        if (isScrolling) return;

        const touchY = e.touches[0].clientY;
        const diff = touchStartY - touchY;
        const isLastPage = currentPage === pages.length - 1;
        const lastPage = document.querySelector('.page5.scrollable-page');

        // If on scrollable page, only handle page navigation at top/bottom
        if (isLastPage) {
            const atTop = lastPage.scrollTop <= 0;

            // Prevent going to previous page unless at top and swiping down
            if (diff < -50 && atTop) {
                currentPage--;
                showPage(currentPage);
                isScrolling = true;
                setTimeout(() => isScrolling = false, 1000);
                e.preventDefault();
            }
            return;
        }

        // Handle page navigation
        if (diff > 50 && currentPage < pages.length - 1) {
            currentPage++;
            showPage(currentPage);
            isScrolling = true;
            e.preventDefault();
        } else if (diff < -50 && currentPage > 0) {
            currentPage--;
            showPage(currentPage);
            isScrolling = true;
            e.preventDefault();
        }

        setTimeout(() => isScrolling = false, 1000);
    }, {
        passive: false
    });
    // Attractions carousel
    const carouselTrack = document.getElementById('carousel-track');
    const nextBtn = document.getElementById('next');
    const prevBtn = document.getElementById('prev');

    let scrollAmount = 0;
    const cardWidth = 270; // Adjust based on width + gap

    nextBtn.addEventListener('click', () => {
        const maxScroll = carouselTrack.scrollWidth - document.querySelector('.carousel-wrapper-page2')
            .offsetWidth;
        scrollAmount = Math.min(scrollAmount + cardWidth * 2, maxScroll);
        carouselTrack.style.transform = `translateX(-${scrollAmount}px)`;
    });

    prevBtn.addEventListener('click', () => {
        scrollAmount = Math.max(scrollAmount - cardWidth * 2, 0);
        carouselTrack.style.transform = `translateX(-${scrollAmount}px)`;
    });

    // Section 3 script
    const items = document.querySelectorAll('.carousel-item');
    let currentIndex = 0;

    function updateClasses() {
        const total = items.length;

        items.forEach((item) => {
            item.classList.remove('active', 'prev', 'next');
        });

        const prevIndex = (currentIndex - 1 + total) % total;
        const nextIndex = (currentIndex + 1) % total;

        items[currentIndex].classList.add('active');
        items[prevIndex].classList.add('prev');
        items[nextIndex].classList.add('next');
    }

    function moveSlide(direction) {
        const total = items.length;
        currentIndex = (currentIndex + direction + total) % total;
        updateClasses();
    }

    // Initialize carousel
    updateClasses();
    </script>
    <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</body>

</html>