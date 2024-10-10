<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lawhill - About us</title>
    <link rel="stylesheet" type="text/css" href="assets/css/main.css">
    <link rel="stylesheet" type="text/css" href="others.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <?php include_once 'include/links.php'; ?>
    <link href="assets/swiper/swiper-bundle.min.css" rel="stylesheet">
	<link rel="icon" type="image/x-icon" href="assets/images/lawhill_icon.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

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
/* Icon Styling */
.icon {
  font-size: 3rem;
  margin-bottom: 10px;
  color: white;
}

.affiliations img {
    max-width: 60px;
    max-height: 60px;
    transition: transform 0.3s ease;
}

.affiliations img:hover {
    transform: scale(1.1);
}

.affiliations p {
    font-family: 'Times New Roman', sans-serif;
    color: #2e5072;
}

.carousel-control-prev-icon,
.carousel-control-next-icon {
    background-color: #2e5072;
    border-radius: 50%;
}

.section-title {
    text-align: center;
    margin-bottom: 40px;
}
.about-section {
    padding: 60px 0;
}
.about-section:hover {
    background-color: #f7f7f7;
    transition: background-color 0.3s ease;
}
.about-section h2 {
    font-size: 36px;
}
.about-section .content {
    margin-top: 20px;
    font-size: 18px;
}
.hover-effect:hover {
    transform: scale(1.05);
    transition: all 0.3s ease-in-out;
}
.card {
background-color: #f8f9fa;
border: none;
border-radius: 10px;
transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-card:hover {
transform: scale(1.05);
box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.1);
}
.icon {
font-size: 40px;
margin-bottom: 15px;
}
.card-title {
font-size: 24px;
font-weight: 600;
margin-bottom: 15px;
}
.card-text {
font-size: 16px;
color: #6c757d;
}

/* General Styling */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* body {
  font-family: 'Arial', sans-serif;
} */

/* .container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
} */

/* Flexbox for Layout */
.row {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

/* Image Section (Left Side) */
.image-column {
  flex: 1;
  position: relative;
}

.philosophy-image {
  width: 100%;
  height: auto;
  border-radius: 5px;
}

.navigation {
  position: absolute;
  bottom: 10px;
  left: 10px;
}

.previous, .next {
  color: #000;
  text-decoration: none;
  margin-right: 10px;
}

.previous:hover, .next:hover {
  text-decoration: underline;
}

/* Text Section (Right Side) */
.text-column {
  flex: 1;
  padding-left: 50px;
}

/* Hide and show text content */
.text-item {
  display: none;
  opacity: 0;
  transition: opacity 1s ease;
}

.text-item.active {
  display: block;
  opacity: 1;
}

/* Styling for Headers, Paragraphs, and Buttons */
h3 {
  font-size: 24px;
  color: #2e5072;
  margin-bottom: 10px;
  position: relative;
}

h3::after {
  content: '';
  width: 50px;
  height: 3px;
  /* background-color: #2e5072; */
  display: block;
  margin-top: 5px;
}

h1 {
  font-size: 36px;
  font-weight: bold;
  color: #000;
  margin-bottom: 20px;
}

p {
  font-size: 16px;
  line-height: 1.6;
  margin-bottom: 20px;
}

.read-more-btn {
  display: inline-block;
  padding: 10px 20px;
  background-color: #2e5072;
  color: white;
  text-decoration: none;
  border-radius: 5px;
  font-weight: bold;
}

.read-more-btn:hover {
  background-color: #2e5072;
}

/* Style for Next Text Button */
.next-text-btn {
  display: inline-block;
  padding: 10px 20px;
  background-color: #2e5072;
  color: white;
  text-decoration: none;
  border-radius: 5px;
  font-weight: bold;
  margin-top: 20px;
  cursor: pointer;
  border: none;
}

.next-text-btn:hover {
  background-color: #2e5072;
}
</style>
<body>
<?php include_once 'include/top-social.php'; ?>
    <?php include_once 'include/header.php'; ?>
    <div class="container-fluid">
        <div class="jumbotron jumbotron p-5">
            <div class="container">
                <h1 class="display-4 text-white text-center p-2">About us</h1>
                <p class="lead text-white text-center"><a href="index.php" class="text-decoration-none text-white">Home</a> / <a href="about_us.php" class="text-decoration-none">About</a></p>
            </div>
        </div>
    </div>

    <section class="about my-5" id="about">
        <div class="container">
            <div class="text-center my-5">
                <h3 data-aos="fade-up" data-aos-delay="500" data-aos-duration="1000"><span style="color: #2e5072" class="fw-bold">Get to Know Us More</span></h3>
                <hr class="m-auto" style="width: 150px; position: center; color: #2e5072;">
            </div>

            <div class="row mt-4 justify-content-center bg-light shadow-none p-4" data-aos="fade-right" data-aos-delay="500" data-aos-duration="1000">
                    <div class="col-sm-12 col-md-4 col-lg-4 col-12 mb-2"  data-aos="zoom-in" data-aos-delay="500" data-aos-duration="1000">
                        <img src="assets/images/newlawhill.png" class="img-fluid card-img-top" width="90">
                    </div>
                    <div class="col-sm-12 col-md-8 col-lg-8 col-12 mb-2">
                        <p style="text-align: justify;"><span style="color: #2e5072">LAWHILL</span> is a fully fledged Tax and Corporate Law Firm based in Dar es Salaam, the Tanzania’s business city. The Firm has been established to cater for the acute needs of multi-jurisdictional clients in various sectors, on a wide range of policy and legal issues. It is a one-stop centre for your corporate and tax services for both, those intending to set up businesses and those with existing business establishments. The Firm is well placed to service regional and international markets leveraging on its well-established contacts with local law firms in various jurisdiction and through collaborating and member firms of Andersen Global.<br><br>
                        The Firm is comprised of reputable and highly ranked and experienced attorneys with vast experiences in their areas of specialization who are dedicated in offering quality, cost effective and efficient services at the acceptable international standards. At LAWHILL, you will be attended to and served by the finest legal minds who are highly specialized in their respective areas of practices. We attract and recruit the finest legal minds, attentive to details and who provides solutions to your troubling issues.<br><br>
                        Our areas of practice covers all aspects of corporate and commercial matters, including but not limited to Taxation; Corporate and Commercial Transactions; Aviation, Employment, Labour and Immigration; Construction Engineering and Infrastructure; Project Financing and Banking; Private Public Partnerships (P3s); Investment and International Trade; Trademarks, Patents and Copyright; Mining; Emerging areas of Oil and Gas, both Regulatory and Fiscal Regimes; Competition Law; Financial and Securities Regulation, Financial Leasing; Environmental Law and Telecommunications Law.</p>
                    </div>                
            </div>
    </section>

        <section class="about-section" data-aos="fade-up" data-aos-duration="1000">
            <div class="container">
                <div class="section-title">
                    <h2>Why Choose Us</h2>
                    <hr class="m-auto" style="width: 400px; position: center; color: #2e5072;">
                </div>
                <div class="row text-center">
                    <div class="col-md-4">
                        <div class="card hover-card p-4" data-aos="zoom-in" data-aos-duration="800">
                            <div class="icon mb-3">
                                <i class="bi bi-bullseye" style="font-size: 40px; color: #007bff;"></i>
                            </div>
                            <h4 class="card-title">Our Mission</h4>
                            <p class="card-text">We help businesses navigate through the challenging taxation and corporate environment by providing clear and effective legal counsel that aligns with our client's business goals.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card hover-card p-4" data-aos="zoom-in" data-aos-duration="1000">
                            <div class="icon mb-3">
                                <i class="bi bi-lightbulb" style="font-size: 40px; color: #28a745;"></i>
                            </div>
                            <h4 class="card-title">Our Vision</h4>
                            <p class="card-text">To remain the Premier Tax and Corporate Law Firm in Tanzania with a global reach while ensuring our clients receive the highest quality service.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card hover-card p-4" data-aos="zoom-in" data-aos-duration="1200">
                            <div class="icon mb-3">
                                <i class="bi bi-gem" style="font-size: 40px; color: #dc3545;"></i>
                            </div>
                            <h4 class="card-title">Core Values</h4>
                            <p class="card-text">
                            <ul class="description" style="text-align: start;">
                                <li>Accountability and Transparency</li>
                                <li>Professionalism</li>
                                <li>Teamwork and Empowerment</li>
                                <li>Responsiveness and Agility</li>
                            </ul>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    <section class="philosophy-section">
        <div class="container" style="max-width: 1200px; margin:0 auto; padding: 20px;">
            <div class="row">
                <!-- Image Section -->
                <div class="image-column">
                    <img src="assets/images/others/aaa.jpg" alt="Team Image" class="philosophy-image" />
                </div>

                <!-- Text Section -->
                <div class="text-column">
                    <div class="text-content" id="textContent">
                        <!-- Philosophy Content (default) -->
                        <div class="text-item active">
                            <h1>Our Philosophy</h1>
                            <p>Putting ourselves in our clients’ shoes and striving at meeting our clients’ expectation. Our team always strives at exceeding our clients’ expectations by providing accurate, timely and services at international standards.<br>
                                We take ownership of your legal affairs pertaining to your businesses and in so doing, we indirectly take ownership of your businesses. By putting ourselves in your shoes, we own the process and the output, this gives us a rare opportunity of understanding your needs and strive at ensuring that they are realized in the most cost-effective way.<br>
                                At LAWHILL, you will be accorded with the best services that drive our team’s vision.</p>
                            <!-- <a href="#" class="read-more-btn">Read More →</a> -->
                        </div>

                        <!-- Quality Control Content -->
                        <div class="text-item">
                            <h1>Our Quality Control.</h1>
                            <p>Dr. Erasmo is tasked with the overall overseeing of the quality of outputs generated by the Firm’s professional and non-professional workforce. In practice, all complex and legal assignments, especially those involving contentious matters, the responsible Partner subjects all correspondences with clients and court documents to a process of quality control before being sent out.<br><br>
                                As a professional rule, LAWHILL acts on actual or potential conflict of interest in servicing clients. If a possible conflict is likely to arise, it will be up to the Firm, taking account of 
                                legal constraints, applicable professional rules and other clients’ interests and wishes, to decide whether it may properly act for both parties, 
                                for one only, or for neither of them.</p>
                            <!-- <a href="#" class="read-more-btn">Read More →</a> -->
                        </div>

                        <!-- Customer Care Content -->
                        <div class="text-item">
                            <h1>Customer Care & Grievances.</h1>
                            <p>Our Attorneys can be reached at short notices and would effectively and efficiently serve clients as required. The Firm periodically updates clients on laws/regulations and recent court decisions affecting their particular industries as part of value addition.<br><br>
                                Whenever a client feels aggrieved, the Firm’s policy is to urge the client initially raise the matter with the person(s) concerned, and if the client is unwilling to speak to the person(s) concerned - clients can contact the person with overall responsibility for the matter.</p>
                            <!-- <a href="#" class="read-more-btn">Read More →</a> -->
                        </div>
                    </div>

                    <!-- Add Next Button for Manual Text Switch -->
                    <button class="next-text-btn" id="nextTextBtn">Next</button>
                </div>
            </div>
        </div>
    </section>

    <section id="call-to-action" class="call-to-action">
      <div class="container" data-aos="fade-up">
        <div class="row justify-content-center">
          <div class="col-lg-6 text-center" style="text-align: justify;">
            <h3>Meet Our Team</h3>
            <p style="text-align: justify;">These are the people who are all at your service, individually and collectively. At LAWHILL we will put together the team bespoke to your needs, in terms of our expertise to suit your peculiar needs. Behind the partners, there are dedicated Associates and Legal Counsels who are well versed with the various aspects of law that befits your needs. We are proud of highly knowledgeable and ethical lawyers. At LAWHILL, you will be served by the following.</p>
            <a class="cta-btn text-decoration-none" href="team.php">View Full Team</a>
          </div>
        </div>

      </div>
    </section>

    <section id="" class="team">
      <div class="container mt-5" data-aos="fade-up">

        <div class="section-header mt-4">
          <h3 class="text-center fw-bold" style="color: #2e5072">The Partners</h3>
          <hr class="m-auto" style="width: 100px; position: center; color: #2e5072;">

        </div>

        <div class="row gy-4 mt-2">

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="team-member">
                        <div class="member-img">
                            <img src="assets/images/members/a.png" class="img-fluid" alt="">
                            <div class="social">
                                <a href=""><i class="bi bi-twitter"></i></a>
                                <a href=""><i class="bi bi-facebook"></i></a>
                                <a href=""><i class="bi bi-instagram"></i></a>
                                <a href=""><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>
                        <div class="member-info">
                        <h4><a href="erasmon_details.php" class="text-decoration-none">Dr. Erasmo Nyika</a></h4>
                            <span style="color: black; font-weight: bold; font-size: 15px;">Practice Head, Principal Partner</span>
                            <span style="color: black;">Taxation, Energy, Mining & Government Relations</span>
                        </div>
                    </div>
                </div><!-- End Team Member -->

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="team-member">
                        <div class="member-img">
                            <img src="assets/images/members/c.png" class="img-fluid" alt="">
                            <div class="social">
                                <a href=""><i class="bi bi-twitter"></i></a>
                                <a href=""><i class="bi bi-facebook"></i></a>
                                <a href=""><i class="bi bi-instagram"></i></a>
                                <a href=""><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>
                        <div class="member-info">
                        <h4><a href="aron_details.php" class="text-decoration-none">Dr. Aron Kinunda</a></h4>
                            <span style="color: black; font-weight: bold; font-size: 15px;">Practice Head, Senior Partner</span>
                            <span style="color: black;">Real Estate, EPC, Data Protection and FDI</span>
                        </div>
                    </div>
                </div><!-- End Team Member -->

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="team-member">
                        <div class="member-img">
                            <img src="assets/images/members/d.png" class="img-fluid" alt="">
                            <div class="social">
                                <a href=""><i class="bi bi-twitter"></i></a>
                                <a href=""><i class="bi bi-facebook"></i></a>
                                <a href=""><i class="bi bi-instagram"></i></a>
                                <a href=""><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>
                        <div class="member-info">
                        <h4><a href="yohanes_details.php" class="text-decoration-none">Yohanes Konda</a></h4>
                            <span style="color: black; font-weight: bold; font-size: 15px;">Practice Head, Senior Partner</span>
                            <span style="color: black;">Competition and Dispute Resolutions</span>
                        </div>
                    </div>
                </div><!-- End Team Member -->

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="team-member">
                        <div class="member-img">
                            <img src="assets/images/members/b.png" class="img-fluid" alt="">
                            <div class="social">
                                <a href=""><i class="bi bi-twitter"></i></a>
                                <a href=""><i class="bi bi-facebook"></i></a>
                                <a href=""><i class="bi bi-instagram"></i></a>
                                <a href=""><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>
                        <div class="member-info">
                            <h4><a href="thompson_details.php" class="text-decoration-none">Thompson Mathew Luhanga</a></h4>
                            <span style="color: black; font-weight: bold; font-size: 15px;">Practice Head, Senior Partner</span>
                            <span style="color: black;">Telecommunication, Investment, Corporate and Commercial</span>
                        </div>
                    </div>
                </div><!-- End Team Member -->
        </div>
      </div>
    </section><!-- End Team Section -->

            <!-- Affiliations Section -->
        <section class="affiliations mt-5">
            <div class="container mt-5">
                <h4 class="text-center mb-2" style="color: #2e5072;">Our Affiliations</h4>
                <hr class="m-auto" style="width: 100px; position: center; color: #2e5072;">
                <!-- Carousel for Affiliates -->
                <div id="affiliationCarousel" class="carousel slide mt-5 mb-5" data-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="row justify-content-center">
                                <!-- Affiliate 1 -->
                                <div class="col-lg-4 col-md-6 col-sm-12 text-center">
                                    <img src="assets/images/others/partner.png" class="img-fluid mb-3" alt="Affiliate 1 Logo" style="width: auto;">
                                    <p><strong>Andersen Global.</strong></p>
                                </div>
                                <!-- Affiliate 2 -->
                                <div class="col-lg-4 col-md-6 col-sm-12 text-center">
                                    <img src="assets/images/others/partner1.png" class="img-fluid mb-3" alt="Affiliate 2 Logo" style="width: auto;">
                                    <p><strong>One Pacific Hotel.</strong></p>
                                </div>
                                <!-- Affiliate 3 -->
                                <div class="col-lg-4 col-md-6 col-sm-12 text-center">
                                    <img src="assets/images/others/partner2.png" class="img-fluid mb-3" alt="Affiliate 3 Logo" style="width: auto;">
                                    <p><strong>NMB</strong></p>
                                </div>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="row justify-content-center">
                                <!-- Affiliate 4 -->
                                <div class="col-lg-4 col-md-6 col-sm-12 text-center">
                                    <img src="assets/images/others/partner3.png" class="img-fluid mb-3" alt="Affiliate 4 Logo" style="width: auto;">
                                    <p><strong>CRDB</strong></p>
                                </div>
                                <!-- Affiliate 5 -->
                                <div class="col-lg-4 col-md-6 col-sm-12 text-center">
                                    <img src="assets/images/others/partner4.png" class="img-fluid mb-3" alt="Affiliate 5 Logo" style="width: auto;">
                                    <p><strong>Tigo.</strong></p>
                                </div>
                                <!-- Affiliate 6 -->
                                <div class="col-lg-4 col-md-6 col-sm-12 text-center">
                                    <img src="assets/images/others/partner5.png" class="img-fluid mb-3" alt="Affiliate 6 Logo" style="width: auto;">
                                    <p><strong>NHC.</strong></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Controls for the carousel -->
                    <a class="carousel-control-prev" href="#affiliationCarousel" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#affiliationCarousel" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>
                </div>
            </div>
        </section>

    

    <section class="footer mt-2" style="background-color: #2e5072">
        <div class="row">
            <?php require("include/footer.php"); ?>
        </div>
    </section>
    <script>
            const textItems = document.querySelectorAll('.text-item');
            let currentIndex = 0;

            // Function to rotate the text items automatically every 30 seconds
            function rotateText() {
                textItems[currentIndex].classList.remove('active');
                currentIndex = (currentIndex + 1) % textItems.length;
                textItems[currentIndex].classList.add('active');
            }

            // Rotate text every 30 seconds automatically
            const autoRotate = setInterval(rotateText, 15000);

            // Function to manually rotate text when "Next" button is clicked
            document.getElementById('nextTextBtn').addEventListener('click', function() {
                // Clear the auto-rotation interval when the button is clicked
                clearInterval(autoRotate);

                // Call the rotateText function to manually switch to the next item
                rotateText();
            });
        </script>
    <script src="assets/swiper/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
	<script> AOS.init(); </script>
    <?php include_once 'include/scripts.php'; ?>
</body>
</html>
