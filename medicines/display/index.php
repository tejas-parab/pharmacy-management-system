<?php
include("../../db.php");
include("../header/index.php");

$result = $conn->query("SELECT * FROM MEDICINE");

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link href="../../style.css" rel="stylesheet" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Medicines</title>
</head>

<body>
    <h1>Display medicines</h1>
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