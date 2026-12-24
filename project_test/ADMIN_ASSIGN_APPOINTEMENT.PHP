<?php

session_start();



// DATABASE CONNECTION


require_once "db_connection.php";



// CHECK REQUEST


if (
    !isset($_POST['assign_staff']) ||
    !isset($_POST['apt_id']) ||
    !isset($_POST['staff_id'])
) {

    header(
        "Location: ADMIN_APPOINTEMENT.php"
    );

    exit();

}



// GET VALUES


$apt_id = mysqli_real_escape_string(
    $conn,
    $_POST['apt_id']
);

$staff_id = mysqli_real_escape_string(
    $conn,
    $_POST['staff_id']
);


$staff_sql = "
    SELECT S_ID
    FROM `lab_staff`
    WHERE S_ID = '$staff_id'
    AND S_DESIGNATION = 'Lab Assistant'
    LIMIT 1
";


$staff_result = mysqli_query(
    $conn,
    $staff_sql
);


if (!$staff_result) {

    die(
        "Staff Query Error : " .
        mysqli_error($conn)
    );

}


if (
    mysqli_num_rows(
        $staff_result
    ) == 0
) {

    echo "
    <script>

        alert(
            'Invalid Lab Assistant selected.'
        );

        window.location.href =
            'ADMIN_APPOINTEMENT.php';

    </script>
    ";

    exit();

}



// CHECK APPOINTMENT


$appointment_sql = "
    SELECT APT_ID
    FROM `appointements`
    WHERE APT_ID = '$apt_id'
    LIMIT 1
";


$appointment_result = mysqli_query(
    $conn,
    $appointment_sql
);


if (!$appointment_result) {

    die(
        "Appointment Query Error : " .
        mysqli_error($conn)
    );

}


if (
    mysqli_num_rows(
        $appointment_result
    ) == 0
) {

    echo "
    <script>

        alert(
            'Appointment not found.'
        );

        window.location.href =
            'ADMIN_APPOINTEMENT.php';

    </script>
    ";

    exit();

}


$update_sql = "
    UPDATE `appointements`

    SET
        ASSIGNED_STAFF_ID = '$staff_id'

    WHERE
        APT_ID = '$apt_id'
";


if (
    mysqli_query(
        $conn,
        $update_sql
    )
) {

    echo "
    <script>

        alert(
            'Appointment assigned successfully!'
        );

        window.location.href =
            'ADMIN_APPOINTEMENT.php';

    </script>
    ";

    exit();

}

else {

    echo "
    <script>

        alert(
            'Error assigning appointment: " .
            addslashes(
                mysqli_error($conn)
            ) .
            "'
        );

        window.location.href =
            'ADMIN_APPOINTEMENT.php';

    </script>
    ";

    exit();

}


mysqli_close($conn);

?>