<?php

session_start();


// ======================================================
// DATABASE CONNECTION
// ======================================================

require_once "db_connection.php";

// ======================================================
// CHECK SAMPLE ID
// ======================================================

if (
    !isset($_GET['id']) ||
    empty($_GET['id'])
) {

    header("Location: SAMPLES.php");
    exit();

}


$sample_id = mysqli_real_escape_string(
    $conn,
    $_GET['id']
);


// ======================================================
// MESSAGE
// ======================================================

$message = "";


// ======================================================
// UPDATE SAMPLE
// ======================================================

if (isset($_POST['update'])) {

    $sample_date = mysqli_real_escape_string(
        $conn,
        $_POST['sample_date']
    );

    $sample_time = mysqli_real_escape_string(
        $conn,
        $_POST['sample_time']
    );

    $result_value = mysqli_real_escape_string(
        $conn,
        $_POST['result']
    );


    // ==================================================
    // UPDATE QUERY
    // ==================================================

    $update_sql = "UPDATE `sample`
                   SET
                       SAMPLE_DATE = '$sample_date',
                       SAMPLE_TIME = '$sample_time',
                       RESULT = '$result_value'
                   WHERE SAMPLE_ID = '$sample_id'";


    if (mysqli_query($conn, $update_sql)) {

        echo "
        <script>
            alert('Sample updated successfully!');
            window.location.href = 'SAMPLES.php';
        </script>
        ";

        exit();

    } else {

        $message =
            "Error updating sample: " .
            mysqli_error($conn);

    }

}


// ======================================================
// GET SAMPLE DATA
// ======================================================

$sql = "SELECT
            s.*,
            p.P_NAME

        FROM `sample` s

        LEFT JOIN `paitents` p
        ON s.P_ID = p.P_ID

        WHERE s.SAMPLE_ID = '$sample_id'";


$result = mysqli_query(
    $conn,
    $sql
);


if (!$result) {

    die(
        "Error fetching sample: " .
        mysqli_error($conn)
    );

}


if (mysqli_num_rows($result) == 0) {

    die("Sample not found.");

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

    <title>
        Update Sample
    </title>


    <style>

        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }


        body {

            margin: 0;

            background: #f4f7fb;

        }


        /* ================= HEADER ================= */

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

            background: #2563eb;

            color: white;

            text-decoration: none;

            padding: 10px 18px;

            border-radius: 5px;

        }


        .header a:hover {

            background: #1d4ed8;

        }


        /* ================= CONTAINER ================= */

        .container {

            width: 600px;

            max-width: 95%;

            margin: 40px auto;

        }


        /* ================= FORM BOX ================= */

        .form-box {

            background: white;

            padding: 30px;

            border-radius: 10px;

            box-shadow:
                0 3px 10px
                rgba(0,0,0,0.08);

        }


        .form-box h2 {

            text-align: center;

            color: #1e293b;

            margin-top: 0;

            margin-bottom: 25px;

        }


        /* ================= FORM GROUP ================= */

        .form-group {

            margin-bottom: 20px;

        }


        .form-group label {

            display: block;

            margin-bottom: 7px;

            font-weight: bold;

            color: #334155;

        }


        .form-group input,
        .form-group textarea {

            width: 100%;

            padding: 11px;

            border: 1px solid #cbd5e1;

            border-radius: 5px;

            font-size: 15px;

        }


        .form-group textarea {

            height: 120px;

            resize: vertical;

        }


        .form-group input:focus,
        .form-group textarea:focus {

            outline: none;

            border-color: #2563eb;

        }


        /* ================= READONLY ================= */

        .readonly {

            background: #f1f5f9;

            color: #64748b;

        }


        /* ================= BUTTONS ================= */

        .buttons {

            display: flex;

            gap: 10px;

            margin-top: 25px;

        }


        .update-button {

            flex: 1;

            background: #2563eb;

            color: white;

            border: none;

            padding: 12px;

            border-radius: 5px;

            font-size: 16px;

            cursor: pointer;

        }


        .update-button:hover {

            background: #1d4ed8;

        }


        .cancel-button {

            flex: 1;

            background: #64748b;

            color: white;

            text-decoration: none;

            text-align: center;

            padding: 12px;

            border-radius: 5px;

            font-size: 16px;

        }


        .cancel-button:hover {

            background: #475569;

        }


        /* ================= MESSAGE ================= */

        .message {

            background: #fee2e2;

            color: #dc2626;

            border: 1px solid #fecaca;

            padding: 12px;

            border-radius: 5px;

            margin-bottom: 20px;

            text-align: center;

        }


        /* ================= INFO ================= */

        .info-box {

            background: #f1f5f9;

            padding: 12px;

            border-radius: 5px;

            margin-bottom: 20px;

            color: #334155;

        }


        .info-box strong {

            color: #1e293b;

        }


        @media(max-width:600px) {

            .buttons {

                flex-direction: column;

            }

        }

    </style>

</head>


<body>


<!-- ==================================================
     HEADER
================================================== -->

<div class="header">

    <h2>
        Update Sample
    </h2>


    <a href="SAMPLES.php">
        ← Samples
    </a>

</div>



<!-- ==================================================
     MAIN CONTAINER
================================================== -->

<div class="container">


    <div class="form-box">


        <h2>
            Edit Sample Details
        </h2>


        <?php

        if ($message != "") {

            echo "
            <div class='message'>
                " .
                htmlspecialchars($message) .
                "
            </div>
            ";

        }

        ?>


        <!-- SAMPLE INFORMATION -->

        <div class="info-box">

            <strong>
                Sample ID:
            </strong>

            <?php

            echo htmlspecialchars(
                $row['SAMPLE_ID']
            );

            ?>

            <br><br>


            <strong>
                Appointment ID:
            </strong>

            <?php

            echo htmlspecialchars(
                $row['APT_ID']
            );

            ?>

            <br><br>


            <strong>
                Patient Name:
            </strong>

            <?php

            if (!empty($row['P_NAME'])) {

                echo htmlspecialchars(
                    $row['P_NAME']
                );

            } else {

                echo "-";

            }

            ?>

        </div>



        <!-- ==================================================
             UPDATE FORM
        ================================================== -->

        <form method="POST">


            <!-- SAMPLE DATE -->

            <div class="form-group">

                <label>
                    Sample Date
                </label>

                <input
                    type="date"
                    name="sample_date"
                    value="<?php

                    echo htmlspecialchars(
                        $row['SAMPLE_DATE']
                    );

                    ?>"
                    required
                >

            </div>



            <!-- SAMPLE TIME -->

            <div class="form-group">

                <label>
                    Sample Time
                </label>

                <input
                    type="time"
                    name="sample_time"
                    value="<?php

                    echo htmlspecialchars(
                        $row['SAMPLE_TIME']
                    );

                    ?>"
                    required
                >

            </div>



            <!-- RESULT -->

            <div class="form-group">

                <label>
                    Result
                </label>

                <textarea
                    name="result"
                    placeholder="Enter sample result"
                    required
                ><?php

                echo htmlspecialchars(
                    $row['RESULT']
                );

                ?></textarea>

            </div>



            <!-- BUTTONS -->

            <div class="buttons">

                <button
                    type="submit"
                    name="update"
                    class="update-button"
                >

                    Update Sample

                </button>


                <a
                    href="SAMPLES.php"
                    class="cancel-button"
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