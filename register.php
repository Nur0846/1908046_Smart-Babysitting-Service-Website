<?php

include('./config/config.php');

?>

<?php
if(isset($_POST['submit'])){

   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $price = mysqli_real_escape_string($conn, $_POST['price']);
   $pass = mysqli_real_escape_string($conn, md5($_POST['password']));
   $cpass = mysqli_real_escape_string($conn, md5($_POST['cpassword']));
   $image = $_FILES['image']['name'];
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = 'uploaded_img/'.$image;

   $child_name = mysqli_real_escape_string($conn, $_POST['child_name']);
   $blood_group = mysqli_real_escape_string($conn, $_POST['blood_group']);
   $address = mysqli_real_escape_string($conn, $_POST['address']);
   $start_date = mysqli_real_escape_string($conn, $_POST['start_date']);
   $end_date = mysqli_real_escape_string($conn, $_POST['end_date']);

   $select = mysqli_query($conn, "SELECT * FROM `user_for` WHERE email = '$email' AND password = '$pass'") or die('query failed');

   if(mysqli_num_rows($select) > 0){
      $message[] = 'User already exists'; 
   } else {
      if ($price !== 'Basic' && $price !== 'Premium' && $price !== 'Advanced') {
         $message[] = 'Entered an incorrect price plan. Please choose between "Basic," "Premium," or "Advanced."';
      } elseif($pass != $cpass){
         $message[] = 'Confirm password not matched!';
      } elseif($image_size > 2000000){
         $message[] = 'Image size is too large!';
      } else {
         $insert = mysqli_query($conn, "INSERT INTO `user_for`(name, email, price, password, image, child_name, blood_group, address, start_date, end_date) VALUES('$name', '$email', '$price', '$pass', '$image', '$child_name', '$blood_group', '$address', '$start_date', '$end_date')") or die('query failed');

         if($insert){
            move_uploaded_file($image_tmp_name, $image_folder);
            $message[] = 'Registered successfully!';
            header('location:http://localhost/confirm/confirm.php');
         } else {
            $message[] = 'Registration failed!';
         }
      }
   }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Register</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="style.css">

</head>
<body>
   
<!-- header section starts  -->

<?php include('navbar.php');  ?>

<!-- header section ends -->
<br><br><br><br>

<div class="form-container">

   <form action="" method="post" enctype="multipart/form-data">
      <h3>Register now</h3>
      <?php
      if(isset($message)){
         foreach($message as $msg){
            echo '<div class="message">'.$msg.'</div>';
         }
      }
      ?>
      <input style="text-transform:none" type="text" name="name" placeholder="Enter Gurdian Name" class="box" required>
      <input style="text-transform:none" type="text" name="child_name" placeholder="Child's Name" class="box" required>
      <input style="text-transform:none" type="text" name="blood_group" placeholder="Child's Blood Group" class="box" required>
      <input style="text-transform:none" type="text" name="address" placeholder="Address" class="box" required>
      <input style="text-transform:none" type="email" name="email" placeholder="Enter email" class="box" required>
      <input style="text-transform:none" type="text" name="price" placeholder="Enter price plan (basic/premium/advanced)" class="box" required>
      <span style="font-size:20px; text-align:right">Start Date :</span>
      <input style="text-transform:none" type="date" name="start_date" placeholder="Start Date" class="box" required>
      <span style="font-size:20px; text-align:right">End Date :</span>
      <input style="text-transform:none" type="date" name="end_date" placeholder="End Date" class="box" required>
      <input style="text-transform:none" type="password" name="password" placeholder="Enter password" class="box" required>
      <input style="text-transform:none" type="password" name="cpassword" placeholder="Confirm password" class="box" required>
      <input style="text-transform:none" type="file" name="image" class="box" accept="image/jpg, image/jpeg, image/png">
      <input style="text-transform:none" type="submit" name="submit" value="Register now" class="btn">
      <p>Already have an account? <a href="./login.php">Login now</a></p>
   </form>

</div>
<!-- footer section starts  -->

     <?php include('footer.php');  ?>
     
<!-- footer section ends -->

     
</body>
</html>
