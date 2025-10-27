<?php

include 'config.php';
session_start();
$user_id = $_SESSION['user_id'];

if(isset($_POST['update_profile'])){

   $update_name = mysqli_real_escape_string($conn, $_POST['update_name']);
   $update_email = mysqli_real_escape_string($conn, $_POST['update_email']);
   $update_price = mysqli_real_escape_string($conn, $_POST['update_price']); // New price field

   $updated = false; // Flag to check if any field is updated

   if (!empty($update_name) || !empty($update_email) || !empty($update_price)) {
      // Check if any field is updated and proceed with the update
      if ($update_price !== 'Basic' && $update_price !== 'Premium' && $update_price !== 'Advanced') {
         $message[] = 'Please enter a correct price plan (Basic, Premium, or Advanced)';
      } else {
         mysqli_query($conn, "UPDATE `user_for` SET name = '$update_name', email = '$update_email', price = '$update_price' WHERE id = '$user_id'") or die('query failed');
         $updated = true; // Set the flag to true to indicate that a field is updated
         $message[] = 'Profile updated successfully!';
      }
   }

   $old_pass = $_POST['old_pass'];
   $update_pass = mysqli_real_escape_string($conn, md5($_POST['update_pass']));
   $new_pass = mysqli_real_escape_string($conn, md5($_POST['new_pass']));
   $confirm_pass = mysqli_real_escape_string($conn, md5($_POST['confirm_pass']));

   if(!empty($update_pass) || !empty($new_pass) || !empty($confirm_pass)){
      if($update_pass != $old_pass){
         $message[] = 'Old password not matched!';
      } elseif($new_pass != $confirm_pass){
         $message[] = 'Confirm password not matched!';
      } else {
         mysqli_query($conn, "UPDATE `user_for` SET password = '$confirm_pass' WHERE id = '$user_id'") or die('query failed');
         $updated = true; // Set the flag to true to indicate that a field is updated
         $message[] = 'Password updated successfully!';
      }
   }

   $update_image = $_FILES['update_image']['name'];
   $update_image_size = $_FILES['update_image']['size'];
   $update_image_tmp_name = $_FILES['update_image']['tmp_name'];
   $update_image_folder = 'uploaded_img/'.$update_image;

   if(!empty($update_image)){
      if($update_image_size > 2000000){
         $message[] = 'Image is too large';
      } else {
         $image_update_query = mysqli_query($conn, "UPDATE `user_for` SET image = '$update_image' WHERE id = '$user_id'") or die('query failed');
         if($image_update_query){
            move_uploaded_file($update_image_tmp_name, $update_image_folder);
         }
         $updated = true; // Set the flag to true to indicate that a field is updated
         $message[] = 'Image updated successfully!';
      }
   }
   $update_child_name = mysqli_real_escape_string($conn, $_POST['update_child_name']);
   $update_blood_group = mysqli_real_escape_string($conn, $_POST['update_blood_group']);
   $update_address = mysqli_real_escape_string($conn, $_POST['update_address']);
   $update_start_date = mysqli_real_escape_string($conn, $_POST['update_start_date']);
   $update_end_date = mysqli_real_escape_string($conn, $_POST['update_end_date']);

   if (!empty($update_child_name) || !empty($update_blood_group) || !empty($update_address) || !empty($update_start_date) || !empty($update_end_date)) {
      mysqli_query($conn, "UPDATE `user_for` SET child_name = '$update_child_name', blood_group = '$update_blood_group', address = '$update_address', start_date = '$update_start_date', end_date = '$update_end_date' WHERE id = '$user_id'") or die('query failed');
      $updated = true; // Set the flag to true to indicate that a field is updated
      $message[] = 'Child\'s information updated successfully!';}
   if(!$updated) {
      $message[] = 'Please update at least one field';
   }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Update Profile</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="style.css">

</head>
<body>
   
<br><br><br><br>
   
<div class="update-profile">
   <?php
      $select = mysqli_query($conn, "SELECT * FROM `user_for` WHERE id = '$user_id'") or die('query failed');
      if(mysqli_num_rows($select) > 0){
         $fetch = mysqli_fetch_assoc($select);
      }
   ?>

   <form action="" method="post" enctype="multipart/form-data">
      <?php
         if($fetch['image'] == ''){
            echo '<img src="images/default-avatar.png">';
         }else{
            echo '<img src="uploaded_img/'.$fetch['image'].'">';
         }
         if(isset($message)){
            foreach($message as $msg){
               echo '<div class="message">'.$msg.'</div>';
            }
         }
      ?><!-- header section starts  -->

      <?php include('navbar.php');  ?>
      
      <!-- header section ends -->
      <div class="flex">
         <div class="inputBox">
            <span>Username :</span>
            <input type="text" name="update_name" value="<?php echo $fetch['name']; ?>" class="box">
            <span>Your Email :</span>
            <input style="text-transform:none" type="email" name="update_email" value="<?php echo $fetch['email']; ?>" class="box">
            <span>Child's Name :</span>
            <input style="text-transform:none" type="text" name="update_child_name" value="<?php echo $fetch['child_name']; ?>" class="box">
            <span>Blood Group :</span>
            <input style="text-transform:none" type="text" name="update_blood_group" value="<?php echo $fetch['blood_group']; ?>" class="box">
            <span>Your Address :</span>
            <input style="text-transform:none" type="text" name="update_address" value="<?php echo $fetch['address']; ?>" class="box">
            <span>Update Your Price Plan :</span>
            <input type="text" name="update_price" value="<?php echo $fetch['price']; ?>" class="box">
            <span>Start Date :</span>
            <input style="text-transform:none" type="date" name="update_start_date" value="<?php echo $fetch['start_date']; ?>" class="box"> 
            <span>End Date :</span>
            <input style="text-transform:none" type="date" name="update_end_date" value="<?php echo $fetch['end_date']; ?>" class="box"> <!-- New price field -->
            <span>Update Child's Profile Picture :</span>
            <input type="file" name="update_image" accept="image/jpg, image/jpeg, image/png" class="box">
         </div>
         <div class="inputBox">
            <input type="hidden" name="old_pass" value="<?php echo $fetch['password']; ?>">
            <span>Old Password :</span>
            <input style="text-transform:none" type="password" name="update_pass" placeholder="Enter previous password" class="box">
            <span>New Password :</span>
            <input style="text-transform:none" type="password" name="new_pass" placeholder="Enter new password" class="box">
            <span>Confirm Password :</span>
            <input style="text-transform:none" type="password" name="confirm_pass" placeholder="Confirm new password" class="box">
         </div>
      </div>
      <input style="text-transform:none" type="submit" value="Update Profile" name="update_profile" class="btn">
      <a href="home.php" class="delete-btn">Go Back</a>
   </form>

</div>
<!-- footer section starts  -->

<?php include('footer.php');  ?>
     
<!-- footer section ends -->
</body>
</html>
