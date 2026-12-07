<?php
$form1 = $_GET['submit1'] ?? null;
$form2 = $_GET['submit2'] ?? null;

if (isset($form1)) {
    $name = htmlspecialchars(trim($_GET['name'] ?? ''), ENT_QUOTES, 'UTF-8');
    $email = htmlspecialchars(trim($_GET['email'] ?? ''), ENT_QUOTES, 'UTF-8');
    $phone = htmlspecialchars(trim($_GET['phone'] ?? ''), ENT_QUOTES, 'UTF-8');
    $address = htmlspecialchars(trim($_GET['address'] ?? ''), ENT_QUOTES, 'UTF-8');

    echo "<p>Form 1 -> Name: {$name}, Email: {$email}, Phone: {$phone}, Address: {$address}</p>";
}

if (isset($form2)) {
    $name = htmlspecialchars(trim($_GET['name'] ?? ''), ENT_QUOTES, 'UTF-8');
    $email = htmlspecialchars(trim($_GET['email'] ?? ''), ENT_QUOTES, 'UTF-8');

    echo "<p>Form 2 -> Name: {$name}, Email: {$email}</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>get data</title>
</head>
<body>
<form action="" method="get" name="form1" id="form1">
    <div>
        <label for="name1">Name:</label>
        <input type="text" id="name1" name="name">
    </div>
    <div>
        <label for="email1">email:</label>
        <input type="text" id="email1" name="email">
    </div>
    <div>
        <label for="phone1">Phone:</label>
        <input type="text" id="phone1" name="phone">
    </div>
    <div>
        <label for="address1">Address:</label>
        <input type="text" id="address1" name="address">
    </div>

    <button type="submit" name="submit1" value="1">Submit1</button>
</form>

<form action="" method="get" name="form2" id="form2">
    <input type="text" name="name" id="name2">
    <input type="text" name="email" id="email2">
    <button type="submit" name="submit2" value="1">Submit2</button>
</form>
</body>
</html>