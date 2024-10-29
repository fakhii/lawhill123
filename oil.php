<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lawhill - Oil</title>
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
                <h3 class="display-4 text-white text-center p-2">Oil and Gas Law</h3>
                <p class="lead text-white text-center"><a href="index.php" class="text-decoration-none text-white">Home</a> / <a href="practise1.php" class="text-decoration-none text-white">Our Expertise</a> / <a href="oil.php" class="text-decoration-none">Oil and Gas Law</a></p>
            </div>
        </div>
    </div>
    <section class="container">
        <div class="row">
                    <div class="my-5 px-4" data-aos="fade-up" data-aos-delay="500" data-aos-duration="1000">
                        <h5 class="text-center fw-bold" style="color: #2e5072">More about <span class="text-dark">Oil and Gas Law</span></h5>
                        <hr class="w-25 m-auto mt-2">
                    </div>
                    <div class="row" data-aos="zoom-in" data-aos-delay="500" data-aos-duration="1000">
                        <div class="col-sm-12 col-md-4 col-lg-8 col-12 mb-2">
                        <img src="assets/images/members/oil2.jpg" class="img-fluid card-img-top" width="90">
                            <div class="card">
                                <div class="card-body">
                                    <p style="text-align: justify;">With an increasing interest among International Oil Companies (IOCs) in oil and gas exploration and development activities in Tanzania, Lawhill & Co. Advocates provides
                                        services to companies engaging in the upstream, midstream, and downstream activities at international standards.<br>
                                        We assist clients in negotiating Production Sharing Agreements (PSAs); advising clients on the most beneficial fiscal clauses in PSAs while keeping abreast with our clients’ tax affairs; we also ensure that our clients secure the most favourable deals
                                        that are sustainable and endure the parties’ long-term relationship as well as representing our clients in national and international arbitration.<br>
                                        We pride ourselves in having the highly specialized oil and gas personnel in our team, the first of its kind in Tanzania, placing our firm
                                        in the top notch in the oil and gas industry.<br><br>
                                        LAWHILL market leading Oil & Gas practice advises governments and National Oil Companies (NOCs), International Oil Companies (IOCs), Independent Oil and Gas
                                        Companies, Oil and Gas Technical Service Companies, and funders (debt and equity) on all aspects of oil and gas supply chain, including upstream (exploration and production),
                                        midstream (storage and transportation), downstream (fuels and lubricants, marketing and refining) and LNG. Our Oil and Gas Law team is the leading providers of legal services with
                                        in-depth knowledge on the oil and gas sector in Tanzania.<br><br>
                                        Our industry specific practice advises clients on transactions relating to project development, M&A (both public and private), funding (equity and debt), energy trading, litigation and
                                        international arbitration. All these transactions are supported by our market leading experts in areas such as taxation, contracting, regulatory, corporate, environment, project planning and
                                        financing, to mention a few. Our experts are well informed with the dynamisms of the Tanzania’s oil and gas sector after spending considerable amount of time either researching on
                                        the oil and gas sector in Tanzania or working as consultants to both the industry and the government.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <?php
                            $currentPage = 'oil.php'; // Set the current page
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