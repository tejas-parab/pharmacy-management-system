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
    $result = $conn->query("select *  from customer where customer_name like '$search_term%';");

    // Check if any results found
    if ($result == TRUE) {
        // Fetch results into an associative array
        $search_result = $result->fetch_all(MYSQLI_ASSOC);
    } else {
        // No results found
        $search_result = "No matching customers found.";
    }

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
    <title>Customer Search</title>
</head>

<body>
    <h1>Customer Search</h1>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <input type="text" name="search_term" placeholder="Search Customer Name" required>
        <input type="submit" value="Search">
    </form>

    <?php if ($search_result !== ""): ?>
        <h3>Search Results:</h3>
        <?php if (is_array($search_result)): ?>
            <table border="1">
                <thead>
                    <tr>
                        <th>Customer ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Gender</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($search_result as $row): ?>
                        <tr>
                            <td>
                                <?php echo $row['customer_id']; ?>
                            </td>
                            <td>
                                <?php echo $row['customer_name']; ?>
                            </td>
                            <td>
                                <?php echo $row['customer_phone']; ?>
                            </td>
                            <td>
                                <?php echo $row['customer_email']; ?>
                            </td>
                            <td>
                                <?php echo $row['customer_gender']; ?>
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