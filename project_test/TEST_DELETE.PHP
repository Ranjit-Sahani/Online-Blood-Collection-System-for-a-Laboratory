```php
<?php
session_start();

// Uncomment after login is ready
// if(!isset($_SESSION['admin'])){
//     header("Location: login.php");
//     exit();
// }

// Database Connection
require_once "db_connection.php";


// Check Test ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: test.php");
    exit();
}

$test_id = intval($_GET['id']);


// Delete Test
$sql = "DELETE FROM `tests` WHERE TEST_ID = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("SQL Error : " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $test_id);


// Execute Delete
if (mysqli_stmt_execute($stmt)) {

    // Successfully deleted
    header("Location: test.php");
    exit();

} else {

    die("Error deleting test : " . mysqli_stmt_error($stmt));
}


mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
```
