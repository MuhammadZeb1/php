<?php
include './config.php';

$form2 = $_POST['submit2'] ?? null;

if (isset($form2)) {
    $name = trim($_POST['name'] ?? '');
    $age = (int) ($_POST['age'] ?? 0);

    $stmt = mysqli_prepare($connection, "INSERT INTO `data` (`name`, `age`) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "si", $name, $age);

    if (mysqli_stmt_execute($stmt)) {
        $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        echo "<p>Form 2 -> Name: {$safeName}, Age: {$age}</p>";
        echo "<p>Data inserted successfully into the database.</p>";
        echo "<script>window.location.href = 'get_form.php';</script>";
    } else {
        echo "Error: " . htmlspecialchars(mysqli_stmt_error($stmt), ENT_QUOTES, 'UTF-8');
    }

    mysqli_stmt_close($stmt);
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
    <form action="" method="post" name="form2" id="form2">
        <label for="name2">Name:</label>
        <input type="text" name="name" id="name2">

        <label for="age">Age:</label>
        <input type="number" name="age" id="age">

        <button type="submit" name="submit2" value="1">Submit2</button>
    </form>
</body>
</html>