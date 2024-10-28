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
  /* Style for the active class */
  .list-group-item.active-item {
        background-color: #2e5072; /* Change color to highlight */
        color: white;
        font-weight: bold;
    }
</style>
<body>
	<?php include_once 'include/top-social.php'; ?>
    <?php include_once 'include/header.php'; ?>
    <div class="container-fluid">
        <div class="jumbotron jumbotron p-5" id="expertise">
            <div class="container">
            <h3 class="display-4 text-white text-center p-2">Industrial and Manufacturing</h3>
            <p class="lead text-white text-center"><a href="index.php" class="text-decoration-none text-white">Home</a> / <a href="sector.php" class="text-decoration-none text-white">Sectors</a> / <a href="industrial.php" class="text-decoration-none">Industrial and Manufacturing</a></p>
            </div>
        </div>
    </div>
    <section id="services-cards" class="services-cards p-2">
      <div class="container" data-aos="fade-up" style="text-align: justify;">
            <h2 class="text-center mt-5" style="color: #2e5072;">Industrial and Manufacturing</h2>
            <hr class="w-25 m-auto"><br><br>
        <div class="row">
            <div class="col-sm-12 col-md-4 col-lg-8 col-12 mb-2">
                <img src="assets/images/others/ind.jpg" class="card-img-top" alt="...">
                <p class="text-justify fs-6 mt-3" >
                    The Government of Tanzania has often expressed its commitment to making the country
                    industrialized. Investors, both local and foreign, have been encouraged to invest in industrial sector,
                    and good news is that the government is willing to offer tax concessions for such investors. At
                    LAWHILL, we have partners with a track record of advising clients in industrial and manufacturing
                    sectors over the years. We advise our clients on the best deals with our clear focus on stability and
                    certainty. We assist our clients in negotiating tax concessions that are ideal for both parties.
                </p>
            </div>
            <?php
                $currentPage = 'industrial.php'; // Set the current page
                include 'sector_list.php'; // Include the sector list
            ?>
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
    <script>
        const sectorItems = document.querySelectorAll('.list-group-item');
            // Add click event to each item
            sectorItems.forEach(item => {
                item.addEventListener('click', function() {
                    // Remove active class from all items
                    sectorItems.forEach(i => i.classList.remove('active-item'));
                    // Add active class to the clicked item
                    this.classList.add('active-item');
                });
            });
    </script>
</body>
</html>