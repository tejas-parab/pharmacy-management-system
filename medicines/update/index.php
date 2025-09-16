<?php
include("../../db.php");
include("../header/index.php");

$result = $conn->query("SELECT * FROM MEDICINE");


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $medicine_id = $_POST["medicine_id"];
    $medicine_stock = $_POST["medicine_stock"];

    $result = $conn->query("UPDATE medicine SET medicine_stock = medicine_stock + $medicine_stock where medicine_id=$medicine_id;");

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
    <title>Update medicine stock</title>
</head>

<body>
    <h1>Update medicine</h1>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <input name="medicine_id" placeholder="Enter medicine ID" type="number" required />
        <input name="medicine_stock" placeholder="Enter stock to be added" type="number" required />
        <input type="submit" value="Update" />
    </form>
    <?php if ($result->num_rows > 0): ?>
        <table border="1">
            <thead>
                <tr>
                    <th>Medicine ID</th>
                    <th>Name</th>
                    <th>Used for</th>
                    <th>Stock</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?php echo $row['medicine_id']; ?>
                        </td>
                        <td>
                            <?php echo $row['medicine_name']; ?>
                        </td>
                        <td>
                            <?php echo $row['medicine_use']; ?>
                        </td>
                        <td>
                            <?php echo $row['medicine_stock']; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No pharmacists found.</p>
    <?php endif; ?>
</body>
<?php
include("../../footer/index.php");
?>

</html>