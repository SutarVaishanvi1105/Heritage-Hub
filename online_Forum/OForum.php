
<?php
    include "partials/db_connect.php";
    ?>
    <?php
    include "partials/_header.php";
?>
<?php
    include "C:/xampp/htdocs/php_practice/Heritage-Hub/language.php"
?>
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <!-- <script>
            
// Google Translate Cookie Management
function setCookie(name, value, days) {
  var expires = "";
  if (days) {
    var date = new Date();
    date.setTime(date.getTime() + (days*24*60*60*1000));
    expires = "; expires=" + date.toUTCString();
  }
  document.cookie = name + "=" + (value || "")  + expires + "; path=/";
}

function getCookie(name) {
  var nameEQ = name + "=";
  var ca = document.cookie.split(';');
  for(var i=0;i < ca.length;i++) {
    var c = ca[i];
    while (c.charAt(0)==' ') c = c.substring(1,c.length);
    if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);
  }
  return null;
}

function googleTranslateElementInit() {
  new google.translate.TranslateElement({
    pageLanguage: 'en',
    includedLanguages: 'en,hi,ta,mr,gu,te,bn,kn',
    layout: google.translate.TranslateElement.InlineLayout.SIMPLE
  }, 'google_translate_element');
}

function fireEvent(el, eventName){
  if(typeof el === "undefined") return;
  if (el.fireEvent) {
    el.fireEvent('on' + eventName);
  } else {
    var evObj = document.createEvent('Events');
    evObj.initEvent(eventName, true, false);
    el.dispatchEvent(evObj);
  }
}

window.onload = function() {
  var lang = getCookie('googtrans');
  if (lang !== null) {
    var select = document.querySelector("select.goog-te-combo");
    if (select) {
      select.value = lang.split('/').pop();
      fireEvent(select, 'change');
    }
  }
}

document.addEventListener('click', function(e) {
  if (e.target && e.target.className === 'goog-te-combo') {
    setTimeout(function() {
      var select = document.querySelector("select.goog-te-combo");
      if (select) {
        setCookie('googtrans', '/en/' + select.value, 365);
      }
    }, 500);
  }
});
</script> -->


    <title>Heritage-Hub</title>
    <style>
        
  /* .goog-te-banner-frame.skiptranslate {
    display: none !important;
  }

  body {
    top: 0px !important;
  }

  body > .skiptranslate {
    display: none !important;
  } */
    body {
        padding-bottom: 60px;
    }

    .title {
        text-decoration: none;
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
        transform: scale(1.3);
        z-index: 10;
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
        color: black;
        font-weight: bolder;
    }

    .btn-Explore {
        background-color: rgb(213, 212, 204);
        color: black;
        border: none;
        padding: 10px 0;
        font-weight: bolder;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        font-size: 16px;
        margin: 4px 2px;
        cursor: pointer;
        width: 100%;
    }

    .carousel-inner {
        height: 750px;
        width: 100%;
    }

    .carousel-item {
        height: 750px;
        width: 100%;
        object-fit: cover;
    }

    .carousel-caption {
        position: absolute;
        top: 30%;
        left: 8%;
        text-align: left;
        width: 40%;
        color: white;
        text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.7);
        background-color: transparent;
        backdrop-filter: blur(2px);
        -webkit-backdrop-filter: blur(3px);
    }

    .carousel-caption h2 {
        font-size: 2.5rem;
        font-weight: bold;
        color: white;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
    }

    .carousel-caption p {
        font-size: 1.2rem;
        margin-bottom: 15px;
        color: white;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 1);
        e */
    }

    .btn-custom {
        display: inline-block;
        background: transparent;
        color: white;
        font-size: 1rem;
        font-weight: bold;
        padding: 12px 20px;
        border: 2px solid white;
        border-radius: 5px;
        text-decoration: none;
        transition: 0.3s ease-in-out;
    }

    .btn-custom:hover {
        background: white;
        color: black;
    }

    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        background-color: rgba(0, 0, 0, 0.5);
        border-radius: 50%;
        padding: 10px;
    }
    </style>
</head>

<body>
<!-- <div id="google_translate_element"></div> -->


    <!-- Slider starts here -->
    <div id="transparentCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#transparentCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#transparentCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#transparentCarousel" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#transparentCarousel" data-bs-slide-to="3"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="img/ganga_aarti.png" class=" corousel-img d-block h-100 w-100" alt="Ganga Aarti">
                <div class="carousel-caption">
                    <h2>Experience the Divine Glow</h2>
                    <p>Feel the serenity of Indian Aartis where flickering lamps, soulful chants, and the sacred river
                        create an unforgettable spiritual spectacle</p>
                    <a href="#" class="btn-custom">Explore the aartis</a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="img/mahabalipuram_shoretemple.jpg" class=" corousel-img d-block h-100 w-100"
                    alt="Mahabalipuram Shore Temple">
                <div class="carousel-caption">
                    <h2>Explore More Such Temples</h2>
                    <p>Step into the divine grandeur of India’s temples, where history, spirituality, and breathtaking
                        architecture come together in timeless harmony.</p>
                    <a href="#" class="btn-custom">Unveil the Heritage</a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="img/folk_dance_punjab.jpg" class=" corousel-img d-block h-100 w-100" alt="Folk Dance Punjab">
                <div class="carousel-caption">
                    <h2>Grace in Motion, Stories in Steps</h2>
                    <p>From the elegance of classical Bharatanatyam to the high-energy beats of Bhangra, India’s dances
                        are a vibrant expression of its cultural soul.</p>
                    <a href="#" class="btn-custom">Discover the Rhythms</a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="img/boat_race_kerala.jpg" class=" corousel-img d-block h-100 w-100" alt="Boat Race Kerala">
                <div class="carousel-caption">
                    <h2>Rowing to Glory</h2>
                    <p>Witness the electrifying energy of Kerala’s traditional boat races, a thrilling blend of speed,
                        rhythm, and centuries-old camaraderie.</p>
                    <a href="#" class="btn-custom">Join the Excitement</a>
                </div>
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#transparentCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#transparentCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>


   <!-- Category container starts here -->
<div class="container my-2">
    <h2 class="text-center">Welcome to Heritage-Hub: Categories</h2>
    <div class="row">
        <?php
        $sql = "SELECT * FROM `categories`";
        $result = mysqli_query($conn, $sql);
        $zigzag = false; // Used for alternating layout

        while ($row = mysqli_fetch_assoc($result)) {
            $cat_id = $row['category_id'];
            $cat_name = $row['category_name'];
            $cat_desc = $row['category_description'];
            $cat_img = $row['category_image']; 

            // Set the order of image and text alternately
            if ($zigzag) {
                echo '<div class="col-12 d-flex flex-column flex-md-row align-items-center my-4 category-item">
                        <img src="' . $cat_img . '" class="category-img order-md-2" alt="' . $cat_name . '">
                        <div class="category-text order-md-1">
                            <h3><a href="category.php?category_id=' . $cat_id . '">' . $cat_name . '</a></h3>
                            <p>' . substr($cat_desc, 0, 250) . '...</p>
                            <a href="category.php?category_id=' . $cat_id . '" class="btn-Explore">Explore</a>
                        </div>
                    </div>';
            } else {
                echo '<div class="col-12 d-flex flex-column flex-md-row align-items-center my-4 category-item">
                        <img src="' . $cat_img . '" class="category-img" alt="' . $cat_name . '">
                        <div class="category-text">
                            <h3><a href="category.php?category_id=' . $cat_id . '">' . $cat_name . '</a></h3>
                            <p>' . substr($cat_desc, 0, 150) . '...</p>
                            <a href="category.php?category_id=' . $cat_id . '" class="btn-Explore">Explore</a>
                        </div>
                    </div>';
            }

            $zigzag = !$zigzag; // Toggle the order for the next item
        }
        ?>
    </div>
</div>

<style>
/* General Styling */
.text-center{
font-weight:bolder;
font-size:50px;
}

.container {
    max-width: 1200px;
    margin: auto;
    padding: 20px;
}

/* Category Item */
.category-item {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 30px;
}

/* Category Image */
.category-img {
    width: 40%;
    height: 400px;
    object-fit: cover;
    border-radius: 10px;
}

/* Category Text */
.category-text {
    width: 55%;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.category-text h3 {
    font-size: 2rem;
    font-weight: bold;
}

.category-text a {
    text-decoration: none;
    color:black;
    transition: color 0.3s;
}

/* Category Description */
.category-text p {
    font-size: 1rem;
    color: #555;
}

/* Explore Button */
.btn-Explore {
    display: inline-block;
    background:rgb(188, 180, 174);
    color: #fff;
    padding: 10px 20px;
    text-align: center;
    border-radius: 5px;
    font-size: 1rem;
    transition: background 0.3s;
    width: fit-content;
}

/* Responsive Design */
@media (max-width: 768px) {
    .category-item {
        flex-direction: column !important;
        text-align: center;
    }

    .category-img, .category-text {
        width: 100%;
    }
}
</style>

    <section class="container-fluid container-fluid_1">
        <div class="navbar">

        </div>

        <!-- Start Articles -->
        <div class="articles" id="articles">

            <h2 class=" article_heading mx-3">Articles</h2>

            <div class="container">
                <div class="box">
                    <img src="https://www.holidify.com/blog/wp-content/uploads/2014/06/Taj-Mahal.jpg" alt="article1">
                    <div class="content">
                        <h3>Taj Mahal, Agra</h3>
                        <p>One of Seven Wonders of the World, White Marble Mughal Architecture, the Taj Mahal was
                            built by emperor Shah Jahan in the memory of his wife, Mumtaj Mahal. It is located at
                            the bank of river Yamuna in Agra. It was completed in 1653 with the estimated cost of 32
                            million Indian rupees which would today stand up to 58 billion Indian rupees. </p>
                    </div>
                    <div class="info">
                        <a href="https://www.holidify.com/pages/world-heritage-sites-in-india-1629.html" target="_blank">Read More</a>
                        <i class="fas fa-long-arrow-alt-right"></i>
                    </div>
                </div>
                <div class="box">
                    <img src="https://www.holidify.com/blog/wp-content/uploads/2014/06/Khajuraho1.jpg" alt="article2">
                    <div class="content">
                        <h3>Khajuraho, Madhya Pradesh</h3>
                        <p>Located in Madhya Pradesh, Khajuraho is a famous UNESCO World Heritage site in India.
                            Khajuraho is a unique heritage site which is renowned for a group of Hindu and Jain
                            Temples situated 175 km south-east of Jhansi. They are well known for their Nagara style
                            symbolism and erotic figures and sculptures.</p>
                    </div>
                    <div class="info">
                        <a href="https://www.holidify.com/pages/world-heritage-sites-in-india-1629.html" target="_blank"
                            class="disabled">Read More</a>
                        <i class="fas fa-long-arrow-alt-right"></i>
                    </div>
                </div>
                <div class="box">
                    <img src="https://www.holidify.com/blog/wp-content/uploads/2014/06/Achyutaraya-Temple-Hampi.jpg"
                        alt="article3">
                    <div class="content">
                        <h3>Hampi, Karnataka
                        </h3>
                        <p>Hampi is a UNESCO World Heritage site located in the Northern part of Karnataka. It lies
                            within the ruins of the ancient, prosperous kingdom of Vijayanagar. The ruins at Hampi
                            are a collection of heritage sites depicting the excellent Dravidian style of art and
                            architecture. </p>
                    </div>
                    <div class="info">
                        <a href="https://www.holidify.com/pages/world-heritage-sites-in-india-1629.html" target="_blank"
                            class="disabled">Read More</a>
                        <i class="fas fa-long-arrow-alt-right"></i>
                    </div>
                </div>
                <div class="box">
                    <img src="https://www.holidify.com/images/compressed/3443.jpg?v=1.1" alt="article4">
                    <div class="content">
                        <h3>Ajanta Caves, Maharashtra</h3>
                        <p>One of the first World Heritage sites in India, the Ajanta Caves date back to around 2nd
                            century BCE to 650 CE and consist of the most beautiful masterpieces of 31 rock-cut
                            Buddhist cave monuments, paintings and sculpture. </p>
                    </div>
                    <div class="info">
                        <a href="https://www.holidify.com/pages/world-heritage-sites-in-india-1629.html" target="_blank"
                            class="disabled">Read More</a>
                        <i class="fas fa-long-arrow-alt-right"></i>
                    </div>
                </div>
                <div class="box">
                    <img src="https://www.holidify.com/blog/wp-content/uploads/2014/06/Ellora.jpg" alt="article5">
                    <div class="content">
                        <h3>Ellora Caves, Maharashtra</h3>
                        <p>The Ellora Caves are a famous World Heritage site in India and an archaeological site,
                            ranging 29 kilometres Northwest of the city of Aurangabad. The Ellora Caves are well
                            known for their Indian-rock cut architecture. There are about 34 rock-cut temples and
                            caves which can be dated to about 600 to 1000 AD, are essential in terms of
                            understanding </p>
                    </div>
                    <div class="info">
                        <a href="https://www.holidify.com/pages/world-heritage-sites-in-india-1629.html" target="_blank"
                            class="disabled">Read More</a>
                        <i class="fas fa-long-arrow-alt-right"></i>
                    </div>
                </div>
                <div class="box">
                    <img src="https://www.holidify.com/images/compressed/3536.jpg?v=1.1" alt="article6">
                    <div class="content">
                        <h3>Bodh Gaya, Bihar</h3>
                        <p>Bodh Gaya is located almost 96kilometrese away from Patna, Bihar and is one of the Indian
                            heritage sites recognised by UNESCO. It’s an important religious centre for the
                            Buddhists as this was the place where Mahatma Buddha attained enlightenment. The holy
                            Bodhi Tree is the site where Siddhartha gained Enlightenment and became Gautam Buddha.
                            The famous Mahabodhi </p>
                    </div>
                    <div class="info">
                        <a href="https://www.holidify.com/pages/world-heritage-sites-in-india-1629.html" target="_blank"
                            class="disabled">Read More</a>
                        <i class="fas fa-long-arrow-alt-right"></i>
                    </div>
                </div>
                <div class="box">
                    <img src="https://www.holidify.com/blog/wp-content/uploads/2014/06/Red-Fort.jpg" alt="article7">
                    <div class="content">
                        <h3> Red Fort Complex, Delhi</h3>
                        <p>Situated in the centre of the historic city of New Delhi, the Red Fort was built by
                            Emperor Shah Jahan when he shifted his capital from Agra to Delhi, or what was known as
                            Shahjahanabad at that time. The fort became the political hub of the Mughals. Under Shah
                            Jahan, Mughal art and architecture reached its zenith, and the Red Fort.</p>
                    </div>
                    <div class="info">
                        <a href="https://www.holidify.com/pages/world-heritage-sites-in-india-1629.html" target="_blank"
                            class="disabled">Read More</a>
                        <i class="fas fa-long-arrow-alt-right"></i>
                    </div>
                </div>
                <div class="box">
                    <img src="https://www.holidify.com/blog/wp-content/uploads/2014/06/Konark.jpg" alt="article8">
                    <div class="content">
                        <h3>Sun Temple, Konark, Odisha</h3>
                        <p>Not very far from the famous beach town of Puri, the Sun Temple at Konark is a
                            13th-century temple situated in Konark, Odisha. It was built by King Narasimhadeva I of
                            the Eastern Ganga Dynasty in around AD 1250. The Sun Temple is in the shape of a
                            gigantic chariot with carved stone wheel, pillars and walls</p>
                    </div>
                    <div class="info">
                        <a href="https://www.holidify.com/pages/world-heritage-sites-in-india-1629.html" target="_blank"
                            class="disabled">Read More</a>
                        <i class="fas fa-long-arrow-alt-right"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="spikes"></div>

        <style>
        /* Start Articles */
       /* General Styling */
/* General Styling */
:root {
    --mainColor: #e63946;
    --whiteColor: #ffffff;
    --blackColor: #222;
    --mainTransition: 0.3s ease-in-out;
    --mainSectionPadding: 60px;
}

body {
    font-family: 'Arial', sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
}

/* Articles Section */
.articles {
    padding: var(--mainSectionPadding) 5%;
    position: relative;
    background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);
}

.article_heading {
    text-align: center;
    font-size: 50px;
    font-weight: bold;
    color: var(--blackColor);
    margin-bottom: 20px;
    text-transform: uppercase;
}

/* Grid Layout */
.articles .container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 30px;
}

/* Article Box */
.articles .box {
    background-color: var(--whiteColor);
    border-radius: 8px;
    overflow: hidden;
    transition: transform var(--mainTransition), box-shadow var(--mainTransition);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    display: flex;
    flex-direction: column;
    height: 100%;
}

.articles .box:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
}

/* Article Image */
.articles .box img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

/* Article Content */
.articles .box .content {
    padding: 15px;
    text-align: left;
    flex-grow: 1; /* This ensures the content expands to push the button down */
}

.articles .box .content h3 {
    font-size: 1.3rem;
    margin: 0;
    color: var(--blackColor);
}

.articles .box .content p {
    font-size: 0.9rem;
    color: #555;
    line-height: 1.6;
    margin-top: 10px;
}

/* Article Info (Read More Button) */
.articles .box .info {
    padding: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px solid #eee;
    margin-top: auto; /* Pushes the button to the bottom */
}

.articles .box .info a {
    text-decoration: none;
    font-size: 0.9rem;
    color: var(--mainColor);
    font-weight: bold;
    transition: color var(--mainTransition);
}

.articles .box .info a:hover {
    color: #d62828;
}

/* Animation for Arrow Icon */
.articles .box .info i {
    color: var(--mainColor);
    font-size: 1.2rem;
}

.articles .box:hover .info i {
    animation: arrowMoving 0.7s linear infinite;
}

/* Keyframes for Icon Animation */
@keyframes arrowMoving {
    0% { transform: translateX(0); }
    50% { transform: translateX(5px); }
    100% { transform: translateX(0); }
}

/* Responsive Design */
@media (max-width: 768px) {
    .articles .container {
        grid-template-columns: repeat(auto-fill, minmax(100%, 1fr));
    }
    
    .articles .box img {
        height: 150px;
    }

    .article_heading {
        font-size: 1.5rem;
    }
}


/* Grid Layout */
.articles .container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 30px;
}

/* Article Box */
.articles .box {
    background-color: var(--whiteColor);
    border-radius: 8px;
    overflow: hidden;
    transition: transform var(--mainTransition), box-shadow var(--mainTransition);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

.articles .box:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
}

/* Article Image */
.articles .box img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

/* Article Content */
.articles .box .content {
    padding: 15px;
    text-align: left;
}

.articles .box .content h3 {
    font-size: 1.3rem;
    margin: 0;
    color: var(--blackColor);
}

.articles .box .content p {
    font-size: 0.9rem;
    color: #555;
    line-height: 1.6;
    margin-top: 10px;
}

/* Article Info (Read More Button) */
.articles .box .info {
    padding: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px solid #eee;
}

.articles .box .info a {
    text-decoration: none;
    font-size: 0.9rem;
    color: var(--mainColor);
    font-weight: bold;
    transition: color var(--mainTransition);
}

.articles .box .info a:hover {
    color: #d62828;
}

/* Animation for Arrow Icon */
.articles .box .info i {
    color: var(--mainColor);
    font-size: 1.2rem;
}

.articles .box:hover .info i {
    animation: arrowMoving 0.7s linear infinite;
}

/* Keyframes for Icon Animation */
@keyframes arrowMoving {
    0% { transform: translateX(0); }
    50% { transform: translateX(5px); }
    100% { transform: translateX(0); }
}

/* Responsive Design */
@media (max-width: 768px) {
    .articles .container {
        grid-template-columns: repeat(auto-fill, minmax(100%, 1fr));
    }
    
    .articles .box img {
        height: 150px;
    }

    .article_heading {
        font-size: 1.5rem;
    }
        }
        </style>

        <!-- End Articles -->

        <section id="explore-fiji">
            <center>
                <h1> Locate top heritage sites in India!</h1>
            </center>
            <br><br>
            <center>
                <p>
                <h4>This map depicts the top ten historical sites in India in terms of their geographical
                    location.<br>
                    Click on any pointer to learn more about the place and to appreciate the diversity!</h4>
                </p>
            </center>
            <br><br>
            <center> <iframe
                    src="https://www.google.com/maps/d/u/0/embed?mid=1rWVL7-ObutJZd9PlLtzqS4kounhEzHg&ehbc=2E312F"
                    width="60%" height="480"></iframe></center>
        </section>

        <div class="gallery_header text-center mx-4">
        <link rel="stylesheet" href="Dekho_Apna_Desh/Dekho_Desh.css">
            <center>
                <h2 id="gallery_heading" class="text-center"> <b>Dekho Apna Desh!</b> </h2>
            </center>
        </div>
        <div class="center" id="center">
            
        </div>
    </section>
    <script src="Dekho_Apna_Desh/Dekho_Desh.js"></script>


    <!-- Popular -->

    <div class="popular">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="section_title text-center">
                        <h2>Popular destinations in 2025</h2>
                        <div>take a look at these Places</div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div
                        class="popular_content d-flex flex-md-row flex-column flex-wrap align-items-md-center align-items-start justify-content-md-between justify-content-start">

                        <!-- Popular Item -->
                        <div class="popular_item">
                            <a href="#">
                                <img src="https://i0.wp.com/worldmusiccentral.org/wp-content/uploads/Rhythm_of_Rajasthan_2-750.jpg?resize=750%2C583&ssl=1"
                                    alt="image by Egzon Bytyqi">
                                <div class="popular_item_content">
                                    <div class="popular_item_title">INDIA</div>
                                </div>
                            </a>
                        </div>

                        <!-- Popular Item -->
                        <div class="popular_item">
                            <a href="#">
                                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS0PQwOWdTTQ7AV3aQ8CLk5YfXu77Wpp_4s9bmVZp2iUCRu8QmKrzuVpgS5p1u1pDUHZgg&usqp=CAU"
                                    alt="https://unsplash.com/@michael75">
                                <div class="popular_item_content">
                                    <div class="popular_item_title">INDIA</div>
                                </div>
                            </a>
                        </div>

                        <!-- Popular Item -->
                        <div class="popular_item">
                            <a href="#">
                                <img src="https://images.pexels.com/photos/2477374/pexels-photo-2477374.jpeg?cs=srgb&dl=pexels-nishant-aneja-2477374.jpg&fm=jpg"
                                    alt="https://unsplash.com/@sapegin">
                                <div class="popular_item_content">
                                    <div class="popular_item_title">INDIA</div>
                                </div>
                            </a>
                        </div>

                        <!-- Popular Item -->
                        <div class="popular_item">
                            <a href="#">
                                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTtkuQ35-vn3H22xFOg5z91A6meE_s2_P-XoafcVAed-1YEO4_fYRcUU1W4tJurosPTsl8&usqp=CAU"
                                    alt="https://unsplash.com/@kensuarez">
                                <div class="popular_item_content">
                                    <div class="popular_item_title">INDIA</div>
                                </div>
                            </a>
                        </div>

                        <!-- Popular Item -->
                        <div class="popular_item">
                            <a href="#">
                                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR-0N1KEkv8jC2hfmw28P6-LxVZJbcGAlE9ify7vRUcqKLFbRhfFt9H2tGNKBydtqR4UPU&usqp=CAU"
                                    alt="https://unsplash.com/@noahbasle">
                                <div class="popular_item_content">
                                    <div class="popular_item_title">INDIA</div>
                                </div>
                            </a>
                        </div>

                        <!-- Popular Item -->
                        <div class="popular_item">
                            <a href="#">
                                <img src="https://images.pexels.com/photos/2477361/pexels-photo-2477361.jpeg?cs=srgb&dl=pexels-nishant-aneja-2477361.jpg&fm=jpg"
                                    alt="https://unsplash.com/@seb">
                                <div class="popular_item_content">
                                    <div class="popular_item_title">INDIA</div>
                                </div>
                            </a>
                        </div>

                        <!-- Popular Item -->
                        <div class="popular_item">
                            <a href="#">
                                <img src="https://images.pexels.com/photos/2477357/pexels-photo-2477357.jpeg?cs=srgb&dl=pexels-nishant-aneja-2477357.jpg&fm=jpg"
                                    alt="https://unsplash.com/@nevenkrcmarek">
                                <div class="popular_item_content">
                                    <div class="popular_item_title">INDIA</div>
                                </div>
                            </a>
                        </div>

                        <!-- Popular Item -->
                        <div class="popular_item">
                            <a href="#">
                                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTWhCDWH6X0xke4wkjq4RNH_ehkG3ypzTNXIbeZOIwX3j7TruXpQ1RNkcuHzS66j3sb7Cg&usqp=CAU"
                                    alt="https://unsplash.com/@bergeryap87">
                                <div class="popular_item_content">
                                    <div class="popular_item_title">INDIA</div>
                                </div>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <style>
        /* General Styling */
.popular {
    background: #f8f9fa;
    padding: 60px 5%;
}

.section_title {
    font-size: 2rem;
    font-weight: bold;
    color: #333;
    margin-bottom: 20px;
}

.section_title div {
    font-size: 1rem;
    color: #666;
}

/* Popular Items Grid */
.popular_content {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 30px;
    padding-top: 20px;
}

/* Individual Popular Item */
.popular_item {
    position: relative;
    overflow: hidden;
    width: 280px;
    height: 280px;
    border-radius: 50%;
    transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
}

.popular_item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
    transition: transform 0.3s ease-in-out;
}

/* Hover Effects */
.popular_item:hover {
    transform: scale(1.05);
    box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.15);
}

.popular_item:hover img {
    transform: scale(1.1);
}

/* Overlay Effect */
.popular_item_content {
    position: absolute;
    bottom: 0;
    width: 100%;
    background: rgba(0, 0, 0, 0.6);
    color: white;
    text-align: center;
    padding: 10px 0;
    font-size: 1rem;
    border-bottom-left-radius: 50%;
    border-bottom-right-radius: 50%;
}

/* Pricing and Title */
.popular_item_price {
    font-weight: bold;
    font-size: 1.1rem;
}

.popular_item_title {
    font-size: 1rem;
    font-weight: normal;
}

/* Responsive Design */
@media (max-width: 768px) {
    .popular_content {
        flex-direction: column;
        align-items: center;
    }
    
    .popular_item {
        width: 250px;
        height: 250px;
    }
    
    .section_title {
        font-size: 1.5rem;
    }
}

    </style>
    <br><br><br><br>


    </div>
    <style>
			#technical-assistant-icon {
				position: fixed;
				bottom: 20px;
				right: 20px;
				cursor: pointer;
				z-index: 999;
				/* Ensure it's above other content */
				animation: jump 1s infinite;
				/* Add a jumping animation */
			}

			@keyframes jump {

				0%,
				100% {
					transform: translateY(0);
				}

				50% {
					transform: translateY(-10px);
				}
			}

			#technical-assistant-icon img {
				width: 80px;
				/* Adjust the width as desired */
				height: 80px;
				/* Adjust the height as desired */
			}
		</style>
    <div id="technical-assistant-icon">
			<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTHM9WryEK8tAMgMCG03vMkDWNEsEM37PE2XQ&s" alt="Technical Assistant Icon">
		</div>
    <script>
			document.getElementById("technical-assistant-icon").addEventListener("click", function () {
				window.location.href = "ChatBot/index.html"; // Replace with the URL you want to redirect to
			});
		</script>
    <br><br><br><br>


    <?php
    include "partials/_footer.php";
    ?>



    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
    -->
</body>

</html>