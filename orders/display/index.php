<?php
include("../../db.php");
include("../header/index.php");

$result = $conn->query("SELECT * FROM ORDER_DETAILS");

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link href="../../style.css" rel="stylesheet" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display orders</title>
</head>

<body>
    <h1>Orders</h1>
    <?php if ($result->num_rows > 0): ?>
        <table border="1">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer Name</th>
                    <th>Medicine Name</th>
                    <th>Medicine Qty</th>
                    <th>Order Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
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
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No orders found.</p>
    <?php endif; ?>
</body>
<?php
include("../../footer/index.php");
?>

</html>