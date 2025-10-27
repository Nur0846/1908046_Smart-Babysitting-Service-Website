<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery with Lightbox</title>

    <!-- Magnific Popup CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="gallery.css">
</head>
<body>
     <!-- header section starts  -->
     <?php include('navbar.php'); ?>
    <!-- header section ends -->
     <!-- gallery section starts  -->
     <br><br><br><br><br><br><br><br>
    <h1 style=" text-align: center;color:brown;font-size:40px;font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif"><b>Photo Gallery</b></h1>

    <div class="gallery">
        <a class="gallery-link" href="http://localhost/our%20file/images/g-1.jpg" >
        <img src="images/g-1.jpg">
        </a>
        <a class="gallery-link"  href="http://localhost/our%20file/images/g-2.jpg">
        <img src="images/g-2.jpg">
        </a>
        <a class="gallery-link"  href="http://localhost/our%20file/images/g-3.webp">
        <img src="images/g-3.webp">
        </a>
        <a class="gallery-link"  href="http://localhost/our%20file/images/g-4.jpeg">
        <img src="images/g-4.jpeg">
        </a>
        <a class="gallery-link" href="http://localhost/our%20file/images/g-5.jpeg" >
        <img src="images/g-5.jpeg">
        </a>
        <a class="gallery-link" href="http://localhost/our%20file/images/g-6.jpg" >
        <img src="images/g-6.jpg">
        </a>
        <a class="gallery-link"  href="http://localhost/our%20file/images/g-7.jpg">
        <img src="images/g-7.jpg">
        </a>
        <a class="gallery-link"  href="http://localhost/our%20file/images/g-8.jpeg">
        <img src="images/g-8.jpeg">
        </a>
        <a class="gallery-link"  href="http://localhost/our%20file/images/g-9.jpg">
        <img src="images/g-9.jpg">
        </a>
        <a class="gallery-link" href="http://localhost/our%20file/images/g-13.jpg" >
        <img src="images/g-13.jpg">
        </a>
        <a class="gallery-link"  href="http://localhost/our%20file/images/g-17.jpg">
        <img src="images/g-17.jpg">
        </a>
        <a class="gallery-link"  href="http://localhost/our%20file/images/g-19.jpg">
        <img src="images/g-19.jpg">
        </a>
        <a class="gallery-link" href="http://localhost/our%20file/images/g-10.jpg" >
        <img src="images/g-10.jpg">
        </a>
        <a class="gallery-link"  href="http://localhost/our%20file/images/g-11.jpg">
        <img src="images/g-11.jpg">
        </a>
        <a class="gallery-link"  href="http://localhost/our%20file/images/g-12.jpg">
        <img src="images/g-12.jpg">
        </a>
      
        
        <!-- Add more images with the same structure -->
    </div>

    <!-- Magnific Popup JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.gallery').magnificPopup({
                delegate: 'a',
                type: 'image',
                gallery: {
                    enabled: true
                }
            });
        });
    </script>
      <!-- footer section starts  -->
      <?php include('footer.php'); ?>
    <!-- footer section ends -->
</body>
</html>
