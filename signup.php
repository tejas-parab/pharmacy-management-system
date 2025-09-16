<?php
// Include the database connection file
include('db.php');

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $pharmacist_name = $_POST["pharmacist_name"];

    // To prevent SQL injection, use prepared statements
    $stmt = $conn->prepare("INSERT INTO pharmacist (username, password, pharmacist_name) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $password, $pharmacist_name);

    // Execute the statement
    if ($stmt->execute()) {
        // Signup successful
        header("Location: login.php");
        exit(); // Ensure that no further code is executed after the redirection
    } else {
        // Signup failed
        echo "Error during signup. Please try again.";
    }

    // Close the statement
    $stmt->close();
}

// Close the connection (optional if you want to close it explicitly)
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" type="text/css" href="form.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup Page</title>
</head>

<body>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <h2>Signup</h2>
        <label for="username">Username:</label>
        <input type="text" name="username" required><br>

        <label for="password">Password:</label>
        <input type="password" name="password" required><br>

        <label for="pharmacist_name">Pharmacist Name:</label>
        <input type="text" name="pharmacist_name" required><br>

        <input type="submit" value="Signup">
    </form>
    <a href="login.php">Have an account? Login </a>
</body>

</html>
