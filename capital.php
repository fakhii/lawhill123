<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lawhill - Corporate</title>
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
#show-lawyers.active, #show-supporting-staff.active {
    border-bottom: 2px solid #2e5072;
    padding-bottom: 5px;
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
        <div class="jumbotron jumbotron p-5">
            <div class="container">
                <h3 class="display-4 text-white text-center p-2">Capital Markets & Securities</h3>
                <p class="lead text-white text-center"><a href="index.php" class="text-decoration-none text-white">Home</a> / <a href="practise1.php" class="text-decoration-none text-white">Our Expertise</a> / <a href="capital.php" class="text-decoration-none">Capital Markets & Securities</a></p>
            </div>
        </div>
    </div>
    <section class="container">
        <div class="row">
                    <div class="my-5 px-4" data-aos="fade-up" data-aos-delay="500" data-aos-duration="1000">
                        <h5 class="text-center fw-bold" style="color: #2e5072">More about <span class="text-dark">Capital Markets & Securities</span></h5>
                        <hr class="w-25 m-auto mt-2">
                    </div>
                    <div class="row" data-aos="zoom-in" data-aos-delay="500" data-aos-duration="1000">
                    <div class="col-sm-12 col-md-4 col-lg-8 col-12 mb-2">
                        <img src="assets/images/others/cap.jpg" class="img-fluid card-img-top" width="90">
                            <div class="card">
                                <div class="card-body">
                                    <p style="text-align: justify;">
                                        We are proud and confident in our capital markets practice which covers the full range of capital markets products and incorporates specialists in equity, debt, regulatory capital and equity-linked (convertible and exchangeable) bond issues, structured finance and securitization transactions and the full range of derivative products. LAWHILL basically covers the whole spectrum of capital markets. Equipped with highly skilled and specialized lawyers who demonstrate prowess in a range of capital markets transactions, both domestically and on an international scale, with such a host of talented and experienced associates supporting a team of renowned partners in the space, we affirm the prestigious status as a leading firm in the trade. Our capital markets and securities practice are complemented by and integrated with other practice areas, including tax, project finance and banking and corporate practice. Such integrated structure ensures quality service to our clients and secured operation and survival in the business.  
                                        Our approach is guided by offering our clients not only technical knowledge, but also practical advice based on our experience.<br><br>
                                        We efficiently and quickly provide practical, integrated legal advice for all our clients' capital markets activities from a local and international perspective. As the markets adjust to the continually changing economic, political, and regulatory conditions we rely on our world renown expertise and wealth of experience together and closely working with listing authorities such as Dar es Salaam Stock exchange (DSE), regulators, government departments and supranational organizations to ensure our clients receive innovative and precedent-setting legal services to enhance the blossoming and flourishing business. 
                                        Working closely with our corporate clients their periodic and compliance matters has contributed greatly to our understanding of their business, which has in turn considerably enhanced our level of service.<br>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <?php
                            $currentPage = 'capital.php'; // Set the current page
                            include 'area_list.php'; // Include the area list
                        ?>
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