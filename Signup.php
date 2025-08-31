<?php
$servername = "localhost";
$username = "root";   
$password = "";       
$dbname = "mydb";     


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $role = $_POST['role'];
    $age = $_POST['age'];

    $sql = "INSERT INTO usertable (id, name, role, age) VALUES ('$id', '$name', '$role', '$age')";

    if ($conn->query($sql) === TRUE) {
        $message = "✅ User added successfully!";
    } else {
        $message = "❌ Error: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Signup Page</title>
</head>
<body>
    <h2>Signup Form</h2>
    <form method="POST" action="">
        <label>ID:</label><br>
        <input type="number" name="id" required><br><br>

        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Role:</label><br>
        <input type="text" name="role" required><br><br>

        <label>Age:</label><br>
        <input type="number" name="age" required><br><br>

        <button type="submit">Signup</button>
    </form>

    <?php if ($message != "") { ?>
        <p style="color:green;"><?php echo $message; ?></p>
    <?php } ?>
</body>
</html>
