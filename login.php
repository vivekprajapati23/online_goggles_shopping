<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
        .login-page{
            position: absolute;
            top:50%;
            left: 50%;
            transform: translate(-50%,-50%);
            width: 400px;
        }
        .login-page h1{
            font-size: 30px;
            text-align: center;
            text-transform: uppercase;
            margin: 20px 0;
        }
        .login-page p{
            font-size: 20px;
            margin: 5px 0;
        }
        .login-page input{
            font-size: 15px;
            padding: 10px 5px;
            width:90%;
            border:  5;
            border-radius: 5px;
            outline: none;
        }
        .login-page button{
            font-size: 18px;
            font-weight: bold;
            margin: 15px 0;
            padding: 10px 10px;
            width: 50%;
            border: 5px;
            border-radius: 5px;
            background-color: #fff;
        
        }
        .login-page button:hover{
            color: rgb(31, 219, 44);
        }
        .login-page  a
        {
            color: #fff;
            border: 1px solid white;
        }
        .login-page a:hover{
            background-color: transparent;
            border: 1px solid rgb(94, 255, 0);
            color: rgb(94, 255, 0);
        }
    </style>
</head>
<body>
<div class="login-page">
    <form action="#" method="POST">
        <h1>Enter Your Login Id</h1>
        <p>Email id:</p>
        <input type="email" name="email" required>
        <p>Password:</p>
        <input type="password" name="password" required><br>
        <br>
        <button type="submit" name="submit">Login</button>
        <h3>Registration your Details
            <a href="register.php">Registration</a>
        </h3>
    </form>
</div>
</body>
</html>

<?php
session_start();
include './connection.php';
if($_POST)
{
    $emaill =$_POST['email'];
    $passwordd = $_POST['password'];

    $q = mysqli_query($conn , "select * from customerr where email = '{$emaill}' and password = '{$passwordd}'");

    $count = mysqli_num_rows($q);
    $row = mysqli_fetch_array($q);
    if($count == 1)
    {
        $_SESSION['cid'] = $row['cid'];
        $_SESSION['cname'] = $row['cname'];
        $_SESSION['email'] = $row['email'];

        header("location:index.php");

    }
    else
    {
         echo "<script>alert('Login Failed');</script>";

    }
}
?>