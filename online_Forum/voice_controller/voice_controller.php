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

  .goog-te-banner-frame.skiptranslate {
    display: none !important;
  }

  body {
    top: 0px !important;
  }

  body > .skiptranslate {
    display: none !important;
  }

    body {
        font-family: 'Roboto', sans-serif;
        /* background: url('PROJECTIMAGE.jpg') no-repeat center center fixed; */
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

    /* Main Heading */
    h1 {
        font-size: 4rem;
        color: #f4f4f4;
        margin-bottom: 20px;
        border-radius: 5%;
        text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
        animation: fadeIn 2s ease-in-out forwards;
    }

    /* Intro Paragraph */
    p {
        font-size: 1.5rem;
        margin: 10px 0 30px;
        opacity: 1;
        animation: fadeIn 3s ease-in-out forwards;
    }

    /* Button Styles */
    .button-container,
    .voice-container {
        margin-top: 20px;
    }

    .home-button,
    .voice-button {
        background-color: #ff6f61;
        color: #ffffff;
        padding: 15px 30px;
        border: none;
        border-radius: 25px;
        font-size: 1.2rem;
        font-weight: bold;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        transition: transform 0.2s, box-shadow 0.2s;
        animation: fadeIn 4s ease-in-out forwards;
        margin: 10px;
    }

    .home-button:hover,
    .voice-button:hover {
        transform: scale(1.1);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.3);
        background-color: #ff8a65;
    }

    .video-bg {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 100vw;
        height: 100vh;
        object-fit: cover;
        transform: translate(-50%, -50%);
    }

    .weather-container {
    display: none;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    width: 300px;
    margin: 50px auto;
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

    .lang-selector {
  position: fixed;
  top: 20px;
  right: 20px;
  z-index: 9999;
  background-color: white;
  padding: 5px 10px;
  border-radius: 8px;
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
    
</head>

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
    <option value="ur">اُردُو</option>
    <option value="as">অসমীয়া</option>
    <option value="or">ଓଡ଼ିଆ</option>
  </select>
</div>



<!-- Required but hidden Google Translate element -->
<div id="google_translate_element" style="display: none;"></div>


    <video class="video-bg" autoplay loop muted>
        <source src="v1.mp4" type="video/mp4">
    </video>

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

    <!-- Main Welcome Content -->
    <h1 id="greeting">Welcome to Heritage Hub</h1>
    <p id="introText">Explore the wonders of India.</p>

    <!-- Button to Explore History -->
    <div class="button-container">
        <button class="home-button" onclick="navigateToExplore()">Get Started</button>
    </div>

    <!-- Voice Interaction Section
    <div class="voice-container">
        <button class="voice-button" id="start">Start Conversation</button>
        <p id="question"></p>
    </div> -->

    <div id="location-alert" style="display: none; color: red; font-weight: bold;"></div>

    <!-- Footer -->
    <footer>
        <a href="about.php">About</a> |
        <a href="#">Help</a>
    </footer>


    <!-- JavaScript Section -->
    <script type="text/javascript">
    // Global flag to determine if the mic should keep listening
    let listening = false;

    // Voice Synthesis and Recognition Setup
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    const recognition = new SpeechRecognition();
    recognition.lang = "en-US";
    recognition.interimResults = false;
    recognition.continuous = true; // Keep listening until stopped manually

    // Greeting Based on Time (Only for Speaking)
    function getGreeting() {
        const hours = new Date().getHours();
        if (hours < 5) return "Good Midnight!";
        else if (hours < 12) return "Good Morning!";
        else if (hours < 17) return "Good Afternoon!";
        else if (hours < 22) return "Good Evening!";
        else return "Good Night!";
    }

    // Voice Synthesis Function
    function speak(text) {
        if ('speechSynthesis' in window) {
            const utterance = new SpeechSynthesisUtterance(text);
            utterance.volume = 1;
            utterance.rate = 1;
            utterance.pitch = 1;
            window.speechSynthesis.speak(utterance);
        } else {
            console.log("Speech Synthesis not supported in this browser.");
        }
    }

    // Speak greeting on page load
    window.onload = () => {
        let greetingText = getGreeting();
        speak(greetingText + " Welcome to Heritage Hub. Explore the wonders of India.");
    };

    // Start continuous voice recognition when "Start Conversation" is clicked
    document.getElementById('start').addEventListener('click', () => {
        if (!listening) {
            listening = true;
            speak("Microphone is on. Please say a command.");
            recognition.start();
        }
    });

    // Process recognized commands
    recognition.onresult = (event) => {
        const command = event.results[event.results.length - 1][0].transcript.toLowerCase();
        console.log("Recognized command:", command);

        // // Display recognized text on screen
        // document.getElementById("question").textContent = "You said: " + command;

        // If the user says to stop the microphone, then stop listening
        if (command.includes("stop microphone") || command.includes("stop listening")) {
            speak("Microphone stopped.");
            listening = false;
            recognition.stop();
            return;
        }

        // Process other commands
        if (command.includes("temples") || command.includes("ancient temples")) {
            speak("Exploring Ancient Temples of India.");
            window.location.href = "temples.html";
        } else if (command.includes("festivals")) {
            speak("Exploring Indian Festivals.");
            window.location.href = "festivals.html";
        } else if (command.includes("food") || command.includes("cuisine")) {
            speak("Exploring Indian Cuisine.");
            window.location.href = "cuisine.html";
        } else if (command.includes("dance") || command.includes("art forms")) {
            speak("Exploring Traditional Dance Forms.");
            window.location.href = "dance.html";
        } else {
            speak("Sorry, I didn't understand. Please try again.");
        }
    };

    // If recognition ends unexpectedly (for example, due to silence), restart it if we're still in listening mode.
    recognition.onend = () => {
        console.log("Voice recognition ended.");
        if (listening) {
            recognition.start();
        }
    };

    // Handle recognition errors
    recognition.onerror = (event) => {
        console.log("Error occurred in recognition:", event.error);
        speak("I couldn't hear you properly. Please try again.");
        // Optionally, restart recognition after an error if still listening
        if (listening) {
            recognition.start();
        }
    };

    // Button Navigation with a Visual Effect
    function navigateToExplore() {
        const button = document.querySelector('.home-button');
        button.style.transform = 'scale(0.9)'; // Visual shrink effect on click
        setTimeout(() => {
            window.location.href = '/php_practice/online_Forum/OForum.php';
        }, 500);
    }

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
                            document.getElementById('introText').innerText = `Explore the wonders of ${city}!`;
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
    includedLanguages: 'en,hi,ta,mr,gu,te,ml,bn,kn',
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

<!-- <script type="text/javascript">
  function googleTranslateElementInit() {
    new google.translate.TranslateElement({
      pageLanguage: 'en',
      includedLanguages: 'en,hi,ta,gu,te,ml,bn,kn',
      layout: google.translate.TranslateElement.InlineLayout.SIMPLE
    }, 'google_translate_element');
  }
</script> -->


<!-- Google Translate JS -->
<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>


</body>

</html>