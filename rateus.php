<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rateus page</title>
      <!--font style-->
      <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Font+Name&display=swap">

      <!-- custom css file link  -->
      
      <link rel="stylesheet" href="rateus.css">
</head>
<body>
    <main>
        <h2 style="color:white; font-size:27px"><b>Rate Our Babysitting Services</b></h2>
        <p style="color:white;font-size:15px;text-transform: none;">We would love to hear about your experience with our babysitting services. Your feedback helps us improve and provide better care for your little ones. Please take a moment to rate our services.</p>

        <form action="submit-rating.php" method="POST">
            <div class="rating">
                <input type="radio" name="rating" id="star5" value="5">
                <label for="star5">5 stars</label>
                <input type="radio" name="rating" id="star4" value="4">
                <label for="star4">4 stars</label>
                <input type="radio" name="rating" id="star3" value="3">
                <label for="star3">3 stars</label>
                <input type="radio" name="rating" id="star2" value="2">
                <label for="star2">2 stars</label>
                <input type="radio" name="rating" id="star1" value="1">
                <label for="star1">1 star</label>
            </div>

            <div class="comment">
                <label for="comment" style="color:black;font-size:15px">Your comment:</label>
                <textarea id="comment" name="comment" rows="4" cols="50" placeholder="Leave a comment about your experience..."></textarea>
            </div>
             <br>
            <button type="submit">Submit Rating</button>
        </form>
    </main>

   
</body>
</html>
