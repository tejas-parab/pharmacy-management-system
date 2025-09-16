<?php
include("../../db.php");
include("../header/index.php");


$result = $conn->query("SELECT medicine_id, medicine_name FROM medicine");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $medicine_id = $_POST["medicine_id"];
    $medicine_qty = $_POST["medicine_qty"];
    $order_date = $_POST["order_date"];
    $customer_id = $_POST["customer_id"];

    $result = $conn->query("INSERT INTO orders(medicine_id, medicine_qty, order_date, customer_id) VALUES ('$medicine_id', '$medicine_qty', '$order_date', '$customer_id');");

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
    <title>Add new order</title>
</head>

<body>
    <h1>Insert Order</h1>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <select name="medicine_id" required>
            <?php
            // Fetch medicine names from the medicine table
            while ($row = $result->fetch_assoc()) {
                echo "<option value='" . $row['medicine_id'] . "'>" . $row['medicine_name'] . "</option>";
            }
            ?>
        </select>
        <input name="medicine_qty" placeholder="Medicine Quantity" type="number" required />
        <input name="order_date" placeholder="Order Date" type="date" required />
        <input name="customer_id" placeholder="Customer ID" type="text" required />
        <input type="submit" value="Insert" />
    </form>
</body>
<?php
include("../../footer/index.php");
?>

</html>