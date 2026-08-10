<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heritage Hub Chatbot</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #FF6F00;
            --primary-light: #FFA040;
            --primary-dark: #C43E00;
            --secondary: #2979FF;
            --background: #F5F5F5;
            --surface: #FFFFFF;
            --text: #212121;
            --text-light: #757575;
            --accent: #00BCD4;
            --success: #4CAF50;
            --error: #F44336;
            --border-radius: 16px;
            --shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--background);
            color: var(--text);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 900px;
            display: flex;
            height: 80vh;
            background: var(--surface);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, var(--primary-dark) 0%, var(--primary) 100%);
            color: white;
            padding: 20px;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }

        .sidebar-header img {
            width: 40px;
            height: 40px;
            margin-right: 10px;
            border-radius: 50%;
            object-fit: cover;
        }

        .sidebar-header h2 {
            font-size: 1.2rem;
            font-weight: 600;
        }

        .sidebar-menu {
            flex-grow: 1;
        }

        .sidebar-menu h3 {
            font-size: 0.9rem;
            margin-bottom: 15px;
            opacity: 0.8;
            font-weight: 500;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            border-radius: 12px;
            margin-bottom: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .menu-item.active {
            background: rgba(255, 255, 255, 0.2);
        }

        .menu-item i {
            margin-right: 12px;
            font-size: 1.1rem;
        }

        .menu-item span {
            font-size: 0.95rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .user-info img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 10px;
        }

        .user-info-text {
            flex-grow: 1;
        }

        .user-info-text h4 {
            font-size: 0.9rem;
            margin-bottom: 2px;
        }

        .user-info-text p {
            font-size: 0.75rem;
            opacity: 0.7;
        }

        .user-info i {
            font-size: 1.2rem;
            opacity: 0.7;
            cursor: pointer;
        }

        .chat-area {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .chat-header {
            padding: 20px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            background-color: var(--surface);
            position: relative;
            z-index: 2;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .chat-header img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 15px;
        }

        .chat-header-info h3 {
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .chat-header-info p {
            font-size: 0.8rem;
            color: var(--text-light);
        }

        .chat-messages {
            flex-grow: 1;
            padding: 20px;
            overflow-y: auto;
            background-color: #f9f9f9;
        }

        .message {
            display: flex;
            margin-bottom: 20px;
        }

        .message.user {
            justify-content: flex-end;
        }

        .message-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            margin-right: 12px;
            align-self: flex-start;
        }

        .message.user .message-avatar {
            order: 2;
            margin-right: 0;
            margin-left: 12px;
        }

        .message-content {
            max-width: 70%;
        }

        .message-bubble {
            padding: 12px 16px;
            border-radius: 18px;
            font-size: 0.95rem;
            line-height: 1.4;
            position: relative;
        }

        .message.bot .message-bubble {
            background-color: #FFF;
            color: var(--text);
            border-bottom-left-radius: 6px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .message.user .message-bubble {
            background-color: var(--primary);
            color: white;
            border-bottom-right-radius: 6px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .message-image {
            max-width: 100%;
            border-radius: 12px;
            margin-top: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .message-time {
            font-size: 0.7rem;
            color: var(--text-light);
            margin-top: 6px;
            display: block;
        }

        .message.user .message-time {
            text-align: right;
        }

        .chat-footer {
            padding: 15px 20px;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            background-color: var(--surface);
            display: flex;
            align-items: center;
        }

        .chat-input-container {
            flex-grow: 1;
            background-color: var(--background);
            border-radius: 24px;
            display: flex;
            align-items: center;
            padding: 8px 15px;
            margin-right: 10px;
        }

        .chat-input {
            flex-grow: 1;
            border: none;
            background: transparent;
            padding: 8px 5px;
            font-size: 0.95rem;
            outline: none;
        }

        .chat-footer button {
            background-color: var(--primary);
            color: white;
            border: none;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .chat-footer button:hover {
            background-color: var(--primary-dark);
        }

        .chat-action-buttons {
            display: flex;
            align-items: center;
        }

        .chat-action-buttons button {
            background: transparent;
            color: var(--text-light);
            margin-right: 15px;
            width: auto;
            height: auto;
        }

        .chat-action-buttons button:hover {
            color: var(--primary);
            background: transparent;
        }

        .typing-indicator {
            display: flex;
            padding: 6px 0;
        }

        .typing-indicator span {
            height: 8px;
            width: 8px;
            background-color: var(--text-light);
            border-radius: 50%;
            display: inline-block;
            margin-right: 5px;
            animation: typingAnimation 1.5s infinite ease-in-out;
        }

        .typing-indicator span:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-indicator span:nth-child(3) {
            animation-delay: 0.4s;
            margin-right: 0;
        }

        .quick-replies {
            display: flex;
            flex-wrap: wrap;
            margin-top: 12px;
            gap: 8px;
        }

        .quick-reply {
            background-color: rgba(255, 111, 0, 0.1);
            color: var(--primary);
            border: 1px solid var(--primary-light);
            border-radius: 16px;
            padding: 6px 12px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .quick-reply:hover {
            background-color: var(--primary-light);
            color: white;
        }

        @keyframes typingAnimation {
            0% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
            100% { transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                height: 90vh;
            }

            .sidebar {
                width: 100%;
                height: auto;
                padding: 15px;
                flex-direction: row;
            }

            .sidebar-header, .sidebar-menu {
                display: none;
            }

            .user-info {
                width: 100%;
                border-top: none;
                justify-content: space-between;
            }

            .chat-messages {
                padding: 15px;
            }

            .message-content {
                max-width: 85%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <div class="sidebar-header">
                <img src="chatbot icon.jpeg" alt="Heritage Hub Logo">
                <h2>Heritage Hub</h2>
            </div>
            <div class="sidebar-menu">
                <h3>DISCOVER</h3>
                <div class="menu-item active">
                    <i class="fas fa-comments"></i>
                    <span>Heritage Guide</span>
                </div>
                <div class="menu-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Attractions</span>
                </div>
                <div class="menu-item">
                    <i class="fas fa-utensils"></i>
                    <span>Cuisines</span>
                </div>
                <div class="menu-item">
                    <i class="fas fa-gamepad"></i>
                    <span>Traditional Attire</span>
                </div>
                <div class="menu-item">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Cultural Events</span>
                </div>
                <h3>SETTINGS</h3>
                <div class="menu-item">
                    <i class="fas fa-user"></i>
                    <span>Profile</span>
                </div>
                <div class="menu-item">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </div>
            </div>
            <div class="user-info">
                <img src="chatbot icon.jpeg" alt="User Avatar">
                <div class="user-info-text">
                    <h4>Rajesh Kumar</h4>
                    <p>Heritage Explorer</p>
                </div>
                <i class="fas fa-ellipsis-v"></i>
            </div>
        </div>
        <div class="chat-area">
            <div class="chat-header">
                <img src="/apchatbot icon.jpeg" alt="Heritage Guide Avatar">
                <div class="chat-header-info">
                    <h3>Heritage Guide</h3>
                    <p>Your personal guide to Indian heritage</p>
                </div>
            </div>
            <div class="chat-messages">
                <div class="message bot">
                    <img src="chatbot icon.jpeg" alt="Bot Avatar" class="message-avatar">
                    <div class="message-content">
                        <div class="message-bubble">
                            Welcome to Heritage Hub! I'm your guide to India's rich cultural heritage. Ask me about historical sites, traditional cuisines, games, or upcoming cultural events!
                        </div>
                        <div class="quick-replies">
                            <div class="quick-reply">Popular Attractions</div>
                            <div class="quick-reply">Traditional Cuisines</div>
                            <div class="quick-reply">Cultural Events</div>
                            <div class="quick-reply">Traditional Attire</div>
                        </div>
                        <span class="message-time">11:32 AM</span>
                    </div>
                </div>
                
                <div class="message user">
                    <div class="message-content">
                        <div class="message-bubble">
                            Tell me about the Taj Mahal
                        </div>
                        <span class="message-time">11:33 AM</span>
                    </div>
                    <img src="chatbot icon.jpeg" alt="User Avatar" class="message-avatar">
                </div>
                
                <div class="message bot">
                    <img src="chatbot icon.jpeg" alt="Bot Avatar" class="message-avatar">
                    <div class="message-content">
                        <div class="message-bubble">
                            The Taj Mahal is a magnificent white marble mausoleum located in Agra, Uttar Pradesh. It was built by Emperor Shah Jahan in memory of his beloved wife Mumtaz Mahal. Construction began in 1632 and was completed in 1653.
                            
                            This UNESCO World Heritage site is considered the finest example of Mughal architecture and is known worldwide as a symbol of eternal love.
                        </div>
                        <img src="/api/placeholder/400/250" alt="Taj Mahal" class="message-image">
                        <div class="quick-replies">
                            <div class="quick-reply">Visit Information</div>
                            <div class="quick-reply">Historical Facts</div>
                            <div class="quick-reply">Nearby Attractions</div>
                        </div>
                        <span class="message-time">11:34 AM</span>
                    </div>
                </div>
                
                <div class="message user">
                    <div class="message-content">
                        <div class="message-bubble">
                            What traditional games are popular in India?
                        </div>
                        <span class="message-time">11:36 AM</span>
                    </div>
                    <img src="chatbot icon.jpeg" alt="User Avatar" class="message-avatar">
                </div>
                
                <div class="message bot">
                    <img src="chatbot icon.jpeg" alt="Bot Avatar" class="message-avatar">
                    <div class="message-content">
                        <div class="message-bubble">
                            India has a rich heritage of traditional games that have been played for centuries! Here are some popular ones:
                        </div>
                        <div class="typing-indicator">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="chat-footer">
                <div class="chat-input-container">
                    <div class="chat-action-buttons">
                        <button><i class="fas fa-paperclip"></i></button>
                        <button><i class="fas fa-image"></i></button>
                    </div>
                    <input type="text" class="chat-input" placeholder="Type your message...">
                </div>
                <button>
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>

    <script>
        // Sample chatbot functionality
        document.addEventListener('DOMContentLoaded', function() {
            const chatMessages = document.querySelector('.chat-messages');
            const chatInput = document.querySelector('.chat-input');
            const sendButton = document.querySelector('.chat-footer button');
            const quickReplies = document.querySelectorAll('.quick-reply');
            
            // Heritage data
            const heritageData = {
                attractions: [
                    {name: 'Taj Mahal', image: '/api/placeholder/400/250', description: 'Symbol of eternal love built by Emperor Shah Jahan in Agra, Uttar Pradesh.'},
                    {name: 'Golden Temple', image: '/api/placeholder/400/250', description: 'Sacred Sikh shrine also known as Sri Harmandir Sahib in Amritsar, Punjab.'},
                    {name: 'Hampi Ruins', image: '/api/placeholder/400/250', description: 'Ancient Vijayanagara Empire ruins and UNESCO World Heritage site in Karnataka.'}
                ],
                games: [
                    {name: 'Kabaddi', image: '/api/placeholder/400/250', description: 'A contact sport requiring both physical strength and strategic thinking.'},
                    {name: 'Gilli Danda', image: '/api/placeholder/400/250', description: 'Similar to cricket and baseball, played with a stick and wooden peg.'},
                    {name: 'Kho Kho', image: '/api/placeholder/400/250', description: 'One of India\'s oldest tag games requiring speed, agility and teamwork.'}
                ],
                cuisines: [
                    {name: 'Hyderabadi Biryani', image: '/api/placeholder/400/250', description: 'A fragrant rice dish cooked with aromatic spices and tender meat.'},
                    {name: 'Gujarati Thali', image: '/api/placeholder/400/250', description: 'A complete meal featuring sweet, salty, and spicy flavors in perfect harmony.'},
                    {name: 'Masala Dosa', image: '/api/placeholder/400/250', description: 'Crispy fermented rice crepe filled with spiced potato filling.'}
                ],
                events: [
                    {name: 'Kathakali Dance Festival', image: '/api/placeholder/400/250', description: 'Experience the ancient art form of Kathakali in Kerala.'},
                    {name: 'Ratha Yatra Festival', image: '/api/placeholder/400/250', description: 'The famous chariot festival dedicated to Lord Jagannath in Puri, Odisha.'},
                    {name: 'Hemis Festival', image: '/api/placeholder/400/250', description: 'Celebrating the birth of Guru Padmasambhava with colorful masked dances in Ladakh.'}
                ]
            };
            
            // Function to add message to chat
            function addMessage(message, isUser = false, image = null, quickReplies = []) {
                const messageDiv = document.createElement('div');
                messageDiv.className = `message ${isUser ? 'user' : 'bot'}`;
                
                const avatar = document.createElement('img');
                avatar.src = 'chatbot icon.jpeg';
                avatar.alt = isUser ? 'User Avatar' : 'Bot Avatar';
                avatar.className = 'message-avatar';
                
                const messageContent = document.createElement('div');
                messageContent.className = 'message-content';
                
                const messageBubble = document.createElement('div');
                messageBubble.className = 'message-bubble';
                messageBubble.textContent = message;
                
                messageContent.appendChild(messageBubble);
                
                // Add image if provided
                if (image) {
                    const messageImage = document.createElement('img');
                    messageImage.src = image;
                    messageImage.alt = 'Heritage Image';
                    messageImage.className = 'message-image';
                    messageContent.appendChild(messageImage);
                }
                
                // Add quick replies if provided
                if (quickReplies.length > 0) {
                    const quickRepliesDiv = document.createElement('div');
                    quickRepliesDiv.className = 'quick-replies';
                    
                    quickReplies.forEach(reply => {
                        const quickReply = document.createElement('div');
                        quickReply.className = 'quick-reply';
                        quickReply.textContent = reply;
                        quickReply.addEventListener('click', () => {
                            addMessage(reply, true);
                            setTimeout(() => {
                                respondToMessage(reply);
                            }, 1000);
                        });
                        quickRepliesDiv.appendChild(quickReply);
                    });
                    
                    messageContent.appendChild(quickRepliesDiv);
                }
                
                const messageTime = document.createElement('span');
                messageTime.className = 'message-time';
                messageTime.textContent = new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                messageContent.appendChild(messageTime);
                
                // Add elements to message div based on user/bot
                if (isUser) {
                    messageDiv.appendChild(messageContent);
                    messageDiv.appendChild(avatar);
                } else {
                    messageDiv.appendChild(avatar);
                    messageDiv.appendChild(messageContent);
                }
                
                // Remove typing indicator if exists
                const typingIndicator = document.querySelector('.typing-indicator');
                if (typingIndicator) {
                    typingIndicator.parentElement.parentElement.remove();
                }
                
                chatMessages.appendChild(messageDiv);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
            
            // Function to show typing indicator
            function showTypingIndicator() {
                const messageDiv = document.createElement('div');
                messageDiv.className = 'message bot';
                
                const avatar = document.createElement('img');
                avatar.src = 'chatbot icon.jpeg';
                avatar.alt = 'Bot Avatar';
                avatar.className = 'message-avatar';
                
                const messageContent = document.createElement('div');
                messageContent.className = 'message-content';
                
                const typingIndicator = document.createElement('div');
                typingIndicator.className = 'typing-indicator';
                
                for (let i = 0; i < 3; i++) {
                    const dot = document.createElement('span');
                    typingIndicator.appendChild(dot);
                }
                
                messageContent.appendChild(typingIndicator);
                
                messageDiv.appendChild(avatar);
                messageDiv.appendChild(messageContent);
                
                chatMessages.appendChild(messageDiv);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
            
            // Function to respond to user messages
            function respondToMessage(message) {
                showTypingIndicator();
                
                // Simulate delay for bot response
                setTimeout(() => {
                    const lowerMessage = message.toLowerCase();
                    
                    // Handle different types of queries
                    if (lowerMessage.includes('taj mahal') || lowerMessage.includes('historical facts')) {
                        addMessage('The Taj Mahal is a magnificent white marble mausoleum located in Agra, Uttar Pradesh. It was built by Emperor Shah Jahan in memory of his beloved wife Mumtaz Mahal. Construction began in 1632 and was completed in 1653.\n\nThis UNESCO World Heritage site is considered the finest example of Mughal architecture and is known worldwide as a symbol of eternal love.', 
                            false, 
                            '/api/placeholder/400/250',
                            ['Visit Information', 'Historical Facts', 'Nearby Attractions']);
                    } 
                    else if (lowerMessage.includes('visit information')) {
                        addMessage('The Taj Mahal is open daily from 6:00 AM to 7:00 PM, except Fridays. Entry fees are ₹1,100 for foreign tourists and ₹50 for Indian nationals. The best time to visit is during sunrise or sunset for the most spectacular views. Night viewing is available on full moon nights and two days before and after.', 
                            false,
                            null, 
                            ['Book Tickets', 'Guided Tours', 'Best Photo Spots']);
                    }
                    else if (lowerMessage.includes('nearby attractions')) {
                        addMessage('There are several fascinating attractions near the Taj Mahal:\n\n1. Agra Fort - A UNESCO World Heritage site just 2.5 km away\n2. Fatehpur Sikri - The abandoned city built by Emperor Akbar\n3. Mehtab Bagh - Gardens offering a stunning view of the Taj Mahal\n4. Itimad-ud-Daulah (Baby Taj) - A beautiful marble tomb',
                            false,
                            '/api/placeholder/400/250',
                            ['Agra Fort', 'Fatehpur Sikri', 'Day Trip Ideas']);
                    }
                    else if (lowerMessage.includes('traditional games') || lowerMessage.includes('games')) {
                        addMessage('India has a rich heritage of traditional games that have been played for centuries! Here are some popular ones:\n\n1. Kabaddi - A contact sport requiring physical strength and strategy\n2. Gilli Danda - Similar to cricket and baseball\n3. Kho Kho - One of India\'s oldest tag games\n4. Pachisi - The ancient version of Ludo\n5. Pallanguzhi - A mathematical game played with seeds',
                            false,
                            '/api/placeholder/400/250',
                            ['Kabaddi', 'Gilli Danda', 'Kho Kho']);
                    }
                    else if (lowerMessage.includes('kabaddi')) {
                        addMessage('Kabaddi is one of India\'s most popular traditional sports! It\'s a contact team sport where raiders enter the opposing team\'s half while holding their breath and chanting "kabaddi-kabaddi" to tag as many defenders as possible and return to their own half. The Pro Kabaddi League has popularized this ancient game worldwide.',
                            false,
                            '/api/placeholder/400/250',
                            ['Kabaddi Rules', 'Famous Players', 'Pro Kabaddi League']);
                    }
                    else if (lowerMessage.includes('traditional cuisines') || lowerMessage.includes('cuisines')) {
                        addMessage('Indian cuisine is as diverse as its culture! Each region has its unique flavors and specialties. Some famous traditional dishes include:\n\n1. Hyderabadi Biryani - Fragrant rice with meat and spices\n2. Gujarati Thali - A complete meal with various dishes\n3. Masala Dosa - Crispy crepe with spiced potato filling\n4. Rogan Josh - Aromatic Kashmiri lamb curry\n5. Rasgulla - Sweet dumplings from Eastern India',
                            false, 
                            '/api/placeholder/400/250',
                            ['Regional Specialties', 'Street Foods', 'Cooking Techniques']);
                    }
                    else if (lowerMessage.includes('cultural events') || lowerMessage.includes('events')) {
                        addMessage('India hosts numerous vibrant cultural events throughout the year! Some notable ones include:\n\n1. Kathakali Dance Festival - Kerala\n2. Ratha Yatra Festival - Puri, Odisha\n3. Hemis Festival - Ladakh\n4. Pushkar Camel Fair - Rajasthan\n5. Hornbill Festival - Nagaland\n\nWould you like more details about any specific event?',
                            false,
                            '/api/placeholder/400/250',
                            ['Upcoming Events', 'Festival Calendar', 'Dance Festivals']);
                    }
                    else if (lowerMessage.includes('popular attractions') || lowerMessage.includes('attractions')) {
                        addMessage('India is home to countless magnificent attractions! Some must-visit places include:\n\n1. Taj Mahal - Agra, Uttar Pradesh\n2. Golden Temple - Amritsar, Punjab\n3. Hampi Ruins - Karnataka\n4. Khajuraho Temples - Madhya Pradesh\n5. Ajanta & Ellora Caves - Maharashtra\n\nWhich would you like to explore first?',
                            false,
                            '/api/placeholder/400/250',
                            ['Taj Mahal', 'Golden Temple', 'Hampi Ruins']);
                    }
                    else if (lowerMessage.includes('golden temple')) {
                        addMessage('The Golden Temple (Sri Harmandir Sahib) in Amritsar, Punjab is the holiest shrine in Sikhism. Its upper floors are covered in gold, giving it its iconic appearance. The temple sits in the middle of the Amrit Sarovar (Pool of Nectar), surrounded by a marble walkway. It\'s famous for its community kitchen (langar) that serves free meals to over 100,000 visitors daily regardless of religion, caste, or background.',
                            false,
                            '/api/placeholder/400/250',
                            ['Visit Information', 'Architecture', 'Sikh Heritage']);
                    }
                    else {
                        addMessage('I\'d be happy to tell you more about India\'s rich cultural heritage! Would you like to explore historical sites, traditional cuisines, attires, or upcoming cultural events?',
                            false,
                            null,
                            ['Popular Attractions', 'Traditional Cuisines', 'Cultural Events', 'Traditional Attire']);
                    }
                }, 1500);
            }
            
            // Event listener for send button
            sendButton.addEventListener('click', function() {
                if (chatInput.value.trim() !== '') {
                    addMessage(chatInput.value, true);
                    const userMessage = chatInput.value;
                    chatInput.value = '';
                    
                    setTimeout(() => {
                        respondToMessage(userMessage);
                    }, 1000);
                }
            });
            
            // Event listener for Enter key
            chatInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter' && chatInput.value.trim() !== '') {
                    addMessage(chatInput.value, true);
                    const userMessage = chatInput.value;
                    chatInput.value = '';
                    
                    setTimeout(() => {
                        respondToMessage(userMessage);
                    }, 1000);
                }
            });
            
            // Event listeners for quick replies
            quickReplies.forEach(reply => {
                reply.addEventListener('click', function() {
                    addMessage(this.textContent, true);
                    setTimeout(() => {
                        respondToMessage(this.textContent);
                    }, 1000);
                });
            });
            
            // Handle menu item clicks
            const menuItems = document.querySelectorAll('.menu-item');
            menuItems.forEach(item => {
                item.addEventListener('click', function() {
                    // Remove active class from all menu items
                    menuItems.forEach(mi => mi.classList.remove('active'));
                    // Add active class to clicked item
                    this.classList.add('active');
                    
                    const topic = this.querySelector('span').textContent;
                    if (!topic.includes('Profile') && !topic.includes('Settings')) {
                        setTimeout(() => {
                            respondToMessage(topic);
                        }, 500);
                    }
                });
            });
            
            // Complete the traditional games message that was typing
            setTimeout(() => {
                addMessage('India has a rich heritage of traditional games that have been played for centuries! Here are some popular ones:\n\n1. Kabaddi - A contact sport requiring physical strength and strategy\n2. Gilli Danda - Similar to cricket and baseball\n3. Kho Kho - One of India\'s oldest tag games\n4. Pachisi - The ancient version of Ludo\n5. Pallanguzhi - A mathematical game played with seeds',
                    false,
                    '/api/placeholder/400/250',
                    ['Kabaddi', 'Gilli Danda', 'Kho Kho']);
            }, 2000);
        });
    </script>
</body>
</html>