
<?php
include './config.php';

// Get ID from URL
$id = $_GET['id'] ?? null;

if (!$id || !filter_var($id, FILTER_VALIDATE_INT)) {
    die("Invalid ID!");
}

// Fetch existing record
$get_query = "SELECT * FROM `data` WHERE `id` = ?";

$stmt = mysqli_prepare($connection, $get_query);

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Record not found!");
}

// Update record when form is submitted
if (isset($_POST['submit2'])) {

    $name = trim($_POST['name'] ?? '');
    $age = $_POST['age'] ?? '';

    if ($name === '' || $age === '' || !filter_var($age, FILTER_VALIDATE_INT) || (int)$age < 0) {
        die("Please enter a valid name and age!");
    }

    $update_query = "UPDATE `data` SET `name` = ?, `age` = ? WHERE `id` = ?";

    $update_stmt = mysqli_prepare($connection, $update_query);

    mysqli_stmt_bind_param($update_stmt, "sii", $name, $age, $id);

    if (mysqli_stmt_execute($update_stmt)) {

        mysqli_stmt_close($update_stmt);
        mysqli_stmt_close($stmt);

        header("Location: ./index.php");
        exit();

    } else {

        echo "Update failed: " . mysqli_stmt_error($update_stmt);

    }

    mysqli_stmt_close($update_stmt);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Data</title>
</head>

<body>

    <h2>Update User Record</h2>

    <form action="" method="post" name="form2" id="form2">

        <label for="name2">Name:</label>

        <input
            type="text"
            name="name"
            value="<?php echo htmlspecialchars($row['name']); ?>"
            id="name2"
            required
        >

        <br><br>

        <label for="age">Age:</label>

        <input
            type="number"
            name="age"
            value="<?php echo htmlspecialchars($row['age']); ?>"
            id="age"
            min="0"
            required
        >

        <br><br>

        <button type="submit" name="submit2" value="1">
            Update Record
        </button>

    </form>

</body>
</html>
