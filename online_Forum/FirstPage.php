<!-- Home page section 2 cut part -->
                <!-- Full-width carousel wrapper with 20px margin -->
                <!-- <div class="carousel-wrapper">
                    <div class="card-grid" id="carousel-track">
                        <div class="attraction-card"><img src="images/sanchi.jpg" alt="Sanchi Stupa">
                            <div class="card-caption">Sanchi Stupa</div>
                        </div>
                        <div class="attraction-card"><img src="images/vivekananda.jpg" alt="Swami Vivekananda Sarovar">
                            <div class="card-caption">Swami Vivekananda Sarovar</div>
                        </div>
                        <div class="attraction-card"><img src="images/netarhat.jpg" alt="Netarhat Dam">
                            <div class="card-caption">Netarhat Dam</div>
                        </div>
                        <div class="attraction-card"><img src="images/charminar.jpg" alt="Charminar">
                            <div class="card-caption">Charminar</div>
                        </div>
                    </div>
                </div> -->



<?php
// include 'navbar.php';
include 'language.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Interactive Heritage Explorer</title>

    <!-- External Libraries -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/fontawesome.min.css">
    
    <!-- Combined Styles -->
    <style>
    /* Global Reset */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        text-decoration: none;
        list-style: none;
    }

    body {
        font-family: 'Roboto', sans-serif;
        background-size: cover;
        color: #ffffff;
        height: 100vh;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        transition: background 0.5s ease;
    }

    .close-btn {
        background: none;
        border: none;
        color: white;
        font-size: 1.2rem;
        margin-left: 10px;
        cursor: pointer;
    }

    .close-btn:hover {
        color: yellow;
    }


    /* Animations */
    @keyframes fadeIn {
        0% {
            opacity: 0;
            transform: translateY(-20px);
        }

        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }


    </style>
    
</head>
<body>
<!-- <style>
#navbar {
    position: fixed;
    top: 0;
    width: 100%;
    z-index: 1000;
    background-color: rgba(255, 255, 255, 0.1); /* light transparent background */
    backdrop-filter: blur(10px); /* blur effect */
    -webkit-backdrop-filter: blur(10px); /* for Safari */
    transition: background-color 0.3s ease; /* smooth transition */
    box-shadow: none;
    padding: 10px 0; /* padding for the navbar */
    }

    .navbar .nav-link {
        color: black;
        font-weight: 500;
        font-size: 1.2rem;
        font-family: "Times New Roman", Times, serif;
        transition: color 0.3s ease; /* smooth color transition */
    }

    .navbar .nav-link.active {
        color: black;
    }

    .navbar-brand {
        color: black; 
        font-weight: bold;
        font-size: 2rem;
        font-family: "Times New Roman", Times, serif;
    }
</style> -->

    <!-- Navbar -->
<!-- <nav class="navbar navbar-expand-lg bg-white shadow-sm" id="navbar">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Heritage-Hub</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
            <li class="nav-item me-3">
                <a class="nav-link active" href="Heritage-Hub/Explore-Places.php">Home</a>
            </li>
            <li class="nav-item me-3">
                <a class="nav-link" href="Heritage-Hub/Explore-Culture.php">Popular</a>
            </li>
            <li class="nav-item me-3">
                <a class="nav-link" href="Heritage-Hub/Explore-Food.php">Nearby</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="Heritage-Hub/Explore-Events.php">Favourites</a>
            </li>
            </ul>
            </div>
        </div>
    </nav> -->

<!-- Language Dropdown -->
<div class="lang-selector">
  <select id="languageDropdown" onchange="changeLang(this.value)">
    <option value="en" >English</option>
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

<!-- Required but hidden Google Translate element -->
<div id="google_translate_element" style="display: none;"></div>

<style>

.goog-te-banner-frame.skiptranslate {
        display: none !important;
    }

    body {
        top: 0px !important;
    }

    body > .skiptranslate {
        display: none !important;
    }

    .lang-selector {
    position: fixed;
    top: 80px;
    right: 0px;
    z-index: 9999;
    background-color: white;
    padding: 5px 10px;
    /* border-radius: 8px; */
    box-shadow: 0 0 8px rgba(0, 0, 0, 0.15);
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
    transition: border-color 0.3s ease;
    }

    .lang-selector select:hover {
    border-color: #007bff;
    }

    .lang-selector select:focus {
    border-color: #007bff;
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.4);
    }
    </style>


<style>
         .video-bg {
        position: fixed;
        top: 0;
        left: 0;
        min-width: 100%;
        min-height: 100%;
        z-index: -1;
        object-fit: cover;
    }
</style>

    <video class="video-bg" autoplay loop muted>
        <source src="v1.mp4" type="video/mp4">
    </video>

    <!-- Main Welcome Content -->
     <style>
         /* Main Heading */
    h1 {
        font-size: 4rem;
        color: #f4f4f4;
        margin-bottom: 20px;
        border-radius: 5%;
        text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
        animation: fadeIn 2s ease-in-out forwards;
        font-family: "Times New Roman", Times, serif;
    }

    /* Intro Paragraph */
    p {
        font-size: 1.5rem;
        margin: 10px 0 30px;
        opacity: 1;
        animation: fadeIn 3s ease-in-out forwards;
        font-family: "Times New Roman", Times, serif;
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
    }
</style>

    <h1 id="greeting">Welcome to Heritage Hub</h1>
    <p id="introText">Explore the wonders of India.</p>

    <div id="location-alert" style="display: none; color: red; font-weight: bold;"></div>

    <!-- Footer -->

    <style>
        footer {
        position: absolute;
        bottom: 10px;
        font-size: 0.9rem;
        color: #ccc;
        width: 100%;
        text-align: center;
        animation: fadeIn 5s ease-in-out forwards;
    }

    footer a {
        color: #f4f4f4;
        text-decoration: none;
        margin: 0 5px;
    }

    footer a:hover {
        text-decoration: underline;
    }
    </style>

    <footer>
        <a href="about.php">About</a> |
        <a href="#">Help</a>
    </footer>

    <!-- Weather -->
     
    <style>
     
     .weather-container {
    display: none;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    background: rgba(255, 255, 255, 0.1); /* light transparent background */
    backdrop-filter: blur(10px); /* blur effect */
    -webkit-backdrop-filter: blur(10px); /* for Safari */
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    width: 300px;
    margin: 50px auto;
    border: 1px solid rgba(255, 255, 255, 0.3); /* optional frosted glass border */
}


    .weather-icon i {
        font-size: 50px;
        color: #ffcc00;
        margin-bottom: 10px;
    }

    .weather-info {
        font-size: 18px;
        font-weight: bold;
        color: #333;
    }

    .location-alert {
        display: none;
        color: red;
        font-size: 16px;
        margin-top: 20px;
    }

</style>

    <div class="weather-container" id="weather-container">
        <div class="weather-icon">
            <i id="weather-icon" class="fas fa-cloud"></i>
        </div>
        <div class="weather-info">
            <p id="weather-info">Fetching weather details...</p>
        </div>
    </div>

        <!-- Location Access Denied Message -->
        <div class="location-alert" id="location-alert" style="display: none;">
            Location access denied. Weather information unavailable.
            <button class="close-btn"
                onclick="document.getElementById('location-alert').style.display='none'">&times;</button>
        </div>
    </div>


    <!-- JavaScript Section -->
    <script type="text/javascript">

    const apiKey = '9ae4857d31364f9983464cbe4b9a9018';
    function fetchWeather(lat, lon) {
        const url = `https://api.openweathermap.org/data/2.5/weather?lat=${lat}&lon=${lon}&units=metric&appid=${apiKey}`;

        fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Failed to fetch weather data');
                }
                return response.json();
            })
            .then(data => {
                const temp = Math.round(data.main.temp);
                const weatherCondition = data.weather[0].main.toLowerCase();

                let iconClass;
                let suggestion;

                if (weatherCondition.includes('clear')) {
                    iconClass = 'fas fa-sun';
                    suggestion = "It's a great day to explore outdoor heritage sites!";
                } else if (weatherCondition.includes('rain')) {
                    iconClass = 'fas fa-cloud-showers-heavy';
                    suggestion = "It's raining! Consider exploring museums or virtual heritage tours.";
                } else if (weatherCondition.includes('snow') || temp < 10) {
                    iconClass = 'fas fa-snowflake';
                    suggestion = "Experience India's winter festivals or warm indoor attractions!";
                } else {
                    iconClass = 'fas fa-cloud';
                    suggestion = "Discover India's rich history through online heritage resources!";
                }

                document.getElementById('weather-icon').className = iconClass;
                document.getElementById('weather-info').innerText =
                    `${temp}°C, ${data.weather[0].main} | ${suggestion}`;
                document.getElementById('weather-container').style.display = "flex";
            })
            .catch(error => {
                console.error('Error fetching weather data:', error);
                document.getElementById('location-alert').innerText = "Unable to fetch weather details.";
                document.getElementById('location-alert').style.display = "flex";
            });
    }

    function fetchLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const lat = position.coords.latitude;
                    const lon = position.coords.longitude;
                    fetchWeather(lat, lon);

                    // Reverse Geocoding to Get City/State Name (Optional)
                    const geocodingUrl =
                        `https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lon}&format=json`;

                    fetch(geocodingUrl)
                        .then(response => response.json())
                        .then(data => {
                            const city = data.address.city || data.address.town || data.address.state;
                            document.getElementById('introText').innerText = `Explore the wonders of India`;
                        })
                        .catch(() => {
                            document.getElementById('introText').innerText = "Explore India's rich heritage!";
                        });
                },
                () => {
                    document.getElementById('location-alert').innerText =
                        "Please enable location services to get personalized heritage and weather suggestions.";
                    document.getElementById('location-alert').style.display = "flex";
                }
            );
        } else {
            document.getElementById('location-alert').innerText = "Geolocation is not supported by your browser.";
            document.getElementById('location-alert').style.display = "flex";
        }
    }

    // Call the function on page load
    fetchLocation();

    </script>


<script>
function setCookie(name, value, days) {
  let expires = "";
  if (days) {
    let date = new Date();
    date.setTime(date.getTime() + (days*24*60*60*1000));
    expires = "; expires=" + date.toUTCString();
  }
  document.cookie = name + "=" + (value || "")  + expires + "; path=/";
}

function getCookie(name) {
  let nameEQ = name + "=";
  let ca = document.cookie.split(';');
  for(let i = 0; i < ca.length; i++) {
    let c = ca[i];
    while(c.charAt(0) === ' ') c = c.substring(1);
    if(c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
  }
  return null;
}

function changeLang(lang) {
  setCookie('googtrans', '/en/' + lang, 365);
  setCookie('googtrans', '/en/' + lang, 365); // For some browsers
  location.reload(); // Reload to apply
}

function fireEvent(el, eventName){
  if (el) {
    if (el.fireEvent) {
      el.fireEvent('on' + eventName);
    } else {
      let evObj = document.createEvent('Events');
      evObj.initEvent(eventName, true, false);
      el.dispatchEvent(evObj);
    }
  }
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
  if (lang !== null) {
    setTimeout(() => {
      let select = document.querySelector('select.goog-te-combo');
      if (select) {
        select.value = lang.split('/').pop();
        fireEvent(select, 'change');
      }
    }, 1000);
  }
});
</script>

<!-- Google Translate JS -->
<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

</body>

</html>\


















<?php
// include 'navbar.php';
include 'language.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Interactive Heritage Explorer</title>

    <!-- External Libraries -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
    * {
        margin: 0;
        padding: 0;
        text-decoration: none;
        list-style: none;
    }

    h1 {
        position: absolute;
        top: 40%;
        left: 50%;
        transform: translate(-50%, -100px);
        /* Start above view */
        font-size: 4rem;
        color: #f4f4f4;
        text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
        font-family: "Times New Roman", Times, serif;
        opacity: 0;
        animation: slideDown 1s ease-out forwards;
    }

    p {
        position: absolute;
        top: 55%;
        left: 50%;
        transform: translate(-50%, -100px);
        font-size: 1.5rem;
        color: rgb(18, 2, 2);
        font-weight: bold;
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
        font-family: "Times New Roman", Times, serif;
        opacity: 0;
        animation: slideDown 1.5s ease-out forwards;
    }

    @keyframes slideDown {
        to {
            transform: translate(-50%, 0);
            /* Final position */
            opacity: 1;
        }
    }

    /* Navbar styling */
    #navbar {
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 1000;
        background-color: transparent !important;

        padding: 10px 0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }


    .navbar-brand {
        color: white;
        font-weight: bold;
        font-size: 2rem;
        font-family: "Times New Roman", Times, serif;
    }

    .navbar-nav {
        display: flex;
        flex-direction: row;
        margin-left: auto;
    }

    .nav-item {
        margin-right: 20px;
    }

    .nav-link {
        color: white !important;
        font-weight: 500;
        font-size: 1rem;
        font-family: "Times New Roman", Times, serif;
        transition: color 0.3s ease;
        white-space: nowrap;
    }

    .nav-link.active {
        color: black;
    }

    .video-bg {
        position: fixed;
        top: 0;
        left: 0;
        min-width: 100%;
        min-height: 100%;
        object-fit: cover;
    }

    /* footer {
        position: absolute;
        bottom: 10px;
        font-size: 0.9rem;
        color: #ccc;
        width: 100%;
        text-align: center;
        animation: fadeIn 5s ease-in-out forwards;
    }

    footer a {
        color: #f4f4f4;
        text-decoration: none;
        margin: 0 5px;
    } */

    .lang-selector {
        position: fixed;
        top: 80px;
        right: 0px;
        z-index: 9999;
        background-color: white;
        padding: 5px 10px;
        box-shadow: 0 0 8px rgba(0, 0, 0, 0.15);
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

    /* .weather-container {
        display: none;
        margin-top: 20px;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        width: 300px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        margin-left: auto;
        margin-right: auto;
    }

    .weather-icon i {
        font-size: 50px;
        color: #ffcc00;
        margin-bottom: 10px;
    }

    .weather-info {
        font-size: 18px;
        font-weight: bold;
        color: #333;
    } */
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar shadow-sm" id="navbar">
        <!-- <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand fw-bold" href="#">Heritage-Hub</a>
            <ul class="navbar-nav flex-row">
                <li class="nav-item">
                    <a class="nav-link px-3 active" href="Heritage-Hub/Explore-Places.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3" href="Heritage-Hub/Explore-Culture.php">Popular</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3" href="Heritage-Hub/Explore-Food.php">Nearby</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3" href="Heritage-Hub/Explore-Events.php">Favourites</a>
                </li>
            </ul>
        </div>
    </nav>
 -->

    <!-- Language Dropdown -->
    <div class="lang-selector">
        <!-- <select id="languageDropdown" onchange="changeLang(this.value)">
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

    <video class="video-bg" autoplay loop muted>
        <source src="v1.mp4" type="video/mp4">
    </video>

    <h1 id="greeting">Welcome to Heritage Hub</h1>
    <p id="introText">Explore the wonders of India.</p> -->

    <!-- <div class="weather-container" id="weather-container">
        <div class="weather-icon">
            <i id="weather-icon" class="fas fa-cloud"></i>
        </div>
        <div class="weather-info">
            <p id="weather-info">Fetching weather details...</p>
        </div>
    </div>

    <div class="location-alert" id="location-alert" style="display: none;">
        Location access denied. Weather information unavailable.
        <button class="close-btn"
            onclick="document.getElementById('location-alert').style.display='none'">&times;</button>
    </div> -->

    <!-- <footer>
        <a href="about.php">About</a> |
        <a href="#">Help</a>
    </footer> -->

    <!-- JavaScript Section -->
    <script type="text/javascript">
    // const apiKey = '9ae4857d31364f9983464cbe4b9a9018';

    // function fetchWeather(lat, lon) {
    //     const url =
    //     `https://api.openweathermap.org/data/2.5/weather?lat=${lat}&lon=${lon}&units=metric&appid=${apiKey}`;
    //     fetch(url)
    //         .then(res => res.json())
    //         .then(data => {
    //             const temp = Math.round(data.main.temp);
    //             const condition = data.weather[0].main.toLowerCase();
    //             let iconClass = 'fas fa-cloud',
    //                 suggestion = "Explore heritage!";
    //             if (condition.includes('clear')) {
    //                 iconClass = 'fas fa-sun';
    //                 suggestion = "Perfect day for exploring!";
    //             } else if (condition.includes('rain')) {
    //                 iconClass = 'fas fa-cloud-showers-heavy';
    //                 suggestion = "Explore museums or indoor sites.";
    //             } else if (condition.includes('snow') || temp < 10) {
    //                 iconClass = 'fas fa-snowflake';
    //                 suggestion = "Try indoor heritage activities.";
    //             }
    //             document.getElementById('weather-icon').className = iconClass;
    //             document.getElementById('weather-info').innerText =
    //                 `${temp}°C, ${data.weather[0].main} | ${suggestion}`;
    //             document.getElementById('weather-container').style.display = "flex";
    //         })
    //         .catch(() => {
    //             document.getElementById('location-alert').innerText = "Unable to fetch weather details.";
    //             document.getElementById('location-alert').style.display = "flex";
    //         });
    // }

    // function fetchLocation() {
    //     if (navigator.geolocation) {
    //         navigator.geolocation.getCurrentPosition(pos => {
    //             fetchWeather(pos.coords.latitude, pos.coords.longitude);
    //         }, () => {
    //             document.getElementById('location-alert').innerText = "Please enable location for suggestions.";
    //             document.getElementById('location-alert').style.display = "flex";
    //         });
    //     }
    // }

    // fetchLocation();

//     <!-- Language Cookie and Google Translate -->
//     function setCookie(name, value, days) {
//         let expires = "";
//         if (days) {
//             let date = new Date();
//             date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
//             expires = "; expires=" + date.toUTCString();
//         }
//         document.cookie = name + "=" + (value || "") + expires + "; path=/";
//     }

//     function getCookie(name) {
//         let nameEQ = name + "=";
//         let ca = document.cookie.split(';');
//         for (let i = 0; i < ca.length; i++) {
//             let c = ca[i];
//             while (c.charAt(0) === ' ') c = c.substring(1);
//             if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
//         }
//         return null;
//     }

//     function changeLang(lang) {
//         setCookie('googtrans', '/en/' + lang, 365);
//         location.reload();
//     }

//     function googleTranslateElementInit() {
//         new google.translate.TranslateElement({
//             pageLanguage: 'en',
//             includedLanguages: 'en,hi,ta,mr,gu,te,ml,bn,kn,or,pa,as',
//             layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
//             autoDisplay: false
//         }, 'google_translate_element');
//     }

//     window.addEventListener('load', () => {
//         let lang = getCookie('googtrans');
//         if (lang) {
//             setTimeout(() => {
//                 let select = document.querySelector('select.goog-te-combo');
//                 if (select) {
//                     select.value = lang.split('/').pop();
//                     let ev = new Event('change');
//                     select.dispatchEvent(ev);
//                 }
//             }, 1000);
//         }
//     });
//     </script>
//     <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

// </body>

// </html>