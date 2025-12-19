<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTRATION PAGE</title>
    <style>
        *{
            padding: 0;
            margin: 0;
            font-family: sans-serif;
        }
        body{
            background-color: teal;
            background-size: cover;
            color: #fff
            
        }
        .register-page{
            position: absolute;
            top:50%;
            left: 50%;
            transform: translate(-50%,-50%);
            width: 400px;
            
            
        }
        .register-page h1{
            font-size: 30px;
            text-align: center;
            text-transform: uppercase;
            margin: 20px 0;
        }
        .register-page p{
            font-size: 20px;
            margin: 5px 0;
        }
        .register-page input{
            font-size: 15px;
            padding: 10px 5px;
            width:90%;
            border:  5;
            border-radius: 5px;
            outline: none;
        }
        .register-page button{
            font-size: 18px;
            font-weight: bold;
            margin: 15px 0;
            padding: 10px 10px;
            width: 50%;
            border: 0;
            border-radius: 5px;
            background-color: #fff;
        }
        .register-page button:hover{
            color: red;
        }
        .register-page a{
            color: #fff;
            border: 1px solid white;
        }
        .register-page a:hover{
            background-color: transparent;
            border: 1px solid rgb(94, 255, 0);
            color: rgb(94, 255, 0);
        }
       
    </style>
</head>
<body>
<div class="register-page">
    <h1>Register your deatils</h1>
    <form action="#" method="POST">
        <p>User Name:</p>
        <input type="text" name="cname" placeholder="username" required>
        <p>Phone Number:</p>
        <input type="number" name="pno" placeholder="Phoneno"  required>
        <p>Email:</p>
        <input type="email" name="email" placeholder="email" required>
        <p>Password:</p>
        <input type="password" name="password" placeholder="password" required>
        <p>Comform password:</p>
        <input type="password" name="cpassword" id="password" placeholder="same as password" required>
        <br>
        <button type="submit" name="submit">REGISTRATION</button><br>
        <p>You have already login ?
        <a href="login.php">Login</a>
        </p>

    </form>
</div>
</body>
</html>

<?php
session_start();
if(isset($_POST['submit']))
{
    $name = $_POST['cname'];
    $mobile = $_POST['pno'];
    $emaill = $_POST['email'];
    $passwordd = $_POST['password'];
    $cpasswordd = $_POST['cpassword'];
    
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $dbname = 'project';

    $conn = mysqli_connect($host,$user,$pass,$dbname);

    $sql = "INSERT INTO customerr(cname,pno,email,password,cpassword) values ('$name','$mobile','$emaill','$passwordd','$cpasswordd')";

    mysqli_query($conn,$sql);
    echo "Registration complate";

   header("location:login.php");


}
