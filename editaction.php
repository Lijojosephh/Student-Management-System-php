<?php
session_start();
include("db_connect.php");
//check login
if(!isset($_SESSION['student_id'])){
    header("location:login.php");
    exit;
}
$user_id=$_SESSION['student_id'];
echo"user===".$user_id;
//if (isset($_POST[''])){
$Full_Name=$_POST['Full_Name'];
$email=$_POST['Email'];
$username=$_POST['Username'];
$password=$_POST['Password'];
$languages=$_POST['languages'];
$district=$_POST['District'];
$gender=$_POST['Gender'];
echo $Full_Name;
    $sql="update users set
    Full_Name =  '$Full_Name',
    Email ='$email',
    Username='$username',
    languages='$languages',
    District='$district',
    Gender='$gender'
      WHERE id =$user_id";
       
  if(mysqli_query($conn,$sql)){
    echo"<script>
    alert('profile updated successfully');
    window.location.href='student_home.php';
    </script>";
  }  
  else{
    echo"error updating profile!";
  }
  //}
  ?>