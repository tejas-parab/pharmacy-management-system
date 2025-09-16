<?php
include("../../db.php");
include("../header/index.php");


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $medicine_name = $_POST["medicine_name"];
    $medicine_use = $_POST["medicine_use"];
    $medicine_stock = $_POST["medicine_stock"];

    $result = $conn->query("INSERT INTO medicine (medicine_name, medicine_use, medicine_stock) VALUES ('$medicine_name', '$medicine_use', '$medicine_stock')");

    if ($result === TRUE) {
        header("Location: /pharmacy-management/medicines/display");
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
    <title>Insert medicine</title>
</head>

<body>
    <h1>Insert medicine</h1>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <input name="medicine_name" placeholder="Enter medicine name" type="text" required />
        <input name="medicine_use" placeholder="Used for" type="text" required />
        <input name="medicine_stock" placeholder="Quantity" type="number" required />
        <input type="submit" value="Insert" />
    </form>
</body>
<?php
include("../../footer/index.php");
?>

</html>