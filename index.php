<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ONLINE GOOGLE FRAME PURHASE</title>
  <style>
    header
{
    height: 100vh;
    width: 100%;
    background:linear-gradient(rgba(0,0,0,0.8),rgba(0,0,0,0.2)) ,url('pic/logo.webp');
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
.hey
{
    max-width: 650px;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%,-50%);
    text-align: center;
    color: aliceblue;
}
.hey span
{
    letter-spacing: 5px;
}
.hey h1
{
    font-size: 2.5em;
    font-family: Verdana, Geneva, Tahoma, sans-serif;
}
.hey a
{
    text-decoration: none;
    background: red;
    color: white;
    padding: 10px 20px;
    letter-spacing: 5px;
    transition: 0.4s;
}
.hey a:hover
{
    background: transparent;
    border: 1px solid red;
}
  </style>
</head>
<body>
    <header>
        <nav>
            <div class="logo"><img src="pic/logoo.jpg" alt="" class="setlogo"></div>
            <div class="menu">
                <a href="#">HOME</a>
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
        <section class="hey">
            <span>SEXYY FRAMES</span>
            <h1>ONLINE GOGGLES FRAME SHOPPING</h1><br>
            <a href="men.php">SHOP NOW</a><br><br><br>
        </section>
    </header>
    
</body>
</html>
<?php include ('footer-etc/footer.php'); ?>
