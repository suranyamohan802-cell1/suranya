
<?php
 
if(isset($_POST['email'])) {
 
 
    // EDIT THE 2 LINES BELOW AS REQUIRED
 
    $email_to = "info@completo.in";
 
    $email_subject = "Mail from Completo website";
 
     
 
     
 
    function died($error) {
 
        // your error code can go here
 
        echo "<h1>Whoops!</h1><h2>There appears to be something wrong with your completed form.</h2>";
 
        echo "<strong><p>The following items are not specified correctly.</p></strong><br />";
 
        echo $error."<br /><br />";
 
        echo "<p>Return to the form and try again.</p><br />";
        echo "<p><a href='index.php'>return to the homepage</a></p>";
        die();
        
 
    }
  
 
    $name = $_POST['name']; // required
 
    $email = $_POST['email']; // required
 
    $phone = $_POST['phone']; // required
 
    $website = $_POST['website']; //not required
 
    $message = $_POST['message']; //  not required
 
     
 
    $error_message = "";
 
    $email_exp = '/^[A-Za-z0-9._%-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,4}$/';
 
  // if(!preg_match($email_exp,$email_from)) {
 
  //   $error_message .= '<li><p>The completed e-mail address appears to be incorrect<p></li>';
 
  // }
 
  //   $string_exp = "/^[A-Za-z .'-]+$/";
 
  // if(!preg_match($string_exp,$first_name)) {
 
  //   $error_message .= '<li><p>First name appears to be wrong</p></li>';
 
  // }
 
  // if(!preg_match($string_exp,$last_name)) {
 
  //   $error_message .= '<li><p>Last name appears to be wrong</p></li>';
 
  // }
 
  // if(strlen($comments) < 2) {
 
  //   $error_message .= '<li><p>Message appears to be incorrect</p></li>';
 
  // }
 
  // if(strlen($error_message) > 0) {
 
  //   died($error_message);
 
  // }
 
    $email_message = "Form details are given below.\n\n";
 
     
 
    function clean_string($string) {
 
      $bad = array("content-type","bcc:","to:","cc:","href");
 
      return str_replace($bad,"",$string);
 
    }
 

 
    $email_message .= "Name: ".clean_string($name)."\n";
 
    $email_message .= "Email Addres: ".clean_string($email)."\n";
 
    $email_message .= "Phone Number: ".clean_string($phone)."\n";
 
    $email_message .= "Website: ".clean_string($website)."\n";
 
    $email_message .= "Message: ".clean_string($message)."\n";
 
      
 
// create email headers
 
$headers = 'From: '.$email_from."\r\n".
 
'Reply-To: '.$email_from."\r\n" .
 
'X-Mailer: PHP/' . phpversion();
 
@mail($email_to, $email_subject, $email_message, $headers);  
 
?>
 

 
<!-- include your own success html here -->
<!doctype html>

<html lang="en">



<head>

    <meta charset="utf-8">

    <title>Completo Manufacturing Solutions</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/png" href="assets/img/fav.png">

    <!--fontawesome Icons-->

    <link rel="stylesheet" href="assets/font/css/font-awesome.min.css" rel="stylesheet">

    <!--Boostrap-->

    <link href="assets/css/bootstrap.min.css" rel="stylesheet">

    <!--Custom Style-->

    <link href="assets/css/styles.css" rel="stylesheet">

</head>



<body id="id_body">

    <header>

        <nav class="navbar navbar-expand-md fixed-top bg-white">

            <div class="container">

                <a class="navbar-brand" href="index.html"><img src="assets/img/completo-logo.png" alt=""/></a>

          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">

            <i class="fa fa-bars" aria-hidden="true"></i>

          </button>

          <div class="collapse navbar-collapse" id="navbarCollapse">

            <ul class="navbar-nav ml-auto mr-auto">
  
              <li class="nav-item">
  
                <a class="nav-link" href="index.html">Company</a>
  
              </li>
  
              <li class="nav-item">
  
                <a class="nav-link" href="casting.html">Casting</a>
  
              </li>
  
              <li class="nav-item">
  
                <a class="nav-link" href="forging.html">Forging</a>
  
              </li>
  
              <li class="nav-item">
  
                <a class="nav-link" href="machining.html">Machining</a>
  
              </li>
  
              <li class="nav-item active">
  
                <a class="nav-link" href="contact.html">Contact</a>
  
              </li>
  
            </ul>
  
            <div class="wlt-c-com-social-link">
  
              <ul>
  
                <li><a href="#"><i class="fa fa-facebook"></i></a></li>
  
                <!-- <li><a href="#"><i class="fa fa-twitter"></i></a></li> -->
  
                <li><a href="#"><i class="fa fa-instagram"></i></a></li>
  
                <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
  
              </ul>
  
            </div>
  
          </div>

            </div>

        </nav>

    </header>

    <main role="main">

        <div class="container">

            <nav aria-label="breadcrumb">

                <ol class="breadcrumb">

                  <li class="breadcrumb-item"><a href="index.html">Company</a></li>

                  <li class="breadcrumb-item active" aria-current="page">Thank You</li>

                </ol>

            </nav>

           

            <div class="wlt-c-com-content py-5">

                <div class="row">

                    <div class="col-12 col-sm-12 col-md-12 col-lg-8 col-xl-8 text-center offset-lg-2 offset-xl-2">

                        <h2><span>Thank You</span> For Your Message</h2>
                        <p>We will get back to you as soon as Possible...</p>

                    </div>

                </div>

            </div>

        </div>

    </main>

    <footer>

      <div class="wlt-c-com-footer-top">
  
        <div class="container">
  
          <div class="row">
  
            <div class="col-12 col-sm-12 col-md-12 col-lg-6 col-xl-6">
  
              <div class="wlt-c-com-footer-about">
  
                <h2>About Company</h2>
  
                <p class="text-justify">Completo Manufacturing Solutions offers its clients a comprehensive and satisfying manufacturing solutions, offering competitive prices by ensuring outstanding quality and adhering to stipulated shipment deadlines. It serves as a single point contact for the clients for designing and developing of various products by casting, forging and precision machining.</p>
  
              </div>
  
            </div>
  
            <div class="col-12 col-sm-12 col-md-12 col-lg-6 col-xl-6">
  
              <div class="wlt-c-com-footer-contact">
  
                <h2>Address</h2>
  
                <p>007-A, Yamuna, Sreevatsa Sankara,
  
                  Kalapatty, Coimbatore - 641 035, India.</p>
  
                <p><a href="mailto:info@completo.in">info@completo.in</a></p>
  
                <p><a href="tel:09986919133">(+91) 99869 19133</a><br />
  
                  <a href="tel:042246473624">(+91) 422 46473624</a>
  
                </p>
  
              </div>
  
            </div>
  
          </div>
  
        </div>
  
      </div>
  
      <div class="wlt-c-com-copyright">
  
        <div class="container">
  
          <div class="row">
  
            <div class="col-12 col-sm-12 col-md-12 col-lg-8 col-xl-8">
  
              <p>Copyright © <script>document.write(new Date().getFullYear())</script> <a href="#">Completo.</a> All Right Reserved. Designed and Developed by <a
  
                  href="https://widelast.com">Widelast Technology Pvt Ltd.</a></p>
  
            </div>
  
            <div class="col-12 col-sm-12 col-md-12 col-lg-4 col-xl-4">
  
              <p class="float-right back-to-top"><a href="#">
  
                  <i class="fa fa-angle-up" aria-hidden="true"></i>
  
                  Top</a></p>
  
            </div>
  
          </div>
  
        </div>
  
      </div>
  
    </footer>

    <script src="assets/js/jquery-3.3.1.slim.min.js"></script>

    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/popper.min.js"></script>

</body>

</html>
 
<?php
 
}
 
?>