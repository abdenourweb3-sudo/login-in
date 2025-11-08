<?php
$conn = new mysqli ("localhost","root","","users");

if($conn-> connect_error){
    die("no contect".$conn->connect_error);
}

$name= $_POST['name'];
$email= $_POST['email'];
$password= $_POST['password'];

$sql = "INSERT INTO users (name,email,password)VALUE('$name','$email','$password')";
if($conn->query($sql)===TRUE){
    echo"<h2>login corected!</h2>";
    echo"<p>name:$name</p>";
    echo"<p>email:$email</p>";
    echo"<p>password:$password</p>";
}else{
    echo"false:".$conn->connect_error;
}
$conn-> close();
?>