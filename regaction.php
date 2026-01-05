<?php

include("db_connect.php");
echo "Actionnnnnnnnnnnnnnnnnnnnnnnnnnnnn";
// Check if all required POST fields exist

$Full_Name = $_POST['name'];
$Email = $_POST['email'];
$Password = $_POST['password'];
//$languages  = $_POST['languages'] ;
$district = $_POST['district'];
$gender = $_POST['gender'];
$Username = $_POST['username'];
echo "name" . $Full_Name;

$Languages = "not selected";
if (isset($_POST['lang'])) {
    $Languages = implode(",", $_POST['lang']);
}

$sq = "insert into users (full_Name, Email, Password, languages,district,gender,username)
VALUES ('$Full_Name', '$Email', '$Password', '$Languages', '$district','$gender','$Username')";


echo $sq;

if (mysqli_query($conn, $sq)) {

    echo "<script>
    alert('User registration  successful');
    </script>";



    header("Location: login.php");
    exit();



} else {
    echo "Error: " . mysqli_error($conn);
    echo "<script>
alert('User registration unsuccessful');
</script>";

}

mysqli_close($conn);

?>