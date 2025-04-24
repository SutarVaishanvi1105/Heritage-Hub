<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heritage-Hub</title>
    <script src="index.js"></script>
    <style>
        /* Reset default styles */
body,
h1,
h2,
h3,
p,
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Scrollbar */
::-webkit-scrollbar {
    width: 12px;
}

::-webkit-scrollbar-track {
    background: #f0e6d6;
}

::-webkit-scrollbar-thumb {
    background: #b97a57;
    border: 2px solid #f0e6d6;
    border-radius: 6px;
}

::-webkit-scrollbar-button:start,
::-webkit-scrollbar-button:end {
    background: #b97a57;
}

::-webkit-scrollbar-button {
    display: none;
}

body:hover ::-webkit-scrollbar-thumb {
    background: #8c5740;
}

/* Body background */
body {
    font-family: Arial, sans-serif;
    background-image: url('bg.png');
    background-repeat: no-repeat;
    background-size: cover;
    background-color: rgba(0, 0, 0, 0.7);
    background-blend-mode: multiply;
    background-attachment: fixed;
    color: #f0e6d6;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

/* Header Styles */
.header {
    background-color: #8c5740;
    padding: 2%;
    text-align: center;
    border-radius: 10px;
    box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
    transition: background-color 0.3s ease-in-out, transform 0.3s ease-in-out;
    transform-origin: center;
}

header h1 {
    color: #fff;
    font-size: 28px;
    margin: 0;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1px;
}
.header:hover {
    background-color: #b97a57;
    transform: scale(1.05);
}

/* Main content container */
main {
    flex: 1;
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    background-color: #fff;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    border-radius: 5px;
    margin-top: 20px;
    transition: transform 0.3s ease-in-out;
}

/* Updated theme colors */
.main-content {
    opacity: 1;
    transform: scale(1);
}

/* Hero section styles */
.hero h2 {
    font-size: 36px;
    color: #333;
    margin-bottom: 10px;
}

.hero p {
    font-size: 18px;
    color: #666;
}

/* Modern Dropdown Section */
.dropdown-section {
    margin-top: 30px;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.select-button-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-bottom: 20px;
    /* Increased margin for spacing */
    transition: transform 0.3s ease-in-out;
    /* Added subtle transformation on hover */
}

.select-button-container:hover {
    transform: translateY(-5px);
    /* Slight upward movement on hover */
}

.select-button-container h3 {
    font-size: 24px;
    color: #333;
    margin-bottom: 10px;
    font-weight: bold;
    /* Added font-weight for emphasis */
}

select {
    width: 100%;
    padding: 12px;
    /* Increased padding for better touch */
    font-size: 18px;
    border: 1px solid #ddd;
    border-radius: 5px;
    margin-top: 10px;
    margin-bottom: 10px;
    background-color: #f0e6d6;
    border: 2px solid black;
    transition: background-color 0.3s ease-in-out;
    /* Smooth background color transition */
}

/* Updated button styles for a sleeker look */
button {
    background-color: #8c5740;
    /* Updated button color */
    color: #fff;
    border: none;
    border-radius: 20px;
    font-weight: bold;
    padding: 12px 24px;
    /* Increased padding for better touch */
    font-size: 18px;
    cursor: pointer;
    transition: background-color 0.3s ease-in-out;
    /* Smooth background color transition */
}

button:hover {
    background-color: #6c4630;
    /* Darker color on hover */
    transform: scale(1.05);
    /* Slight scaling on hover for an animated effect */
}

/* Tourism division sections */
.tourism-division {
    background-color: #f0e6d6;
    padding: 20px;
    margin-top: 20px;
    border-radius: 10px;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    transition: transform 0.3s ease-in-out;
}

.tourism-division img {
    width: 60%;
    border-radius: 10px;
    margin-bottom: 10px;
}

.tourism-division h3 {
    font-size: 24px;
    color: #333;
}

.tourism-division p {
    font-size: 18px;
    color: #666;
    margin-top: 10px;
}

.tourism {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
}

.tourism-division {
    width: calc(50% - 20px);
    margin: 10px;
    overflow: hidden;
    position: relative;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
}

.tourism-division:hover {
    transform: scale(1.05);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
}

.StateGuide {
    background-color: #f0e6d6;
    padding: 20px;
    margin: 20px auto;
    max-width: 800px;
    border-radius: 10px;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    transition: transform 0.3s ease-in-out;
}

.StateGuide h3 {
    font-size: 24px;
    color: #333;
}

.StateGuide p {
    font-size: 18px;
    color: #666;
    margin-top: 10px;
}

.StateGuide img {
    width: 60%;
    border-radius: 10px;
    margin-bottom: 10px;
}

.StateGuide:hover {
    transform: scale(1.05);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
}

.StateGuide h3,
.StateGuide p {
    text-align: center;
}
</style>

</head>

<body>
    <header class="header">
        <h1>Welcome to Heritage-Hub</h1>
    </header>

    <main>
        <section class="hero">
            <h2>Explore the Beauty of India</h2>
            <p>Plan your next adventure in one of India's stunning states.</p>
        </section>

        <section class="dropdown-section">
            <div class="select-button-container">
                <h3>Select a State:</h3>
                <select id="stateDropdown" class="searchable-dropdown">
                    <option value="">Choose a State</option>
                    <option value="AndhraPradesh">Andhra Pradesh</option>
                    <option value="ArunachalPradesh">Arunachal Pradesh</option>
                    <option value="Assam">Assam</option>
                    <option value="Bihar">Bihar</option>
                    <option value="Chhattisgarh">Chhattisgarh</option>
                    <option value="Goa">Goa</option>
                    <option value="Gujarat">Gujarat</option>
                    <option value="Haryana">Haryana</option>
                    <option value="HimachalPradesh">Himachal Pradesh</option>
                    <option value="Jharkhand">Jharkhand</option>
                    <option value="JammuKashmir">Jammu and Kashmir</option>
                    <option value="Karnataka">Karnataka</option>
                    <option value="Kerala">Kerala</option>
                    <option value="MadhyaPradesh">Madhya Pradesh</option>
                    <option value="Maharashtra">Maharashtra</option>
                    <option value="Manipur">Manipur</option>
                    <option value="Meghalaya">Meghalaya</option>
                    <option value="Mizoram">Mizoram</option>
                    <option value="Nagaland">Nagaland</option>
                    <option value="Odisha">Odisha</option>
                    <option value="Punjab">Punjab</option>
                    <option value="Rajasthan">Rajasthan</option>
                    <option value="Sikkim">Sikkim</option>
                    <option value="TamilNadu">Tamil Nadu</option>
                    <option value="Telangana">Telangana</option>
                    <option value="Tripura">Tripura</option>
                    <option value="UttarPradesh">Uttar Pradesh</option>
                    <option value="Uttarakhand">Uttarakhand</option>
                    <option value="WestBengal">West Bengal</option>
                </select>
            </div>
            <button id="exploreButton" onclick="showInfo()">Explore</button>
        </section>
    </main>
    <div class="StateGuide" hidden>
        <h3 id="StateName">Select from the dropdown above to learn about each state.</h3>
        <p id="StateInfo"></p>
        <br>
        <br>
        <div class="Map">
            <iframe id="MapPlace"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15283599.358027074!2d72.10082996269149!3d20.73670481863216!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30635ff06b92b791%3A0xd78c4fa1854213a6!2sIndia!5e0!3m2!1sen!2sin!4v1695908969980!5m2!1sen!2sin"
                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
    <div class="videography">
        <iframe width="560" height="315" src="https://www.youtube.com/embed/35npVaFGHMY?si=BTFVlR8G5ACBHX1n&amp;controls=0" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
    </div>
    <div class="tourism">
        <section class="tourism-division">
            <img src="1.png" alt="Tourism Division 1">
            <h3>Explore Historical Wonders</h3>
            <p>Discover the rich history and heritage of Rajasthan. Visit ancient temples, forts, and monuments in cities like Jaipur, Udaipur, and Jaisalmer that narrate stories of the past.</p>
        </section>

        <section class="tourism-division">
            <img src="4.png" alt="Tourism Division 2">
            <h3>Experience Natural Beauty</h3>
            <p>Explore the breathtaking landscapes and natural wonders of Himachal Pradesh. Immerse yourself in lush forests, serene lakes, and pristine mountains in destinations like Manali, Shimla, and Dharamshala.</p>
        </section>

        <section class="tourism-division">
            <img src="3.png" alt="Tourism Division 3">
            <h3>Taste Culinary Delights</h3>
            <p>Indulge in the diverse culinary traditions of West Bengal. Savor delicious local dishes and street food in Kolkata, Darjeeling, and Sundarbans that will tantalize your taste buds.</p>
        </section>

        <section class="tourism-division">
            <img src="2.png" alt="Tourism Division 4">
            <h3>Adventure and Wildlife</h3>
            <p>Embark on thrilling adventures and wildlife safaris in Madhya Pradesh. Encounter exotic animals and explore the great outdoors in places like Kanha National Park, Bandhavgarh National Park, and Pench Tiger Reserve.</p>
        </section>
    </div>

    <?php
    include "partials/_footer.php";
    ?>

</body>

</html>