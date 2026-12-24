<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "online blood collection system"
);

if (!$conn) {
    die(
        "Connection Failed: " .
        mysqli_connect_error()
    );
}

?>