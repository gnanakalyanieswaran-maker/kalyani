<?php
$id=$_GET["id"];
$name=$_GET["name"];
$age=$_GET["age"];
$dateofbirth=$_GET["dateofbirth"];
$class=$_GET["class"];
$fathername=$_GET["fathername"];
$mothername=$_GET["mothername"];
$address=$_GET["address"];

$connect=mysqli_connect("localhost","root","Omsai@","crud");
$query="insert into student(id,name,age,dateofbirth,class,fathername,mothername,address) values('$id','$name','$age','$dateofbirth','$class','$fathername','$mothername','$address')";
$result=mysqli_query($connect,$query);
if($result){
    echo"successfull";
    header("location:view.php");
}

?>