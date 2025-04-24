<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heritage Hub | Explore India's Culture</title>

    <!-- Fonts & Icons -->
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700;900&family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    :root {
        --primary: #e63946;
        --secondary: #457b9d;
        --dark: #1d3557;
        --light: #f1faee;
        --accent: #a8dadc;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        overflow-x: hidden;
        background-color: var(--light);
        color: var(--dark);
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
        font-family: 'Playfair Display', serif;
    }

    /* Header/Nav */
    .navbar {
        background-color: rgba(255, 255, 255, 0.95);
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        padding: 1rem 2rem;
        position: fixed;
        width: 100%;
        z-index: 1000;
        transition: all 0.3s ease;
    }

    .navbar-brand {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        font-size: 1.5rem;
        color: var(--primary);
    }

    .nav-link {
        font-weight: 500;
        margin: 0 10px;
        position: relative;
        color: var(--dark);
    }

    .nav-link::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 0;
        height: 2px;
        background-color: var(--primary);
        transition: width 0.3s ease;
    }

    .nav-link:hover::after {
        width: 100%;
    }

    /* Language Selector */
    .lang-selector {
        position: fixed;
        top: 90px;
        right: 20px;
        z-index: 999;
        background-color: white;
        padding: 10px 15px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .lang-selector select {
        background-color: var(--light);
        color: var(--dark);
        padding: 8px 12px;
        font-size: 14px;
        border: 1px solid var(--accent);
        border-radius: 8px;
        outline: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .lang-selector select:hover {
        border-color: var(--primary);
    }

    /* Hero Section */
    .hero-section {
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .video-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: -1;
        filter: brightness(0.7);
    }

    .hero-content {
        z-index: 1;
        max-width: 800px;
        padding: 0 20px;
    }

    .hero-title {
        font-size: 4.5rem;
        color: white;
        font-weight: 900;
        margin-bottom: 1rem;
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5);
        animation: fadeInUp 1s ease-out forwards;
    }

    .hero-subtitle {
        font-size: 1.5rem;
        color: white;
        font-weight: 500;
        margin-bottom: 2rem;
        text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.5);
        animation: fadeInUp 1.2s ease-out forwards;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .event-btn {
        background-color: var(--primary);
        color: white;
        font-weight: 600;
        padding: 12px 30px;
        border-radius: 50px;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
        display: inline-block;
        box-shadow: 0 4px 15px rgba(230, 57, 70, 0.3);
        animation: pulse 2s infinite;
    }

    .event-btn:hover {
        background-color: #c1121f;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(230, 57, 70, 0.4);
        color: white;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.05);
        }

        100% {
            transform: scale(1);
        }
    }

    /* Event Popup */
    .event-popup {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1100;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .event-popup.active {
        opacity: 1;
        visibility: visible;
    }

    .event-card {
        max-width: 500px;
        width: 90%;
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
        position: relative;
        transform: translateY(50px);
        transition: all 0.4s ease;
    }

    .event-popup.active .event-card {
        transform: translateY(0);
    }

    .event-close {
        position: absolute;
        top: 20px;
        right: 20px;
        font-size: 24px;
        color: #999;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .event-close:hover {
        color: var(--primary);
        transform: rotate(90deg);
    }

    .event-card h3 {
        color: var(--primary);
        font-size: 1.2rem;
        margin-bottom: 5px;
        font-weight: 700;
    }

    .event-card h2 {
        font-size: 2rem;
        margin-bottom: 15px;
        color: var(--dark);
    }

    .event-card p {
        color: #666;
        margin-bottom: 15px;
        line-height: 1.6;
    }

    .event-card strong {
        color: var(--dark);
    }

    /* Scroll Down Arrow */
    .scroll-arrow {
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 1.8rem;
        color: white;
        cursor: pointer;
        animation: bounce 2s infinite;
        z-index: 1;
        transition: all 0.3s ease;
    }

    .scroll-arrow:hover {
        transform: translateX(-50%) scale(1.2);
    }

    @keyframes bounce {

        0%,
        20%,
        50%,
        80%,
        100% {
            transform: translateX(-50%) translateY(0);
        }

        40% {
            transform: translateX(-50%) translateY(-20px);
        }

        60% {
            transform: translateX(-50%) translateY(-10px);
        }
    }

    /* Section styling */
    .section {
        padding: 100px 0;
        position: relative;
    }

    .section-title {
        text-align: center;
        margin-bottom: 60px;
    }

    .section-title h2 {
        font-size: 3rem;
        color: var(--dark);
        font-weight: 700;
        margin-bottom: 10px;
        position: relative;
        display: inline-block;
    }

    .section-title h2:after {
        content: "";
        width: 60px;
        height: 3px;
        background: var(--primary);
        position: absolute;
        bottom: -15px;
        left: 50%;
        transform: translateX(-50%);
    }

    .section-title p {
        font-size: 1.2rem;
        color: #777;
        font-weight: 300;
    }

    /* Attractions Section */
    .attractions {
        background-color: white;
    }

    .attraction-card {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        margin: 15px;
        transition: all 0.3s ease;
        background: white;
        height: 350px;
        position: relative;
    }

    .attraction-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .attraction-img {
        width: 100%;
        height: 260px;
        object-fit: cover;
    }

    .attraction-caption {
        padding: 20px;
        text-align: center;
    }

    .attraction-caption h3 {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 5px;
        color: var(--dark);
    }

    .attraction-caption p {
        font-size: 0.9rem;
        color: #777;
    }

    .attractions-carousel {
        position: relative;
        padding: 0 50px;
    }

    .carousel-arrows {
        display: flex;
        justify-content: center;
        margin-top: 30px;
        gap: 20px;
    }

    .arrow-btn {
        background-color: var(--light);
        color: var(--dark);
        border: none;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .arrow-btn:hover {
        background-color: var(--primary);
        color: white;
        transform: translateY(-3px);
    }

    .discover-more {
        display: inline-block;
        margin-top: 40px;
        background-color: var(--dark);
        color: white;
        padding: 12px 30px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(29, 53, 87, 0.2);
    }

    .discover-more:hover {
        background-color: var(--primary);
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(230, 57, 70, 0.3);
        color: white;
    }

    /* Cuisines Section */
    .cuisines {
        background-color: var(--dark);
        padding: 120px 0;
    }

    .cuisines .section-title h2 {
        color: white;
    }

    .cuisines .section-title p {
        color: var(--accent);
    }

    .cuisine-slider {
        position: relative;
        max-width: 1000px;
        margin: 0 auto;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
    }

    .cuisine-slide {
        height: 500px;
        position: relative;
        display: none;
    }

    .cuisine-slide.active {
        display: block;
    }

    .cuisine-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .cuisine-content {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 40px;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent);
        color: white;
    }

    .cuisine-content h3 {
        font-size: 2.5rem;
        margin-bottom: 10px;
        font-weight: 700;
    }

    .cuisine-content p {
        font-size: 1.1rem;
        margin-bottom: 0;
        line-height: 1.6;
    }

    .cuisine-nav {
        position: absolute;
        top: 50%;
        width: 100%;
        display: flex;
        justify-content: space-between;
        padding: 0 30px;
        transform: translateY(-50%);
    }

    .cuisine-nav button {
        background-color: rgba(255, 255, 255, 0.2);
        border: none;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cuisine-nav button:hover {
        background-color: var(--primary);
        transform: scale(1.1);
    }

    .cuisine-dots {
        display: flex;
        justify-content: center;
        margin-top: 30px;
        gap: 10px;
    }

    .cuisine-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.3);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .cuisine-dot.active {
        background-color: white;
        transform: scale(1.2);
    }

    /* Games Section */
    .games {
        background-color: var(--light);
        padding: 120px 0;
    }

    /* Traditions Section */
    .traditions {
        background-color: white;
        padding: 100px 0;
    }

    /* Responsive Design */
    @media (max-width: 992px) {
        .hero-title {
            font-size: 3.5rem;
        }

        .hero-subtitle {
            font-size: 1.3rem;
        }

        .section {
            padding: 80px 0;
        }

        .section-title h2 {
            font-size: 2.5rem;
        }

        .cuisine-slide {
            height: 400px;
        }

        .cuisine-content h3 {
            font-size: 2rem;
        }
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.8rem;
        }

        .hero-subtitle {
            font-size: 1.1rem;
        }

        .section-title h2 {
            font-size: 2rem;
        }

        .event-card {
            padding: 30px;
        }

        .event-card h2 {
            font-size: 1.5rem;
        }

        .cuisine-slide {
            height: 350px;
        }

        .cuisine-content {
            padding: 25px;
        }

        .cuisine-content h3 {
            font-size: 1.8rem;
        }

        .cuisine-content p {
            font-size: 1rem;
        }
    }

    @media (max-width: 576px) {
        .navbar {
            padding: 0.8rem 1rem;
        }

        .hero-title {
            font-size: 2.2rem;
        }

        .hero-subtitle {
            font-size: 1rem;
        }

        .event-btn {
            padding: 10px 25px;
        }

        .section {
            padding: 60px 0;
        }

        .section-title h2 {
            font-size: 1.8rem;
        }

        .section-title p {
            font-size: 1rem;
        }

        .cuisine-slide {
            height: 300px;
        }

        .cuisine-nav {
            padding: 0 15px;
        }

        .cuisine-nav button {
            width: 40px;
            height: 40px;
            font-size: 1.2rem;
        }

        .arrow-btn {
            width: 40px;
            height: 40px;
            font-size: 1.2rem;
        }
    }
    </style>
</head>

<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">Heritage Hub</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#attractions">Attractions</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#cuisines">Cuisines</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#games">Traditional Games</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Language Selector -->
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

    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <video class="video-bg" autoplay loop muted>
            <source src="v1.mp4" type="video/mp4">
        </video>

        <div class="hero-content">
            <h1 class="hero-title">Discover India's Living Heritage</h1>
            <p class="hero-subtitle">Embark on a journey through history, culture, and traditions</p>
            <button id="eventBtn" class="event-btn">Today's Cultural Event</button>
        </div>

        <div class="scroll-arrow" onclick="scrollToSection('#attractions')">
            <i class="fas fa-chevron-down"></i>
        </div>
    </section>

    <!-- Event Popup -->
    <div class="event-popup" id="eventPopup">
        <div class="event-card">
            <span class="event-close" onclick="closeEventPopup()"><i class="fas fa-times"></i></span>
            <!-- Event content will be loaded dynamically from PHP -->
            <h3>🌟 Today's Cultural Event 🌟</h3>
            <h2>Kathakali Dance Festival</h2>
            <p>Experience the ancient art form of Kathakali, showcasing elaborate costumes, makeup, and expressive dance
                narrating stories from Hindu epics.</p>
            <p><strong>Location:</strong> Kerala Cultural Center, Thrissur</p>
            <p><strong>State:</strong> Kerala</p>
        </div>
    </div>

    <!-- Attractions Section -->
    <section class="section attractions" id="attractions">
        <div class="container">
            <div class="section-title">
                <h2>Attractions</h2>
                <p>— Worth a thousand stories —</p>
            </div>

            <div class="attractions-carousel">
                <div class="row" id="attractionsTrack">
                    <!-- Attraction cards will be loaded dynamically from PHP -->
                    <div class="col-md-4">
                        <div class="attraction-card">
                            <img src="images/taj-mahal.jpg" alt="Taj Mahal" class="attraction-img">
                            <div class="attraction-caption">
                                <h3>Taj Mahal</h3>
                                <p>Symbol of eternal love in Agra, Uttar Pradesh</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="attraction-card">
                            <img src="images/golden-temple.jpg" alt="Golden Temple" class="attraction-img">
                            <div class="attraction-caption">
                                <h3>Golden Temple</h3>
                                <p>Sacred Sikh shrine in Amritsar, Punjab</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="attraction-card">
                            <img src="images/hampi.jpg" alt="Hampi" class="attraction-img">
                            <div class="attraction-caption">
                                <h3>Hampi Ruins</h3>
                                <p>Ancient Vijayanagara Empire ruins in Karnataka</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="carousel-arrows">
                    <button class="arrow-btn" id="prevAttraction"><i class="fas fa-arrow-left"></i></button>
                    <button class="arrow-btn" id="nextAttraction"><i class="fas fa-arrow-right"></i></button>
                </div>

                <div class="text-center">
                    <a href="#" class="discover-more">Discover More</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Cuisines Section -->
    <section class="section cuisines" id="cuisines">
        <div class="container">
            <div class="section-title">
                <h2>Traditional Cuisines</h2>
                <p>— A taste of India's rich culinary heritage —</p>
            </div>

            <div class="cuisine-slider">
                <!-- Cuisine slides will be loaded dynamically from PHP -->
                <div class="cuisine-slide active">
                    <img src="images/biryani.jpg" alt="Biryani" class="cuisine-img">
                    <div class="cuisine-content">
                        <h3>Hyderabadi Biryani</h3>
                        <p>A fragrant rice dish cooked with aromatic spices and tender meat - <strong>Telangana</strong>
                        </p>
                    </div>
                </div>

                <div class="cuisine-slide">
                    <img src="images/thali.jpg" alt="Thali" class="cuisine-img">
                    <div class="cuisine-content">
                        <h3>Gujarati Thali</h3>
                        <p>A complete meal featuring sweet, salty, and spicy flavors in perfect harmony -
                            <strong>Gujarat</strong>
                        </p>
                    </div>
                </div>

                <div class="cuisine-slide">
                    <img src="images/dosa.jpg" alt="Dosa" class="cuisine-img">
                    <div class="cuisine-content">
                        <h3>Masala Dosa</h3>
                        <p>Crispy fermented rice crepe filled with spiced potato filling - <strong>Karnataka</strong>
                        </p>
                    </div>
                </div>

                <div class="cuisine-nav">
                    <button onclick="moveCuisineSlide(-1)"><i class="fas fa-chevron-left"></i></button>
                    <button onclick="moveCuisineSlide(1)"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>

            <div class="cuisine-dots">
                <span class="cuisine-dot active" onclick="goToCuisineSlide(0)"></span>
                <span class="cuisine-dot" onclick="goToCuisineSlide(1)"></span>
                <span class="cuisine-dot" onclick="goToCuisineSlide(2)"></span>
            </div>
        </div>
    </section>

    <!-- Traditional Games Section -->
    <section class="section games" id="games">
        <div class="container">
            <div class="section-title">
                <h2>Traditional Games</h2>
                <p>— Preserving our playful heritage —</p>
            </div>

            <div class="row">
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="images/kabaddi.jpg" class="card-img-top" alt="Kabaddi">
                        <div class="card-body text-center">
                            <h5 class="card-title">Kabaddi</h5>
                            <p class="card-text">A contact sport from ancient India requiring both physical strength and
                                strategic thinking.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="images/gilli-danda.jpg" class="card-img-top" alt="Gilli Danda">
                        <div class="card-body text-center">
                            <h5 class="card-title">Gilli Danda</h5>
                            <p class="card-text">A traditional Indian sport similar to cricket and baseball, played with
                                a stick and a wooden peg.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="images/kho-kho.jpg" class="card-img-top" alt="Kho Kho">
                        <div class="card-body text-center">
                            <h5 class="card-title">Kho Kho</h5>
                            <p class="card-text">One of India's oldest tag games requiring speed, agility and teamwork.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="images/pachisi.jpg" class="card-img-top" alt="Pachisi">
                        <div class="card-body text-center">
                            <h5 class="card-title">Pachisi</h5>
                            <p class="card-text">An ancient Indian board game that inspired modern games like Ludo and
                                Parcheesi.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Traditions & Festivals -->
    <section class="section traditions" id="traditions">
        <div class="container">
            <div class="section-title">
                <h2>Living Traditions</h2>
                <p>— Celebrating cultural continuity —</p>
            </div>

            <div class="row">
                <div class="col-lg-6">
                    <h3>Upcoming Events</h3>
                    <div class="list-group">
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h5 class="mb-1">Ratha Yatra Festival</h5>
                                <small>June 20</small>
                            </div>
                            <p class="mb-1">The famous chariot festival dedicated to Lord Jagannath in Puri, Odisha.</p>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h5 class="mb-1">Hemis Festival</h5>
                                <small>July 3-4</small>
                            </div>
                            <p class="mb-1">Celebrating the birth of Guru Padmasambhava with colorful masked dances in
                                Ladakh.</p>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h5 class="mb-1">Onam</h5>
                                <small>August 20-31</small>
                            </div>
                            <p class="mb-1">Kerala's harvest festival featuring boat races, flower arrangements, and
                                elaborate feasts.</p>
                        </a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <h3>Heritage Preservation</h3>
                    <div class="card mb-3 shadow-sm">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="images/artisan.jpg" class="img-fluid rounded-start h-100" alt="Artisan"
                                    style="object-fit: cover;">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h5 class="card-title">Artisan Support Initiative</h5>
                                    <p class="card-text">Supporting traditional craftspeople through sustainable
                                        practices and fair trade.</p>
                                    <a href="#" class="btn btn-sm"
                                        style="background-color: var(--primary); color: white;">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="images/workshop.jpg" class="img-fluid rounded-start h-100" alt="Workshop"
                                    style="object-fit: cover;">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h5 class="card-title">Heritage Workshops</h5>
                                    <p class="card-text">Participatory workshops on traditional arts, crafts and
                                        cultural practices.</p>
                                    <a href="#" class="btn btn-sm"
                                        style="background-color: var(--primary); color: white;">Join Us</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h4>Heritage Hub</h4>
                    <p>Discover and celebrate India's diverse cultural heritage through our interactive platform.</p>
                    <div class="social-icons mt-3">
                        <a href="#" class="me-2"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="me-2"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="me-2"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="me-2"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#home" class="text-decoration-none text-white-50">Home</a></li>
                        <li><a href="#attractions" class="text-decoration-none text-white-50">Attractions</a></li>
                        <li><a href="#cuisines" class="text-decoration-none text-white-50">Cuisines</a></li>
                        <li><a href="#games" class="text-decoration-none text-white-50">Traditional Games</a></li>
                        <li><a href="#" class="text-decoration-none text-white-50">Contact Us</a></li>
                        <li><a href="#" class="text-decoration-none text-white-50">Privacy Policy</a></li>
                    </ul>
                </div>

                <div class="col-lg-4">
                    <h5>Stay Connected</h5>
                    <p>Subscribe to our newsletter for latest updates.</p>
                    <form>
                        <div class="input-group mb-3">
                            <input type="email" class="form-control" placeholder="Your Email">
                            <button class="btn btn-primary" type="button"
                                style="background-color: var(--primary); border: none;">Subscribe</button>
                        </div>
                    </form>
                    <p class="small text-white-50">© 2025 Heritage Hub. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Google Translate Integration -->
    <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

    <script>
    // Language Switcher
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

    // Event Popup
    const eventBtn = document.getElementById('eventBtn');
    const eventPopup = document.getElementById('eventPopup');

    eventBtn.addEventListener('click', function() {
        eventPopup.classList.add('active');
        document.body.style.overflow = 'hidden';
    });

    function closeEventPopup() {
        eventPopup.classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    // Smooth Scroll
    function scrollToSection(id) {
        const element = document.querySelector(id);
        if (element) {
            window.scrollTo({
                top: element.offsetTop - 70,
                behavior: 'smooth'
            });
        }
    }

    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.style.padding = '0.8rem 2rem';
            navbar.style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.1)';
        } else {
            navbar.style.padding = '1rem 2rem';
            navbar.style.boxShadow = '0 2px 15px rgba(0, 0, 0, 0.1)';
        }
    });

    // Cuisines Slider
    let currentCuisineIndex = 0;
    const cuisineSlides = document.querySelectorAll('.cuisine-slide');
    const cuisineDots = document.querySelectorAll('.cuisine-dot');

    function goToCuisineSlide(index) {
        cuisineSlides.forEach(slide => {
            slide.classList.remove('active');
        });
        cuisineDots.forEach(dot => {
            dot.classList.remove('active');
        });

        currentCuisineIndex = index;

        cuisineSlides[currentCuisineIndex].classList.add('active');
        cuisineDots[currentCuisineIndex].classList.add('active');
    }

    function moveCuisineSlide(direction) {
        let newIndex = currentCuisineIndex + direction;

        if (newIndex < 0) {
            newIndex = cuisineSlides.length - 1;
        }
        if (newIndex >= cuisineSlides.length) {
            newIndex = 0;
        }

        goToCuisineSlide(newIndex);
    }

    // Attractions Carousel
    const prevAttraction = document.getElementById('prevAttraction');
    const nextAttraction = document.getElementById('nextAttraction');
    const attractionsTrack = document.getElementById('attractionsTrack');

    let attractionPosition = 0;
    const attractionItemWidth = 300; // Adjust based on your card width

    prevAttraction.addEventListener('click', () => {
        if (attractionPosition > 0) {
            attractionPosition -= attractionItemWidth;
            attractionsTrack.style.transform = `translateX(-${attractionPosition}px)`;
        }
    });

    nextAttraction.addEventListener('click', () => {
        const maxPosition = attractionsTrack.scrollWidth - attractionsTrack.clientWidth;
        if (attractionPosition < maxPosition) {
            attractionPosition += attractionItemWidth;
            attractionsTrack.style.transform = `translateX(-${attractionPosition}px)`;
        }
    });

    // Hide Google Translate banner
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

    // Mobile menu collapse when clicked
    const navLinks = document.querySelectorAll('.nav-link');
    const navbarCollapse = document.querySelector('.navbar-collapse');

    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 992) {
                navbarCollapse.classList.remove('show');
            }
        });
    });
    </script>
</body>

</html>

Make the arrows and dots functional of Attractions and Traditional cuisines . They should work properly. Also provide the cuisines.php page and provide the attractions.php page to read more informationa and also provide the details-game.php page. 