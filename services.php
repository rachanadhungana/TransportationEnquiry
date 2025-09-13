<!DOCTYPE html>
<html lang="en">

<?php include("vendor/inc/head.php");?>
<head>
  <style>
    <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            /* Body and Font Styling */
            body {
                font-family: Arial, sans-serif;
                background-color: #f4f4f4;
                color: #333;
            }

            .hero-section {
                background-color: #3a4750;
                color: #fff;
                padding: 40px 20px;
                text-align: center;
            }

            .hero-section .hero-content h2 {
                font-size: 2em;
                margin-bottom: 15px;
            }

            .about-section, .services-section, .why-choose-us {
                padding: 20px;
                background-color: #fff;
                margin: 20px auto;
                max-width: 900px;
                border-radius: 8px;
                box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            }

            .about-section h2, .services-section h2, .why-choose-us h2 {
                font-size: 2em;
                color: #004080;
                margin-bottom: 15px;
            }

            .about-section p, .service p {
                font-size: 1.1em;
                margin-bottom: 15px;
            }

            .services-section .service {
                display: flex;
                align-items: center;
                margin-bottom: 20px;
                padding: 10px;
            }

            .services-section .service .icon {
                font-size: 2em;
                color: #0059b3;
                margin-right: 15px;
            }

            .services-section .service h3 {
                font-size: 1.5em;
                color: #333;
                margin-bottom: 5px;
            }

            .why-choose-us ul {
                list-style-type: none;
                padding-left: 20px;
            }

            .why-choose-us li {
                margin-bottom: 10px;
                font-size: 1.1em;
            }

            .why-choose-us strong {
                color: #0059b3;
            }
    </style>
  </style>

</head>

<body>

  <!-- Navigation -->
  <?php include("vendor/inc/nav.php");?>

  <!-- Page Content -->
  <div class="container">

    <!-- Page Heading/Breadcrumbs -->
    <h1 class="mt-4 mb-3">Our Services
    </h1>

    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a href="index.php">Home</a>
      </li>
      <li class="breadcrumb-item active">Services</li>
    </ol>

    <!-- Image Header -->
    <img class="img-fluid rounded mb-4" src="vendor/img/TT.jpg" alt="">
  <section class="hero-section">
        <div class="hero-content">
            <h2>Connecting Journeys, Simplifying Travel</h2>
            <p>Your one-stop solution for comprehensive transportation information. Discover routes, estimate fares, and access all you need for a smooth journey.</p>
        </div>
    </section>

    <!-- <section class="about-section">
        <h2>About Us</h2>
        <p>At the Transportation Enquiry System, we’re dedicated to revolutionizing the way people access transportation information. Our platform empowers users to make well-informed travel decisions with ease, efficiency, and transparency.</p>
        <p>With a wide array of tools and resources, we provide reliable transportation insights that cater to individual and commercial needs. Join us in making transportation more accessible and efficient for everyone.</p>
    </section> -->

    <section class="services-section">
        <h2>Our Services</h2>
        <div class="service">
            <i class="icon">🛣️</i>
            <h3>Comprehensive Route Planning</h3>
            <p>Find the best routes with minimal delays, tailored to meet your specific travel requirements.</p>
        </div>
        <div class="service">
            <i class="icon">💸</i>
            <h3>Fare Estimations</h3>
            <p>Accurate fare estimates for various routes and modes of transport, helping you plan your budget ahead of time.</p>
        </div>
        <div class="service">
            <i class="icon">🚌</i>
            <h3>Multi-Mode Transport Info</h3>
            <p>Access data on multiple transport modes – buses, microvan, plane, and more – all in one place.</p>
        </div>
        <!-- <div class="service">
            <i class="icon">📈</i>
            <h3>Traffic Condition Reports</h3>
            <p>Analyze typical traffic conditions along your route to avoid common congestion spots and save time.</p>
        </div> -->
        <div class="service">
            <i class="icon">🕘</i>
            <h3>Scheduled Transportation Options</h3>
            <p>View schedules for trains, buses, and shared transport services to organize your day seamlessly.</p>
        </div>
        <div class="service">
            <i class="icon">📞</i>
            <h3>24/7 Customer Assistance</h3>
            <p>Our support team is available around the clock to assist with any queries or issues you might encounter.</p>
        </div>
    </section>

    <section class="why-choose-us">
        <h2>Why Choose Us?</h2>
        <ul>
            <li><strong>Reliability:</strong> We offer precise and verified transportation information.</li>
            <li><strong>Convenience:</strong> All travel data is accessible from a single, user-friendly platform.</li>
            <li><strong>Support:</strong> Assistance is available anytime, helping you travel stress-free.</li>
        </ul>
    </section>
    <!-- Marketing Icons Section -->
    <!-- <div class="row">
      <div class="col-lg-4 mb-4">
        <div class="card h-100">
          <h4 class="card-header">Enhanced Transport Modes</h4>
          <div class="card-body">
            <p class="card-text">
              We Improve access to public transport for all people and organizations by strengthening
              he condition s for sustainable transport modes.
            </p>
          </div>
          
        </div>
      </div>
      <div class="col-lg-4 mb-4">
        <div class="card h-100">
          <h4 class="card-header">Faster And Safe Travels</h4>
          <div class="card-body">
            <p class="card-text">
              Our Travels reduce traffic growth and congestion by achieving a mode shift from private
              motorized vehicle trips to a more efficient and sustainable mode of transport.
            </p>
          </div>
          
        </div>
      </div>
        <div class="col-lg-4 mb-4">
        <div class="card h-100">
           <i class="icon">🚌</i>
          <h4>Multi-Mode Transport Info</h4>
          <div class="card-body">
            <p class="card-text">
              Our Travels reduce traffic growth and congestion by achieving a mode shift from private
              motorized vehicle trips to a more efficient and sustainable mode of transport.
            </p>
          </div>
          
        </div>
      </div>
      <div class="col-lg-4 mb-4">
        <div class="card h-100">
          <h4 class="card-header">Networking</h4>
          <div class="card-body">
            <p class="card-text">
              Create an efficient multimodal public transport network that will facilitate the
              interconnection and interoperability of associated transport network.
            </p>
          </div>
          
        </div>
      </div>
    </div>
    /.row -->

  <!-- </div> -->
  <!-- /.container -->

  <!-- Footer -->
  <?php include("vendor/inc/footer.php");?>

  <!-- Bootstrap core JavaScript -->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>
