<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>myorder Details</title>
      <link rel="stylesheet" href="css/myorder.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }

        
        .container {
            width: 80%;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-top: 30px;
        }

        
        h1 {
            text-align: center;
            color: #333;
        }

       
        .output {
            margin: 10px 0;
            font-size: 1.1em;
            color: #333;
        }

        
        .no-records {
            text-align: center;
            color: red;
            font-size: 1.3em;
            font-weight: bold;
        }

        
        label {
            font-weight: bold;
            color: #007bff;
        }

        p {
            margin: 5px 0;
            line-height: 1.5;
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
</header>


<?php 
include("connection.php"); 
$query = "SELECT * FROM corder"; 
$data = mysqli_query($conn, $query); 
$total = mysqli_num_rows($data);

if ($total != 0) {

    while ($result = mysqli_fetch_assoc($data)) {
        echo "<p class='output'><label>MEN:</label> {$result['mens']}</p>";
        echo "<p class='output'><label>WOMEN:</label> {$result['womens']}</p>";
        echo "<p class='output'><label>KIDS:</label> {$result['kid']}</p>";
        echo "<p class='output'><label>EMAIL:</label> {$result['email']}</p>";
        echo "<p class='output'><label>ADDRESS:</label> {$result['address']}</p>";
        echo "<p class='output'><label>QUANTITY:</label> {$result['quantity']}</p>";
        echo "<p class='output'><label>PAYMENT:</label> {$result['pay']}</p>";
        echo "------------------------------------------------------------------------------------";
    }
} else {
    echo "<p>No records found.</p>";
}
?>

</body>
</html>
