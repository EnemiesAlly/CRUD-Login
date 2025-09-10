<?php
require __DIR__ . '/config/db.php';

// Read and execute the SQL setup file
$sql = file_get_contents(__DIR__ . '/setup_database.sql');

if ($conn->multi_query($sql)) {
    echo "Database setup completed successfully!\n";
    echo "Sample users created:\n";
    echo "- Username: admin, Password: password123\n";
    echo "- Username: user1, Password: password123\n";
    echo "- Username: test, Password: password123\n";
    echo "\nYou can now test the login system.\n";
} else {
    echo "Error setting up database: " . $conn->error . "\n";
}

$conn->close();
?>
