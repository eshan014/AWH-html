<html>
<head>
<title>Form</title>
<style>
.fr {
	border: 2px solid #000000;
	padding: 15px;
}
</style>
</head>
<body>
<h1>Student Registration</h1>
<form class="fr" method="post">

<label>Name: </label>
<input type="text" name="name">
<br><br>

<label>Password: </label>
<input type="password" name="password">
<br><br>

<label>Phone Number: </label>
<input type="text" name="phone">
<br><br>

<label>Email address: </label>
<input type="text" name="email">
<br><br>

<label>Address:</label>
<textarea name="address" rows="4" cols="30"></textarea>
<br><br>

<input type="submit" value="Register">
<input type="reset" value="Clear">

</form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? "");
    $password = trim($_POST['password'] ?? "");
    $phone = trim($_POST['phone'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $address = trim($_POST['address'] ?? "");

    if (!preg_match("/^[a-zA-Z ]+$/", $name)) {
        echo "Enter a valid name (letters only)<br>";
        exit;
    } else {
        echo "Name: " . htmlspecialchars($name) . "<br>";
    }

    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        echo "Enter a valid phone number (10 digits only)<br>";
        exit;
    } else {
        echo "Phone number: " . htmlspecialchars($phone) . "<br>";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Enter valid email<br>";
        exit;
    } else {
        echo "Email: " . htmlspecialchars($email) . "<br>";
    }

    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@_#$%^&()_\-])[0-9A-Za-z!@_#$%^&()_\-]{8,}$/", $password)) {
        echo "Enter a valid password (at least 8 characters with uppercase, lowercase, number, and special character)<br>";
        exit;
    } else {
        echo "Password accepted<br>";
    }

    echo "Address: " . nl2br(htmlspecialchars($address)) . "<br>";
}
?>

</body>
</html>