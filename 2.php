
<?php
// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$database = "project_gobardiha_farming_company";

// Connect to database
$conn = new mysqli(
    $servername,
    $username,
    $password,
    $database
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Admin username
$adminUsername = "admin";

// Enter password securely in terminal
if (PHP_SAPI !== "cli") {
    die("Run this script from the command line only.");
}

echo "Enter initial admin password: ";
$initialAdminPassword = trim(fgets(STDIN));

if ($initialAdminPassword === "") {
    die("Password cannot be empty.");
}

// Hash password
$adminPassword = password_hash(
    $initialAdminPassword,
    PASSWORD_DEFAULT
);

// Check whether admin already exists
$check = $conn->prepare(
    "SELECT id FROM admins WHERE username = ?"
);

$check->bind_param("s", $adminUsername);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    die("Admin account already exists.");
}

$check->close();

// Insert admin
$query = "INSERT INTO admins (username, password) VALUES (?, ?)";

$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $adminUsername, $adminPassword);

if ($stmt->execute()) {
    echo "\nAdmin user created successfully.";
} else {
    echo "\nError creating admin user: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
