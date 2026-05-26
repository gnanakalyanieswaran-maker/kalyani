<?php
$connect=mysqli_connect("localhost","root","Omsai@","crud");
$id=$_GET["id"];
$query="select * from student where id=$id";
echo $query;
$result=mysqli_query($connect,$query);
$a=mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <center>
    <form action="update.php" method="get">
        <label for="id">id</label><br>
        <input type="int" name="id" id="id" value="<?php echo $a['id'];?>"><br><br>
        <label for="name">name</label><br>
        <input type="text" name="name" id="name" value="<?php echo $a['name'];?>"><br><br>
        <label for="age">age</label><br>
        <input type="int" name="age" id="age" value="<?php echo $a['age'];?>"><br><br>
        <label for="dateofbirth">dateofbirth</label><br>
        <input type="date" name="dateofbirth" id="dateofbirth" value="<?php echo $a['dateofbirth'];?>"><br><br>
        <label for="class">class</label><br>
        <input type="int" name="class" id="class" value="<?php echo $a['class'];?>"><br><br>
        <label for="fathername">fathername</label><br>
        <input type="text" name="fathername" id="fathername" value="<?php echo $a['fathername'];?>"><br><br>
        <label for="mothername">mothername</label><br>
        <input type="text" name="mothername" id="mothername" value="<?php echo $a['mothername'];?>"><br><br>
        <label for="address">address</label><br>
        <input type="text" name="address" id="address" value="<?php echo $a['address'];?>"><br><br>
        <input type="submit">
    
    </form>
    </center>
</body>
</html>