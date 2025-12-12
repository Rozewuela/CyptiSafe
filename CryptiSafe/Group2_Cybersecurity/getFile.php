<?php
// Database credentials
$servername = "localhost";
$username = "root";        // default for localhost
$password = "root";
$dbname = "cryptisafe"; // database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get POST data
$email = $_POST['email'];
$fullName = $_POST['full_name'];
$course = $_POST['course'];

// Basic validations
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !str_ends_with($email, "@my.cspc.edu.ph")) {
    echo "Invalid email address.";
    exit;
}

// Ensure at least one name part is in the email; for example Regalario, therefore jeregalario
$nameParts = explode(" ", strtolower($fullName));
$nameMatch = false;
foreach ($nameParts as $part) {
    if (strpos($email, $part) !== false) {
        $nameMatch = true;
        break;
    }
}

if (!$nameMatch) {
    echo "Name does not match email handle.";
    exit;
}

// Save to DB
$stmt = $conn->prepare("INSERT INTO downloads (email, full_name, course) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $email, $fullName, $course);

if ($stmt->execute()) {
    // Auto-download Google Drive file (direct link version)
    $fileUrl = "https://drive.google.com/uc?export=download&id=1iUOgEhNJKUaEERoa8GveB0oFY73j8eap";
    header("Location: $fileUrl");
    exit;
} else {
    echo "Error: " . $stmt->error;
}

$conn->close();
?>
