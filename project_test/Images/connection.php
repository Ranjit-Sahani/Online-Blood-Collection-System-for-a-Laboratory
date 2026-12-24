<?php
session_start();

$conn = mysqli_connect("localhost","root","","online blood collection system");
if(!$conn){
    die("Connection Failed : ".mysqli_connect_error());
}

if(isset($_POST['login']))
{
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = mysqli_real_escape_string($conn,$_POST['password']);

    $sql = "SELECT * FROM `lab staff` WHERE S_EMAIL='$email' AND PASSWORD='$password'";
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)==1)
    {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['staff_id']=$row['S_ID'];
        $_SESSION['email']=$row['S_EMAIL'];
        $_SESSION['designation']=$row['S_DESIGNATION'];

        if($row['S_DESIGNATION']=="Admin"){
            header("Location:admin_dashboard.php");
            exit();
        }elseif($row['S_DESIGNATION']=="Lab Assistant"){
            header("Location:lab_assistant_dashboard.php");
            exit();
        }
    }
    else{
        echo "<script>alert('Invalid Email or Password');</script>";
    }
}
?>