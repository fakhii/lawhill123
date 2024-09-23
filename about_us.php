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

/* Flip Card Container */
.flip-card {
  background-color: transparent;
  width: 100%;
  height: 300px;
  perspective: 1000px; /* Remove this if not needed */
}

.flip-card-inner {
  position: relative;
  width: 100%;
  height: 100%;
  text-align: center;
  transition: transform 0.8s;
  transform-style: preserve-3d;
}

.flip-card:hover .flip-card-inner {
  transform: rotateY(180deg);
}

.flip-card-front, .flip-card-back {
  position: absolute;
  width: 100%;
  height: 100%;
  backface-visibility: hidden;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 20px;
}

.flip-card-front {
  background-color: #2e5072;
  color: white;
}

.flip-card-back {
  background-color: white;
  color: black;
  transform: rotateY(180deg);
  text-align: justify;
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

                <!-- Why Choose Us Flip Cards -->
    <section class="about my-5" id="why-choose-us">
        <div class="container">
            <div class="text-center my-5">
                <h3 data-aos="fade-up" data-aos-delay="500" data-aos-duration="1000">
                    <span style="color: #2e5072" class="fw-bold">Why Choose Us</span>
                </h3>
                <hr class="m-auto" style="width: 130px; position: center; color: #2e5072;">
            </div>

            <div class="row">
                <div class="container my-4">
                    <div class="row justify-content-center">
                            <!-- Mission Card -->
                            <div class="col-md-4">
                                <div class="flip-card">
                                    <div class="flip-card-inner">
                                        <!-- Front Side -->
                                        <div class="flip-card-front">
                                            <i class="fas fa-bullseye icon"></i>
                                            <h3>Our Mission</h3>
                                        </div>
                                        <!-- Back Side -->
                                        <div class="flip-card-back">
                                            <p>
                                            We help businesses navigate through the challenging taxation and corporate environment by providing clear and effective legal counsel that aligns with our client's business goals.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Vision Card -->
                            <div class="col-md-4">
                                <div class="flip-card">
                                    <div class="flip-card-inner">
                                        <!-- Front Side -->
                                        <div class="flip-card-front">
                                            <i class="fas fa-eye icon"></i>
                                            <h3>Our Vision</h3>
                                        </div>
                                        <!-- Back Side -->
                                        <div class="flip-card-back">
                                            <p>
                                            To remain the Premier Tax and Corporate Law Firm in Tanzania with a global reach while ensuring our clients receive the highest quality service.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Core Values Card -->
                            <div class="col-md-4">
                                <div class="flip-card">
                                    <div class="flip-card-inner">
                                        <!-- Front Side -->
                                        <div class="flip-card-front">
                                            <i class="fas fa-balance-scale icon"></i>
                                            <h3>Our Core Values</h3>
                                        </div>
                                        <!-- Back Side -->
                                        <div class="flip-card-back">
                                            <ul style="list-style-type: none;">
                                            <li>Accountability and Transparency</li>
                                            <li>Professionalism</li>
                                            <li>Teamwork and Empowerment</li>
                                            <li>Responsiveness and Agility</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="row">
                    <div class="my-5 px-4" data-aos="fade-up" data-aos-delay="500" data-aos-duration="1000">
                        <h3 class="text-center fw-bold" style="color: #2e5072">Our Intergrity</h3>
                        <hr class="m-auto" style="width: 100px; position: center; color: #2e5072;">
                    </div>

                    <div class="row" data-aos="zoom-in" data-aos-delay="500" data-aos-duration="1000">
                    <div class="col-sm-12 col-md-8 col-lg-6 col-12">
                        <div id="imageCarousel" class="carousel slide" data-ride="carousel">
                            <ol class="carousel-indicators">
                            <li data-target="#imageCarousel" data-slide-to="0" class="active"></li>
                            <li data-target="#imageCarousel" data-slide-to="1"></li>
                            <li data-target="#imageCarousel" data-slide-to="2"></li>
                            </ol>
                            <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="assets/images/others/aaa.jpg" class="d-block w-100" alt="Slide 1" style="height: auto;">
                            </div>
                            <div class="carousel-item">
                                <img src="assets/images/others/aaa.jpg" class="d-block w-100" alt="Slide 2" style="height: auto;">
                            </div>
                            <div class="carousel-item">
                                <img src="assets/images/others/aaa.jpg" class="d-block w-100" alt="Slide 3" style="height: auto;">
                            </div>
                            </div>
                            <a class="carousel-control-prev" href="#imageCarousel" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#imageCarousel" role="button" data-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="sr-only">Next</span>
                            </a>
                        </div>
                    </div>
                        

                        <div class="col-sm-12 col-md-8 col-lg-6 col-12">

                            <div class="accordion" id="accordionExample">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        <span style="color: #2e5072">Our Intergrity</span>
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body" style="text-align: justify;">
                                        <strong style="color:  #2e5072">Putting Ourselves in Our Client’s Shoes! </strong><br>
                                        Putting ourselves in our clients’ shoes and striving at meeting our clients’ expectation. Our team always strives at exceeding our clients’ expectations by providing accurate, timely and services at international standards.<br>
                                        We take ownership of your legal affairs pertaining to your businesses and in so doing, we indirectly take ownership of your businesses. By putting ourselves in your shoes, we own the process and the output, this gives us a rare opportunity of understanding your needs and strive at ensuring that they are realized in the most cost-effective way.<br>
                                        At LAWHILL, you will be accorded with the best services that drive our team’s vision.
                                    </div>
                                </div>
                            </div>

                            <!-- <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        Our Vision
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body" style="text-align: justify;">
                                        <strong style="color:  #2e5072">LAWHILL </strong><br>
                                        To remain the Premier Tax and Corporate Law Firm in Tanzania with a global reach that provides professional legal services in a timely, cost effective and efficient manner.
                                    </div>
                                </div>
                            </div> -->

                            <!-- <div class="accordion-item">
                                <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    Our Core Value
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <strong style="color:  #2e5072">LAWHILL </strong><br>
                                        <ol>
                                            <li>Accountability and Transparency</li>
                                            <li>Professionalism</li>
                                            <li>Honest and Integrity</li>
                                            <li>Team work and Empowerment</li>
                                            <li>Responsiveness and Agility</li>
                                            <li>Confidentiality</li>
                                            <li>Innovativeness</li>
                                        </ol>
                                    </div>
                                </div>
                            </div> -->

                            <!-- <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    Our Philosophy
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body" style="text-align: justify;">
                                        <strong style="color:  #2e5072">Putting Ourselves in Our Client’s Shoes! </strong><br>
                                        Putting ourselves in our clients’ shoes and striving at meeting our clients’ expectation. Our team always strives at exceeding our clients’ expectations by providing accurate, timely and services at international standards.<br>
                                        We take ownership of your legal affairs pertaining to your businesses and in so doing, we indirectly take ownership of your businesses. By putting ourselves in your shoes, we own the process and the output, this gives us a rare opportunity of understanding your needs and strive at ensuring that they are realized in the most cost-effective way.<br>
                                        At LAWHILL, you will be accorded with the best services that drive our team’s vision.
                                    </div>
                                </div>
                            </div> -->

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFive">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                        Our Quality Control
                                    </button>
                                </h2>
                                <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#accordionExample">
                                    <div class="accordion-body" style="text-align: justify;">
                                        <strong style="color:  #2e5072">LAWHILL </strong><br> 
                                        Dr. Erasmo is tasked with the overall overseeing of the quality of outputs generated by the Firm’s professional and non-professional workforce. In practice, all complex and legal assignments, especially those involving contentious matters, the responsible Partner subjects all correspondences with clients and court documents to a process of quality control before being sent out.<br><br>
                                        As a professional rule, LAWHILL acts on actual or potential conflict of interest in servicing clients. If a possible conflict is likely to arise, it will be up to the Firm, taking account of 
                                        legal constraints, applicable professional rules and other clients’ interests and wishes, to decide whether it may properly act for both parties, 
                                        for one only, or for neither of them.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingSix">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                        Customer Care & Grievances
                                    </button>
                                </h2>
                                <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#accordionExample">
                                    <div class="accordion-body" style="text-align: justify;">
                                        <strong style="color:  #2e5072">LAWHILL </strong><br>
                                        Our Attorneys can be reached at short notices and would effectively and efficiently serve clients as required. The Firm periodically updates clients on laws/regulations and recent court decisions affecting their particular industries as part of value addition.<br><br>
                                        Whenever a client feels aggrieved, the Firm’s policy is to urge the client initially raise the matter with the person(s) concerned, and if the client is unwilling to speak to the person(s) concerned - clients can contact the person with overall responsibility for the matter. If the client is still dissatisfied, they can opt to contact the Firm’s Our Client Champion, Dr. Erasmo Nyika. Where the cause of complaint is the Firm’s Our Client Champion, then clients can take up their matter with any of the other partners.<br><br>
                                        In the event, clients are still not satisfied; they have the right to complain to the Tanganyika Law Society. However, the Tanganyika Law Society generally requires that a client should try to resolve a complaint they have with the firm before contacting the Tanganyika Law Society.
                                    </div>
                                </div>
                            </div>

                        </div>
                        </div>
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

            <!-- <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/f.png" class="img-fluid" alt="">
                        <div class="social">
                            <a href=""><i class="bi bi-twitter"></i></a>
                            <a href=""><i class="bi bi-facebook"></i></a>
                            <a href=""><i class="bi bi-instagram"></i></a>
                            <a href=""><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                    <div class="member-info">
                    <h4><a href="chacha_details.php" class="text-decoration-none">Chacha Mairo</a></h4>
                    <span style="color: black; font-weight: bold; font-size: 15px;">Practice Head, Partner</span>
                    <span style="color: black;">Aviation, Capital Markets & Securities and M & As</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/h1.png" class="img-fluid" alt="">
                        <div class="social">
                            <a href=""><i class="bi bi-twitter"></i></a>
                            <a href=""><i class="bi bi-facebook"></i></a>
                            <a href=""><i class="bi bi-instagram"></i></a>
                            <a href=""><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                    <div class="member-info">
                    <h4><a href="butogwa_details.php" class="text-decoration-none">Butogwa Eliezer Mbuki</a></h4>
                    <span style="color: black; font-weight: bold; font-size: 15px;">Practice Head, Partner</span>
                    <span style="color: black;">Banking and Financial Institutions & Corporate Financing</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/g.png" class="img-fluid" alt="" >
                        <div class="social">
                            <a href=""><i class="bi bi-twitter"></i></a>
                            <a href=""><i class="bi bi-facebook"></i></a>
                            <a href="https://www.instagram.com/benepristine_/"><i class="bi bi-instagram"></i></a>
                            <a href=""><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                    <div class="member-info">
                    <h4><a href="bedda_details.php" class="text-decoration-none">Bedda Kapinga</a></h4>
                    <span style="color: black; font-weight: bold; font-size: 15px;">Associate</span>
                    <span style="color: black;">Dispute Resolution, Corporate & Commercial Law</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/j.png" class="img-fluid" alt="">
                        <div class="social">
                            <a href=""><i class="bi bi-twitter"></i></a>
                            <a href=""><i class="bi bi-facebook"></i></a>
                            <a href=""><i class="bi bi-instagram"></i></a>
                            <a href=""><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                    <div class="member-info">
                    <h4><a href="mariam_details.php" class="text-decoration-none">Mariam Selemi</a></h4>
                    <span style="color: black; font-weight: bold; font-size: 15px;">Legal Counsel</span>
                    <span style="color: black;">Corporate & Commercial Law and Intellectual Property</span>
                    </div>
                </div>
            </div> -->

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
    <script src="assets/swiper/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
	<script> AOS.init(); </script>
    <?php include_once 'include/scripts.php'; ?>
</body>
</html>
