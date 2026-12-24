<?php


// DATABASE CONNECTION


require_once "db_connection.php";



// GET SEARCH TEXT


$search = isset($_GET['search'])
    ? trim($_GET['search'])
    : "";



// PROTECT SEARCH TEXT


$search = mysqli_real_escape_string(
    $conn,
    $search
);



// FETCH APPOINTMENTS
//
// P_ID        -> PAITENTS.P_ID
// ASSIGNED_TO -> LAB_STAFF.S_ID
//
// S_NAME IS USED TO DISPLAY ASSISTANT NAME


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

        A.ASSIGNED_TO,

        L.S_NAME AS ASSISTANT_NAME

    FROM appointements AS A

    LEFT JOIN paitents AS P

        ON A.P_ID = P.P_ID

    LEFT JOIN lab_staff AS L

        ON A.ASSIGNED_TO = L.S_ID

        AND L.S_DESIGNATION = 'Lab Assistant'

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

        OR A.ASSIGNED_TO LIKE '%$search%'

        OR L.S_NAME LIKE '%$search%'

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



// GET ALL LAB ASSISTANTS


$assistant_sql = "

    SELECT

        S_ID,

        S_NAME

    FROM lab_staff

    WHERE

        S_DESIGNATION = 'Lab Assistant'

    ORDER BY

        S_NAME ASC

";


$assistant_result = mysqli_query(
    $conn,
    $assistant_sql
);


if (!$assistant_result) {

    die(
        "Assistant SQL Error: " .
        mysqli_error($conn)
    );

}

?>


<style>

/* ==================================================
   TABLE
================================================== */

table {

    width: 100%;

    border-collapse: collapse;

}


/* ==================================================
   TABLE HEADER
================================================== */

th {

    background: #1e293b;

    color: white;

    padding: 12px;

    text-align: left;

    white-space: nowrap;

}


/* ==================================================
   TABLE DATA
================================================== */

td {

    padding: 12px;

    border-bottom: 1px solid #e2e8f0;

    vertical-align: middle;

}


/* ==================================================
   DELETE BUTTON
================================================== */

.delete {

    background: #dc2626;

    color: white;

    padding: 8px 15px;

    text-decoration: none;

    border-radius: 5px;

    display: inline-block;

    margin: 2px;

}


.delete:hover {

    background: #b91c1c;

}


/* ==================================================
   STATUS
================================================== */

.status {

    font-weight: bold;

}


/* ==================================================
   ASSIGNED TO
================================================== */

.assigned-to {

    font-weight: bold;

}


/* ==================================================
   ASSISTANT DROPDOWN
================================================== */

.assistant-select {

    padding: 8px 10px;

    border: 1px solid #cbd5e1;

    border-radius: 5px;

    background: white;

    font-size: 14px;

    min-width: 170px;

    cursor: pointer;

}


.assistant-select:focus {

    outline: none;

    border-color: #2563eb;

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
   NOT ASSIGNED
================================================== */

.not-assigned {

    color: #64748b;

    font-weight: normal;

}

</style>


<table>

    <!-- ==================================================
         TABLE HEADER
    ================================================== -->

    <tr>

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

        <th>
            Assigned To
        </th>

        <th>
            Actions
        </th>

    </tr>


<?php


// CHECK DATA


if (
    mysqli_num_rows($result) > 0
) {


   
    // DISPLAY APPOINTMENTS
   

    while (
        $row =
        mysqli_fetch_assoc($result)
    ) {


       
        // APPOINTMENT ID
       

        $APT_ID = isset(
            $row['APT_ID']
        )
            ? $row['APT_ID']
            : "";


       
        // CURRENT STATUS
       

        $current_status =
            isset(
                $row['APT_STATUS']
            )
            ? trim(
                $row['APT_STATUS']
            )
            : "";


       
        // EMPTY STATUS
       

        if (
            empty($current_status)
        ) {

            $current_status =
                "pending";

        }


       
        // STATUS CLASS
       

        $status_class =
            strtolower(
                str_replace(
                    " ",
                    "-",
                    $current_status
                )
            );


       
        // ASSIGNED ASSISTANT ID
       

        $assigned_to =
            isset(
                $row['ASSIGNED_TO']
            )
            ? trim(
                $row['ASSIGNED_TO']
            )
            : "";


       
        // ASSISTANT NAME
       

        $assistant_name =
            isset(
                $row['ASSISTANT_NAME']
            )
            ? trim(
                $row['ASSISTANT_NAME']
            )
            : "";


       
        // CHECK PENDING
       

        $is_pending =
            strtolower(
                $current_status
            )
            ===
            "pending";

?>


        <tr>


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

                }

                else {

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
                    '0000-00-00'

                ) {

                    echo date(
                        "d-m-Y",
                        strtotime(
                            $row['APT_DATE']
                        )
                    );

                }

                else {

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

                }

                else {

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

                }

                else {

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

                }

                else {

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

                }

                else {

                    echo "-";

                }

                ?>

            </td>


            <!-- ==================================================
                 PHONE NUMBER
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

                }

                else {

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

                }

                else {

                    echo "-";

                }

                ?>

            </td>


            <!-- ==================================================
                 STATUS
            ================================================== -->

            <td
                class="status status-<?php

                    echo htmlspecialchars(
                        $status_class
                    );

                ?>"
            >

                <?php

                echo htmlspecialchars(
                    $current_status
                );

                ?>

            </td>


            <!-- ==================================================
                 ASSIGNED TO
            ================================================== -->

            <td class="assigned-to">


<?php


// IF PENDING
// SHOW ASSISTANT DROPDOWN


if ($is_pending) {

?>


                <form
                    method="POST"
                    action="ASSIGN_ASSISTANT.php"
                    style="margin:0;"
                >


                    <!-- ==================================================
                         APPOINTMENT ID
                    ================================================== -->

                    <input
                        type="hidden"
                        name="APT_ID"
                        value="<?php

                        echo htmlspecialchars(
                            $APT_ID
                        );

                        ?>"
                    >


                    <!-- ==================================================
                         ASSISTANT DROPDOWN
                    ================================================== -->

                    <select
                        name="ASSIGNED_TO"
                        class="assistant-select"
                        onchange="this.form.submit();"
                    >


                        <!-- ==================================================
                             DEFAULT OPTION
                        ================================================== -->

                        <option
                            value=""
                            <?php

                            if (
                                empty(
                                    $assigned_to
                                )
                            ) {

                                echo "selected";

                            }

                            ?>
                        >

                            Select Assistant

                        </option>


<?php


// RESET ASSISTANT RESULT POINTER


mysqli_data_seek(
    $assistant_result,
    0
);



// DISPLAY ALL LAB ASSISTANTS


while (
    $assistant =
    mysqli_fetch_assoc(
        $assistant_result
    )
) {


    $assistant_id =
        $assistant['S_ID'];


    $assistant_display_name =
        $assistant['S_NAME'];


   
    // SELECT CURRENT ASSISTANT
   

    $selected = "";

    if (
        (string)$assigned_to
        ===
        (string)$assistant_id
    ) {

        $selected =
            "selected";

    }

?>


                        <option
                            value="<?php

                            echo htmlspecialchars(
                                $assistant_id
                            );

                            ?>"
                            <?php

                            echo $selected;

                            ?>
                        >

                            <?php

                            echo htmlspecialchars(
                                $assistant_display_name
                            );

                            ?>

                        </option>


<?php

}

?>


                    </select>


                </form>


<?php

}



// IF NOT PENDING
// SHOW ASSISTANT NAME


else {

    if (
        !empty(
            $assistant_name
        )
    ) {

?>


                <span>

                    <?php

                    echo htmlspecialchars(
                        $assistant_name
                    );

                    ?>

                </span>


<?php

    }

    elseif (
        !empty(
            $assigned_to
        )
    ) {

?>


                <span>

                    Assistant ID:

                    <?php

                    echo htmlspecialchars(
                        $assigned_to
                    );

                    ?>

                </span>


<?php

    }

    else {

?>


                <span class="not-assigned">

                    Not Assigned

                </span>


<?php

    }

}

?>


            </td>


            <!-- ==================================================
                 ACTIONS
            ================================================== -->

            <td>


<?php

if (
    $APT_ID !== ""
) {

?>


                <a
                    href="ADMIN_DELETE_APPOINTEMENT.php?apt_id=<?php

                        echo urlencode(
                            $APT_ID
                        );

                    ?>"
                    class="delete"

                    onclick="
                        return confirm(
                            'Are you sure you want to delete this appointment?'
                        );
                    "
                >

                    Delete

                </a>


<?php

}

else {

?>


                <span
                    style="
                        color:#dc2626;
                        font-weight:bold;
                    "
                >

                    Invalid ID

                </span>


<?php

}

?>


            </td>


        </tr>


<?php

    }

}



// NO DATA


else {

?>


    <tr>

        <td
            colspan="11"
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


// CLOSE DATABASE CONNECTION


mysqli_close($conn);

?>