<?php
// Include the database connection file
include('../../db.php');
include("../header/index.php");

// Initialize variables
$search_result = "";
$search_result = "";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $search_term = $_POST["search_term"];

    // To prevent SQL injection, use prepared statements
    $result = $conn->query("SELECT 
                                customer_name,
                                medicine_name,
                                order_id,
                                medicine_qty,
                                order_date,
                                total_cost
                             FROM (
                                SELECT 
                                    c.customer_name,
                                    m.medicine_name,
                                    o.order_id,
                                    o.medicine_qty,
                                    o.order_date,
                                    SUM(m.medicine_cost * o.medicine_qty) as total_cost
                                FROM 
                                    customer c
                                JOIN 
                                    orders o ON o.customer_id = c.customer_id
                                JOIN 
                                    medicine m ON o.medicine_id = m.medicine_id
                                WHERE 
                                    c.customer_name LIKE '$search_term%'
                                GROUP BY 
                                    c.customer_name, m.medicine_name, o.order_id, o.medicine_qty, o.order_date
                             ) AS subquery;");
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
    <title>Orders Search</title>
</head>

<body>
    <h1>Orders Search</h1>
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
                        <th>Order ID</th>
                        <th>Customer Name</th>
                        <th>Medicine Name</th>
                        <th>Quantity</th>
                        <th>Order Date</th>
                        <th>Total Cost</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($search_result as $row): ?>
                        <tr>
                            <td>
                                <?php echo $row['order_id']; ?>
                            </td>
                            <td>
                                <?php echo $row['customer_name']; ?>
                            </td>
                            <td>
                                <?php echo $row['medicine_name']; ?>
                            </td>
                            <td>
                                <?php echo $row['medicine_qty']; ?>
                            </td>
                            <td>
                                <?php echo $row['order_date']; ?>
                            </td>
                            <td>
                                <?php echo $row['total_cost']; ?>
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