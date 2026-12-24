<?php

session_start();


// ======================================================
// CHECK LOGIN
// ======================================================

if (!isset($_SESSION['S_ID'])) {

    header("Location: LOGIN.php");
    exit();

}


// ======================================================
// GET LOGGED-IN ASSISTANT ID
// ======================================================

$current_staff_id = (int)$_SESSION['S_ID'];


// ======================================================
// DATABASE CONNECTION
// ======================================================

require_once "db_connection.php";


// ======================================================
// GET SEARCH TEXT
// ======================================================

$search = isset($_GET['search'])
    ? trim($_GET['search'])
    : "";


// ======================================================
// PROTECT SEARCH TEXT
// ======================================================

$search = mysqli_real_escape_string(
    $conn,
    $search
);


// ======================================================
// FETCH APPOINTMENTS
// ======================================================

$sql = "

    SELECT

        A.APT_ID,
        A.P_ID,
        P.P_NAME,
        A.APT_DATE,
        A.APT_TIME,
        A.P_ADDRESS,
        A.GENDER,
        A.AGE,
        A.PHONE_NO,
        A.TEST,
        A.APT_STATUS,
        A.ASSIGNED_TO

    FROM appointements AS A

    LEFT JOIN paitents AS P

        ON A.P_ID = P.P_ID

    WHERE

        A.APT_ID LIKE '%$search%'

        OR A.P_ID LIKE '%$search%'

        OR P.P_NAME LIKE '%$search%'

        OR A.APT_DATE LIKE '%$search%'

        OR A.APT_TIME LIKE '%$search%'

        OR A.P_ADDRESS LIKE '%$search%'

        OR A.GENDER LIKE '%$search%'

        OR A.AGE LIKE '%$search%'

        OR A.PHONE_NO LIKE '%$search%'

        OR A.TEST LIKE '%$search%'

        OR A.APT_STATUS LIKE '%$search%'

    ORDER BY

        A.APT_ID DESC

";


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


<style>

/* ==================================================
   STATUS FORM
================================================== */

.status-form {

    margin: 0;

}


/* ==================================================
   STATUS SELECT
================================================== */

.status-select {

    padding: 8px 10px;

    border: 1px solid #cbd5e1;

    border-radius: 5px;

    font-size: 14px;

    cursor: pointer;

    background: white;

    min-width: 130px;

}


/* ==================================================
   PENDING
================================================== */

.status-select.pending {

    background: #fef3c7;

    color: #92400e;

    border-color: #f59e0b;

}


/* ==================================================
   IN PROCESS
================================================== */

.status-select.in-process {

    background: #dbeafe;

    color: #1e40af;

    border-color: #3b82f6;

}


/* ==================================================
   COMPLETED
================================================== */

.status-select.completed {

    background: #dcfce7;

    color: #166534;

    border-color: #22c55e;

}


/* ==================================================
   CANCELLED
================================================== */

.status-select.cancelled {

    background: #f8d7da;

    color: #721c24;

    border-color: #dc3545;

}


/* ==================================================
   DISABLED
================================================== */

.status-select:disabled {

    cursor: not-allowed;

    opacity: 0.65;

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

</style>


<table>


    <!-- ==================================================
         TABLE HEADER
    ================================================== -->

    <tr>

        <th>
            Appointment ID
        </th>

        <th>
            Patient Name
        </th>

        <th>
            Appointment Date
        </th>

        <th>
            Appointment Time
        </th>

        <th>
            Address
        </th>

        <th>
            Gender
        </th>

        <th>
            Age
        </th>

        <th>
            Phone No.
        </th>

        <th>
            Test
        </th>

        <th>
            Status
        </th>

    </tr>


<?php


// ======================================================
// CHECK DATA
// ======================================================

if (mysqli_num_rows($result) > 0) {


    while (
        $row = mysqli_fetch_assoc($result)
    ) {


        // ==================================================
        // GET APPOINTMENT ID
        // ==================================================

        $apt_id = isset(
            $row['APT_ID']
        )
            ? (int)$row['APT_ID']
            : 0;


        // ==================================================
        // GET CURRENT STATUS
        // ==================================================

        $current_status = isset(
            $row['APT_STATUS']
        )
            ? trim($row['APT_STATUS'])
            : "";


        // ==================================================
        // EMPTY STATUS = PENDING
        // ==================================================

        if ($current_status == "") {

            $current_status = "pending";

        }


        // ==================================================
        // LOWERCASE STATUS
        // ==================================================

        $status_lower =
            strtolower(
                $current_status
            );


        // ==================================================
        // STATUS CSS CLASS
        // ==================================================

        $status_class =
            str_replace(
                " ",
                "-",
                $status_lower
            );


        // ==================================================
        // GET ASSIGNED ASSISTANT ID
        // ==================================================

        $assigned_to = isset(
            $row['ASSIGNED_TO']
        )
            ? (int)$row['ASSIGNED_TO']
            : 0;


        // ==================================================
        // CHECK SAME ASSISTANT
        // ==================================================

        $same_assistant = (

            $current_staff_id != 0

            &&

            $current_staff_id == $assigned_to

        );


        // ==================================================
        // CHECK PENDING
        // ==================================================

        $is_pending = (

            $status_lower == "pending"

        );


        // ==================================================
        // ENABLE STATUS DROPDOWN ONLY WHEN:
        //
        // LOGGED-IN ASSISTANT
        //        ==
        // ASSIGNED_TO
        //
        // AND
        //
        // STATUS == PENDING
        // ==================================================

        $status_enabled = (

            $same_assistant

            &&

            $is_pending

        );

?>


        <tr>


            <!-- ==================================================
                 APPOINTMENT ID
            ================================================== -->

            <td>

                <?php

                echo htmlspecialchars(
                    $row['APT_ID']
                );

                ?>

            </td>


            <!-- ==================================================
                 PATIENT NAME
            ================================================== -->

            <td>

                <?php

                if (
                    !empty(
                        $row['P_NAME']
                    )
                ) {

                    echo htmlspecialchars(
                        $row['P_NAME']
                    );

                } else {

                    echo "-";

                }

                ?>

            </td>


            <!-- ==================================================
                 APPOINTMENT DATE
            ================================================== -->

            <td>

                <?php

                if (

                    !empty(
                        $row['APT_DATE']
                    )

                    &&

                    $row['APT_DATE']
                    !=
                    "0000-00-00"

                ) {

                    echo date(
                        "d-m-Y",
                        strtotime(
                            $row['APT_DATE']
                        )
                    );

                } else {

                    echo "-";

                }

                ?>

            </td>


            <!-- ==================================================
                 APPOINTMENT TIME
            ================================================== -->

            <td>

                <?php

                if (
                    !empty(
                        $row['APT_TIME']
                    )
                ) {

                    echo date(
                        "h:i A",
                        strtotime(
                            $row['APT_TIME']
                        )
                    );

                } else {

                    echo "-";

                }

                ?>

            </td>


            <!-- ==================================================
                 ADDRESS
            ================================================== -->

            <td>

                <?php

                if (
                    !empty(
                        $row['P_ADDRESS']
                    )
                ) {

                    echo htmlspecialchars(
                        $row['P_ADDRESS']
                    );

                } else {

                    echo "-";

                }

                ?>

            </td>


            <!-- ==================================================
                 GENDER
            ================================================== -->

            <td>

                <?php

                if (
                    !empty(
                        $row['GENDER']
                    )
                ) {

                    echo htmlspecialchars(
                        $row['GENDER']
                    );

                } else {

                    echo "-";

                }

                ?>

            </td>


            <!-- ==================================================
                 AGE
            ================================================== -->

            <td>

                <?php

                if (
                    $row['AGE'] !== null
                    &&
                    $row['AGE'] !== ""
                ) {

                    echo htmlspecialchars(
                        $row['AGE']
                    );

                } else {

                    echo "-";

                }

                ?>

            </td>


            <!-- ==================================================
                 PHONE
            ================================================== -->

            <td>

                <?php

                if (
                    !empty(
                        $row['PHONE_NO']
                    )
                ) {

                    echo htmlspecialchars(
                        $row['PHONE_NO']
                    );

                } else {

                    echo "-";

                }

                ?>

            </td>


            <!-- ==================================================
                 TEST
            ================================================== -->

            <td>

                <?php

                if (
                    !empty(
                        $row['TEST']
                    )
                ) {

                    echo htmlspecialchars(
                        $row['TEST']
                    );

                } else {

                    echo "-";

                }

                ?>

            </td>


            <!-- ==================================================
                 STATUS
            ================================================== -->

            <td>

                <form
                    method="GET"
                    action="SAMPLE.php"
                    class="status-form"
                >


                    <!-- ==================================================
                         SEND APPOINTMENT ID
                    ================================================== -->

                    <input
                        type="hidden"
                        name="APT_ID"
                        value="<?php

                        echo htmlspecialchars(
                            $apt_id
                        );

                        ?>"
                    >


                    <!-- ==================================================
                         SEND STAFF ID
                    ================================================== -->

                    <input
                        type="hidden"
                        name="S_ID"
                        value="<?php

                        echo htmlspecialchars(
                            $current_staff_id
                        );

                        ?>"
                    >


                    <!-- ==================================================
                         SEND STATUS
                    ================================================== -->

                    <select

                        name="APT_STATUS"

                        class="status-select <?php

                        echo htmlspecialchars(
                            $status_class
                        );

                        ?>"

                        <?php

                        if (
                            !$status_enabled
                        ) {

                            echo "disabled";

                        }

                        ?>

                        onchange="this.form.submit();"
                    >


                        <!-- ==================================================
                             PENDING
                        ================================================== -->

                        <option
                            value="pending"

                            <?php

                            if (
                                $status_lower
                                ==
                                "pending"
                            ) {

                                echo "selected";

                            }

                            ?>
                        >

                            Pending

                        </option>


                        <!-- ==================================================
                             IN PROCESS
                        ================================================== -->

                        <option
                            value="in process"

                            <?php

                            if (
                                $status_lower
                                ==
                                "in process"
                            ) {

                                echo "selected";

                            }

                            ?>
                        >

                            In Process

                        </option>


                        <!-- ==================================================
                             COMPLETED
                        ================================================== -->

                        <option
                            value="completed"

                            <?php

                            if (
                                $status_lower
                                ==
                                "completed"
                            ) {

                                echo "selected";

                            }

                            ?>
                        >

                            Completed

                        </option>


                        <!-- ==================================================
                             CANCELLED
                        ================================================== -->

                        <?php

                        if (
                            $status_lower
                            ==
                            "cancelled"
                        ) {

                        ?>

                            <option
                                value="cancelled"
                                selected
                            >

                                Cancelled

                            </option>

                        <?php

                        }

                        ?>


                    </select>

                </form>

            </td>


        </tr>


<?php

    }


} else {

?>


    <!-- ==================================================
         NO DATA
    ================================================== -->

    <tr>

        <td
            colspan="10"
            class="no-data"
        >

            No Appointments Found.

        </td>

    </tr>


<?php

}


?>


</table>


<?php

mysqli_close($conn);

?>