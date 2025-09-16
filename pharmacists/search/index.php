<?php
// Include the database connection file
include('../../db.php');
include("../header/index.php");

// Initialize variables
$search_result = "";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $search_term = $_POST["search_term"];

    // To prevent SQL injection, use prepared statements
    $stmt = $conn->prepare("SELECT * FROM pharmacist WHERE pharmacist_name LIKE ?");
    $search_param = "%" . $search_term . "%";
    $stmt->bind_param("s", $search_param);

    // Execute the statement
    $stmt->execute();

    // Get the result
    $result = $stmt->get_result();

    // Check if any results found
    if ($result->num_rows > 0) {
        // Fetch results into an associative array
        $search_result = $result->fetch_all(MYSQLI_ASSOC);
    } else {
        // No results found
        $search_result = "No matching pharmacists found.";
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
    <meta charset="UTF-8">
    <link href="../../style.css" rel="stylesheet" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacist Search</title>
</head>

<body>
    <h1>Pharmacist Search</h1>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <input type="text" name="search_term" placeholder="Enter pharmacist name" required>
        <input type="submit" value="Search">
    </form>

    <?php if ($search_result !== ""): ?>
        <h3>Search Results:</h3>
        <?php if (is_array($search_result)): ?>
            <table border="1">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Password</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($search_result as $row): ?>
                        <tr>
                            <td>
                                <?php echo $row['pharmacist_name']; ?>
                            </td>
                            <td>
                                <?php echo $row['username']; ?>
                            </td>
                            <td>
                                <?php echo $row['password']; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>
                <?php echo $search_result; ?>
            </p>
        <?php endif; ?>
    <?php endif; ?>
</body>
<?php
include("../../footer/index.php");
?>

</html>