<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $contacts = $_POST["contacts"];

    $check = $conn->query("SELECT * FROM crud WHERE Email='$email'");
    if ($check->num_rows > 0) {
        echo "⚠️ Email already registered!";
    } else {
        $sql = "INSERT INTO crud (Name, Email, Contacts) VALUES ('$name', '$email', '$contacts')";
        if ($conn->query($sql) === TRUE) {
            echo "✅ Registered Successfully. <a href='login.php'>Login Here</a>";
        } else {
            echo "❌ Error: " . $conn->error;
        }
    }
}
?>

<h2>Sign Up</h2>
<form method="post">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Contacts: <input type="text" name="contacts" required><br><br>
    <button type="submit">Register</button>
</form>
