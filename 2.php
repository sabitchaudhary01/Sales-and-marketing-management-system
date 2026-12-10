
<?php
// ==========================================
// DATABASE CONNECTION
// ==========================================

$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "project_gobardiha_farming_company";

// Connect to MySQL
$conn = new mysqli(
    $servername,
    $username,
    $password,
    $database
);

// Check database connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// ==========================================
// INITIAL ADMIN DETAILS
// ==========================================

$adminUsername = "admin";

// Initial admin password
$initialAdminPassword = getenv("ADMIN_INITIAL_PASSWORD");

if (
    $initialAdminPassword === false ||
    $initialAdminPassword === ""
) {
    die("Error: ADMIN_INITIAL_PASSWORD environment variable is not set.");
}

// ==========================================
// CHECK IF ADMIN ALREADY EXISTS
// ==========================================

$checkQuery = "SELECT id FROM admins WHERE username = ? LIMIT 1";

$checkStmt = $conn->prepare($checkQuery);

if (!$checkStmt) {
    die("Query preparation failed: " . $conn->error);
}

$checkStmt->bind_param("s", $adminUsername);
$checkStmt->execute();

$result = $checkStmt->get_result();

if ($result->num_rows > 0) {

    echo "Admin account already exists.";

    $checkStmt->close();
    $conn->close();
    exit();

}

$checkStmt->close();

// ==========================================
// HASH ADMIN PASSWORD
// ==========================================

$adminPassword = password_hash(
    $initialAdminPassword,
    PASSWORD_DEFAULT
);

if ($adminPassword === false) {
    die("Password hashing failed.");
}

// ==========================================
// INSERT ADMIN INTO DATABASE
// ==========================================

$insertQuery = "
    INSERT INTO admins (username, password)
    VALUES (?, ?)
";

$stmt = $conn->prepare($insertQuery);

if (!$stmt) {
    die("Insert preparation failed: " . $conn->error);
}

$stmt->bind_param(
    "ss",
    $adminUsername,
    $adminPassword
);

// Execute query
if ($stmt->execute()) {

    echo "<h2>Admin Account Created Successfully!</h2>";
    echo "<p>Username: admin</p>";
    echo "<p>Password: Your configured initial password</p>";

} else {

    echo "Error creating admin: " . $stmt->error;

}

// ==========================================
// CLOSE CONNECTION
// ==========================================

$stmt->close();
$conn->close();

?>
