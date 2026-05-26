<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .navbar{
    display: flex;
    justify-content: space-evenly;
    align-items: center;
    background-color: rgb(114, 193, 222);
    color: blue;
    font-weight: bold;
    font-size: 30px;
    height: 150px;
}
.navbar img{
    height: 80px;
    width: 80px;

}
.kal{
    display: flex;
    justify-content: space-evenly;
    align-items: center;
    padding: 20px 20px 20px 20px;
}
.yuvan{
    padding: 60px 80px;
}
.navbar ul{
    display: flex;
    list-style: none;
    font-size: 15px;
    

}
.navbar ul li a{
    padding: 10px 50px;
    border-style: solid;
    text-decoration: none;

}
.thamarai{
    background-color: aquamarine;
    font-size: 20px;
}
        
    </style>
</head>
<body>
    <header class="navbar">
    <div class="kal">
        <img src="TGY.jpg" alt="">
        <div class="yuvan">TGY INTERNATIONAL SCHOOL</div></div>  
    <nav >
        <ul>
        <li><a href="">HOME</a></li>
        <li><a href="">CONTACT</a></li>
        <li><a href="">ACADEMICS</a></li>
        <li><a href="">ABOUT</a></li>
        </ul>
          
    </nav>
    </div>
    </div>
    
    </header>
    <center>
        <form class="thamarai" action="create.php" method="get">
            <label for="id">ID</label><br>
            <input type="int" name="id" id="id"><br><br>
            
            <label for="name">NAME</label><br>
            <input type="text" name="name" id="name"><br><br>
            
            <label for="age">AGE</label><br>
            <input type="int" name="age" id="age"><br><br>
            
            <label for="dateofbirth">DOB</label><br>
            <input type="date" name="dateofbirth" id="dateofbirth"><br><br>
            
            <label for="class">CLASS</label><br>
            <input type="text" name="class" id="class"><br><br>
            
            <label for="fathername">FATHERNAME</label><br>
            <input type="text" name="fathername" id="fathername"><br><br>
            
            <label for="mothername">MOTHERNAME</label><br>
            <input type="text" name="mothername" id="mothername"><br><br>
            
            <label for="address">ADDRESS</label><br>
            <input type="text" name="address" id="address"><br><br>
            
            <input type="submit">
        </form>
    </center>
</body>
</html>