<?php
include("../../db.php");
include("../header/index.php");

$result = $conn->query("SELECT *  FROM CUSTOMER");


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_id = $_POST["customer_id"];
    $customer_name = $_POST["customer_name"];
    $customer_email = $_POST["customer_email"];
    $customer_phone = $_POST["customer_phone"];
    $customer_gender = $_POST["customer_gender"];

    $result = $conn->query("UPDATE customer SET customer_name = '$customer_name', customer_email = '$customer_email', customer_phone = '$customer_phone', customer_gender = '$customer_gender' WHERE customer_id = $customer_id;");


    if ($result === TRUE) {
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
    <title>Update Customer</title>
</head>

<body>
    <h1>Update Customer</h1>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <input name="customer_id" placeholder="Customer ID" type="number" required />
        <input name="customer_name" placeholder="Name" type="text" required />
        <input name="customer_email" placeholder="Email" type="email" required />
        <input name="customer_phone" placeholder="Phone" type="number" required />
        <select name="customer_gender">
            <option value="M">Male</option>
            <option value="F">Female</option>
        </select>
        <input type="submit" value="Update" />
    </form>
    <?php if ($result !== ""): ?>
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
    <?php endif; ?>
</body>
<?php
include("../../footer/index.php");
?>

</html>