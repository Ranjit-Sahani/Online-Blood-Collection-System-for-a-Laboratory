<?php
session_start();

// Database Connection
require_once "db_connection.php";

$message = "";
$message_type = "";

// When form is submitted
if (isset($_POST['add_lab_assistant'])) {

    $s_name = trim($_POST['s_name']);
    $s_email = trim($_POST['s_email']);
    $password = trim($_POST['password']);

    // Basic validation
    if (empty($s_name) || empty($s_email) || empty($password)) {

        $message = "Please fill all fields.";
        $message_type = "error";

    }
    // Name validation
    elseif (!preg_match("/^[A-Za-z ]+$/", $s_name)) {

        $message = "Name can contain only letters and spaces.";
        $message_type = "error";

    }
    // Email must start with lowercase letter
    elseif (!preg_match('/^[a-z]/', $s_email)) {

        $message = "Email must start with a lowercase letter.";
        $message_type = "error";

    }
    // Email validation
    elseif (!filter_var($s_email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $message_type = "error";

    }
    else {

        // Check whether email already exists
        $check_sql = "SELECT S_ID FROM `lab_staff` WHERE S_EMAIL = ?";

        $check_stmt = mysqli_prepare($conn, $check_sql);

        if ($check_stmt) {

            mysqli_stmt_bind_param(
                $check_stmt,
                "s",
                $s_email
            );

            mysqli_stmt_execute($check_stmt);
            mysqli_stmt_store_result($check_stmt);

            if (mysqli_stmt_num_rows($check_stmt) > 0) {

                $message = "This email is already registered.";
                $message_type = "error";

            }
            else {

                // Automatically set designation
                $designation = "Lab Assistant";

                // Insert Lab Assistant
                $sql = "INSERT INTO `lab_staff`
                        (S_NAME, S_EMAIL, PASSWORD, S_DESIGNATION)
                        VALUES (?, ?, ?, ?)";

                $stmt = mysqli_prepare($conn, $sql);

                if ($stmt) {

                    mysqli_stmt_bind_param(
                        $stmt,
                        "ssss",
                        $s_name,
                        $s_email,
                        $password,
                        $designation
                    );

                    if (mysqli_stmt_execute($stmt)) {

                        // Redirect to Lab Assistant Management page
                        header("Location: ASSISTANT.php");
                        exit();

                    }
                    else {

                        $message = "Error adding Lab Assistant: "
                                 . mysqli_stmt_error($stmt);

                        $message_type = "error";
                    }

                    mysqli_stmt_close($stmt);

                }
                else {

                    $message = "SQL Error: " . mysqli_error($conn);
                    $message_type = "error";
                }
            }

            mysqli_stmt_close($check_stmt);

        }
        else {

            $message = "SQL Error: " . mysqli_error($conn);
            $message_type = "error";
        }
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html>

<head>

    <title>Add Lab Assistant</title>
    <link rel="stylesheet" href="Assistent_Add.css">

</head>

<body>

    <div class="header">

        <h2>Add Lab Assistant</h2>

        <a href="ASSISTANT.php">
            ← Lab Assistant Management
        </a>

    </div>


    <div class="container">

        <div class="form-box">

            <h2>New Lab Assistant</h2>

            <?php
            if (!empty($message)) {
            ?>

                <div class="message <?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>

            <?php
            }
            ?>


            <form method="POST" action="">

                <!-- Name -->

                <label>Name</label>

                <input
                    type="text"
                    name="s_name"
                    placeholder="Enter Lab Assistant Name"
                    required
                >


                <!-- Email -->

                <label>Email</label>

                <input
                    type="email"
                    name="s_email"
                    placeholder="Enter Lab Assistant Email"
                    required
                >


                <!-- Password -->

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    placeholder="Enter Password"
                    required
                >


                <!-- Designation -->

                <label>Designation</label>

                <input
                    type="text"
                    value="Lab Assistant"
                    class="designation"
                    readonly
                >


                <!-- Submit -->

                <button
                    type="submit"
                    name="add_lab_assistant"
                    class="submit-btn">

                    Add Lab Assistant

                </button>

            </form>


            <a href="ASSISTANT.php" class="back-btn">
                Cancel
            </a>

        </div>

    </div>

</body>

</html>

