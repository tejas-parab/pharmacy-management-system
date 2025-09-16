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
    $stmt = $conn->prepare("SELECT * FROM medicine WHERE medicine_name LIKE ?");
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
        $search_result = "No matching medicines found.";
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
    <title>Medicines Search</title>
</head>

<body>
    <h1>Medicines Search</h1>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <input type="text" name="search_term" placeholder="Enter medicine name" required>
        <input type="submit" value="Search">
    </form>

    <?php if ($search_result !== ""): ?>
        <h3>Search Results:</h3>
        <?php if (is_array($search_result)): ?>
            <table border="1">
                <thead>
                    <tr>
                        <th>Medicine ID</th>
                        <th>Name</th>
                        <th>Stock</th>
                        <th>Use</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($search_result as $row): ?>
                        <tr>
                            <td>
                                <?php echo $row['medicine_id']; ?>
                            </td>
                            <td>
                                <?php echo $row['medicine_name']; ?>
                            </td>
                            <td>
                                <?php echo $row['medicine_stock']; ?>
                            </td>
                            <td>
                                <?php echo $row['medicine_use']; ?>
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