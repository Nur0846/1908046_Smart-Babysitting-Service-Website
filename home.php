<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baby-setting Website</title>

    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    <!--font style-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Font+Name&display=swap">

    <!-- custom css file link  -->
    
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="h1.css">


</head>
<body>

<!-- header section starts  -->

    <?php include('navbar.php');  ?>

<!-- header section ends -->

 <!-- home section starts  -->

    <section class="home background" id="home">

    <div class="content">
    <h1 >Welcome to Brighton Baby Sitting</h1><br>
    <h3><i>your trusted partner for exceptional child care</i> </h3>
    <p style="font-size:21px">Our experienced team provides a safe, nurturing environment where your child's well-being and happiness come first. Experience peace of mind with our flexible and reliable services. Join us at Brighton Baby Sitting and give your little one the care they deserve.</p>
    <a href="http://localhost/our%20file/about-us.php" class="btn">see more</a>
    </div>

    <div class="image">
    <br><br><br><br><br><br><br> <br><br><br><br><br><br><br><br><br><br><br>
    <img src="home-img.png" alt="">
    
    </div>

    </section>

<!-- home section ends -->


<!-- service section starts  -->
<br><br>
<h1 style="font-size:40px;color:brown;font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;" class="heading"> Services  </h1>
<div class="container">
        <div class="block">
            <i class="fas fa-graduation-cap"></i>
            <br><br>
            <h2 style="font-size:24px">Professional Nanny</h2>
            <br>
            <p style="text-transform: none; font-size:18px;padding:1rem 0; text-align:justify">Our team consists of highly skilled and dedicated nanny who are passionate about the care and helping a child to achieve their goals.</p>
        </div>
        <div class="block">
            <i class="fas fa-chalkboard-teacher"></i>
            <br><br>
            <h2  style="font-size:24px">Overnight care</h2>
            <br>
            <p style="text-transform: none; font-size:18px;padding:1rem 0; text-align:justify">Overnight babysitting with love and expertise. We prioritize your child's comfort, providing peace of mind for parents throughout the night. Trust us for exceptional care.</p>
        </div>
        <div class="block">
            <i class="far fa-clock"></i>
            <br><br>
            <h2 style="font-size:24px">Always on Time</h2>
            <br>
            <p style="text-transform: none; font-size:18px;padding:1rem 0; text-align:justify">Punctuality is a core value at our institution. Our teachers and staff always strive to start classes on time, respecting the valuable time of our students.</p>
        </div>
        <div class="block">
            <i class="fas fa-heart"></i>
            <br><br>
            <h2  style="font-size:24px">We Are Passionate</h2>
            <br>
            <p style="text-transform: none; font-size:18px;padding:1rem 0; text-align:justify">Passion drives us to excel in our work. We are enthusiastic about education and are dedicated to making a positive impact on the lives of our students.</p>
        </div>
        
    </div>
    <div class="see-more-container">
       
        <a href="http://localhost/our%20file/survice.php" class="butn">See More</a>
    </div>
<!-- service section ends -->

<br><br><br><br>



<!-- feature section starts  -->

<?php include('feature.php');  ?>
   
<!-- feature section ends -->


<!-- stuff section starts  -->

<?php include('stuff.php');  ?>
   
<!-- stuff section ends -->


<!-- footer section starts  -->

     <?php include('footer.php');  ?>
     
<!-- footer section ends -->

    </body>
    </html>