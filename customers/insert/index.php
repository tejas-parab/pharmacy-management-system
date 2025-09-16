<?php
include("../../db.php");
include("../header/index.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_name = $_POST["customer_name"];
    $customer_email = $_POST["customer_email"];
    $customer_phone = $_POST["customer_phone"];
    $customer_gender = $_POST["customer_gender"];

    $result = $conn->query("INSERT INTO CUSTOMER(customer_name, customer_email, customer_phone, customer_gender) values ('$customer_name', '$customer_email', '$customer_phone', '$customer_gender');");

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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css" />
    <title>Add new customer</title>
</head>

<body>
<h1>Add new customer</h1>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <input name="customer_name" placeholder="Name" type="text" required />
        <input name="customer_email" placeholder="Email" type="email" required />
        <input name="customer_phone" placeholder="Phone" type="number" required />
        <select name="customer_gender">
            <option value="M">Male</option>
            <option value="F">Female</option>
        </select>
        <input type="submit" value="Update" />
    </form>
</body>

</html>