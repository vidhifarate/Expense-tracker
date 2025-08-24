<?php
include("config.php");
session_start();
if(!isset($_SESSION["email"])){
    header("Location: login.php");
    exit();
}

$sess_email = $_SESSION["email"];
$sql = "SELECT id, firstname, lastname, email, profile_path FROM users WHERE email = '$sess_email'";
$result = $con->query($sql);

if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
        $userid = $row["id"];
        $firstname = $row["firstname"];
        $lastname = $row["lastname"];
        $username = $row["firstname"] . " " . $row["lastname"];
        $useremail = $row["email"];
        $userprofile = !empty($row["profile_path"]) ? "uploads/" . $row["profile_path"] : "uploads/default_profile.png";
    }
} else {
    $userid = "GHX1Y2";
    $username = "John Doe";
    $useremail = "mailid@domain.com";
    $userprofile = "uploads/default_profile.png";
}
?>
