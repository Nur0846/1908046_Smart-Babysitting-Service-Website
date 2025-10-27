<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pricing section</title>

    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    <!--font style-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Font+Name&display=swap">

    <!-- custom css file link  -->
    
    <link rel="stylesheet" href="price-plan.css">


</head>
<body>
    <!-- header section starts  -->

    <?php include('navbar.php');  ?>

    <!-- header section ends -->

      <!-- pricing section starts  -->
      <br><br><br> <br><br><br> <br><br> 
<section class="pricing up-and-down" id="pricing">

<h1 style=" text-align: center;color:brown;font-size:40px;font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif"class="heading">our pricing plans</h1>

<div class="box-container">
     
    <div class="box" style="background: url(images/card-bg1.png) no-repeat;">
        <h3 style="font-size:45px">Basic</h3>
        <div style="font-size:30px"class="price">6,000tk</div>
        <p style="text-transform: none;text-align: justify;"><b>1.Affordable Monthly Package:</b>Enjoy the convenience of a cost-effective monthly subscription, granting you unlimited access to our extensive babysitter database. <br><br><b>2.Full-Day Coverage:</b>Need childcare from morning till evening? Our Basic Plan ensures your child's care is covered throughout the entire day.<br><br><b>3.Trusted Babysitters:</b>Gain access to a network of trusted and background-checked babysitters who prioritize your child's safety and well-being.<br><br><b>4.Early Learning Activities:</b>Engage your child's curiosity with basic early learning activities that encourage their growth and development. </p>
        <a href="http://localhost/project/register.php" class="btn">select plan</a>
    </div>

    <div class="box" style="background: url(images/card-bg2.png) no-repeat;">
        <span class="choise">best <br> choice</span>
        <h3 style="font-size:45px">Advanced</h3>
        <div style="font-size:30px" class="price">8,000tk</div>
        <p style="text-transform: none;text-align: justify;"><b>1.Convenient Monthly Subscription: </b>Elevate your childcare experience with our premium monthly subscription, providing unmatched quality and convenience.<br><br><b>2.Extended Hours: </b>Ensure your child's needs are met with care from morning till midnight, offering you the flexibility you require.<br><br><b>3.Exclusive Offer:</b>Enjoy the advantage of an exclusive offer, giving you the option to customize your plan based on your unique requirements.<br><br><b>4.Special 15-Day Nightcare:</b>Take advantage of our special offer and receive 15 days of dedicated night care, providing you with additional support during nighttime hours.</p>
        <a href="http://localhost/project/register.php" class="btn">select plan</a>
    </div>

    <div class="box middle" style="background: url(images/card-bg3.png) no-repeat;">
        <h3 style="font-size:45px">Premium</h3>
        <div style="font-size:30px" class="price">10,000tk</div>
        <p style="text-transform: none;text-align: justify;"><b>1.Comprehensive Monthly Package:</b>Experience the ultimate childcare solution with our all-inclusive monthly subscription tailored to your family's needs.<br><br><b>2.Health and Wellness:</b>Prioritize your child's well-being with access to on-site health services, ensuring their health is monitored and attended to by professionals.<br><br><b>3.Playground Access:</b>Foster your child's physical development and enjoyment with full access to our secure and enriching playground facilities.<br><br><b>4.Dinner Included:</b>Relax knowing that your child's nutritional needs are fully met with a nutritious dinner provided during their stay.<br><br><b>5.24/7 Support:</b>Our dedicated support team is available around the clock to address any queries or concerns you may have.</p>
        <a href="http://localhost/project/register.php" class="btn">select plan</a>
    </div>

</div>

</section>
<br>
<!-- pricing section ends -->

<!-- footer section starts  -->

<?php include('footer.php');  ?>
     
     <!-- footer section ends -->

</body>
</html>