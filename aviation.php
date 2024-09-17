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
</head>
<style type="text/css">  
body {
  font-family: 'Times New Roman', sans-serif;
}

/* Specific styling for titles */
h2, h3, h4, h5, h6 {
  font-family: 'Times New Roman', sans-serif;
  font-weight: 700;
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
</style>
<body>
	<?php include_once 'include/top-social.php'; ?>
    <?php include_once 'include/header.php'; ?>
    <div class="container-fluid">
        <div class="jumbotron jumbotron p-5" id="expertise">
            <div class="container">
            <h3 class="display-4 text-white text-center p-2">Sectors - <span class="text-primary">Aviation Industry</span></h3>
            <p class="lead text-white text-center"><a href="index.php" class="text-decoration-none text-white">Home</a> / <a href="sector.php" class="text-decoration-none text-white">Sectors</a> / <a href="aviation.php" class="text-decoration-none">Aviation Industry</a></p>
            </div>
        </div>
    </div>

    <section id="services-cards" class="services-cards p-2">
      <div class="container" data-aos="fade-up" style="text-align: justify;">
            <h2 class="text-center mt-5" style="color: #2e5072;">Aviation Industry</h2>
            <hr class="w-25 m-auto"><br><br>
        <div class="row">
            <div class="col-sm-12 col-md-4 col-lg-8 col-12 mb-2">
                <img src="assets/images/others/avi1.jpg" class="card-img-top" alt="...">
                <p class="text-justify fs-6 mt-3" >
                    The future of aviation industry in Tanzania is very promising characterized by a steady
                    growing aviation industry in Tanzania with a promising future. The Government of
                    Tanzania has invested substantial resources in expanding and modernizing its airports, such
                    as the construction of a modern Terminal 3 at the Dar es Salaam Julius Kambarage Nyerere
                    International Airport. Further investments are made in expanding the Kilimanjaro
                    International Airport, Mwanza Airport and Songwe International Airport. All these
                    investments are aimed at making Tanzania the East African hub of major Airlines. It is
                    expected that, with such investments, Tanzania looks forward to posing high challenge to
                    the sustainability of the Jomo Kenyatta International Airport in Nairobi as a regional hub.<br><br>
                    LAWHILL offers a broad spectrum of services in the aviation industry. Members of our
                    team have vast experience in high profile legal services and a successful track record
                    nationally and internationally with efficiency and professionalism in meeting the Client’s
                    demands with great hospitality. We regularly assist aviation clients with registration and
                    de-registration of aircrafts, aircraft financing, insurance, privatization, competition,
                    liabilities, license and certification, regulatory compliance, slots procurement, tax, seizure
                    and repossession, mortgages and liens, charges as well as commercial litigation in
                    association with our clients’ operations.
                </p>
            </div>

            <div class="col-sm-12 col-md-4 col-lg-4 col-12 mb-2">
                <div class="card">
                    <div class="card-body">
                        <div class="list-group">
                            <a href="energy.php" class="list-group-item list-group-item-action" aria-current="false">Energy Sector</a><br>
                            <a href="infrastructure.php" class="list-group-item list-group-item-action">Infrastructure and Transport</a><br>
                            <a href="financial.php" class="list-group-item list-group-item-action">Financial Service</a><br>
                            <a href="hotel.php" class="list-group-item list-group-item-action">Hotels and Leasure</a><br>
                            <a href="industrial.php" class="list-group-item list-group-item-action">Industrial and Manufacturing</a><br>
                            <a href="telecom.php" class="list-group-item list-group-item-action">Telecommunications, Media and Technology</a><br>
                            <a href="private_equity.php" class="list-group-item list-group-item-action">Private Equity</a><br>
                            <a href="real.php" class="list-group-item list-group-item-action">Real Estate</a><br>
                            <a href="retail.php" class="list-group-item list-group-item-action">Retail and Consumer Goods</a><br>
                            <a href="aviation.php" class="list-group-item list-group-item-action">Aviation Industry</a><br>
                        </div>
                    </div>
                </div>
            </div>

        </div>
      </div>
    </section><!-- End Services Cards Section -->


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