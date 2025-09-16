<?php
include("../../db.php");
include("../header/index.php");

$result = $conn->query("SELECT * FROM ORDER_DETAILS");
$options = $conn->query("SELECT medicine_id, medicine_name FROM medicine");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = $_POST["order_id"];
    $medicine_id = $_POST["medicine_id"];
    $medicine_qty = $_POST["medicine_qty"];
    $order_date = $_POST["order_date"];
    $customer_id = $_POST["customer_id"];

    $result = $conn->query("UPDATE orders set medicine_id=$medicine_id, medicine_qty=$medicine_qty, order_date = '$order_date', customer_id = $customer_id where order_id=$order_id;");

    if ($result === TRUE) {
        header("Location: /pharmacy-management/orders/display");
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
    <title>Update order</title>
</head>

<body>
    <h1>Update Order</h1>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <input name="order_id" placeholder="Enter order ID" type="number" required />
        <select name="medicine_id" required>
            <?php
            // Fetch medicine names from the medicine table
            while ($row = $options->fetch_assoc()) {
                echo "<option value='" . $row['medicine_id'] . "'>" . $row['medicine_name'] . "</option>";
            }
            ?>
        </select>
        <input name="medicine_qty" placeholder="Medicine Quantity" type="number" required />
        <input name="order_date" placeholder="Order Date" type="date" required />
        <input name="customer_id" placeholder="Customer ID" type="text" required />
        <input type="submit" value="Update" />
    </form>
    <?php if ($result->num_rows > 0): ?>
        <table border="1">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer ID</th>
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
                            <?php echo $row['customer_id']; ?>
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