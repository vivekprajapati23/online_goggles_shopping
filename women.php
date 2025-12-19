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
            background-color:palevioletred;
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
         /*item and items css*/
         .items
        {
            display: grid;
            grid-template-columns: repeat(4,1fr);
            padding: 30px 20px;
            grid-column-gap: 20px;
            grid-row-gap: 30px;

        }
        .items img
        {
            width: 100%;
            height: 200px;
            object-fit: cover;
            cursor: pointer;
            transition: 0.2s ease;
        }
        .items img:hover
        {
            transform: scale(1.08);
        }
        .item button
        {
            padding: 5px 30px;
            border: none;
            outline: none;
            background-color: palevioletred;
            color: white;
            cursor: pointer;
            border-radius: 4px;
            font-size: 15px;
            display: block;
            margin: 0 auto;
            transition: 0.2s all;
        }
        .item button:hover
        {
            transform: scale(1.04);
        }
        @media  screen and (max-width: 1000px)
        {
         .items
         {
            grid-template-columns: repeat(2,1fr);
         }   
        }
        @media  screen and (max-width: 768px)
        {
         .items
         {
            grid-template-columns: repeat(1,1fr);
         }   
        }
        span
        {
            text-decoration: line-through;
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
        <section class="items">
        <div class="item">
                <img src="pic/aa.jpg" alt="">
                <h4>1.Classic Bold Frame</h4>
                <h3><b>Rs.499</b></h3>
                <button onclick="location.href='order.php'">ORDER NOW</button>
            </div>
            <div class="item">
                <img src="pic/bb.jpg" alt="">
                <h4>2.purple Glasses slim frame UV protected</h4>
                <h3><b>Rs.359</b></h3>
                <button onclick="location.href='order.php'">ORDER NOW</button>
            </div> 
            <div class="item">
                <img src="pic/cc.jpg" alt="" name="pid">
                <h4>3.Fully chocolate Color Glassesand frame </h4>
                <h3><span>MRP.1350</span>  Rs.599</h3>
                <button onclick="location.href='order.php'">ORDER NOW</button>
            </div> 
            <div class="item">
                <img src="pic/dd.jpg" alt="" name="pid">
                <h4>4.Bluest Shade Trenddy frame</h4>
                <h3><b>Rs.475</b></h3>
                <button onclick="location.href='order.php'">ORDER NOW</button>
            </div>
             <div class="item">
                <img src="pic/ee.jpg" alt="" name="pid">
                <h4>5.Rounded darkest Pink frame and Glasses</h4>
                <h3><b>Rs.349</b></h3>
                <button onclick="location.href='order.php'">ORDER NOW</button>
            </div>
            <div class="item">
                <img src="pic/ff.jpg" alt="" name="pid">
                <h4>6.Dark Blue color shade fashion frame designed</h4>
                <h3><b><span>MRP.1500</span>  Rs.699</b></h3>
                <button onclick="location.href='order.php'">ORDER NOW</button>
            </div>
            <div class="item">
                <img src="pic/gg.jpg" alt="" name="pid">
                <h4>7.Orangest color slim frame and protected Glasses</h4>
                <h3><b>Rs.549</b></h3>
                <button onclick="location.href='order.php'">ORDER NOW</button>
            </div>
            <div class="item">
                <img src="pic/hh.jpg" alt="" name="pid">
                <h4>8.Fully transparent Glasses Trending frame</h4>
                <h3><b>Rs.899</b></h3>
                <button onclick="location.href='order.php'">ORDER NOW</button>
            </div>
            <div class="item">
                <img src="pic/ii.jpg" alt="" name="pid">
                <h4>9.Light and Dark chocolate Rounded googles </h4>
                <h3><b>Rs.619</b></h3>
                <button onclick="location.href='order.php'">ORDER NOW</button>
            </div>
            <div class="item">
                <img src="pic/jj.jpg" alt="" name="pid">
                <h4>10.Diamond bashed trending Glasses</h4>
                <h3><b><span>MRP.1000</b>  Rs.999</span></h3>
                <button onclick="location.href='order.php'">ORDER NOW</button>
            </div>
            <div class="item">
                <img src="pic/kk.jpg" alt="" name="pid">
                <h4>11.Unbreakable type Glasses dark purple</h4>
                <h3><b>Rs.250</b></h3>
                <button onclick="location.href='order.php'">ORDER NOW</button>
            </div>
            <div class="item">
                <img src="pic/ll.jpg" alt="" name="pid">
                <h4>12.Black,Bluest mix color type of googles </h4>
                <h3><b>Rs.499</b></h3>
                <button onclick="location.href='order.php'">ORDER NOW</button>
            </div>
            <div class="item">
                <img src="pic/mm.jpg" alt="" name="pid">
                <h4>13.Rounded UV protected</h4>
                <h3><b><span>MRP.1899</span>  Rs.349</b></h3>
                <button onclick="location.href='order.php'">ORDER NOW</button>
            </div>
            <div class="item">
                <img src="pic/oo.jpg" alt="" name="pid">
                <h4>14.Simple and purple bashed theme </h4>
                <h3><b>Rs.449</b></h3>
                <button onclick="location.href='order.php'">ORDER NOW</button>
            </div>
            <div class="item">
                <img src="pic/pp.jpg" alt="" name="pid">
                <h4>15.chocolate Trending Frame</h4>
                <h3><b><span>MRP.1899</span>  Rs.849</b></h3>
                <button onclick="location.href='order.php'">ORDER NOW</button>
            </div>
        </section>
    
</header>
</body>
</html>