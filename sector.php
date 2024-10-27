<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lawhill - Sectors</title>
    <link rel="stylesheet" type="text/css" href="assets/css/main.css">
    <link rel="stylesheet" type="text/css" href="others.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <?php include_once 'include/links.php'; ?>
    <link href="assets/swiper/swiper-bundle.min.css" rel="stylesheet">
	<link rel="icon" type="image/x-icon" href="assets/images/lawhill_icon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;700&display=swap" rel="stylesheet">
</head>
<style type="text/css">  
       body {
  font-family: 'Lora', serif;
}
/* Specific styling for titles */
h1, h2, h3, h4, h5, h6 {
  font-family: 'Lora', serif;
  font-weight: 700; /* Use bold for headings */
}
/* Paragraphs and general text */
p {
  font-family: 'Times New Roman', sans-serif;
  font-weight: 400;
} 
  .nav-item.active > .nav-link, .nav-item.dropdown.active > .nav-link {
  border: 2px solid #2e5072;
  border-radius: 5px;
}
/* img {
  -webkit-filter: grayscale(100%); Safari 6.0 - 9.0
  filter: grayscale(100%);
} */

 /* Container and grid styling */
.sector-card {
  position: relative;
  overflow: hidden;
  border-radius: 10px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease;
}
.sector-card:hover {
  transform: scale(1.05); /* Zoom effect on hover */
}
.sector-card img {
  width: 100%;
  height: 200px;
  object-fit: cover;
  border-bottom: 2px solid #2e5072;
}
.sector-card h3 {
  text-align: center;
  margin-top: 10px;
  font-size: 18px;
  color: #2e5072;
}
/* Adding link styles */
.sector-card a {
  text-decoration: none;
  color: inherit;
  display: block;
}
/* Responsive styling */
@media (max-width: 768px) {
  .sector-card img {
    height: 150px;
  }
}
</style>
<body>
	<?php include_once 'include/top-social.php'; ?>
    <?php include_once 'include/header.php'; ?>
    <div class="container-fluid">
        <div class="jumbotron jumbotron p-5" id="expertise">
            <div class="container">
                <h1 class="display-4 text-white text-center p-2">Industry Service Lines</h1>
                <p class="lead text-white text-center"><a href="index.php" class="text-decoration-none text-white">Home</a> / <a href="sector.php" class="text-decoration-none">Sectors </a></p>
            </div>
        </div>
    </div>
    <section id="services-cards" class="services-cards p-2 mb-3">
        <div class="container" data-aos="fade-up" style="text-align: justify;">
                <div class="row justify-content-center">
                    <h2 class="text-center mt-5" style="color: #2e5072;">Variety Sectors</h2>
                    <hr class="m-auto" style="width: 100px; position: center; color: #2e5072;">
                    <p class="text-justify text-center fs-6 mt-3">
                        LAWHILL professional legal services transcend various key sectors of the economy. Our capabilities are in the following areas of law:
                    </p>
                </div>
                <!-- Cards Grid -->
                <div class="row mt-4">
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                        <div class="sector-card">
                        <a href="energy.php">
                            <img src="assets/images/others/ene1.jpg" alt="Energy Sector">
                            <h3>Energy Sector</h3>
                        </a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                        <div class="sector-card">
                        <a href="infrastructure.php">
                            <img src="assets/images/others/inf1.jpg" alt="Infrastructure">
                            <h3>Infrastructure and Transport</h3>
                        </a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                        <div class="sector-card">
                        <a href="financial.php">
                            <img src="assets/images/others/fina.png" alt="Financial">
                            <h3>Financial Services</h3>
                        </a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                        <div class="sector-card">
                        <a href="hotel.php">
                            <img src="assets/images/others/hote.jpg" alt="Hotels">
                            <h3>Hotels and Leasure</h3>
                        </a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                        <div class="sector-card">
                        <a href="industrial.php">
                            <img src="assets/images/others/ind.jpg" alt="Industrial">
                            <h3>Industrial and Manufacturing</h3>
                        </a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                        <div class="sector-card">
                        <a href="telecom.php">
                            <img src="assets/images/others/tel1.jpg" alt="Telecommunications">
                            <h3>Telecommunications</h3>
                        </a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                        <div class="sector-card">
                        <a href="private_equity.php">
                            <img src="assets/images/others/pri1.jpg" alt="Private Equity">
                            <h3>Private Equity</h3>
                        </a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                        <div class="sector-card">
                        <a href="real.php">
                            <img src="assets/images/others/real.jpg" alt="Real Estate">
                            <h3>Real Estate</h3>
                        </a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                        <div class="sector-card">
                        <a href="retail.php">
                            <img src="assets/images/others/ret1.jpg" alt="Retail">
                            <h3>Retail and Consumer Goods</h3>
                        </a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                        <div class="sector-card">
                        <a href="aviation.php">
                            <img src="assets/images/others/avi1.jpg" alt="Aviation">
                            <h3>Aviation Industry</h3>
                        </a>
                        </div>
                    </div>
                <!-- Add other sector cards here similarly -->
                </div>
        </div>
    </section>
    <section class="footer mt-2" style="background-color: #2e5072">
        <div class="row">
            <?php require("include/footer.php"); ?>
        </div>
    </section>
    <script src="assets/swiper/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
	<script> AOS.init(); </script>
    <?php include_once 'include/scripts.php'; ?>
</body>
</html>