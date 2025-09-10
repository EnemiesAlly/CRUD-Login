<?php
require __DIR__ . '/config/db.php';

$res = $conn->query("SHOW COLUMNS FROM subjects");
if (!$res) {
    echo "Error: " . $conn->error . "\n";
    exit;
}
while ($row = $res->fetch_assoc()) {
    echo $row['Field'] . "\t" . $row['Type'] . "\n";
}
