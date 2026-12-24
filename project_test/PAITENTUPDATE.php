<?php
session_start();

// Database Connection
require_once "db_connection.php";
$message = "";

// Check Patient ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: 3.php");
    exit();
}

$p_id = mysqli_real_escape_string($conn, $_GET['id']);

// Update Patient
if (isset($_POST['update'])) {

    $p_name = mysqli_real_escape_string($conn, $_POST['p_name']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $blood_group = mysqli_real_escape_string($conn, $_POST['blood_group']);
    $phone_no = mysqli_real_escape_string($conn, $_POST['phone_no']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $update_sql = "UPDATE paitents SET
                    P_NAME='$p_name',
                    GENDER='$gender',
                    AGE='$age',
                    `BLOOD_GROUP`='$blood_group',
                    PHONE_NO='$phone_no',
                    E_MAIL='$email'
                   WHERE P_ID='$p_id'";

    if (mysqli_query($conn, $update_sql)) {

        header("Location: PAITENT.php");
        exit();

    } else {

        $message = "Error updating patient: " . mysqli_error($conn);
    }
}


// Get Patient Data
$sql = "SELECT * FROM paitents WHERE P_ID='$p_id'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {

    die("Patient not found.");

}

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Update Patient</title>

    <style>

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
        }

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

        .container {
            width: 600px;
            max-width: 90%;
            margin: 40px auto;
        }

        .form-box {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        }

        .form-box h2 {
            margin-top: 0;
            margin-bottom: 25px;
            color: #1e293b;
            text-align: center;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            color: #334155;
        }

        input,
        select {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            font-size: 15px;
            box-sizing: border-box;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #2563eb;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .update-btn {
            flex: 1;
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        .update-btn:hover {
            background: #1d4ed8;
        }

        .cancel-btn {
            flex: 1;
            background: #64748b;
            color: white;
            text-align: center;
            text-decoration: none;
            padding: 12px;
            border-radius: 5px;
            font-size: 16px;
        }

        .cancel-btn:hover {
            background: #475569;
        }

        .message {
            background: #fee2e2;
            color: #dc2626;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
        }

        .patient-id {
            background: #f1f5f9;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            color: #334155;
        }

        .patient-id strong {
            color: #1e293b;
        }

    </style>

</head>

<body>

    <div class="header">

        <h2>Update Patient</h2>

        <a href="PAITENT.php">← Patient Management</a>

    </div>


    <div class="container">

        <div class="form-box">

            <h2>Edit Patient Details</h2>


            <?php

            if ($message != "") {

                echo "<div class='message'>$message</div>";

            }

            ?>


            <div class="patient-id">

                <strong>Patient ID:</strong>

                <?php echo htmlspecialchars($row['P_ID']); ?>

            </div>


            <form method="post">


                <!-- Patient Name -->

                <div class="form-group">

                    <label>Patient Name</label>

                    <input
                        type="text"
                        name="p_name"
                        value="<?php echo htmlspecialchars($row['P_NAME']); ?>"
                        required
                    >

                </div>


                <!-- Gender -->

                <div class="form-group">

                    <label>Gender</label>

                    <select name="gender" required>

                        <option value="">Select Gender</option>

                        <option value="Male"
                            <?php
                            if ($row['GENDER'] == 'Male') {
                                echo 'selected';
                            }
                            ?>>
                            Male
                        </option>

                        <option value="Female"
                            <?php
                            if ($row['GENDER'] == 'Female') {
                                echo 'selected';
                            }
                            ?>>
                            Female
                        </option>

                        <option value="Other"
                            <?php
                            if ($row['GENDER'] == 'Other') {
                                echo 'selected';
                            }
                            ?>>
                            Other
                        </option>

                    </select>

                </div>


                <!-- Age -->

                <div class="form-group">

                    <label>Age</label>

                    <input
                        type="number"
                        name="age"
                        value="<?php echo htmlspecialchars($row['AGE']); ?>"
                        min="1"
                        max="120"
                        required
                    >

                </div>


                <!-- Blood Group -->

                <div class="form-group">

                    <label>Blood Group</label>

                    <select name="blood_group" required>

                        <option value="">Select Blood Group</option>

                        <option value="A+"
                            <?php
                            if ($row['BLOOD_GROUP'] == 'A+') {
                                echo 'selected';
                            }
                            ?>>
                            A+
                        </option>

                        <option value="A-"
                            <?php
                            if ($row['BLOOD_GROUP'] == 'A-') {
                                echo 'selected';
                            }
                            ?>>
                            A-
                        </option>

                        <option value="B+"
                            <?php
                            if ($row['BLOOD_GROUP'] == 'B+') {
                                echo 'selected';
                            }
                            ?>>
                            B+
                        </option>

                        <option value="B-"
                            <?php
                            if ($row['BLOOD_GROUP'] == 'B-') {
                                echo 'selected';
                            }
                            ?>>
                            B-
                        </option>

                        <option value="AB+"
                            <?php
                            if ($row['BLOOD_GROUP'] == 'AB+') {
                                echo 'selected';
                            }
                            ?>>
                            AB+
                        </option>

                        <option value="AB-"
                            <?php
                            if ($row['BLOOD_GROUP'] == 'AB-') {
                                echo 'selected';
                            }
                            ?>>
                            AB-
                        </option>

                        <option value="O+"
                            <?php
                            if ($row['BLOOD_GROUP'] == 'O+') {
                                echo 'selected';
                            }
                            ?>>
                            O+
                        </option>

                        <option value="O-"
                            <?php
                            if ($row['BLOOD_GROUP'] == 'O-') {
                                echo 'selected';
                            }
                            ?>>
                            O-
                        </option>

                    </select>

                </div>


                <!-- Phone Number -->

                <div class="form-group">

                    <label>Phone Number</label>

                    <input
                        type="text"
                        name="phone_no"
                        value="<?php echo htmlspecialchars($row['PHONE_NO']); ?>"
                        required
                    >

                </div>


                <!-- Email -->

                <div class="form-group">

                    <label>Email Address</label>

                    <input
                        type="email"
                        name="email"
                        value="<?php echo htmlspecialchars($row['E_MAIL']); ?>"
                        required
                    >

                </div>


                <!-- Buttons -->

                <div class="buttons">

                    <button
                        type="submit"
                        name="update"
                        class="update-btn">
                        Update Patient
                    </button>

                    <a
                        href="PAITENT.php"
                        class="cancel-btn">
                        Cancel
                    </a>

                </div>


            </form>

        </div>

    </div>

</body>

</html>