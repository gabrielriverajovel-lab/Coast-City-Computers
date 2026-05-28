<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contact - Coast City Computers</title>
</head>
<body>

  <?php include "CCC_Header.php"; ?>

  <div class="page-wrapper">

    <div class="page-hero">
      <h2>Contact Us</h2>
      <p>Have a question or ready to bring your machine in? Drop us a line and we'll get back to you fast.</p>
    </div>

    <div class="card">
      <h2>Send Us a Message</h2>
      <div class="form-group">
        <label for="cust_name">Your Name</label>
        <input type="text" name="cust_name" id="cust_name" placeholder="Enter your name" />
      </div>
      <div class="form-group">
        <label for="cust_email">Your Email</label>
        <input type="email" name="cust_email" id="cust_email" placeholder="Enter your email address" />
      </div>
      <input type="submit" value="Send Message" />
    </div>

    <div class="cta-row">
      <a href="CCC_home.php" class="btn btn-outline">Back to Home</a>
      <a href="CCC_About.php" class="btn btn-outline">About Us</a>
    </div>

  </div>

  <?php include "CCC_Footer.php"; ?>

</body>
</html>
