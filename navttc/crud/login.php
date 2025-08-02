<?php
session_start();
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $contacts = $_POST["contacts"];

    $sql = "SELECT * FROM crud WHERE email='$email' AND contacts='$contacts'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $_SESSION["user"] = $email;
        header("Location: dashboard.php");
        exit();
    } else {
        echo "❌ Invalid login details!";
    }
}
?>

<h2>Login</h2>
<form method="post">
    Email: <input type="email" name="email" required><br><br>
    Contacts: <input type="text" name="contacts" required><br><br>
    <button type="submit">Login</button>
</form>
