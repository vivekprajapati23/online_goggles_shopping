<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css\men.css">
    <style>
      
form {
    width: 350px;
    margin: 50px auto;
    padding: 30px;
    border-radius: 10px;
    background-color: #ffffff;
    box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
    font-family: 'Arial', sans-serif;
}

p {
    font-size: 16px;
    color: #333;
    margin-bottom: 8px;
}

input[type="text"],
input[type="email"],
textarea {
    width: 100%;
    padding: 12px;
    margin-bottom: 20px;
    border: 2px solid #ccc;
    border-radius: 6px;
    font-size: 16px;
    transition: border-color 0.3s ease;
    box-sizing: border-box;
}


input[type="text"]:focus,
input[type="email"]:focus,
textarea:focus {
    border-color: #4CAF50;
    outline: none;
}


button {
    width: 100%;
    padding: 14px;
    background-color: brown;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}


button:hover {
    background-color: blue;
}


@media (max-width: 500px) {
    form {
        width: 90%;
        padding: 20px;
    }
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
                <a href="feedback.php">FEEDBACK</a>
            </div>
            <div class="register">
                <a href="register.php">Register</a>
            </div>
        </nav>
        <form action="#" method="POST">
            <p>Name</p>
            <input type="text" name="cname">
            <p>Email:</p>
            <input type="email" name="email">
            <p>Enter Your Feedback</p>
            <textarea name="feed"></textarea>
            <button type="submit" name="submit">SEND</button><br>
       
        </form>
</header>

</body>
</html>

<?php
session_start();
if(isset($_POST['submit']))
{
    $name = $_POST['cname'];
    $emaill = $_POST['email'];
    $feedback = $_POST['feed'];
    
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $dbname = 'project';

    $conn = mysqli_connect($host,$user,$pass,$dbname);

    $sql = "insert into feedback(cname,email,feed) values ('$name',' $emaill','$feedback')";

    mysqli_query($conn,$sql);
    echo "<script>alert('send your feedback');</script>" ;
    
}
?>