<?php
include("../../db.php");
include("../header/index.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $pharmacist_name = $_POST["pharmacist_name"];

    $result = $conn->query("INSERT INTO pharmacist (username, pharmacist_name, password) VALUES ('$username', '$pharmacist_name', '$password')");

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
    <title>Add new pharmacist</title>
</head>

<body>
    <h1>Insert pharmacist</h1>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <input name="username" placeholder="username" type="text" required />
        <input name="password" placeholder="password" type="password" required />
        <input name="pharmacist name" placeholder="name" type="text" required />
        <input type="submit" value="Insert" />
    </form>
</body>
<?php
include("../../footer/index.php");
?>

</html>