<?php

session_start();


// ======================================================
// DATABASE CONNECTION
// ======================================================

require_once "db_connection.php";


$message = "";


// ======================================================
// CHECK BILL ID
// ======================================================

if (
    !isset($_GET['id']) ||
    empty($_GET['id'])
) {

    header("Location: BILL.php");
    exit();

}


$bill_id = intval(
    $_GET['id']
);


// ======================================================
// UPDATE BILL
// ======================================================

if (isset($_POST['update'])) {


    $test_name =
        mysqli_real_escape_string(
            $conn,
            $_POST['test_name']
        );


    $amount =
        mysqli_real_escape_string(
            $conn,
            $_POST['amount']
        );


    $bill_date =
        mysqli_real_escape_string(
            $conn,
            $_POST['bill_date']
        );


    $bill_status =
        mysqli_real_escape_string(
            $conn,
            $_POST['bill_status']
        );


    // ==================================================
    // UPDATE QUERY
    // ==================================================

    $update_sql = "
        UPDATE `bill`
        SET

            TEST_NAME = '$test_name',

            AMOUNT = '$amount',

            BILL_DATE = '$bill_date',

            BILL_STATUS = '$bill_status'

        WHERE BILL_ID = '$bill_id'
    ";


    if (
        mysqli_query(
            $conn,
            $update_sql
        )
    ) {

        header(
            "Location: BILL.php"
        );

        exit();

    } else {

        $message =
            "Error updating bill: " .
            mysqli_error($conn);

    }

}


// ======================================================
// GET BILL DATA
// ======================================================
//
// JOIN is used to get patient name.
//
// ======================================================

$sql = "
    SELECT

        b.*,

        p.P_NAME

    FROM `bill` b

    INNER JOIN `paitents` p
        ON b.P_ID = p.P_ID

    WHERE b.BILL_ID = '$bill_id'

    LIMIT 1
";


$result = mysqli_query(
    $conn,
    $sql
);


if (!$result) {

    die(
        "Bill Query Error : " .
        mysqli_error($conn)
    );

}


if (
    mysqli_num_rows($result) == 0
) {

    die("Bill not found.");

}


$row =
    mysqli_fetch_assoc($result);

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
        Update Bill
    </title>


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
            box-shadow:
                0 3px 10px
                rgba(0, 0, 0, 0.08);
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


        .readonly {
            background: #f1f5f9;
            color: #64748b;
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


        .bill-info {
            background: #f1f5f9;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            color: #334155;
        }


        .bill-info strong {
            color: #1e293b;
        }

    </style>

</head>


<body>


<div class="header">

    <h2>
        Update Bill
    </h2>

    <a href="BILL.php">
        ← Bill Management
    </a>

</div>



<div class="container">

    <div class="form-box">

        <h2>
            Edit Bill Details
        </h2>


        <?php

        if ($message != "") {

            echo "
                <div class='message'>
                    " .
                    htmlspecialchars(
                        $message
                    ) .
                "
                </div>
            ";

        }

        ?>


        <!-- BILL INFORMATION -->

        <div class="bill-info">

            <strong>
                Bill ID:
            </strong>

            <?php

            echo htmlspecialchars(
                $row['BILL_ID']
            );

            ?>

            <br><br>


            <strong>
                Patient:
            </strong>

            <?php

            echo htmlspecialchars(
                $row['P_NAME']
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

        </div>



        <form method="post">


            <!-- TEST NAME -->

            <div class="form-group">

                <label>
                    Test Name
                </label>

                <input
                    type="text"
                    name="test_name"
                    value="<?php
                    echo htmlspecialchars(
                        $row['TEST_NAME']
                    );
                    ?>"
                    required
                >

            </div>



            <!-- AMOUNT -->

            <div class="form-group">

                <label>
                    Amount
                </label>

                <input
                    type="number"
                    name="amount"
                    value="<?php
                    echo htmlspecialchars(
                        $row['AMOUNT']
                    );
                    ?>"
                    step="0.01"
                    min="0"
                    required
                >

            </div>



            <!-- BILL DATE -->

            <div class="form-group">

                <label>
                    Bill Date
                </label>

                <input
                    type="date"
                    name="bill_date"
                    value="<?php
                    echo htmlspecialchars(
                        $row['BILL_DATE']
                    );
                    ?>"
                    required
                >

            </div>



            <!-- BILL STATUS -->

            <div class="form-group">

                <label>
                    Bill Status
                </label>

                <select
                    name="bill_status"
                    required
                >

                    <option
                        value="Pending"
                        <?php

                        if (
                            $row['BILL_STATUS']
                            == 'Pending'
                        ) {

                            echo 'selected';

                        }

                        ?>
                    >
                        Pending
                    </option>


                    <option
                        value="Generated"
                        <?php

                        if (
                            $row['BILL_STATUS']
                            == 'Generated'
                        ) {

                            echo 'selected';

                        }

                        ?>
                    >
                        Generated
                    </option>

                </select>

            </div>



            <!-- BUTTONS -->

            <div class="buttons">

                <button
                    type="submit"
                    name="update"
                    class="update-btn"
                >
                    Update Bill
                </button>


                <a
                    href="BILL.php"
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