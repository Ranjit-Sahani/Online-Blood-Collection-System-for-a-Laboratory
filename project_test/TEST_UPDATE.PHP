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
    header("Location: TEST.php");
    exit();
}

$test_id = intval($_GET['id']);


// Fetch Test Details
$sql = "SELECT * FROM `tests` WHERE TEST_ID = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $test_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {

    echo "Test not found.";
    exit();

}

$row = mysqli_fetch_assoc($result);


// Update Test
if (isset($_POST['update_test'])) {

    $test_name = trim($_POST['test_name']);
    $price = trim($_POST['price']);
    $description = trim($_POST['description']);
    $report_time = trim($_POST['report_time']);
    $status = trim($_POST['status']);


    // Update Query
    $update_sql = "UPDATE `tests`
                   SET
                       TEST_NAME = ?,
                       PRICE = ?,
                       DESCRIPTION = ?,
                       REPORT_TIME = ?,
                       STATUS = ?
                   WHERE TEST_ID = ?";


    $update_stmt = mysqli_prepare($conn, $update_sql);

    mysqli_stmt_bind_param(
        $update_stmt,
        "sdsssi",
        $test_name,
        $price,
        $description,
        $report_time,
        $status,
        $test_id
    );


    if (mysqli_stmt_execute($update_stmt)) {

        // Successfully updated
        header("Location: TEST.php");
        exit();

    } else {

        $error = "Error updating test: " . mysqli_stmt_error($update_stmt);

    }

    mysqli_stmt_close($update_stmt);
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit Test</title>

    <style>

        body {
            margin: 0;
            font-family: Arial;
            background: #f4f7fb;
        }

        /* Header */

        .header {
            background: #1e293b;
            color: white;
            padding: 18px 30px;

            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h2 {
            margin: 0;
        }

        .header a {
            color: white;
            text-decoration: none;
            background: #2563eb;
            padding: 10px 18px;
            border-radius: 5px;
        }

        /* Container */

        .container {
            width: 500px;
            margin: 40px auto;
        }

        /* Form Box */

        .form-box {
            background: white;
            padding: 30px;

            border-radius: 7px;

            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .form-box h2 {
            text-align: center;
            margin-top: 0;
            margin-bottom: 25px;
            color: #1e293b;
        }

        /* Labels */

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            color: #334155;
        }

        /* Inputs */

        input,
        textarea,
        select {

            width: 100%;

            padding: 11px;

            margin-bottom: 18px;

            border: 1px solid #cbd5e1;

            border-radius: 5px;

            box-sizing: border-box;

            font-family: Arial;

            font-size: 14px;
        }

        textarea {

            height: 100px;

            resize: vertical;

        }

        input:focus,
        textarea:focus,
        select:focus {

            outline: none;

            border-color: #2563eb;

        }

        /* Test ID */

        .test-id {

            background: #f1f5f9;

        }

        /* Update Button */

        .update-btn {

            width: 100%;

            background: #2563eb;

            color: white;

            border: none;

            padding: 13px;

            border-radius: 5px;

            font-size: 16px;

            cursor: pointer;

        }

        .update-btn:hover {

            background: #1d4ed8;

        }

        /* Cancel Button */

        .cancel-btn {

            display: block;

            text-align: center;

            margin-top: 12px;

            background: #64748b;

            color: white;

            padding: 12px;

            text-decoration: none;

            border-radius: 5px;

        }

        .cancel-btn:hover {

            background: #475569;

        }

        /* Error */

        .error {

            background: #fee2e2;

            color: #b91c1c;

            padding: 12px;

            margin-bottom: 18px;

            border-radius: 5px;

            text-align: center;

        }

    </style>

</head>

<body>


<!-- Header -->

<div class="header">

    <h2>Edit Test</h2>

    <a href="manage_tests.php">← Test Management</a>

</div>


<!-- Container -->

<div class="container">

    <div class="form-box">

        <h2>Update Test Details</h2>


        <?php

        if (isset($error)) {

            ?>

            <div class="error">

                <?php echo htmlspecialchars($error); ?>

            </div>

            <?php

        }

        ?>


        <form method="POST">


            <!-- Test ID -->

            <label>Test ID</label>

            <input
                type="text"
                value="<?php echo htmlspecialchars($row['TEST_ID']); ?>"
                class="test-id"
                readonly
            >


            <!-- Test Name -->

            <label>Test Name</label>

            <input
                type="text"
                name="test_name"
                value="<?php echo htmlspecialchars($row['TEST_NAME']); ?>"
                required
            >


            <!-- Price -->

            <label>Price (₹)</label>

            <input
                type="number"
                name="price"
                value="<?php echo htmlspecialchars($row['PRICE']); ?>"
                step="0.01"
                min="0"
                required
            >


            <!-- Description -->

            <label>Description</label>

            <textarea
                name="description"
                required
            ><?php echo htmlspecialchars($row['DESCRIPTION']); ?></textarea>


            <!-- Report Time -->

            <label>Report Time</label>

            <input
                type="text"
                name="report_time"
                value="<?php echo htmlspecialchars($row['REPORT_TIME']); ?>"
                placeholder="Example: 24 Hours"
                required
            >


            <!-- Status -->

            <label>Status</label>

            <select name="status" required>

                <option value="Available"
                    <?php
                    if ($row['STATUS'] == 'Available') {
                        echo 'selected';
                    }
                    ?>>
                    Available
                </option>

                <option value="Unavailable"
                    <?php
                    if ($row['STATUS'] == 'Unavailable') {
                        echo 'selected';
                    }
                    ?>>
                    Unavailable
                </option>

            </select>


            <!-- Update -->

            <button
                type="submit"
                name="update_test"
                class="update-btn">
                Update Test
            </button>


        </form>


        <!-- Cancel -->

        <a
            href="TEST.php"
            class="cancel-btn">
            Cancel
        </a>


    </div>

</div>


</body>

</html>

<?php
mysqli_close($conn);
?>
```
