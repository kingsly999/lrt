<?php
require_once "Database/clsuser.php";
$obj = new user();
$conn = $obj->getConnection();

// Check if date column already exists
$check = mysqli_query($conn, "SHOW COLUMNS FROM chitta_book LIKE 'date'");
if (mysqli_num_rows($check) > 0) {
    echo "<b style='color:orange;'>⚠️ Column `date` already exists in chitta_book table. No action needed.</b>";
} else {
    $alter = mysqli_query($conn, "ALTER TABLE `chitta_book` ADD COLUMN `date` DATE NULL AFTER `id`");
    if ($alter) {
        echo "<b style='color:green;'>✅ Successfully added `date` column to chitta_book table.</b>";
    } else {
        echo "<b style='color:red;'>❌ Error: " . mysqli_error($conn) . "</b>";
    }
}
?>