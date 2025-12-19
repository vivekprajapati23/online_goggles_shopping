<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>order complate</title>
</head>
<body>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/men.css">
    <style>
    
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
}


form.order {
    background-color: #fff;
    padding: 20px;
    max-width: 600px;
    margin: 30px auto;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}


form.order label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    font-size: 14px;
    color: #333;
}


form.order input[type="email"],
form.order textarea,
form.order select,
form.order input[type="number"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
    background-color: #f9f9f9;
}


form.order textarea {
    resize: vertical;
}


form.order input[type="radio"] {
    margin-right: 10px;
}


form.order button {
    background-color: #4CAF50;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s;
}

form.order button:hover {
    background-color: #45a049;
}


form.order select {
    background-color: #f9f9f9;
}


@media screen and (max-width: 768px) {
    form.order {
        width: 90%;
        padding: 15px;
    }

    form.order label {
        font-size: 13px;
    }

    form.order input,
    form.order select,
    form.order textarea {
        font-size: 13px;
    }

    form.order button {
        font-size: 15px;
    }
}


body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f9;
    margin: 0;
    padding: 0;
}
.order {
    background-color: white;
    width: 400px;
    margin: 50px auto;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}


label {
    font-size: 16px;
    font-weight: bold;
    color: #333;
    margin-bottom: 5px;
    display: block;
}

input[type="email"],
input[type="number"],
textarea {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
    box-sizing: border-box;
}

textarea {
    resize: vertical;
}

button {
    background-color: #4CAF50;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    width: 100%;
    margin-top: 15px;
}

button:hover {
    background-color: #45a049;
}

input[type="radio"] {
    margin-right: 5px;
}


b {
    font-size: 18px;
}

@media (max-width: 600px) {
    .order {
        width: 90%;
    }
}
h1{
    text-align:center;
    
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
</header>
    <form action="" method="POST" class="order">
                <label for="">Which item you selected select here! ONE TIME VERIFY</label>
                <select name="mens">
                    <option value="not selected">MENS</option>
                    <option>1.Classic Slim Frame Rs.300</option>
                    <option>2.Bold Frame Unbreakable Glass Rs.400</option>
                    <option>3.Shine Bold Glass Bold layer Rs.350</option>
                    <option>4.Classic Slim Frame Slim Glass Design Rs.450</option>
                    <option>5.Blue slim Frame Glass Rs.375</option>
                    <option>6.Black Bold Smart Googles Rs.559</option>
                    <option>7.Dark White and Bluest Frame Rs.450</option>
                    <option>8.Black Dynamic Sexyest Frame Rs.750</option>
                    <option>9.Silver and Black Frame Rs.619</option>
                    <option>10.Transparent Glasses and Gold Color Rs.750</option>
                    <option>11.Fully Black Slim and Thin Glasses Unbreakable Rs.450</option>
                    <option>12.Bluest,Black and Silver Frame Rs.599</option>
                    <option>13.Diamond shape Black Color  Rs.999</option>
                    <option>14.Silver Trending Frame Rs.599</option>
                </select>
                <select name="womens">
                    <option value="not selected">WOMENS</option>
                    <option>1.Classic Bold Frame Rs.499</option>
                    <option>2.purple Glasses slim frame UV protected Rs.359</option>
                    <option>3.Fully chocolate Color Glassesand frame  Rs.599</option>
                    <option>4.Bluest Shade Trenddy frame Rs.475</option>
                    <option>5.Rounded darkest Pink frame and Glasses Rs.349</option>
                    <option>6.Dark Blue color shade fashion frame designed Rs.699</option>
                    <option>7.Orangest color slim frame and protected Glasses Rs.549</option>
                    <option>8.Fully transparent Glasses Trending frame Rs.899</option>
                    <option>9.Light and Dark chocolate Rounded googles Rs.619</option>
                    <option>10.Diamond bashed trending Glasses Rs.999</option>
                    <option>11.Unbreakable type Glasses dark purple Rs.250</option>
                    <option>12.Black,Bluest mix color type of googles Rs.499</option>
                    <option>13.Rounded UV protected Rs.349</option>
                    <option>14.Simple and purple bashed theme Rs.449</option>
                    <option>15.chocolate Trending Frame Rs.849</option>
                </select>
                <select name="kid">
                    <option value="not selected">KIDS</option>
                    <option>1. 3-8 Year old GIRL Pink color Round shape Glass Rs.349</option>
                    <option>2. 4-8 Year old GIRL heart shaped pinkest color Rs.399</option>
                    <option>3. 4-8 year old boy yellow frame Blue Glass frame Rs.350</option>
                    <option>4. 4-9 year old boy fully black color frame and Glass Rs.450</option>
                    <option>5. 4-5 year old boy pink and blue theme  Rs.299</option>
                    <option>6. 3-5 year old boy Black Smart Googles Rs.399</option>
                    <option>7. 3-6 year old GIRL butterfly shape pinkest shade Rs.559 </option>
                    <option>8. 3-5 year old boy Round shape Rs.299</option>
                    <option>9. 4-9 year GIRLand BOY white and pink color Rs.520</option>
                    <option>10. 8 year boys rainbow color square Glass  Rs.750</option>
                    <option>11. 5-10 year old boys unbreakable glass Rs.399</option>
                    <option>12. 1-3 year old boy cute Googles Rs.250</option>
                    <option>13. 2-5 year old GIRL sky blue color Rs.599</option>
                    <option>14. yellow ,black and blue round shape Rs.100</option>
                    <option>15. 8-12 year boy Trending Googles Rs.599</option>
                    <option>16. 8-14 year boys Fully red and Black stylist Googles Rs.649</option>
                    
                </select>
                <label for="email"><b>EMAIL</b></label>
                <input type="email" name="email" rows="10" placeholder="same as Registration email"><br>
                <label for="address">ADDRESS:</label>
                <textarea type="email" name="address" rows="5" placeholder="City,Area,Home no,pincode"></textarea><br>
                <label for="quantity">QUANTITY</label>
                <input type="number" name="quantity" min="1" max="10" placeholder="only 10 items selected"><br>
                <label for="payment">PAYMENT METHOD:=</label><br>
                <label for="cod">CASH ON DELIVERY</label>
                <select name="pay">
                    <option>Cash On Delivery</option>
                    <option>Online</option>
                </select>
                <button type="submit" name="submit">ORDER NOW</button>
    </form>
</html>
<?php

if(isset($_POST['submit']))
{   
    $mens = $_POST['mens'];
    $women = $_POST['womens'];
    $kid = $_POST['kid'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $quantity = $_POST['quantity'];
    $pay = $_POST['pay'];
   

    
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $dbname = 'project';

    $conn = mysqli_connect($host,$user,$pass,$dbname);

    $sql = "INSERT INTO corder(mens,womens,kid,email,address,quantity,pay) values ('$mens','$women','$kid','$email','$address','$quantity','$pay')";

    mysqli_query($conn,$sql);
    echo "<script>alert('Confirm Order');</script>";
    include ('footer-etc/footer.php'); 

}
?>
