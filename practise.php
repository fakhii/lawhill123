<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lawhill - Expertise</title>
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
.lifestyle .lifestyle-item {
    position: relative;
    overflow: hidden;
}
.lifestyle .lifestyle-item img {
    transition: 0.5s;
}
.lifestyle .lifestyle-item:hover img {
    transform: scale(1.2);
}
.lifestyle .lifestyle-item .lifestyle-content {
    position: absolute;
    width: 100%; 
    height: 100%; 
    top: 0; 
    left: 0; 
    padding: 20px; 
    display: flex; 
    flex-direction: column; 
    background: rgba(0, 0, 0, 0.3);
    border-radius: 10px;
}
</style>
<body>
	<?php include_once 'include/top-social.php'; ?>
    <?php include_once 'include/header.php'; ?>
    <div class="container-fluid">
        <div class="jumbotron jumbotron p-5" id="expertise">
            <div class="container">
                <h1 class="display-4 text-white text-center p-2">Our Expertise</h1>
                <p class="lead text-white text-center"><a href="index.php" class="text-decoration-none text-white">Home</a> / <a href="expertise.php" class="text-decoration-none">Our Expertise</a></p>
            </div>
        </div>
    </div>
    <section id="services-cards" class="services-cards p-2">
        <div class="container" data-aos="fade-up" style="text-align: justify;">
            <h3 class="text-center mt-5" style="color: #2e5072;">Our Practise Areas</h3>
            <hr class="m-auto" style="width: 150px; position: center; color: #2e5072;">
            <p class="text-justify fs-6 mt-3" >LAWHILL key practice areas and wealth of experiences is on a broad spectrum of innovative
                taxation, energy law, oil and gas law, mining law and general commercial law. Additionally, in keeping with the dictates of the market – our team’s agility and business dynamism has
                enabled the firm provide services in emerging areas and in record time.
            </p>
            <div class="row bg-light p-4">
                <!-- Events & News Section -->
                <section class="py-3 py-md-5 py-xl-8">
                    <div class="mt-1 lifestyle">
                        <div class="row g-4">
                            <!-- Event Item 1 -->
                            <div class="col-lg-4 col-md-3 col-sm-12">
                                <div class="lifestyle-item rounded">
                                    <img src="assets/images/others/1.jpg" class="img-fluid w-100 rounded" alt="Taxation">
                                    <div class="lifestyle-content">
                                        <div class="mt-auto">
                                            <a href="taxation.php" class="h4 text-white link-hover text-decoration-none">Taxation</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Event Item 2 -->
                            <div class="col-lg-4 col-md-3 col-sm-12">
                                <div class="lifestyle-item rounded">
                                    <img src="assets/images/others/2.jpg" class="img-fluid w-100 rounded" alt="Oil & Gas Law">
                                    <div class="lifestyle-content">
                                        <div class="mt-auto">
                                            <a href="oil.php" class="h4 text-white link-hover text-decoration-none">Oil & Gas Law</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Event Item 3 -->
                            <div class="col-lg-4 col-md-3 col-sm-12">
                                <div class="lifestyle-item rounded">
                                    <img src="assets/images/others/3.jpg" class="img-fluid w-100 rounded" alt="Corporate">
                                    <div class="lifestyle-content">
                                        <div class="mt-auto">
                                            <a href="corporate.php" class="h4 text-white link-hover text-decoration-none">Corporate & Commercial Transactions</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Event Item 4 -->
                            <div class="col-lg-4 col-md-3 col-sm-12">
                                <div class="lifestyle-item rounded">
                                    <img src="assets/images/members/emp.jpg" class="img-fluid w-100 rounded" alt="Employment, Labour & Immigration">
                                    <div class="lifestyle-content">
                                        <div class="mt-auto">
                                            <a href="employment.php" class="h4 text-white link-hover text-decoration-none">Employment, Labour & Immigration</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Event Item 5 -->
                            <div class="col-lg-4 col-md-3 col-sm-12">
                                <div class="lifestyle-item rounded">
                                    <img src="assets/images/members/cons.jpeg" class="img-fluid w-100 rounded" alt="Construction Engineering and Infrastructure">
                                    <div class="lifestyle-content">
                                        <div class="mt-auto">
                                            <a href="costruction.php" class="h4 text-white link-hover text-decoration-none">Construction Engineering & Infrastructure</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Event Item 5 -->
                            <div class="col-lg-4 col-md-3 col-sm-12">
                                <div class="lifestyle-item rounded">
                                    <img src="assets/images/members/inv2.jpg" class="img-fluid w-100 rounded" alt="Investment and International Trade">
                                    <div class="lifestyle-content">
                                        <div class="mt-auto">
                                            <a href="investment.php" class="h4 text-white link-hover text-decoration-none">Investment & International Trade</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Event Item 6 -->
                            <div class="col-lg-4 col-md-3 col-sm-12">
                                <div class="lifestyle-item rounded">
                                    <img src="assets/images/members/proj.png" class="img-fluid w-100 rounded" alt="Investment and International Trade">
                                    <div class="lifestyle-content">
                                        <div class="mt-auto">
                                            <a href="project.php" class="h4 text-white link-hover text-decoration-none">Project Finance & Banking</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Event Item 7 -->
                            <div class="col-lg-4 col-md-3 col-sm-12">
                                <div class="lifestyle-item rounded">
                                    <img src="assets/images/members/ppp.jpg" class="img-fluid w-100 rounded" alt="Private Public Partnership (P3s)">
                                    <div class="lifestyle-content">
                                        <div class="mt-auto">
                                            <a href="private.php" class="h4 text-white link-hover text-decoration-none">Private Public Partnership (P3s)</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Event Item 8 -->
                            <div class="col-lg-4 col-md-3 col-sm-12">
                                <div class="lifestyle-item rounded">
                                    <img src="assets/images/others/int1.jpg" class="img-fluid w-100 rounded" alt="Intellectual Property Law">
                                    <div class="lifestyle-content">
                                        <div class="mt-auto">
                                            <a href="intellectual.php" class="h4 text-white link-hover text-decoration-none">Intellectual Property Law</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Event Item 9 -->
                            <div class="col-lg-4 col-md-3 col-sm-12">
                                <div class="lifestyle-item rounded">
                                    <img src="assets/images/members/min1.jpg" class="img-fluid w-100 rounded" alt="Mining">
                                    <div class="lifestyle-content">
                                        <div class="mt-auto">
                                            <a href="mining.php" class="h4 text-white link-hover text-decoration-none">Mining</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Event Item 10 -->
                            <div class="col-lg-4 col-md-3 col-sm-12">
                                <div class="lifestyle-item rounded">
                                    <img src="assets/images/others/lig.jpg" class="img-fluid w-100 rounded" alt="Litigation and Arbitration">
                                    <div class="lifestyle-content">
                                        <div class="mt-auto">
                                            <a href="litigation.php" class="h4 text-white link-hover text-decoration-none">Litigation & Arbitration</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Event Item 11 -->
                            <div class="col-lg-4 col-md-3 col-sm-12">
                                <div class="lifestyle-item rounded">
                                    <img src="assets/images/others/comp.jpg" class="img-fluid w-100 rounded" alt="Competition">
                                    <div class="lifestyle-content">
                                        <div class="mt-auto">
                                            <a href="competition.php" class="h4 text-white link-hover text-decoration-none">Competition</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Event Item 12 -->
                            <div class="col-lg-4 col-md-3 col-sm-12">
                                <div class="lifestyle-item rounded">
                                    <img src="assets/images/others/ins.jpg" class="img-fluid w-100 rounded" alt="Insurance">
                                    <div class="lifestyle-content">
                                        <div class="mt-auto">
                                            <a href="insurance.php" class="h4 text-white link-hover text-decoration-none">Insurance</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Event Item 13 -->
                            <div class="col-lg-4 col-md-3 col-sm-12">
                                <div class="lifestyle-item rounded">
                                    <img src="assets/images/others/cap.jpg" class="img-fluid w-100 rounded" alt="Capital Markets & Securities">
                                    <div class="lifestyle-content">
                                        <div class="mt-auto">
                                            <a href="capital.php" class="h4 text-white link-hover text-decoration-none">Capital Markets & Securities</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Event Item 14 -->
                            <div class="col-lg-4 col-md-3 col-sm-12">
                                <div class="lifestyle-item rounded">
                                    <img src="assets/images/members/tax1.jpg" class="img-fluid w-100 rounded" alt="Finance Leasing">
                                    <div class="lifestyle-content">
                                        <div class="mt-auto">
                                            <a href="finance.php" class="h4 text-white link-hover text-decoration-none">Finance Leasing</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Event Item 15 -->
                            <div class="col-lg-4 col-md-3 col-sm-12">
                                <div class="lifestyle-item rounded">
                                    <img src="assets/images/others/env1.jpeg" class="img-fluid w-100 rounded" alt="Environment Litigation, Policy, and Regulation">
                                    <div class="lifestyle-content">
                                        <div class="mt-auto">
                                            <a href="finance.php" class="h4 text-white link-hover text-decoration-none">Environment Litigation, Policy, and Regulation</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Event Item 16 -->
                            <div class="col-lg-4 col-md-3 col-sm-12">
                                <div class="lifestyle-item rounded">
                                    <img src="assets/images/others/tel1.jpg" class="img-fluid w-100 rounded" alt="Telecommunications Law">
                                    <div class="lifestyle-content">
                                        <div class="mt-auto">
                                            <a href="finance.php" class="h4 text-white link-hover text-decoration-none">Telecommunications Law</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Event Item 17 -->
                            <div class="col-lg-4 col-md-3 col-sm-12">
                                <div class="lifestyle-item rounded">
                                    <img src="assets/images/others/data.jpg" class="img-fluid w-100 rounded" alt="Data Protection and data Justice">
                                    <div class="lifestyle-content">
                                        <div class="mt-auto">
                                            <a href="finance.php" class="h4 text-white link-hover text-decoration-none">Data Protection & Data Justice</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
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