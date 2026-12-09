<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Form</title>
</head>
<body>

<?php
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $employeeID = $_POST["employeeID"];
    $firstName = $_POST["firstName"];
    $lastName = $_POST["lastName"];
    $position = $_POST["position"];

    // Display the submitted data
    echo "<h2>Employee Information:</h2>";
    echo "<p><strong>Employee ID:</strong> $employeeID</p>";
    echo "<p><strong>First Name:</strong> $firstName</p>";
    echo "<p><strong>Last Name:</strong> $lastName</p>";
    echo "<p><strong>Position:</strong> $position</p>";
} else {
    // Display the form
?>
    <h2>Employee Information Form</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <label for="employeeID">Employee ID:</label>
        <input type="text" name="employeeID" required><br>

        <label for="firstName">First Name:</label>
        <input type="text" name="firstName" required><br>

        <label for="lastName">Last Name:</label>
        <input type="text" name="lastName" required><br>

        <label for="position">Position:</label>
        <input type="text" name="position" required><br>

        <input type="submit" value="Submit">
    </form>
<?php
}
?>

</body>
</html>
