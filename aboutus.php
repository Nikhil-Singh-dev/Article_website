<?php
// PHP Code - Backend Logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Database Connection
    $host = 'localhost';
    $db = 'info_db';
    $user = 'root';
    $password = '';

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Fetch data from database
        $stmt = $pdo->prepare("SELECT id, name FROM data_table");
        $stmt->execute();

        // Output JSON response
        $stories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        header('Content-Type: application/json');
        echo json_encode($stories);
        exit;
    } catch (PDOException $e) {
        echo json_encode(['error' => $e->getMessage()]);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Stories</title>
    <style>
    /* Body Styling */
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 0;
       
    }

    /* Heading Styling */
    h1 {
        text-align: center;
        margin-top: 50px;
        font-size: 36px;
        font-weight: bold;
        color: #fff;
        letter-spacing: 2px;
        text-transform: uppercase;
        text-shadow: 3px 3px 5px rgba(0, 0, 0, 0.4);
    }
    .main{
        background: linear-gradient(to right, #6a11cb, #2575fc); /* Gradient background for dynamic feel */
        color: #fff;
    }

    /* Search Bar Styling */
    .search-bar {
        text-align: center;
        margin-top: 30px;
       
    }

    input[type="text"] {
        width: 60%; /* Increase width for better visibility */
        padding: 15px;
        font-size: 18px;
        border-radius: 25px;
        border: 2px solid #fff;
        background-color: rgba(255, 255, 255, 0.7);
        color: #333;
        outline: none;
        transition: all 0.3s ease;
    }

    input[type="text"]:focus {
        border-color: #ff7e5f; /* Focus effect with pinkish color */
        background-color: rgba(255, 255, 255, 0.9);
        box-shadow: 0 0 15px rgba(255, 126, 95, 0.5);
    }

    /* Result Container Styling */
    .result {
        margin-top: 50px;
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
        padding: 0 10px;
    }

    /* Individual Result Item Styling */
    .result-item {
        background-color: #2575fc;
        margin: 10px;
        padding: 20px;
        border-radius: 15px;
        width: 350px; /* Fixed width for result boxes */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        text-align: center;
        opacity: 0;
        animation: fadeIn 0.6s forwards;
    }

    /* Hover Effect */
    .result-item:hover {
        transform: translateY(-10px); /* Lift the box on hover */
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    /* Adding Fade-In Animation */
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    /* Text Styling Inside Result Item */
    .result-item strong {
        font-size: 20px;
        font-weight: bold;
        color: #fff;
        /* display: block; */
        margin-bottom: 10px;
    }

    .result-item p {
        font-size: 18px;
        color: #555;
        margin-top: 5px;
    }

    /* Responsive Styling */
    @media (max-width: 768px) {
        input[type="text"] {
            width: 80%;
        }

        .result-item {
            width: 100%;
        }
    }
</style>

</head>
<body>
    <section class="main">
    <h1>Search Member</h1>
    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="Search by ID or Name" oninput="performSearch()">
    </div>
    <div id="result" class="result"></div>
    </section>
    <script>
    // JavaScript Code
    let stories = [];

    // Fetch stories from backend (same file or backend endpoint)
    fetch('', { // Blank URL means same file
        method: 'POST'
    })
    .then(response => response.json())
    .then(data => {
        stories = data; // Assign data to stories
    })
    .catch(error => console.error('Error fetching stories:', error));

    // Perform search
    function performSearch() {
        const input = document.getElementById("searchInput").value.toLowerCase();
        const resultDiv = document.getElementById("result");

        // Clear previous results
        resultDiv.innerHTML = "";

        // If there's no input, don't show anything, or you can choose to show all
        if (input === "") {
            resultDiv.innerHTML = "<p></p>";
            return; // No search term, so stop here
        }

        // Filter stories based on the search input
        const filteredStories = stories.filter(story =>
            story.id.toString().includes(input) || story.name.toLowerCase().includes(input)
        );

        // Show filtered results
        if (filteredStories.length > 0) {
            filteredStories.forEach(story => {
                const div = document.createElement("div");
                div.className = "result-item";
                div.innerHTML = `<strong>ID:</strong> ${story.id} <br>
                                 <strong>Name:</strong> ${story.name}`;
                resultDiv.appendChild(div);
            });
        } else {
            resultDiv.innerHTML = "<p>No results found</p>"; // Show "No results found" if no match
        }
    }
</script>
</body>
</html>
