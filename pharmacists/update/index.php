<?php
include("../../db.php");
include("../header/index.php");

$result = $conn->query("SELECT * FROM PHARMACIST");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $result = $conn->query("UPDATE pharmacist SET password = '$password' where username = '$username';");

    if ($result === TRUE) {
        header("Location: /pharmacy-management/pharmacists/display");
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
    <title>Update pharmacist</title>
</head>

<body>
    <h1>Update Pharmacist</h1>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <input name="username" placeholder="Enter your username" type="text" required />
        <input name="password" placeholder="Enter new password" type="password" required />
        <input type="submit" value="Update" />
    </form>

    <?php if ($result->num_rows > 0): ?>
        <table border="1">
            <thead>
                <tr>
                    <th>Pharmacist Name</th>
                    <th>Username</th>
                    <th>Password</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?php echo $row['pharmacist_name']; ?>
                        </td>
                        <td>
                            <?php echo $row['username']; ?>
                        </td>
                        <td>
                            <?php echo $row['password']; ?>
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