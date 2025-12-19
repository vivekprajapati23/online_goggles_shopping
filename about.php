<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
          header
        {
            height: 15vh;
            width: 100%;
            background-color:black;
            background-size: cover;
            font-family: sans-serif;

        }
        nav{
            width: 100%;
            height: 100px;
            color: rgb(251, 249, 249);
            display: flex;
            justify-content: space-around;
            align-items: center;
        }
        .setlogo
        {
            height: 50px;
            width: 70px;
        }        .menu a{
            text-decoration: none;
            color: rgb(239, 243, 246);
            padding: 10px 20px;
            font-size: 20px;
            position: relative;

        }
        .menu a:before{
            content: ' ' ;
            position: absolute;
            top: 0;
            left: 0;
            height: 45px;
            width: 0%;
            border-bottom: 2px solid rgb(56, 31, 220);
            transition: 0.6 linear;
            
        }
        .menu a:hover:before{
            width: 90%;
        }
        .register a
        {
            text-decoration: none;
            color: rgb(239, 243, 246);
            padding: 10px 20px;
            font-size: 20px;
            background-color: rgb(184, 26, 26);
            border-radius: 10px;
            transition: 0.4s;
        }
        .register a:hover{
            background-color: transparent;
            border: 1px solid red;
        }
      .about-design
      {
        text-align: left;
        padding-top: 2%;
        padding-bottom: 8%;
        font-size: 20px;
       
        margin-left: 15%;
        margin-right: 15%;
        font-family: Georgia, 'Times New Roman', Times, serif;
        
      }
        footer{
            padding-top: 50px;
            height: 50vh;
            width: 1332px;
            background-color: white;
        }
      
    </style>
</head>
<body>
<header>
        <nav>
            <div class="logo"><img src="pic\logoo.jpg" alt="" class="setlogo"></div>
            <div class="menu">
                <a href="index.php">HOME</a>
                <a href="men.php">MENS</a>
                <a href="women.php">WOMEN</a>
                <a href="kid.php">KIDS</a>
                <a href="myorder.php">MYORDERS</a>
                <a href="about.php">ABOUT</a>
                <a href="logout.php">LOGOUT</a>
            </div>
            <div class="register">
                <a href="register.php">Register</a>
            </div>
        </nav>

<div class="about-design">
       <h1> About Us </h1>
       
   <p> 
    Welcome to our goggles Project! We are passionate about providing amazing frames to our customers with the convenience of online ordering.
   </p><br>
   <p>
    Our mission is to deliver high-quality goggles prepared with verityes of colors, straight to your doorstep.
    </p><br>
<p>
At goggles Order Project, we believe in customer satisfaction above all else. That's why we strive to provide exceptional service and an unforgettable culinary experience.
</p>
</div>
</header>
<footer>

</footer>
</body>
</html>
<?php include ('footer-etc/footer.php'); ?>