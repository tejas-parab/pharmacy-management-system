<?php
include("../../db.php");
include("../header/index.php");

$result = $conn->query("SELECT *  FROM CUSTOMER");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_id = $_POST["customer_id"];

    $result1 = $conn->query("DELETE FROM orders WHERE customer_id = $customer_id;");
    $result2 = $conn->query("DELETE FROM customer WHERE customer_id = $customer_id;");

    if ($result1 === TRUE && $result2 == TRUE) {
        header("Location: /pharmacy-management/customers/display");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link href="../../style.css" rel="stylesheet" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete customer</title>
</head>

<body>
    <h1>Delete Customer</h1>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <input name="customer_id" placeholder="Enter customer ID" type="text" required />
        <input type="submit" value="Delete" />
    </form>
        <?php if ($result->num_rows > 0): ?>
        <table border="1">
            <thead>
                <tr>
                    <th>Customer ID</th>
                    <th>Customer Name</th>
                    <th>Customer Email</th>
                    <th>Customer Phone</th>
                    <th>Customer Gender</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?php echo $row['customer_id']; ?>
                        </td>
                        <td>
                            <?php echo $row['customer_name']; ?>
                        </td>
                        <td>
                            <?php echo $row['customer_email']; ?>
                        </td>
                        <td>
                            <?php echo $row['customer_phone']; ?>
                        </td>
                        <td>
                            <?php echo $row['customer_gender']; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No customers found.</p>
    <?php endif; ?>
</body>
<?php
include("../../footer/index.php");
?>

</html>