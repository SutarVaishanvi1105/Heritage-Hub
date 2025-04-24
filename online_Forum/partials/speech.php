<?php
// header("Access-Control-Allow-Origin: *");
// header("Content-Type: application/json; charset=UTF-8");

include "db_connect.php";

// Get query parameter (e.g., category name)
$query = isset($_GET['query']) ? trim($_GET['query']) : "";

if ($query) {
    $sql = "SELECT * FROM categories WHERE category_name = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $query);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        echo json_encode([
            "name" => $row["category_name"],
            "description" => $row["category_description"],
            "image" => $row["category_image"]
        ]);
    } else {
        echo json_encode(["info" => "No information found."]);
    }

    $stmt->close();
} else {
    echo json_encode(["info" => "Invalid search query."]);
}

$conn->close();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voice Search & Read Aloud</title>
</head>
<body>

    <h2>Voice Search & Read Information</h2>

    <!-- 🎙️ Button to Start Voice Recognition -->
    <button id="voice-command">🎙️</button>

    <!-- 📝 Input Field to Display Recognized Text -->
    <input type="text" id="searchQuery" placeholder="Speak or type a topic...">
    
    <!-- 🔍 Button to Fetch & Speak Information -->
    <button id="submit">🔍</button>

    <!-- 📜 Display the Retrieved Information -->
    <p id="output"></p>

    <script>
        const synth = window.speechSynthesis;
        const searchInput = document.getElementById("searchQuery");
        const voiceCommandBtn = document.getElementById("voice-command");
        const submitBtn = document.getElementById("submit");
        const outputDiv = document.getElementById("output");

        // 🎙️ Speech Recognition Setup
        function startSpeechRecognition() {
            const recognition = new (window.SpeechRecognition || window.webkitSpeechRecognition)();
            recognition.lang = "en-US";

            recognition.onstart = () => {
                console.log("Listening...");
            };

            recognition.onresult = (event) => {
                const transcript = event.results[0][0].transcript;
                console.log("User said:", transcript);
                searchInput.value = transcript;
                fetchAndSpeakInfo(transcript);
            };

            recognition.onerror = (event) => {
                console.error("Error in recognition:", event.error);
            };

            recognition.start();
        }

        // 🌐 Fetch Data from PHP API
        async function fetchInformation(query) {
            try {
                const response = await fetch(`http://localhost/PHP_PRACTICE/online_Forum/api.php?query=${encodeURIComponent(query)}`);
                const data = await response.json();

                if (data.name) {
                    return `${data.name}: ${data.description}`;
                } else {
                    return "No information found.";
                }
            } catch (error) {
                console.error("Error fetching data:", error);
                return "Error fetching information.";
            }
        }

        // 🗣️ Speak the Text
        function speak(text) {
            if (synth.speaking) {
                console.warn("Already speaking...");
                return;
            }
            if (text !== "") {
                const utterance = new SpeechSynthesisUtterance(text);
                synth.speak(utterance);
            }
        }

        // 🔄 Fetch and Speak
        async function fetchAndSpeakInfo(topic) {
            const information = await fetchInformation(topic);
            outputDiv.textContent = information;
            speak(information);
        }

        // 🎙️ Listen on Button Click
        voiceCommandBtn.addEventListener("click", startSpeechRecognition);

        // 🔍 Fetch on Button Click
        submitBtn.addEventListener("click", () => {
            const query = searchInput.value.trim();
            if (query) {
                fetchAndSpeakInfo(query);
            } else {
                speak("Please enter a topic to search.");
            }
        });
    </script>

</body>
</html>