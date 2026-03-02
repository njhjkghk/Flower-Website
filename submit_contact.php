<?php
// Database credentials
$servername = "localhost";
$username = "root";  // beddel haddii aad isticmaasho username kale
$password = "";      // beddel haddii password jira
$dbname = "flowerfusion";

// Connect to database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Qaado xogta foomka si ammaan ah
    $name = $conn->real_escape_string(trim($_POST['name']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $number = $conn->real_escape_string(trim($_POST['number']));
    $message = $conn->real_escape_string(trim($_POST['message']));

    // Validation fudud
    if (empty($name) || empty($email) || empty($number) || empty($message)) {
        echo "Fadlan buuxi dhammaan qaybaha foomka.";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Fadlan geli email sax ah.";
        exit;
    }

    // Insert data to database
    $sql = "INSERT INTO contacts (name, email, number, message) VALUES ('$name', '$email', '$number', '$message')";

    if ($conn->query($sql) === TRUE) {
        // Halkan waxa aan ku muujinaynaa fariin style leh, kadibna redirect
        echo "
        <style>
            body {
                background: #ffe6f0;
                font-family: Arial, sans-serif;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }
            .message-box {
                background: #fff;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 4px 8px rgba(0,0,0,0.1);
                text-align: center;
                max-width: 400px;
                color: #d6336c;
            }
            .message-box h2 {
                margin-bottom: 10px;
                font-size: 1.8rem;
            }
            .message-box p {
                font-size: 1rem;
                color: #444;
            }
        </style>
        <div class='message-box'>
            <h2>Success message</h2>
        </div>
        <script>
            setTimeout(function(){
                window.location.href = 'index.php';
            }, 1000);
        </script>
        ";
    } else {
        echo "Cilad ayaa dhacday: " . $conn->error;
    }
} else {
    echo "Fadlan isticmaal foomka si aad u soo dirto fariinta.";
}

$conn->close();
?>