
<?
 include('./config/config.php');
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Madhubi & Nur making a website</title>

    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    <!--font style-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Font+Name&display=swap">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="navbar.css">

</head>
<body>

    <!-- header section starts  -->
    
    <?php
    if(isset($_SESSION['user_id']))
    {
        $id = $_SESSION['user_id'];
        echo $id;
        $sql_img = "SELECT image FROM user_for WHERE id='$id'";
        $res_img = mysqli_query($conn,$sql_img);
        $row = mysqli_fetch_assoc($res_img);
    
        if($res_img)
        {
            $image_name = $row['image'];
           // die($image_name);

        }

    }
    else $image_name="logo.png";
  
    ?>

<header>

    <a href="#" class="logo"><i class="fas fa-child"></i><b>Brighton</b></a>

    <div id="menu-bars" class="fas fa-bars"></div>

    <nav class="navbar">
        
        <br><a href="http://localhost/our%20file/home.php">home</a>
        <a href="http://localhost/our%20file/survice.php">services</a>
        <a href="http://localhost/our%20file/price-plan.php">pricing</a>
        <a href="http://localhost/our%20file/gallery.php">gallery</a>
        <a href="http://localhost/our%20file/register.php">registration</a>
        <a href="http://localhost/our%20file/about-us.php">about us</a>
        
        <a href="http://localhost/our%20file/home.php"><img src="./uploaded_img/<?php echo $image_name;?>" height="50px" width="55px" style="border:none;border-radius:50%;"></a>        
    </nav>

</header>

<!-- header section ends -->
<script>

    let menu = document.querySelector('#menu-bars');
    let navbar = document.querySelector('.navbar');
    
    menu.addEventListener('click', () =>{
        menu.classList.toggle('fa-times');
        navbar.classList.toggle('nav-toggle');
    });
    
    window.onscroll = () =>{
        menu.classList.remove('fa-times');
        navbar.classList.remove('nav-toggle');
    }
    
    </script>
    
    </body>
    </html>