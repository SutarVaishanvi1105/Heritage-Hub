<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indian Heritage Quiz Game</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700;900&family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
    body {
        font-family: 'Playfair Display', serif;
        background-color: #f0e6d2;
        color: #333;
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
    }

    .container {
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        padding: 30px;
        margin-top: 20px;
    }

    h1 {
        color: #ff7722;
        text-align: center;
        margin-bottom: 20px;
    }

    .quiz-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .timer {
        font-size: 1.2rem;
        font-weight: bold;
        color: #d35400;
    }

    .score {
        font-size: 1.2rem;
        font-weight: bold;
    }

    .progress-container {
        width: 100%;
        background-color: #e0e0e0;
        border-radius: 5px;
        margin-bottom: 20px;
    }

    .progress-bar {
        height: 10px;
        background: linear-gradient(to right, #ff9933, #ffffff, #138808);
        border-radius: 5px;
        width: 0%;
        transition: width 0.3s ease-in-out;
    }

    .question-container {
        margin-bottom: 20px;
    }

    .question {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .options-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .option {
        background-color: #f8f1e3;
        border: 2px solid #d2b48c;
        border-radius: 5px;
        padding: 10px 15px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .option:hover {
        background-color: #e6d5b8;
    }

    .option.correct {
        background-color: #c8e6c9;
        border-color: #4caf50;
    }

    .option.incorrect {
        background-color: #ffcdd2;
        border-color: #f44336;
    }

    .fact-container {
        display: none;
        background-color: #e8f5e9;
        border-radius: 8px;
        padding: 20px;
        margin-top: 20px;
        text-align: center;
    }

    .fact-image {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    .fact-text {
        font-size: 1.1rem;
    }

    .next-btn {
        display: none;
        background-color: #ff7722;
        color: white;
        border: none;
        border-radius: 5px;
        padding: 10px 20px;
        font-size: 1rem;
        cursor: pointer;
        margin-top: 20px;
        float: right;
    }

    .next-btn:hover {
        background-color: #e65c00;
    }

    .results-container {
        display: none;
        text-align: center;
    }

    .badge-container {
        display: flex;
        justify-content: center;
        margin: 20px 0;
    }

    .badge {
        width: 80px;
        height: 80px;
        background-color: #ffd700;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 10px;
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.16);
    }

    .badge-icon {
        font-size: 2rem;
    }

    .start-btn {
        background-color: #ff7722;
        color: white;
        border: none;
        border-radius: 5px;
        padding: 12px 25px;
        font-size: 1.1rem;
        cursor: pointer;
        margin-top: 20px;
        display: block;
        margin: 0 auto;
    }

    .start-btn:hover {
        background-color: #e65c00;
    }

    .state-selector {
        margin-bottom: 20px;
    }

    .state-selector select {
        width: 100%;
        padding: 10px;
        border-radius: 5px;
        border: 1px solid #d2b48c;
        font-size: 1rem;
    }

    .indian-flag {
        width: 30px;
        height: 20px;
        margin-right: 10px;
        vertical-align: middle;
    }

    .back-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 1.1rem;
        font-family: 'Playfair Display', serif;
        text-decoration: none;
        background: linear-gradient(135deg, rgb(179, 29, 27), rgb(220, 53, 50));
        border: none;
        border-radius: 50px;
        padding: 12px 25px;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(179, 29, 27, 0.4);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .back-button:before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 0%;
        height: 100%;
        background: rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
        z-index: -1;
        border-radius: 50px;
    }

    .back-button:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(179, 29, 27, 0.5);
        color: white;
        text-decoration: none;
    }

    .back-button:hover:before {
        width: 100%;
    }

    .back-button:active {
        transform: translateY(1px);
        box-shadow: 0 2px 5px rgba(179, 29, 27, 0.5);
    }

    .back-button i {
        color: white;
        font-weight: bold;
        font-size: 1.1rem;
        margin-left: 12px;
        transition: transform 0.3s ease;
    }

    .back-button:hover i {
        transform: translateX(4px);
    }
    </style>
</head>

<body>
    <a href="homePage.php" class="back-button">
        <i class="fas fa-arrow-left"></i>Back to Home
    </a>
    <div class="container">
        <h1><span style="color:#ff9933;">Ind</span><span style="color:#000080;">ian</span> <span
                style="color:#138808;">Heritage</span> Quiz Game</h1>

        <!-- Game Intro -->
        <div id="intro-screen">
            <p>Test your knowledge about India's rich cultural heritage, traditions, landmarks, cuisines, and more with
                this fun quiz!</p>
            <p>You'll have 20 seconds to answer each question. Get points for correct answers and discover interesting
                facts about incredible India along the way.</p>

            <div class="state-selector">
                <label for="state-select">Choose a state or play the All India quiz:</label>
                <select id="state-select">
                    <option value="all">All India</option>
                    <option value="andhra">Andhra Pradesh</option>
                    <option value="arunachal">Arunachal Pradesh</option>
                    <option value="assam">Assam</option>
                    <option value="bihar">Bihar</option>
                    <option value="chhattisgarh">Chhattisgarh</option>
                    <option value="goa">Goa</option>
                    <option value="gujarat">Gujarat</option>
                    <option value="haryana">Haryana</option>
                    <!-- <option value="himachal">Himachal Pradesh</option> -->
                    <option value="jharkhand">Jharkhand</option>
                    <option value="karnataka">Karnataka</option>
                    <option value="kerala">Kerala</option>
                    <option value="madhya">Madhya Pradesh</option>
                    <option value="maharashtra">Maharashtra</option>
                    <option value="manipur">Manipur</option>
                    <option value="meghalaya">Meghalaya</option>
                    <option value="mizoram">Mizoram</option>
                    <option value="nagaland">Nagaland</option>
                    <option value="odisha">Odisha</option>
                    <option value="punjab">Punjab</option>
                    <option value="rajasthan">Rajasthan</option>
                    <option value="sikkim">Sikkim</option>
                    <option value="tamil">Tamil Nadu</option>
                    <option value="telangana">Telangana</option>
                    <option value="tripura">Tripura</option>
                    <option value="uttar">Uttar Pradesh</option>
                    <option value="uttarakhand">Uttarakhand</option>
                    <option value="west">West Bengal</option>
                </select>
            </div>

            <button class="start-btn" onclick="startGame()">Start Quiz</button>
        </div>

        <!-- Quiz Container -->
        <div id="quiz-container" style="display: none;">
            <div class="quiz-header">
                <div class="score">Score: <span id="score-value">0</span></div>
                <div class="timer">Time: <span id="timer-value">20</span>s</div>
            </div>

            <div class="progress-container">
                <div class="progress-bar" id="progress"></div>
            </div>

            <div class="question-container">
                <div class="question" id="question-text"></div>
                <div class="options-container" id="options-container"></div>
            </div>

            <div class="fact-container" id="fact-container">
                <img src="" alt="Fun fact image" class="fact-image" id="fact-image" style="display: none;">
                <div class="fact-text" id="fact-text"></div>
            </div>

            <button class="next-btn" id="next-btn">Next Question</button>
        </div>

        <!-- Results Screen -->
        <div id="results-container" class="results-container">
            <h2>Quiz Completed!</h2>
            <p>Your final score: <span id="final-score">0</span> out of <span id="total-points">0</span></p>

            <div class="badge-container" id="badge-container">
                <!-- Badges will be added here -->
            </div>

            <button class="start-btn" onclick="goToHome()">Play Another State</button>
            <button class="start-btn" onclick="restartGame()" style="margin-top: 10px;">Play Same Quiz Again</button>
        </div>
    </div>

    <script>
    // Quiz Questions Database - All India
    const allIndiaQuiz = [{
            question: "Which Indian monument is known as the 'Symbol of Love' and is a UNESCO World Heritage site?",
            options: ["Red Fort", "Taj Mahal", "Qutub Minar", "Hawa Mahal"],
            correct: 1,

             factText: "The Taj Mahal took approximately 22 years to build (1631–1653) and employed around 20,000 artisans. The changing colors of the marble throughout the day is one of its most magical features."
        },

        {
            question: "Which classical dance form originated in the state of Tamil Nadu?",
            options: ["Kathak", "Odissi", "Bharatanatyam", "Kuchipudi"],
            correct: 2,

            factText: "Bharatanatyam is one of the oldest classical dance forms in India, with a history of over 2000 years. It was traditionally performed in Hindu temples by Devadasis (temple dancers)."
        },
        {
            question: "Which Indian festival is known as the 'Festival of Lights'?",
            options: ["Holi", "Diwali", "Durga Puja", "Onam"],
            correct: 1,

            factText: "Diwali symbolizes the spiritual victory of light over darkness and good over evil. The festival gets its name from the Sanskrit word 'Deepavali' meaning 'row of lights'."
        },
        {
            question: "Which state in India is known as 'God's Own Country'?",
            options: ["Himachal Pradesh", "Uttarakhand", "Kerala", "Goa"],
            correct: 2,

            factText: "Kerala earned this nickname for its lush green landscapes, beautiful backwaters, beaches, and unique cultural traditions. It has one of the highest literacy rates in India."
        },
        {
            question: "Which Indian state is famous for the Ajanta and Ellora Caves?",
            options: ["Maharashtra", "Madhya Pradesh", "Karnataka", "Rajasthan"],
            correct: 0,

            factText: "The Ajanta Caves were forgotten for about 1000 years until they were accidentally discovered by a British officer in 1819. The Ellora Caves feature the largest single monolithic rock excavation in the world, the Kailasa temple."
        },
        {
            question: "Which traditional Indian martial art originated in Kerala?",
            options: ["Silambam", "Kalaripayattu", "Thang-Ta", "Gatka"],
            correct: 1,

            factText: "Kalaripayattu is considered one of the oldest fighting systems in existence, dating back more than 3000 years. It combines strikes, kicks, grappling, weapons training, and healing methods."
        },
        {
            question: "Which Indian state is known for the Khajuraho Group of Monuments?",
            options: ["Rajasthan", "Uttar Pradesh", "Madhya Pradesh", "Bihar"],
            correct: 2,

            factText: "The Khajuraho temples were built between 950 and 1050 CE by the Chandela dynasty. Out of 85 original temples, only 25 have survived the test of time."
        },
        {
            question: "The famous Hornbill Festival is celebrated in which Indian state?",
            options: ["Nagaland", "Assam", "Mizoram", "Manipur"],
            correct: 0,

            factText: "Known as the 'Festival of Festivals,' the Hornbill Festival brings together all 16 tribes of Nagaland. It's named after the Indian hornbill, a large and colorful bird that features in the folklore of many tribes."
        },
        {
            question: "The Rann of Kutch, famous for its salt marshes, is located in which state?",
            options: ["Gujarat", "Rajasthan", "Maharashtra", "Madhya Pradesh"],
            correct: 0,

            factText: "The Great Rann of Kutch is one of the largest salt deserts in the world. During the Rann Utsav festival, the white desert comes alive with cultural performances, crafts, and a full moon that turns the salt white landscape into a magical sight."
        },
        {
            question: "Which Indian state is known for its 'Living Root Bridges' made from the roots of rubber trees?",
            options: ["Sikkim", "Arunachal Pradesh", "Assam", "Meghalaya"],
            correct: 3,

            factText: "The living root bridges of Meghalaya are grown rather than built. The Khasi and Jaintia tribes have trained the roots of the Ficus elastica tree to grow across rivers, taking 15-30 years to become fully functional and lasting for centuries."
        }
    ];

    // State-wise Quiz Data
    const stateQuizzes = {
        andhra: [{
                question: "Which classical dance form originated in Andhra Pradesh?",
                options: ["Bharatanatyam", "Kathak", "Kuchipudi", "Odissi"],
                correct: 2,

                factText: "Kuchipudi takes its name from the village Kuchipudi in Krishna district. It was traditionally performed by male dancers, but now it's performed by both men and women."
            },
            {
                question: "Which temple in Andhra Pradesh is dedicated to Lord Venkateswara?",
                options: ["Srisailam Temple", "Kanaka Durga Temple", "Tirumala Temple", "Mallikarjuna Temple"],
                correct: 2,

                factText: "The Tirumala Venkateswara Temple is one of the richest temples in the world. The laddu prasadam served here has been granted a Geographical Indication tag."
            },
            {
                question: "Which is a famous Andhra Pradesh handicraft made from softwood?",
                options: ["Bidriware", "Kondapalli toys", "Dokra", "Cheriyal scrolls"],
                correct: 1,

                factText: "Kondapalli toys are made from 'Tella Poniki' wood, which is softwood found in nearby forests. The tradition dates back to the 16th century."
            },
            {
                question: "Which fort in Andhra Pradesh is known as the 'Shepherd's Fort'?",
                options: ["Chandragiri Fort", "Golconda Fort", "Kondaveedu Fort", "Gandikota Fort"],
                correct: 3,

                factText: "Gandikota Fort is situated on the banks of the Pennar River and is surrounded by a deep gorge often referred to as the 'Grand Canyon of India'."
            },
            {
                question: "Which popular Andhra dish consists of rice, lentils and spices cooked together?",
                options: ["Pesarattu", "Pulihora", "Pongal", "Bisi Bele Bath"],
                correct: 1,

                factText: "Pulihora, or tamarind rice, is a traditional temple prasadam. The tangy flavor comes from tamarind, and it's seasoned with curry leaves, mustard seeds, and chilies."
            }
        ],
        arunachal: [{
                question: "What is the main festival of the Nyishi tribe of Arunachal Pradesh?",
                options: ["Losar", "Nyokum", "Solung", "Boori Boot"],
                correct: 1,

                factText: "Nyokum is celebrated in February to appease the Gods for a good harvest and prosperity. The festival features colorful dances and traditional rituals."
            },
            {
                question: "Which is the largest monastery in Arunachal Pradesh?",
                options: ["Tawang Monastery", "Bomdila Monastery", "Urgelling Monastery", "Gyuto Monastery"],
                correct: 0,

                factText: "Tawang Monastery, founded in 1680, is the largest monastery in India and the second largest in Asia, after the Potala Palace in Lhasa, Tibet."
            },
            {
                question: "Which river is known as the 'Sorrow of Arunachal'?",
                options: ["Lohit", "Dibang", "Siang", "Subansiri"],
                correct: 0,

                factText: "The Lohit River frequently causes devastating floods, earning it this nickname. It's a tributary of the mighty Brahmaputra River."
            },
            {
                question: "Which traditional headgear of Arunachal Pradesh is made of hornbill beak and woven cane?",
                options: ["Japi", "Podum", "Bopa", "Byopa"],
                correct: 3,

                factText: "The Byopa is worn by Nyishi tribe members. Due to conservation efforts, artificial materials have now replaced hornbill beaks in making these headgears."
            },
            {
                question: "What is the traditional fermented beverage of Arunachal Pradesh?",
                options: ["Feni", "Apong", "Mahua", "Handia"],
                correct: 1,

                factText: "Apong is made from fermented rice or millet and plays an important role in the social and religious ceremonies of many tribes in Arunachal Pradesh."
            }
        ],
        assam: [{
                question: "Which dance form is considered the pride of Assamese culture?",
                options: ["Bihu", "Manipuri", "Sattriya", "Jhumur"],
                correct: 0,

                factText: "Bihu dance is performed during the Bihu festival which marks the Assamese New Year. It's characterized by brisk dance steps and rhythmic hand movements."
            },
            {
                question: "Which UNESCO World Heritage Site in Assam is home to the one-horned rhinoceros?",
                options: ["Manas National Park", "Dibru-Saikhowa National Park", "Kaziranga National Park",
                    "Nameri National Park"
                ],
                correct: 2,

                factText: "Kaziranga National Park houses two-thirds of the world's one-horned rhinoceros population. It was declared a UNESCO World Heritage Site in 1985."
            },
            {
                question: "Which traditional Assamese garment is worn by women?",
                options: ["Mekhela Chador", "Phanek", "Dakmanda", "Lugda"],
                correct: 0,

                factText: "The Mekhela Chador consists of two pieces: the Mekhela (lower garment) and the Chador (upper garment). They're typically woven with intricate designs and motifs."
            },
            {
                question: "What is the name of the traditional Assamese New Year festival?",
                options: ["Pongal", "Bohag Bihu", "Makar Sankranti", "Vishu"],
                correct: 1,

                factText: "Bohag Bihu marks the beginning of the Assamese New Year and agricultural season. It's celebrated in mid-April with dancing, feasting, and traditional games."
            },
            {
                question: "Which ancient site in Assam contains rock-cut sculptures dating back to the 8th-10th centuries?",
                options: ["Sivasagar", "Surya Pahar", "Agnigarh", "Madan Kamdev"],
                correct: 1,

                factText: "Surya Pahar has archaeological remains from Hindu, Buddhist, and Jain cultures, making it a unique site showcasing religious harmony in ancient times."
            }
        ],

        bihar: [{
                question: "Which ancient university ruins in Bihar was one of the world's first residential universities?",
                options: ["Vikramshila", "Nalanda", "Odantapuri", "Telhara"],
                correct: 1,

                factText: "Nalanda University flourished from the 5th to 12th century CE and attracted scholars from Tibet, China, Korea, and Central Asia. It had over 10,000 students and 2,000 teachers."
            },
            {
                question: "Which festival in Bihar celebrates the marriage of Lord Rama and Sita?",
                options: ["Chhath Puja", "Sama-Chakeva", "Vivaha Panchami", "Madhushravani"],
                correct: 2,

                factText: "Vivaha Panchami is celebrated in Janakpur (ancient Mithila) where Sita was born. The festival features a reenactment of the divine wedding with great pomp and ceremony."
            },
            {
                question: "Which traditional Bihari art form uses rice paste to create intricate designs?",
                options: ["Manjusha Art", "Patna Kalam", "Mithila Painting", "Aripana"],
                correct: 3,

                factText: "Aripana is drawn during festivals and special occasions. The geometric patterns and designs are believed to bring good luck and prosperity."
            },
            {
                question: "Which town in Bihar is known for its Khadi industry established by Mahatma Gandhi?",
                options: ["Munger", "Madhubani", "Bhagalpur", "Champaran"],
                correct: 2,

                factText: "Bhagalpur is known as the 'Silk City of Bihar'. Gandhi established the khadi industry here to promote self-sufficiency and rural employment."
            },
            {
                question: "Which sweet dish from Bihar is made from thickened milk and is similar to cream?",
                options: ["Tilkut", "Khaja", "Malpua", "Balushahi"],
                correct: 2,

                factText: "Malpua is one of the oldest desserts in India, with references found in ancient texts from 3000 years ago. In Bihar, it's often served with rabri."
            }
        ],

        rajasthan: [{
                question: "Which palace in Rajasthan is known as the 'Palace of Winds'?",
                options: ["City Palace", "Hawa Mahal", "Lake Palace", "Umaid Bhawan"],
                correct: 1,

                factText: "Hawa Mahal in Jaipur has 953 small windows called 'Jharokhas' decorated with intricate latticework. It was built so royal ladies could observe street festivals while remaining unseen."
            },
            {
                question: "Which Rajasthani folk dance is performed while balancing multiple pots on the head?",
                options: ["Ghoomar", "Kalbelia", "Bhavai", "Terah Taali"],
                correct: 2,

                factText: "Bhavai dancers balance up to 8-9 earthen pots or brass pitchers on their heads while performing on the edge of a sword or glass. It requires extraordinary balance and concentration."
            },
            {
                question: "Which fort in Rajasthan is also known as the 'Golden Fort'?",
                options: ["Jaisalmer Fort", "Mehrangarh Fort", "Amber Fort", "Chittorgarh Fort"],
                correct: 0,

                factText: "Jaisalmer Fort is one of the few 'living forts' in the world, with about a quarter of the city's population still residing within its walls. It gets its golden hue from the yellow sandstone used in construction."
            },
            {
                question: "Which colorful festival is celebrated in Rajasthan to welcome the arrival of spring?",
                options: ["Gangaur", "Teej", "Pushkar Fair", "Marwar Festival"],
                correct: 0,

                factText: "Gangaur is celebrated by women who worship Goddess Gauri, the consort of Lord Shiva. Women dress in their finest attire and carry pots with lit lamps on their heads in procession."
            },
            {
                question: "Which Rajasthani textile art involves binding cloth before dyeing to create patterns?",
                options: ["Bandhani", "Block Printing", "Leheriya", "Bagru Print"],
                correct: 0,

                factText: "Bandhani (or Bandhej) is one of the oldest forms of tie-dye in India, dating back 5000 years. Each region in Rajasthan has its distinctive Bandhani patterns and color combinations."
            }
        ],

        kerala: [{
                question: "Which classical dance form originated in Kerala temples?",
                options: ["Mohiniyattam", "Kathakali", "Kuchipudi", "Bharatanatyam"],
                correct: 1,

                factText: "Kathakali performances traditionally start at dusk and continue throughout the night. The elaborate makeup can take 3-5 hours to apply, with performers using natural pigments."
            },
            {
                question: "What is the famous boat race festival of Kerala?",
                options: ["Onam", "Vishu", "Nehru Trophy", "Thrissur Pooram"],
                correct: 2,

                factText: "The Nehru Trophy Boat Race is held on the Punnamada Lake in Alappuzha. The main attraction is the race of Snake Boats (Chundan Vallam), which are over 100 feet long and carry up to 100 rowers."
            },
            {
                question: "Which Kerala martial art is considered one of the oldest fighting systems in existence?",
                options: ["Silambam", "Kalaripayattu", "Gatka", "Thang-Ta"],
                correct: 1,

                factText: "Kalaripayattu includes strikes, kicks, grappling, weaponry, and healing methods. Some martial arts historians believe it influenced Chinese martial arts through Bodhidharma, a Buddhist monk who traveled from India to China."
            },
            {
                question: "Which traditional Kerala dish is served on a banana leaf with over 20 items?",
                options: ["Appam", "Puttu", "Sadhya", "Karimeen Pollichathu"],
                correct: 2,

                factText: "Sadhya is a vegetarian feast served during Onam and other special occasions. The food is always served in a particular order and position on the banana leaf, with specific cultural significance."
            },
            {
                question: "Which traditional performing art form of Kerala combines classical music, dance, and elaborate costumes?",
                options: ["Theyyam", "Ottamthullal", "Koodiyattam", "Chakyar Koothu"],
                correct: 2,

                factText: "Koodiyattam is recognized by UNESCO as a Masterpiece of the Oral and Intangible Heritage of Humanity. A single act can take up to 40 days to complete in its traditional form."
            }
        ],


        karnataka: [{
                question: "Which classical dance form is associated with Karnataka?",
                options: ["Kathakali", "Bharatanatyam", "Yakshagana", "Mohiniyattam"],
                correct: 2,
                factText: "Yakshagana is a traditional theatre form combining dance, music, dialogue, costume, and makeup. It is mainly performed in coastal Karnataka, especially during temple festivals."
            },
            {
                question: "Which temple town in Karnataka is known for the Virupaksha Temple?",
                options: ["Hampi", "Badami", "Belur", "Halebidu"],
                correct: 0,
                factText: "Hampi, a UNESCO World Heritage Site, was the capital of the Vijayanagara Empire. The Virupaksha Temple in Hampi is dedicated to Lord Shiva and is still in worship today."
            },
            {
                question: "Which famous Karnataka handicraft involves inlaying ivory or metal into wood?",
                options: ["Mysore painting", "Sandalwood carving", "Bidriware", "Rosewood inlay work"],
                correct: 3,
                factText: "Mysuru’s rosewood inlay work is renowned for its intricate designs made by embedding ivory or metal into polished rosewood. It's a legacy craft passed down through generations."
            },
            {
                question: "Which fort in Karnataka is associated with Tipu Sultan?",
                options: ["Bellary Fort", "Raichur Fort", "Bidar Fort", "Srirangapatna Fort"],
                correct: 3,
                factText: "Srirangapatna Fort was the capital of Tipu Sultan, also known as the 'Tiger of Mysore'. It witnessed many battles against the British during the Anglo-Mysore wars."
            },
            {
                question: "Which Karnataka dish is a spiced rice-lentil preparation served with ghee?",
                options: ["Puliyogare", "Ragi Mudde", "Bisi Bele Bath", "Neer Dosa"],
                correct: 2,
                factText: "Bisi Bele Bath is a spicy, aromatic dish made with rice, lentils, vegetables, and a special spice mix. It literally means 'hot lentil rice dish' in Kannada."
            }
        ],

        madhyaPradesh: [{
                question: "Which classical dance form is associated with Madhya Pradesh?",
                options: ["Kathak", "Kuchipudi", "Manipuri", "Mohiniyattam"],
                correct: 0,

                factText: "Kathak is a classical dance form that evolved in the courts of North and Central India, including Madhya Pradesh. It is known for intricate footwork and expressive gestures."
            },
            {
                question: "Which UNESCO World Heritage Site in Madhya Pradesh is famous for its erotic sculptures?",
                options: ["Sanchi Stupa", "Bhimbetka Caves", "Khajuraho Temples", "Mandu Fort"],
                correct: 2,

                factText: "The Khajuraho Temples, built by the Chandela dynasty, are renowned for their detailed sculptures depicting various aspects of life, including spirituality, love, and art."
            },
            {
                question: "Which is a traditional tribal art form from Madhya Pradesh?",
                options: ["Gond Art", "Pattachitra", "Madhubani", "Phad Painting"],
                correct: 0,

                factText: "Gond Art is created by the Gond tribe of Madhya Pradesh. It features intricate patterns and vibrant colors, often inspired by nature and mythology."
            },
            {
                question: "Which city in Madhya Pradesh is known for the Mahakaleshwar Jyotirlinga temple?",
                options: ["Bhopal", "Indore", "Ujjain", "Jabalpur"],
                correct: 2,

                factText: "Ujjain is a major pilgrimage city and home to the Mahakaleshwar temple, one of the twelve Jyotirlingas dedicated to Lord Shiva."
            },
            {
                question: "Which national park in Madhya Pradesh is associated with the story of 'The Jungle Book'?",
                options: ["Satpura National Park", "Pench National Park", "Bandhavgarh National Park",
                    "Kanha National Park"
                ],
                correct: 3,

                factText: "Kanha National Park is believed to have inspired Rudyard Kipling’s 'The Jungle Book'. It is a major tiger reserve and rich in biodiversity."
            }
        ],
        jharkhand: [{
                question: "Which traditional dance form is associated with Jharkhand?",
                options: ["Bhangra", "Chhau", "Lavani", "Dandiya"],
                correct: 1,

                factText: "Chhau is a traditional dance form of Jharkhand, known for its martial arts elements. It is performed during festivals like Chhau Festival and incorporates vigorous movements, acrobatics, and mask-wearing."
            },
            {
                question: "Which famous waterfall in Jharkhand is one of the largest in India?",
                options: ["Nohkalikai Falls", "Jonha Falls", "Dudhsagar Falls", "Rajrappa Falls"],
                correct: 1,

                factText: "Jonha Falls, located near Ranchi, is one of the largest and most scenic waterfalls in Jharkhand. It is a popular tourist spot known for its lush greenery and serene atmosphere."
            },
            {
                question: "Which famous tribal festival is celebrated in Jharkhand to mark the harvest season?",
                options: ["Diwali", "Magha Mela", "Sohrai", "Holi"],
                correct: 2,

                factText: "Sohrai is a tribal festival celebrated in Jharkhand, primarily by the Santhal and Oraon tribes. It marks the harvest season and involves rituals, dances, and the offering of thanks to the earth and nature."
            },
            {
                question: "Which famous temple in Jharkhand is dedicated to Lord Shiva?",
                options: ["Baidyanath Temple", "Ranchi Church", "Jagannath Temple", "Kailash Cave Temple"],
                correct: 0,

                factText: "Baidyanath Temple, located in Deoghar, Jharkhand, is one of the twelve Jyotirlingas dedicated to Lord Shiva. It is a major pilgrimage site and attracts thousands of devotees, especially during the Shravani Mela."
            },
            {
                question: "What is the traditional cuisine of Jharkhand, typically made from rice and lentils?",
                options: ["Biryani", "Rogan Josh", "Litti Chokha", "Dal Bati Churma"],
                correct: 2,

                factText: "Litti Chokha is a traditional dish from Jharkhand, made with wheat flour and stuffed with roasted gram flour, served with a side of mashed vegetables like eggplant, tomato, and potatoes. It is a popular food during festivals and daily meals."
            }
        ],


        maharashtra: [{
                question: "Which is a traditional folk dance form of Maharashtra known for its energetic rhythm and expressive style?",
                options: ["Bharatanatyam", "Kathak", "Odissi", "Lavani"],
                correct: 3,

                factText: "Lavani is a vibrant folk dance form of Maharashtra, typically performed by women wearing traditional sarees to the rhythmic beats of the dholki. It combines powerful footwork, graceful expressions, and social themes."
            },
            {
                question: "Which cave complex in Maharashtra is a UNESCO World Heritage Site known for ancient Buddhist paintings?",
                options: ["Elephanta Caves", "Ajanta Caves", "Ellora Caves", "Karla Caves"],
                correct: 1,

                factText: "The Ajanta Caves are famous for their stunning mural paintings and rock-cut sculptures that depict scenes from the life of the Buddha and Jataka tales. They date back to the 2nd century BCE."
            },
            {
                question: "Which fort served as the capital of Chhatrapati Shivaji Maharaj's Maratha Empire?",
                options: ["Raigad Fort", "Shivneri Fort", "Sinhagad Fort", "Pratapgad Fort"],
                correct: 0,

                factText: "Raigad Fort was chosen by Shivaji Maharaj as the capital of his kingdom and was the site of his coronation in 1674. It holds great historical significance for the Maratha community."
            },
            {
                question: "What is the name of the popular Maharashtrian breakfast dish made from flattened rice?",
                options: ["Upma", "Poha", "Sabudana Khichdi", "Misal"],
                correct: 1,

                factText: "Poha is a light, nutritious, and quick-to-make breakfast dish in Maharashtra, made from flattened rice, onions, green chilies, turmeric, and sometimes garnished with sev or grated coconut."
            },
            {
                question: "Which grand festival in Maharashtra involves public installations of idols and their immersion?",
                options: ["Holi", "Ganesh Chaturthi", "Diwali", "Gudi Padwa"],
                correct: 1,

                factText: "Ganesh Chaturthi is celebrated with great devotion in Maharashtra. Public pandals display elaborate idols of Lord Ganesha, and after several days of worship, they are immersed in water during vibrant processions."
            }
        ],

        manipur: [{
                question: "Which classical dance form originates from Manipur?",
                options: ["Kathakali", "Manipuri", "Sattriya", "Bharatanatyam"],
                correct: 1,

                factText: "Manipuri is a graceful classical dance form that originated in Manipur. It is deeply rooted in Vaishnavism and often portrays episodes from the life of Krishna and Radha."
            },
            {
                question: "Which traditional martial art form is practiced in Manipur?",
                options: ["Thang-Ta", "Kalaripayattu", "Silambam", "Gatka"],
                correct: 0,

                factText: "Thang-Ta is a traditional martial art of Manipur that involves the use of swords (thang) and spears (ta). It is both a combat technique and a cultural performance art."
            },
            {
                question: "Which famous handloom product is associated with Manipur?",
                options: ["Chikankari", "Phanek", "Kanjeevaram", "Pochampally"],
                correct: 1,

                factText: "Phanek is a traditional wrap-around skirt worn by Manipuri women. It is often made with handwoven textiles and showcases intricate patterns and vibrant colors."
            },
            {
                question: "Which lake in Manipur is known for its floating phumdis?",
                options: ["Loktak Lake", "Dal Lake", "Chilika Lake", "Wular Lake"],
                correct: 0,

                factText: "Loktak Lake is the largest freshwater lake in Northeast India and is famous for phumdis — floating masses of vegetation. It is also home to the Keibul Lamjao National Park, the only floating national park in the world."
            },
            {
                question: "Which Manipuri festival celebrates the bond of siblings with traditional dance and rituals?",
                options: ["Ningol Chakouba", "Yaoshang", "Kut Festival", "Cheiraoba"],
                correct: 0,

                factText: "Ningol Chakouba is a traditional festival where married daughters are invited to their parental homes for a feast, strengthening family bonds and honoring sisterly relationships."
            }
        ],

        meghalaya: [{
                question: "Which tribe is known for living in the Khasi Hills of Meghalaya?",
                options: ["Garo", "Khasi", "Bodo", "Mizo"],
                correct: 1,

                factText: "The Khasi tribe is one of the major indigenous communities in Meghalaya. They are known for their matrilineal society, where lineage and inheritance pass through the mother."
            },
            {
                question: "Which natural structure in Meghalaya is famous for being made by weaving tree roots?",
                options: ["Bamboo Bridge", "Hanging Bridge", "Living Root Bridge", "Suspension Bridge"],
                correct: 2,

                factText: "Living Root Bridges are handmade by the Khasi and Jaintia tribes using the aerial roots of rubber trees. These structures are found in the rain-soaked forests of Meghalaya, especially in Cherrapunji and Mawlynnong."
            },
            {
                question: "Which city in Meghalaya is known as the 'Scotland of the East'?",
                options: ["Tura", "Shillong", "Jowai", "Nongpoh"],
                correct: 1,

                factText: "Shillong is called the 'Scotland of the East' because of its rolling hills, cool climate, and colonial architecture. It is also the capital of Meghalaya."
            },
            {
                question: "Which festival is celebrated by the Garo tribe after the harvest season?",
                options: ["Wangala", "Behdeinkhlam", "Nongkrem", "Losar"],
                correct: 0,

                factText: "Wangala is a post-harvest festival of the Garo tribe dedicated to the Sun God. It features traditional music, dance, and the rhythmic beating of drums."
            },
            {
                question: "What is the staple food of the people of Meghalaya?",
                options: ["Wheat and lentils", "Rice and pork", "Maize and beans", "Barley and milk"],
                correct: 1,

                factText: "Rice is the staple food in Meghalaya, often accompanied by pork and locally grown vegetables. Jadoh, a rice and meat dish, is one of the most popular traditional meals."
            }
        ],

        mizoram: [{
                question: "Which indigenous tribe is most commonly associated with Mizoram?",
                options: ["Mizo", "Khasi", "Garo", "Naga"],
                correct: 0,

                factText: "The Mizo people are the largest ethnic group in Mizoram. They have a rich cultural heritage, with traditional festivals, dances, and music being integral to their identity."
            },
            {
                question: "Which popular festival in Mizoram is celebrated to mark the end of the harvest season?",
                options: ["Bamboo Dance", "Chapchar Kut", "Gorchip Festival", "Zofate"],
                correct: 1,

                factText: "Chapchar Kut is one of the most important festivals of Mizoram, celebrated with traditional music, dances, and feasts. It marks the end of the bamboo cutting season and the arrival of spring."
            },
            {
                question: "Which dance form from Mizoram is performed with bamboo poles?",
                options: ["Bamboo Dance", "Sari Dance", "Hozagiri", "Moplah"],
                correct: 0,

                factText: "Bamboo Dance, or 'Cheraw', is a traditional dance of the Mizo people. Dancers step in and out of rhythmically moving bamboo poles, creating a unique and mesmerizing spectacle."
            },
            {
                question: "What is the staple food of the people of Mizoram?",
                options: ["Rice and pork", "Maize and lentils", "Fish and noodles", "Wheat and vegetables"],
                correct: 0,

                factText: "Rice is the staple food in Mizoram, often consumed with meat, particularly pork, and vegetables. 'Bai' (a dish made with rice, vegetables, and meat) is a traditional Mizo meal."
            },
            {
                question: "Which famous national park in Mizoram is known for its rich biodiversity?",
                options: ["Dampa Tiger Reserve", "Kaziranga National Park", "Manas National Park",
                    "Sundarbans National Park"
                ],
                correct: 0,

                factText: "Dampa Tiger Reserve is a significant wildlife sanctuary in Mizoram, known for its diverse flora and fauna, including tigers, elephants, and various bird species."
            }
        ],

        nagaland: [{
                question: "Which indigenous group is most prominent in Nagaland?",
                options: ["Naga", "Garo", "Mizo", "Khasi"],
                correct: 0,

                factText: "The Naga people are the indigenous inhabitants of Nagaland. The state is home to various Naga tribes, each with its unique culture, language, and traditions."
            },
            {
                question: "Which festival in Nagaland is celebrated with traditional dances, songs, and feasts?",
                options: ["Hornbill Festival", "Bamboo Dance", "Lohri", "Diwali"],
                correct: 0,

                factText: "The Hornbill Festival, held annually in Kohima, is a celebration of the rich cultural heritage of Nagaland. It showcases traditional dance, music, crafts, and the indigenous customs of the Naga tribes."
            },
            {
                question: "Which traditional Naga dance is performed during the Hornbill Festival?",
                options: ["Bamboo Dance", "Naga War Dance", "Ghoomar", "Kathak"],
                correct: 1,

                factText: "The Naga War Dance is an important traditional performance during the Hornbill Festival. It mimics the battle movements of Naga warriors and is performed with elaborate costumes and war chants."
            },
            {
                question: "Which is a staple food of the people of Nagaland?",
                options: ["Rice and pork", "Rice and fish", "Maize and beans", "Wheat and lentils"],
                correct: 0,

                factText: "Rice is the staple food of Nagaland, often consumed with pork or other meats. The people of Nagaland also enjoy dishes like 'smoked pork' and 'bamboo shoot stew'."
            },
            {
                question: "Which national park in Nagaland is known for its wildlife and lush green landscape?",
                options: ["Kaziranga National Park", "Dampa Tiger Reserve", "Intanki National Park",
                    "Sundarbans National Park"
                ],
                correct: 2,

                factText: "Intanki National Park, located in the Peren district of Nagaland, is home to various species of flora and fauna, including elephants, tigers, and several bird species."
            }
        ],

        odisha: [{
                question: "Which classical dance form originates from Odisha?",
                options: ["Kathak", "Bharatanatyam", "Kathakali", "Odissi"],
                correct: 3,

                factText: "Odissi is one of the oldest classical dance forms of India, originating from Odisha. It is characterized by intricate footwork, fluid movements, and graceful poses, often depicting stories from Hindu mythology."
            },
            {
                question: "Which famous temple in Odisha is dedicated to Lord Jagannath?",
                options: ["Konark Sun Temple", "Lingaraj Temple", "Jagannath Temple", "Brahmeswar Temple"],
                correct: 2,

                factText: "The Jagannath Temple in Puri is one of the Char Dham pilgrimage sites in India. It is famous for the annual Rath Yatra, where the deities are taken out in massive chariots."
            },
            {
                question: "Which festival in Odisha is celebrated with the procession of Lord Jagannath’s chariots?",
                options: ["Durga Puja", "Rath Yatra", "Makar Sankranti", "Diwali"],
                correct: 1,

                factText: "Rath Yatra, held annually in Puri, is one of the most famous festivals in Odisha. During the festival, the deities of Lord Jagannath, Balabhadra, and Subhadra are paraded in grand chariots through the streets."
            },
            {
                question: "Which traditional handloom product is Odisha famous for?",
                options: ["Kanjeevaram Silk", "Pochampally Ikat", "Bomkai Saree", "Chanderi Silk"],
                correct: 2,

                factText: "Bomkai Sarees are traditional handwoven sarees from Odisha, known for their intricate designs and vibrant colors. These sarees are primarily woven using the ikat technique, which involves dyeing the threads before weaving."
            },
            {
                question: "Which national park in Odisha is famous for its tiger reserve and migratory birds?",
                options: ["Sundarbans National Park", "Simlipal National Park", "Kaziranga National Park",
                    "Keoladeo National Park"
                ],
                correct: 1,

                factText: "Simlipal National Park in Odisha is a renowned tiger reserve and biodiversity hotspot. It is also known for being home to a wide variety of flora and fauna, including tigers, elephants, and migratory birds."
            }
        ],

        sikkim: [{
                question: "Which dance form is associated with the state of Sikkim?",
                options: ["Kathak", "Bharatanatyam", "Tamang Selo", "Yakshagana"],
                correct: 2,

                factText: "Tamang Selo is a traditional dance of the Tamang community in Sikkim, known for its lively rhythm and vibrant movements, often performed during celebrations and festivals."
            },
            {
                question: "Which festival is one of the most celebrated in Sikkim, marking the Tibetan New Year?",
                options: ["Lhosar", "Diwali", "Baisakhi", "Tihar"],
                correct: 0,

                factText: "Lhosar is the Tibetan New Year festival, celebrated with grandeur in Sikkim. It marks the beginning of a new year in the Tibetan calendar, with vibrant processions, music, and feasts."
            },
            {
                question: "Which famous peak in Sikkim is known for its stunning view and is revered as a sacred mountain?",
                options: ["Mount Everest", "Kanchenjunga", "Mount Makalu", "Mount K2"],
                correct: 1,

                factText: "Kanchenjunga, the third-highest mountain in the world, is located in Sikkim. It holds deep religious significance for the local people and is considered the abode of gods."
            },
            {
                question: "What is the staple food of Sikkim?",
                options: ["Rice and pork", "Rice and vegetables", "Buckwheat and vegetables",
                    "Wheat and lentils"
                ],
                correct: 2,

                factText: "In Sikkim, buckwheat is commonly consumed, especially in the form of 'phagshapa' (a type of porridge) and in other traditional dishes. Rice and vegetables also form a key part of the diet."
            },
            {
                question: "Which lake in Sikkim is known for its religious significance and scenic beauty?",
                options: ["Khecheopalri Lake", "Dal Lake", "Chilika Lake", "Brahmaputra Lake"],
                correct: 0,

                factText: "Khecheopalri Lake in Sikkim is considered sacred by both Buddhists and Hindus. It is known for its clear waters and the belief that the lake never allows a leaf to float on its surface."
            }
        ],

        telangana: [{
                question: "Which classical dance form originates from Telangana?",
                options: ["Kathak", "Kuchipudi", "Bharatanatyam", "Perini"],
                correct: 3,

                factText: "Perini is a classical dance form from Telangana, known for its vigorous movements and energetic performances. It was traditionally performed to invoke Lord Shiva before battles."
            },
            {
                question: "Which iconic monument in Hyderabad is a symbol of Telangana's rich history and culture?",
                options: ["Qutb Shahi Tombs", "Charminar", "Golconda Fort", "Mecca Masjid"],
                correct: 1,

                factText: "Charminar, built in 1591, is an iconic monument and mosque in Hyderabad. It is a symbol of the city's historical significance and cultural heritage, known for its stunning architecture."
            },
            {
                question: "Which is the staple food of Telangana, often served with rice?",
                options: ["Biryani", "Pesarattu", "Sambar", "Sannam"],
                correct: 0,

                factText: "Hyderabadi Biryani, a famous dish of Telangana, is made with fragrant basmati rice, meat (often mutton or chicken), and a blend of aromatic spices, often cooked in a slow-cooking process known as dum."
            },
            {
                question: "Which festival is widely celebrated in Telangana with grand processions and religious rituals?",
                options: ["Diwali", "Bathukamma", "Holi", "Makar Sankranti"],
                correct: 1,

                factText: "Bathukamma is a floral festival celebrated predominantly by the women of Telangana. It involves the creation of a flower stack, and women sing traditional songs while offering prayers to the goddess Gauri."
            },
            {
                question: "Which famous lake in Hyderabad is a popular tourist destination?",
                options: ["Kolleru Lake", "Chilika Lake", "Hussain Sagar Lake",
                    "Sardar Vallabhbhai Patel Lake"
                ],
                correct: 2,

                factText: "Hussain Sagar Lake is a man-made lake in Hyderabad, built in 1562. It is known for the large statue of Buddha situated in the middle of the lake and is a popular spot for boating and relaxation."
            }
        ],

        tripura: [{
                question: "Which classical dance form is associated with Tripura?",
                options: ["Bharatanatyam", "Kathak", "Sattriya", "Raas Leela"],
                correct: 3,

                factText: "Raas Leela is a traditional dance form from Tripura, showcasing the divine love of Radha and Krishna. It is a significant part of the cultural heritage of the state, performed during festivals and special occasions."
            },
            {
                question: "Which famous historical site in Tripura is a symbol of royal heritage?",
                options: ["Ujjayanta Palace", "Konark Sun Temple", "Qutb Minar", "Rani Ki Vav"],
                correct: 0,

                factText: "Ujjayanta Palace, located in Agartala, was the former royal residence of the Tripura kings. The palace is known for its grand architecture and beautiful surroundings, now serving as a museum."
            },
            {
                question: "Which famous festival is celebrated by the indigenous people of Tripura, especially the Tripuri tribe?",
                options: ["Baisakhi", "Durga Puja", "Kharchi Puja", "Diwali"],
                correct: 2,

                factText: "Kharchi Puja is an important festival of Tripura, celebrated by the Tripuri tribe. It is dedicated to the worship of the 14 deities of the state and is marked by grand celebrations, rituals, and feasts."
            },
            {
                question: "What is the staple food of the people of Tripura?",
                options: ["Rice and pork", "Maize and beans", "Wheat and vegetables", "Rice and fish"],
                correct: 0,

                factText: "Rice and pork are staple foods in Tripura, often served with vegetables and fish. Traditional dishes like 'Mui Borok' and 'Gudok' are popular in the state."
            },
            {
                question: "Which famous lake in Tripura is known for its scenic beauty and attracts tourists?",
                options: ["Dal Lake", "Rudrasagar Lake", "Kolleru Lake", "Chilika Lake"],
                correct: 1,

                factText: "Rudrasagar Lake, located near the Tripura Sundari Temple, is a serene and beautiful lake in Tripura. The lake offers scenic views and is surrounded by lush greenery, making it a popular tourist destination."
            }
        ],

        uttarakhand: [{
                question: "Which famous river, considered sacred, flows through Uttarakhand?",
                options: ["Yamuna", "Ganga", "Sarasvati", "Narmada"],
                correct: 1,

                factText: "The Ganga, or Ganges, flows through Uttarakhand and is considered one of the holiest rivers in Hinduism. The river originates from the Gangotri Glacier in the state and is a key pilgrimage site."
            },
            {
                question: "Which famous hill station in Uttarakhand is known for its scenic views of the Himalayas?",
                options: ["Nainital", "Mussoorie", "Almora", "Rishikesh"],
                correct: 1,

                factText: "Mussoorie, often referred to as the 'Queen of the Hills', is a popular hill station in Uttarakhand. Known for its beautiful landscapes, it offers panoramic views of the Himalayas and is a favored tourist destination."
            },
            {
                question: "Which traditional dance form is popular in Uttarakhand?",
                options: ["Kathak", "Garhwali dance", "Bharatanatyam", "Sattriya"],
                correct: 1,

                factText: "Garhwali dance is a traditional folk dance form from Uttarakhand. It is performed during festivals and community gatherings and showcases the vibrant cultural traditions of the Garhwali people."
            },
            {
                question: "Which famous temple in Uttarakhand is dedicated to Lord Kedarnath?",
                options: ["Badrinath Temple", "Kedarnath Temple", "Gangotri Temple", "Yamunotri Temple"],
                correct: 1,

                factText: "The Kedarnath Temple, dedicated to Lord Shiva, is one of the Char Dham pilgrimage sites in Uttarakhand. It is located at an altitude of 3,583 meters and is a major religious destination."
            },
            {
                question: "Which popular fruit, native to Uttarakhand, is known for its distinctive taste?",
                options: ["Mango", "Apple", "Kesar", "Litchi"],
                correct: 1,

                factText: "Uttarakhand is known for its apples, especially those grown in the hilly regions of the state. The cool climate of the state makes it ideal for apple cultivation."
            }
        ],

        chhattisgarh: [{
                question: "Which classical dance form is associated with Chhattisgarh?",
                options: ["Kuchipudi", "Bharatanatyam", "Pandwani", "Kathak"],
                correct: 2,

                factText: "Pandwani is a traditional folk dance from Chhattisgarh, primarily performed by women. The dance narrates stories from the Mahabharata, and it is known for its energetic and expressive style."
            },
            {
                question: "Which famous temple in Chhattisgarh is known for its rich history and religious significance?",
                options: ["Bastar Temple", "Bhoramdeo Temple", "Mahakali Temple", "Chhattisgarh Mata Temple"],
                correct: 1,

                factText: "Bhoramdeo Temple, also known as the 'Khajuraho of Chhattisgarh', is dedicated to Lord Shiva. It is famous for its beautiful architecture and intricate carvings that depict various aspects of life."
            },
            {
                question: "Which festival is widely celebrated in Chhattisgarh, especially by tribal communities?",
                options: ["Diwali", "Holi", "Pola", "Tihar"],
                correct: 2,

                factText: "Pola is a significant festival in Chhattisgarh, especially among the farmers and rural communities. It is dedicated to honoring bulls, which are crucial to agricultural activities."
            },
            {
                question: "Which is the famous handicraft of Chhattisgarh made from wood?",
                options: ["Channapatna toys", "Dokra art", "Kondapalli toys", "Madhubani paintings"],
                correct: 1,

                factText: "Dokra art is an ancient craft of Chhattisgarh, made using the lost wax technique. It involves creating intricate metal figures, idols, and decorative items, showcasing tribal artistry."
            },
            {
                question: "Which national park in Chhattisgarh is known for its rich biodiversity and wildlife?",
                options: ["Kanha National Park", "Sundarbans National Park", "Indravati National Park",
                    "Jim Corbett National Park"
                ],
                correct: 2,

                factText: "Indravati National Park, located in Chhattisgarh, is known for its rich flora and fauna, including tigers, leopards, and various bird species. It is a significant wildlife sanctuary in the state."
            }
        ],

        haryana: [{
                question: "Which traditional dance form is associated with Haryana?",
                options: ["Bharatanatyam", "Ghoomar", "Kathak", "Dhamal"],
                correct: 3,

                factText: "Dhamal is a traditional folk dance form from Haryana, typically performed during festive occasions like Holi and other celebrations. It involves energetic movements, with dancers often wearing traditional costumes."
            },
            {
                question: "Which famous historical site in Haryana is known for its architectural grandeur and ancient ruins?",
                options: ["Qutub Minar", "Brahma Sarovar", "Buddha Stupa", "Fatehpur Sikri"],
                correct: 1,

                factText: "Brahma Sarovar, located in Kurukshetra, is a revered historical and religious site. It is believed to be the place where Lord Brahma performed a Yagna and is an important pilgrimage site for Hindus."
            },
            {
                question: "Which popular sport is widely played and followed in Haryana?",
                options: ["Cricket", "Wrestling", "Football", "Badminton"],
                correct: 1,

                factText: "Wrestling (Kushti) is a traditional sport of Haryana, and the state has produced many renowned wrestlers who have represented India in national and international competitions."
            },
            {
                question: "Which festival is widely celebrated in Haryana to mark the harvest season?",
                options: ["Diwali", "Makar Sankranti", "Baisakhi", "Teej"],
                correct: 2,

                factText: "Baisakhi is a festival celebrated in Haryana to mark the harvest season. It is a joyous occasion with traditional dances, feasts, and rituals that celebrate the agricultural prosperity of the state."
            },
            {
                question: "Which famous temple in Haryana is dedicated to Lord Krishna?",
                options: ["Brahma Sarovar", "Shree Krishna Temple", "Srikrishna Janmasthan",
                    "Kurukshetra Temple"
                ],
                correct: 3,

                factText: "The Kurukshetra Temple in Haryana is dedicated to Lord Krishna and is an important religious and pilgrimage site. It is located in the region where the battle of Kurukshetra, as described in the Mahabharata, took place."
            }
        ],
        himachalPradesh: [{
                question: "Which traditional dance form is associated with Himachal Pradesh?",
                options: ["Bhangra", "Kullu Nati", "Ghoomar", "Lavani"],
                correct: 1,

                factText: "Kullu Nati is a traditional folk dance of Himachal Pradesh. It is performed during festivals like Kullu Dussehra and involves lively movements and vibrant costumes that represent the cultural heritage of the Kullu Valley."
            },
            {
                question: "Which popular hill station in Himachal Pradesh is known for its scenic beauty and tea gardens?",
                options: ["Manali", "Shimla", "Dharamshala", "Kullu"],
                correct: 1,

                factText: "Shimla, the capital of Himachal Pradesh, is known for its colonial architecture, scenic beauty, and pleasant weather. It is a popular tourist destination, especially for those seeking a peaceful retreat in the mountains."
            },
            {
                question: "Which famous temple in Himachal Pradesh is dedicated to the Hindu god, Lord Hidimba?",
                options: ["Kangra Devi Temple", "Baijnath Temple", "Hidimba Devi Temple", "Chintpurni Temple"],
                correct: 2,

                factText: "The Hidimba Devi Temple, located in Manali, is dedicated to Hidimba, the wife of Bhima from the Mahabharata. It is known for its unique wooden architecture and serene surroundings."
            },
            {
                question: "What is the staple food of Himachal Pradesh?",
                options: ["Pulao", "Rice and vegetables", "Dham", "Paratha"],
                correct: 2,

                factText: "Dham is a traditional cuisine of Himachal Pradesh, primarily served during festivals and special occasions. It consists of rice, lentils, and a variety of vegetables, cooked with ghee and spices."
            },
            {
                question: "Which is a famous wildlife sanctuary in Himachal Pradesh?",
                options: ["Jim Corbett National Park", "Great Himalayan National Park", "Kanha National Park",
                    "Sundarbans Wildlife Sanctuary"
                ],
                correct: 1,

                factText: "The Great Himalayan National Park, a UNESCO World Heritage Site, is located in Himachal Pradesh. It is known for its rich biodiversity, including several endangered species such as the snow leopard and the western tragopan."
            }
        ]


    };


    // Game variables
    let currentQuestion = 0;
    let score = 0;
    let timer;
    let timeLeft = 20;
    let quizEnded = false;
    let currentQuiz = [];
    let selectedState = "all";

    // Game elements
    const introScreen = document.getElementById('intro-screen');
    const quizContainer = document.getElementById('quiz-container');
    const resultsContainer = document.getElementById('results-container');
    const questionText = document.getElementById('question-text');
    const optionsContainer = document.getElementById('options-container');
    const progressBar = document.getElementById('progress');
    const scoreValue = document.getElementById('score-value');
    const timerValue = document.getElementById('timer-value');
    const factContainer = document.getElementById('fact-container');
    const factImage = document.getElementById('fact-image');
    const factText = document.getElementById('fact-text');
    const nextBtn = document.getElementById('next-btn');
    const finalScore = document.getElementById('final-score');
    const totalPoints = document.getElementById('total-points');
    const badgeContainer = document.getElementById('badge-container');
    const stateSelect = document.getElementById('state-select');

    // Add more states to the stateQuizzes object
    stateQuizzes.goa = [{
            question: "Which Portuguese-era church in Old Goa is a UNESCO World Heritage site?",
            options: ["Our Lady of the Immaculate Conception Church", "Basilica of Bom Jesus", "Se Cathedral",
                "Church of St. Francis of Assisi"
            ],
            correct: 1,

            factText: "The Basilica of Bom Jesus houses the mortal remains of St. Francis Xavier, which are displayed to the public every 10 years. The last exposition was in 2014."
        },
        {
            question: "Which famous Goan carnival takes place just before Lent?",
            options: ["Shigmo", "Bonderam", "Goa Carnival", "Sao Joao"],
            correct: 2,

            factText: "The Goa Carnival was introduced by the Portuguese and features colorful parades, floats, music, and the legendary figure of King Momo who presides over the festivities."
        },
        {
            question: "Which traditional Goan folk dance features dancers wearing brass ankle bells?",
            options: ["Fugdi", "Dhalo", "Kunbi", "Dekhnni"],
            correct: 0,

            factText: "Fugdi is performed by women in a circular formation. The dance begins slowly and gradually increases in tempo until the dancers are spinning rapidly."
        },
        {
            question: "Which spicy Goan curry uses vinegar and red chillies as main ingredients?",
            options: ["Cafreal", "Xacuti", "Vindaloo", "Sorpotel"],
            correct: 2,

            factText: "Vindaloo derives its name from the Portuguese dish 'Carne de Vinha d'Alhos' (meat marinated in wine and garlic). In Goa, vinegar replaced the wine."
        },
        {
            question: "Which medieval fort in North Goa overlooks the Mandovi River?",
            options: ["Chapora Fort", "Aguada Fort", "Cabo de Rama Fort", "Reis Magos Fort"],
            correct: 1,

            factText: "Fort Aguada was built in 1612 by the Portuguese. Its lighthouse, built in 1864, is the oldest of its kind in Asia. The fort was used as a prison until 1993."
        }
    ];

    stateQuizzes.gujarat = [{
            question: "Which traditional dance from Gujarat involves dancers striking sticks together?",
            options: ["Garba", "Dandiya Raas", "Tippani", "Padhar"],
            correct: 1,

            factText: "Dandiya Raas originated as a devotional dance to honor Goddess Durga. The colorful sticks represent the swords of the goddess in her battle against demon Mahishasura."
        },
        {
            question: "Which UNESCO World Heritage site in Gujarat is India's only Harappan city?",
            options: ["Lothal", "Dholavira", "Mohenjo-daro", "Kalibangan"],
            correct: 1,

            factText: "Dholavira features sophisticated water conservation systems with dams, reservoirs, and channels. The city had a unique signboard with Harappan script, one of the earliest examples of signage."
        },
        {
            question: "Which Gujarat monument is the world's tallest statue?",
            options: ["Gateway of India", "Statue of Unity", "Sabarmati Ashram", "Gir Lion Statue"],
            correct: 1,

            factText: "The Statue of Unity depicting Sardar Vallabhbhai Patel stands at 182 meters (597 feet), making it the tallest statue in the world. It uses 5,700 tonnes of structural steel and 18,500 tonnes of reinforced steel."
        },
        {
            question: "Which embroidery style from Kutch uses mirrors, beads, and colorful threadwork?",
            options: ["Phulkari", "Kantha", "Bandhani", "Rabari"],
            correct: 3,

            factText: "Rabari embroidery reflects the nomadic lifestyle of the Rabari tribe. The mirrors were originally used to reflect sunlight in the desert and ward off evil spirits."
        },
        {
            question: "Which sweet Gujarati snack is made from gram flour and jaggery?",
            options: ["Dhokla", "Fafda", "Mohanthal", "Khandvi"],
            correct: 2,

            factText: "Mohanthal is a traditional festive sweet often prepared during Diwali. The authentic recipe requires the gram flour to be roasted in ghee for a long time to achieve the perfect texture."
        }
    ];

    stateQuizzes.punjab = [{
            question: "Which vibrant folk dance of Punjab is performed during the harvest festival?",
            options: ["Giddha", "Bhangra", "Jhumar", "Sammi"],
            correct: 1,

            factText: "Bhangra originated as a folk dance celebrating the harvesting of crops. The dance movements mimic actions like sowing, harvesting, and winnowing."
        },
        {
            question: "Which historical site in Punjab was the site of the tragic Jallianwala Bagh massacre?",
            options: ["Amritsar", "Ludhiana", "Chandigarh", "Patiala"],
            correct: 0,

            factText: "The Jallianwala Bagh massacre took place on April 13, 1919, when British troops opened fire on a peaceful gathering, killing hundreds. The bullet marks can still be seen on the walls."
        },
        {
            question: "Which traditional Punjabi implement is used to churn lassi?",
            options: ["Kadhai", "Madhani", "Chakki", "Tawa"],
            correct: 1,

            factText: "A madhani (wooden churner) is traditionally used to make lassi by vigorously churning yogurt with water. The process creates a frothy, refreshing drink."
        },
        {
            question: "Which traditional Punjabi headgear is tied in a distinctive style and is an important religious symbol?",
            options: ["Pagri", "Patka", "Topi", "Safa"],
            correct: 0,

            factText: "The Pagri (turban) can be up to 6 meters long. There are numerous styles of tying the turban, each with its own name, significance, and regional variation."
        },
        {
            question: "Which famous Punjabi poet wrote 'Heer Ranjha', one of the most popular folk tales of Punjab?",
            options: ["Bulleh Shah", "Waris Shah", "Shah Hussain", "Sultan Bahu"],
            correct: 1,

            factText: "Waris Shah's version of 'Heer Ranjha' written in 1766 is considered the definitive version of this classic love story. It consists of 630 stanzas and more than 4,000 verses."
        }
    ];

    stateQuizzes.tamil = [{
            question: "Which ancient language is the official language of Tamil Nadu?",
            options: ["Sanskrit", "Tamil", "Telugu", "Malayalam"],
            correct: 1,

            factText: "Tamil is one of the longest-surviving classical languages in the world, with literature dating back to 300 BCE. It's the only ancient language that has survived to the modern world as a living language."
        },
        {
            question: "Which UNESCO World Heritage site in Tamil Nadu features magnificent rock-cut temples?",
            options: ["Brihadeeswara Temple", "Meenakshi Temple", "Mahabalipuram", "Rameshwaram Temple"],
            correct: 2,

            factText: "Mahabalipuram (Mamallapuram) features the famous Shore Temple which has stood against the sea's erosion for 1,400 years. The 'Descent of the Ganges' is a massive open-air rock relief."
        },
        {
            question: "Which Tamil harvest festival is celebrated in mid-January?",
            options: ["Onam", "Bihu", "Pongal", "Baisakhi"],
            correct: 2,

            factText: "Pongal is a four-day harvest festival. The name comes from the Tamil word meaning 'to boil over' or 'overflow', symbolizing abundance and prosperity."
        },
        {
            question: "Which traditional Tamil martial art is one of the oldest in the world?",
            options: ["Silambam", "Kalaripayattu", "Gatka", "Thang-Ta"],
            correct: 0,

            factText: "Silambam uses a bamboo staff as the main weapon and dates back to the 2nd century BCE. The fluid movements inspired many elements in Bharatanatyam dance."
        },
        {
            question: "Which famous style of bronze sculptures flourished during the Chola dynasty in Tamil Nadu?",
            options: ["Pallava bronzes", "Chola bronzes", "Pandya bronzes", "Vijayanagara bronzes"],
            correct: 1,

            factText: "Chola bronzes, especially the Nataraja (dancing Shiva) figures, are renowned for their elegance and technical perfection. They were created using the lost-wax casting method."
        }
    ];

    stateQuizzes.uttar = [{
            question: "Which city in Uttar Pradesh is known as the 'City of Nawabs'?",
            options: ["Kanpur", "Varanasi", "Lucknow", "Agra"],
            correct: 2,

            factText: "Lucknow is famous for its Nawabi era cultural heritage, exquisite cuisine like Tunday Kababs, and intricate Chikan embroidery. The city's polite speech is renowned as 'Pehle Aap' culture."
        },
        {
            question: "Which ancient city in Uttar Pradesh is considered one of the oldest continuously inhabited cities in the world?",
            options: ["Mathura", "Ayodhya", "Varanasi", "Prayagraj"],
            correct: 2,

            factText: "Varanasi (Kashi) is believed to be over 3,000 years old and is mentioned in ancient texts. Its ghats along the Ganges River are famous for spiritual rituals and the evening Ganga Aarti."
        },
        {
            question: "Which classical dance form originated in the temples of Uttar Pradesh?",
            options: ["Kathak", "Bharatanatyam", "Kuchipudi", "Odissi"],
            correct: 0,

            factText: "Kathak evolved from the tradition of storytellers (Kathakars) who used to recite mythological tales with music and dance. It's known for its intricate footwork and pirouettes (chakkars)."
        },
        {
            question: "Which sweet dish from Mathura is made from milk and is shaped like a peda?",
            options: ["Imarti", "Petha", "Jalebi", "Mathura Peda"],
            correct: 3,

            factText: "Mathura Peda is a specialty of Lord Krishna's birthplace. It's made from khoya (reduced milk) and is offered as prasad in temples."
        },
        {
            question: "Which embroidery style from Lucknow features white thread on fine cotton or muslin?",
            options: ["Zardozi", "Chikankari", "Phulkari", "Gota Patti"],
            correct: 1,

            factText: "Chikankari involves 36 different stitching techniques. It was popularized during the Mughal era and takes months to complete a single garment when done traditionally."
        }
    ];

    stateQuizzes.west = [{
            question: "Which festival in West Bengal involves immersion of Goddess Durga idols in water?",
            options: ["Kali Puja", "Saraswati Puja", "Durga Puja", "Jagannath Rath Yatra"],
            correct: 2,

            factText: "Durga Puja culminates with Vijaya Dashami, when elaborate idols are carried in procession and immersed in water bodies. UNESCO has recognized Durga Puja as an Intangible Cultural Heritage of Humanity."
        },
        {
            question: "Which traditional Bengali sweet is made from cottage cheese and is shaped like a small cylinder?",
            options: ["Rasgulla", "Sandesh", "Chamcham", "Pantua"],
            correct: 0,

            factText: "Rasgulla originated in West Bengal and is made by cooking cheese balls in sugar syrup. In 2017, West Bengal received a Geographical Indication tag for 'Banglar Rosogolla'."
        },
        {
            question: "Which traditional Bengali painting style uses natural colors and depicts rural life?",
            options: ["Kalighat Painting", "Madhubani", "Pattachitra", "Warli"],
            correct: 0,

            factText: "Kalighat paintings originated near the Kalighat Kali Temple in the 19th century. They were among the first Indian art forms to use satire and comment on social issues."
        },
        {
            question: "Which distinctive red-bordered white saree is traditionally worn by Bengali women?",
            options: ["Tant", "Baluchari", "Jamdani", "Lal Paar"],
            correct: 3,

            factText: "The white saree with red border (Lal Paar) symbolizes purity and fertility. It's particularly associated with married women and is worn during important ceremonies."
        },
        {
            question: "Which traditional folk dance of West Bengal involves dancing with bamboo poles?",
            options: ["Chhau", "Gambhira", "Jhumur", "Kathi"],
            correct: 3,

            factText: "Kathi dance involves skillful manipulation of bamboo poles while performing acrobatic movements. It originated among the Kathi community and celebrates their warrior tradition."
        }
    ];

    // Start game function
    function startGame() {
        introScreen.style.display = 'none';
        quizContainer.style.display = 'block';
        resultsContainer.style.display = 'none';

        selectedState = stateSelect.value;

        // Load appropriate quiz based on selection
        if (selectedState === "all") {
            currentQuiz = allIndiaQuiz;
        } else {
            currentQuiz = stateQuizzes[selectedState];
        }

        currentQuestion = 0;
        score = 0;
        quizEnded = false;

        loadQuestion();
        updateScore();
        updateProgressBar();
    }

    // Load question function
    function loadQuestion() {
        if (currentQuestion >= currentQuiz.length) {
            endQuiz();
            return;
        }

        // Reset elements
        factContainer.style.display = 'none';
        nextBtn.style.display = 'none';

        // Clear previous options
        optionsContainer.innerHTML = '';

        // Load current question
        const currentQuizData = currentQuiz[currentQuestion];
        questionText.textContent = currentQuizData.question;

        // Create option buttons
        currentQuizData.options.forEach((option, index) => {
            const optionElement = document.createElement('div');
            optionElement.classList.add('option');
            optionElement.textContent = option;
            optionElement.onclick = () => selectOption(index);
            optionsContainer.appendChild(optionElement);
        });

        // Reset and start timer
        timeLeft = 20;
        timerValue.textContent = timeLeft;
        clearInterval(timer);
        timer = setInterval(updateTimer, 1000);
    }

    // Update timer function
    function updateTimer() {
        timeLeft--;
        timerValue.textContent = timeLeft;

        if (timeLeft <= 0) {
            clearInterval(timer);
            handleTimerEnd();
        }
    }

    // Handle timer end
    function handleTimerEnd() {
        // Disable all options
        const options = optionsContainer.querySelectorAll('.option');
        options.forEach(option => {
            option.style.pointerEvents = 'none';
        });

        // Highlight correct answer
        options[currentQuiz[currentQuestion].correct].classList.add('correct');

        // Show next button
        nextBtn.style.display = 'block';
    }

    // Select option function
    function selectOption(selectedIndex) {
        clearInterval(timer);

        const options = optionsContainer.querySelectorAll('.option');
        const correctIndex = currentQuiz[currentQuestion].correct;

        // Disable all options
        options.forEach(option => {
            option.style.pointerEvents = 'none';
        });

        // Mark selected option and correct option
        if (selectedIndex === correctIndex) {
            options[selectedIndex].classList.add('correct');
            increaseScore();
            showFact();
        } else {
            options[selectedIndex].classList.add('incorrect');
            options[correctIndex].classList.add('correct');
        }

        // Show next button
        nextBtn.style.display = 'block';
    }

    // Increase score
    function increaseScore() {
        score += 10;
        updateScore();
    }

    // Update score display
    function updateScore() {
        scoreValue.textContent = score;
    }

    // Show fact function
    function showFact() {
        factImage.src = currentQuiz[currentQuestion].factImage;
        factText.textContent = currentQuiz[currentQuestion].factText;
        factContainer.style.display = 'block';
    }

    // Next question function
    function nextQuestion() {
        currentQuestion++;
        updateProgressBar();
        loadQuestion();
    }

    // Update progress bar
    function updateProgressBar() {
        const progressPercentage = (currentQuestion / currentQuiz.length) * 100;
        progressBar.style.width = progressPercentage + '%';
    }

    // End quiz function
    function endQuiz() {
        quizContainer.style.display = 'none';
        resultsContainer.style.display = 'block';
        finalScore.textContent = score;
        totalPoints.textContent = currentQuiz.length * 10;

        // Create badges based on score
        createBadges();
    }

    // Create badges function
    function createBadges() {
        badgeContainer.innerHTML = '';

        // Calculate percentage score
        const percentage = (score / (currentQuiz.length * 10)) * 100;

        if (percentage >= 80) {
            addBadge('🏆', 'Heritage Expert');
        } else if (percentage >= 60) {
            addBadge('🥈', 'Culture Enthusiast');
        } else if (percentage >= 40) {
            addBadge('🥉', 'Cultural Explorer');
        } else {
            addBadge('🌍', 'Heritage Novice');
        }

        // Add special badges
        if (percentage === 100) {
            addBadge('⭐', 'Perfect Score!');
        }

        // Add state-specific badges
        if (selectedState !== "all") {
            let stateBadge = '🇮🇳';
            let stateTitle = "India Expert";

            switch (selectedState) {
                case "andhra":
                    stateBadge = '🏮';
                    stateTitle = "Andhra Pradesh Expert";
                    break;
                case "arunachal":
                    stateBadge = '🏔️';
                    stateTitle = "Arunachal Pradesh Expert";
                    break;
                case "assam":
                    stateBadge = '🍵';
                    stateTitle = "Assam Expert";
                    break;
                case "bihar":
                    stateBadge = '🛕';
                    stateTitle = "Bihar Expert";
                    break;
                case "goa":
                    stateBadge = '🏖️';
                    stateTitle = "Goa Expert";
                    break;
                case "gujarat":
                    stateBadge = '💃';
                    stateTitle = "Gujarat Expert";
                    break;
                case "punjab":
                    stateBadge = '🌾';
                    stateTitle = "Punjab Expert";
                    break;
                case "tamil":
                    stateBadge = '🎭';
                    stateTitle = "Tamil Nadu Expert";
                    break;
                case "uttar":
                    stateBadge = '🕌';
                    stateTitle = "Uttar Pradesh Expert";
                    break;
                case "west":
                    stateBadge = '🎨';
                    stateTitle = "West Bengal Expert";
                    break;
                default:
                    break;
            }

            if (percentage >= 70) {
                addBadge(stateBadge, stateTitle);
            }
        }
    }

    // Add badge function
    function addBadge(icon, title) {
        const badgeElement = document.createElement('div');
        badgeElement.classList.add('badge');
        badgeElement.title = title;

        const iconElement = document.createElement('span');
        iconElement.classList.add('badge-icon');
        iconElement.textContent = icon;

        badgeElement.appendChild(iconElement);
        badgeContainer.appendChild(badgeElement);
    }

    // Restart game function
    function restartGame() {
        startGame();
    }

    // Go to home function
    function goToHome() {
        introScreen.style.display = 'block';
        quizContainer.style.display = 'none';
        resultsContainer.style.display = 'none';
    }

    // Event listeners
    nextBtn.addEventListener('click', nextQuestion);
    </script>
</body>

</html>