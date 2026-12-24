<?php

session_start();


// ======================================================
// DATABASE CONNECTION
// ======================================================

require_once "db_connection.php";


$message = "";


// ======================================================
// CHECK STAFF ID
// ======================================================

if (!isset($_GET['id']) || empty($_GET['id'])) {

    header("Location: ASSISTANT.php");
    exit();

}


$s_id = mysqli_real_escape_string(
    $conn,
    $_GET['id']
);


// ======================================================
// UPDATE LAB STAFF
// ======================================================

if (isset($_POST['update'])) {


    // Assistant Name

    $s_name = mysqli_real_escape_string(
        $conn,
        $_POST['s_name']
    );


    // Email

    $s_email = mysqli_real_escape_string(
        $conn,
        $_POST['s_email']
    );


    // Password

    $password = mysqli_real_escape_string(
        $conn,
        $_POST['password']
    );


    // Designation

    $s_designation = mysqli_real_escape_string(
        $conn,
        $_POST['s_designation']
    );


    // ==================================================
    // UPDATE QUERY
    // ==================================================

    $update_sql = "UPDATE `lab_staff` SET

                    S_NAME='$s_name',

                    S_EMAIL='$s_email',

                    PASSWORD='$password',

                    S_DESIGNATION='$s_designation'

                   WHERE S_ID='$s_id'";


    if (mysqli_query($conn, $update_sql)) {


        header("Location: ASSISTANT.php");
        exit();


    } else {


        $message =
            "Error updating lab staff: "
            . mysqli_error($conn);

    }

}


// ======================================================
// GET LAB STAFF DATA
// ======================================================

$sql = "SELECT *
        FROM `lab_staff`
        WHERE S_ID='$s_id'";


$result = mysqli_query(
    $conn,
    $sql
);


if (!$result) {

    die(
        "Error fetching lab staff: "
        . mysqli_error($conn)
    );

}


if (mysqli_num_rows($result) == 0) {

    die("Lab staff not found.");

}


$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Update Lab Staff</title>

    <link rel="stylesheet" href="Assistent_Update.css">

</head>


<body>


<!-- ==================================================
     HEADER
================================================== -->

<div class="header">

    <h2>
        Update Lab Staff
    </h2>


    <a href="ASSISTANT.php">
        ← Lab Staff Management
    </a>

</div>



<!-- ==================================================
     MAIN CONTAINER
================================================== -->

<div class="container">

    <div class="form-box">


        <h2>
            Edit Lab Staff Details
        </h2>



        <!-- ================= MESSAGE ================= -->

        <?php

        if ($message != "") {

            echo
            "<div class='message'>"
            . htmlspecialchars($message)
            . "</div>";

        }

        ?>



        <!-- ================= STAFF ID ================= -->

        <div class="staff-id">

            <strong>
                Staff ID:
            </strong>

            <?php

            echo htmlspecialchars(
                $row['S_ID']
            );

            ?>

        </div>



        <!-- ==================================================
             UPDATE FORM
        ================================================== -->

        <form method="post">


            <!-- ================= ASSISTANT NAME ================= -->

            <div class="form-group">

                <label>
                    Assistant Name
                </label>


                <input
                    type="text"
                    name="s_name"
                    value="<?php

                    echo htmlspecialchars(
                        $row['S_NAME']
                    );

                    ?>"
                    placeholder="Enter Assistant Name"
                    required
                >

            </div>



            <!-- ================= EMAIL ================= -->

            <div class="form-group">

                <label>
                    Email Address
                </label>


                <input
                    type="email"
                    name="s_email"
                    value="<?php

                    echo htmlspecialchars(
                        $row['S_EMAIL']
                    );

                    ?>"
                    required
                >

            </div>



            <!-- ================= PASSWORD ================= -->

            <div class="form-group">

                <label>
                    Password
                </label>


                <input
                    type="text"
                    name="password"
                    value="<?php

                    echo htmlspecialchars(
                        $row['PASSWORD']
                    );

                    ?>"
                    required
                >

            </div>



            <!-- ================= DESIGNATION ================= -->

            <div class="form-group">

                <label>
                    Designation
                </label>


                <select
                    name="s_designation"
                    required
                >


                    <option value="">
                        Select Designation
                    </option>



                    <option
                        value="Admin"

                        <?php

                        if (
                            $row['S_DESIGNATION']
                            == 'Admin'
                        ) {

                            echo 'selected';

                        }

                        ?>
                    >

                        Admin

                    </option>



                    <option
                        value="Lab Assistant"

                        <?php

                        if (
                            $row['S_DESIGNATION']
                            == 'Lab Assistant'
                        ) {

                            echo 'selected';

                        }

                        ?>
                    >

                        Lab Assistant

                    </option>



                    <option
                        value="Collection Staff"

                        <?php

                        if (
                            $row['S_DESIGNATION']
                            == 'Collection Staff'
                        ) {

                            echo 'selected';

                        }

                        ?>
                    >

                        Collection Staff

                    </option>


                </select>

            </div>



            <!-- ================= BUTTONS ================= -->

            <div class="buttons">


                <button
                    type="submit"
                    name="update"
                    class="update-btn"
                >

                    Update Lab Staff

                </button>



                <a
                    href="ASSISTANT.php"
                    class="cancel-btn"
                >

                    Cancel

                </a>


            </div>


        </form>


    </div>

</div>


</body>

</html>


<?php

mysqli_close($conn);

?>