<?php
$conn = new mysqli ("localhost","root","","formation");
if($conn->connect_error){
    die("فشل الاتصال:".$conn->connect_error);
}
 
$name = $_POST['name'];
$lastname = $_POST['lastname'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO formation (name,lastname,email,password)VALUE('$name','$lastname','$email','$password')";
if($conn->query($sql)===TRUE){
    echo"<h2>تم تسجيل الدخول بنجاح!</h2>";
    echo"<p>الاسم:$name<p>";
    echo"<p>اللقب:$lastname<p>";
    echo"<p>email:$email<p>";
    echo"<p>password:$password<p>";

}else{
   echo"false:".$conn->connect_error;
}

$conn->close();
?>