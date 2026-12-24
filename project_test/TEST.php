<?php

session_start();


// ======================================================
// DATABASE CONNECTION
// ======================================================

require_once "db_connection.php";


// ======================================================
// UPDATE TEST STATUS
// ======================================================

if (isset($_POST['update_status'])) {

    $test_id = mysqli_real_escape_string(
        $conn,
        $_POST['test_id']
    );

    $status = mysqli_real_escape_string(
        $conn,
        $_POST['status']
    );


    // Only allow Available or Unavailable

    if (
        $status == "Available" ||
        $status == "Unavailable"
    ) {

        $update_sql = "UPDATE `tests`
                       SET STATUS = '$status'
                       WHERE TEST_ID = '$test_id'";


        if (mysqli_query($conn, $update_sql)) {

            header("Location: TEST.php");
            exit();

        } else {

            die(
                "Error updating status: " .
                mysqli_error($conn)
            );

        }

    }

}


// ======================================================
// GET ALL TESTS
// ======================================================

$sql = "SELECT *
        FROM `tests`
        ORDER BY TEST_ID ASC";


$result = mysqli_query(
    $conn,
    $sql
);


if (!$result) {

    die(
        "SQL Error: " .
        mysqli_error($conn)
    );

}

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
        Manage Tests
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


        /* ==================================================
           HEADER
        ================================================== */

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


        .header a:hover {

            background: #1d4ed8;

        }


        /* ==================================================
           CONTAINER
        ================================================== */

        .container {

            width: 95%;

            margin: 30px auto;

        }


        /* ==================================================
           ADD BUTTON
        ================================================== */

        .add {

            display: inline-block;

            margin-bottom: 20px;

            background: #16a34a;

            color: white;

            padding: 12px 18px;

            text-decoration: none;

            border-radius: 5px;

            font-size: 15px;

        }


        .add:hover {

            background: #15803d;

        }


        /* ==================================================
           TABLE CONTAINER
        ================================================== */

        .table-container {

            width: 100%;

            overflow-x: auto;

        }


        /* ==================================================
           TABLE
        ================================================== */

        table {

            width: 100%;

            border-collapse: collapse;

            background: white;

            min-width: 900px;

            box-shadow:
                0 3px 10px
                rgba(0, 0, 0, 0.08);

        }


        table th {

            background: #334155;

            color: white;

            padding: 15px;

            white-space: nowrap;

        }


        table td {

            padding: 12px;

            text-align: center;

            border-bottom:
                1px solid #ddd;

            vertical-align: middle;

        }


        table tr:hover {

            background: #f8fafc;

        }


        /* ==================================================
           TEST NAME
        ================================================== */

        .test-name {

            font-weight: bold;

            color: #1e293b;

        }


        /* ==================================================
           DESCRIPTION
        ================================================== */

        .description {

            text-align: left;

            min-width: 250px;

            line-height: 22px;

            color: #475569;

        }


        /* ==================================================
           PRICE
        ================================================== */

        .price {

            font-weight: bold;

            color: #166534;

        }


        /* ==================================================
           STATUS FORM
        ================================================== */

        .status-form {

            margin: 0;

            display: flex;

            justify-content: center;

            align-items: center;

            gap: 8px;

        }


        /* ==================================================
           STATUS SELECT
        ================================================== */

        .status-select {

            padding: 8px 10px;

            border: 1px solid #cbd5e1;

            border-radius: 5px;

            font-size: 14px;

            background: white;

            cursor: pointer;

        }


        .status-select:focus {

            outline: none;

            border-color: #2563eb;

        }


        /* ==================================================
           UPDATE STATUS BUTTON
        ================================================== */

        .status-button {

            background: #2563eb;

            color: white;

            border: none;

            padding: 8px 13px;

            border-radius: 5px;

            cursor: pointer;

            font-size: 14px;

        }


        .status-button:hover {

            background: #1d4ed8;

        }


        /* ==================================================
           NO DATA
        ================================================== */

        .no-data {

            text-align: center;

            padding: 20px;

            color: #dc2626;

            font-weight: bold;

        }


        /* ==================================================
           RESPONSIVE
        ================================================== */

        @media(max-width: 900px) {

            .container {

                width: 98%;

            }

        }

    </style>

</head>


<body>


<!-- ======================================================
     HEADER
====================================================== -->

<div class="header">


    <h2>

        Test Management

    </h2>


    <a href="ADMIN_DASHBOARD.php">

        ← Dashboard

    </a>


</div>



<!-- ======================================================
     MAIN CONTAINER
====================================================== -->

<div class="container">


    <!-- ==================================================
         TABLE
    ================================================== -->

    <div class="table-container">


        <table>


            <tr>

                <th>
                    Test ID
                </th>

                <th>
                    Test Name
                </th>

                <th>
                    Price (₹)
                </th>

                <th>
                    Description
                </th>

                <th>
                    Report Time
                </th>

                <th>
                    Status
                </th>

            </tr>



            <?php


            // ==================================================
            // DISPLAY TESTS
            // ==================================================

            if (
                mysqli_num_rows($result) > 0
            ) {


                while (
                    $row =
                    mysqli_fetch_assoc($result)
                ) {

            ?>


                <tr>


                    <!-- TEST ID -->

                    <td>

                        <?php

                        echo htmlspecialchars(
                            $row['TEST_ID']
                        );

                        ?>

                    </td>



                    <!-- TEST NAME -->

                    <td class="test-name">

                        <?php

                        echo htmlspecialchars(
                            $row['TEST_NAME']
                        );

                        ?>

                    </td>



                    <!-- PRICE -->

                    <td class="price">

                        ₹<?php

                        echo number_format(
                            $row['PRICE'],
                            2
                        );

                        ?>

                    </td>



                    <!-- DESCRIPTION -->

                    <td class="description">

                        <?php

                        echo htmlspecialchars(
                            $row['DESCRIPTION']
                        );

                        ?>

                    </td>



                    <!-- REPORT TIME -->

                    <td>

                        <?php

                        echo htmlspecialchars(
                            $row['REPORT_TIME']
                        );

                        ?>

                    </td>



                    <!-- STATUS -->

                    <td>


                        <form
                            method="POST"
                            class="status-form"
                        >


                            <!-- TEST ID -->

                            <input
                                type="hidden"
                                name="test_id"
                                value="<?php

                                echo htmlspecialchars(
                                    $row['TEST_ID']
                                );

                                ?>"
                            >


                            <!-- STATUS -->

                            <select
                                name="status"
                                class="status-select"
                                required
                            >


                                <option
                                    value="Available"
                                    <?php

                                    if (
                                        $row['STATUS']
                                        ==
                                        'Available'
                                    ) {

                                        echo 'selected';

                                    }

                                    ?>
                                >

                                    Available

                                </option>


                                <option
                                    value="Unavailable"
                                    <?php

                                    if (
                                        $row['STATUS']
                                        ==
                                        'Unavailable'
                                    ) {

                                        echo 'selected';

                                    }

                                    ?>
                                >

                                    Unavailable

                                </option>


                            </select>



                            <!-- UPDATE -->

                            <button
                                type="submit"
                                name="update_status"
                                class="status-button"
                            >

                                Update

                            </button>


                        </form>


                    </td>


                </tr>


            <?php

                }

            } else {

            ?>


                <tr>

                    <td
                        colspan="6"
                        class="no-data"
                    >

                        No Tests Found.

                    </td>

                </tr>


            <?php

            }

            ?>


        </table>


    </div>


</div>


</body>

</html>


<?php

mysqli_close($conn);

?>