<?php
$connect=mysqli_connect("localhost","root","Omsai@","crud");
$query="select * from student";
$solution=mysqli_query($connect,$query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1" cell padding="10">
        <tr>
            <th>id</th>
            <th>name</th>
            <th>age</th>
            <th>dateofbirth</th>
            <th>class</th>
            <th>fathername</th>
            <th>mothername</th>
            <th>address</th>
        </tr>
        <?php
        while($a=mysqli_fetch_assoc($solution)){
        ?>
        <tr>
            <td><?php echo$a['id'];?></td>
            <td><?php echo$a['name'];?></td>
            <td><?php echo$a['age'];?></td>
            <td><?php echo$a['dateofbirth'];?></td>
            <td><?php echo$a['class'];?></td>
            <td><?php echo$a['fathername'];?></td>
            <td><?php echo$a['mothername'];?></td>
            <td><?php echo$a['address'];?></td>
            <td>
                <button><a href="edit.php ? id=<?php echo $a['id'];?>">edit</a></button>
                <button><a href="update.php ? id=<?php echo $a['id'];?>">update</a></button>
                <button><a href="delete.php ? id=<?php echo $a['id'];?>">delete</a></button>
            </td>
        </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>