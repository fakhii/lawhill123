<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lawhill - Team</title>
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

    /* Style for the View Profile button */
    .view-profile-button {
    position: relative;
    background-color: #2e5072;
    color: white;
    padding: 10px 20px;
    font-size: 10px;
    font-weight: bold;
    border: none;
    border-radius: 5px;
    text-transform: uppercase;
    cursor: pointer;
    overflow: hidden;
    display: inline-block;
    transition: background-color 0.3s ease, transform 0.3s ease;
}

.view-profile-button:hover {
    background-color: #333;
    transform: translateY(-3px);
}

/* Icon style within the button */
.view-profile-button .icon {
    margin-right: 8px;
}

/* Top-left line */
.view-profile-button::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 30px;
    height: 3px;
    background-color: #00d4d4;
}

.view-profile-button::after {
    content: '';
    position: absolute;
    bottom: 0;
    right: 0;
    width: 30px;
    height: 3px;
    background-color: #00d4d4;
}

/* Bottom-right line */
.view-profile-button::after {
    content: '';
    position: absolute;
    bottom: 0;
    right: 0;
    width: 30px;
    height: 3px;
    background-color: #00d4d4;
    transition: width 0.3s ease;
}

.view-profile-button:hover::before,
.view-profile-button:hover::after {
    width: 80%;
}
</style>
<body>
    <?php include_once 'include/top-social.php'; ?>
    <?php include_once 'include/header.php'; ?>
    <div class="container-fluid">
        <div class="jumbotron jumbotron p-5" id="team">
            <div class="container">
                <h1 class="display-4 text-white text-center p-2">Our Team</h1>
                <p class="lead text-white text-center"><a href="index.php" class="text-decoration-none text-white">Home</a> / <a href="team.php" class="text-decoration-none">Our Team</a></p>
            </div>
        </div>
    </div>
    <section class="container team">
        <div class="container" data-aos="fade-up">
            <div class="section-header mt-4">
                <h3 class="text-center fw-bold" style="color: #2e5072">Our Team</h3>
                <hr class="m-auto" style="width: 80px; position: center; color: #2e5072;">
            </div>
            <p class="text-justify mt-2">These are the people who are all at your service, individually and collectively. At Lawhill & Co. Advocates, we will put together the team bespoke to your needs, in terms of our expertise to suit your peculiar needs. Behind the partners, there are dedicated Associates and Legal Counsels who are well versed with the various aspects of law that befits your needs. We are proud of highly knowledgeable and ethical lawyers. At Lawhill & Co. Advocates, you will be served by the following</p>
        </div>
        <div class="row px-4">
            <span class="d-flex">
                <h6 class="me-5"> 
                    <a href="" id="show-lawyers" class="d-inline-block text-decoration-none" style="color: #2e5072">Lawyers</a>
                </h6>
                <h6> 
                    <a href="" id="show-supporting-staff" class="d-inline-block text-decoration-none" style="color: #2e5072">Supporting Staff</a>
                </h6>
            </span>
        </div>
        <div class="row gy-4 mt-2 mb-5" id="our_lawyers">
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
                        <a href="erasmon_details.php">
                            <button class="view-profile-button">
                                <span class="icon" style="color: white; font-weight: bold; font-size: 10px;">&#128218; VIEW PROFILE</span> 
                            </button>
                        </a>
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
                        <a href="aron_details.php">
                            <button class="view-profile-button">
                                <span class="icon" style="color: white; font-weight: bold; font-size: 10px;">&#128218; VIEW PROFILE</span> 
                            </button>
                        </a>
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
                        <a href="yohanes_details.php">
                            <button class="view-profile-button">
                                <span class="icon" style="color: white; font-weight: bold; font-size: 10px;">&#128218; VIEW PROFILE</span> 
                            </button>
                        </a>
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
                            <a href="thompson_details.php">
                            <button class="view-profile-button">
                                <span class="icon" style="color: white; font-weight: bold; font-size: 10px;">&#128218; VIEW PROFILE</span> 
                            </button>
                        </a>
                    </div>
                </div>
            </div><!-- End Team Member -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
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
                    <a href="chacha_details.php">
                            <button class="view-profile-button">
                                <span class="icon" style="color: white; font-weight: bold; font-size: 10px;">&#128218; VIEW PROFILE</span> 
                            </button>
                        </a>
                    </div>
                </div>
            </div><!-- End Team Member -->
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
                    <a href="butogwa_details.php">
                            <button class="view-profile-button">
                                <span class="icon" style="color: white; font-weight: bold; font-size: 10px;">&#128218; VIEW PROFILE</span> 
                            </button>
                        </a>
                    </div>
                </div>
            </div><!-- End Team Member -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/g.png" class="img-fluid" alt="">
                        <div class="social">
                            <a href=""><i class="bi bi-twitter"></i></a>
                            <a href=""><i class="bi bi-facebook"></i></a>
                            <a href="https://www.instagram.com/bedda_19/"><i class="bi bi-instagram"></i></a>
                            <a href=""><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                    <div class="member-info">
                    <h4><a href="bedda_details.php" class="text-decoration-none">Bedda Kapinga</a></h4>
                    <span style="color: black; font-weight: bold; font-size: 15px;">Associate</span>
                    <a href="bedda_details.php">
                            <button class="view-profile-button">
                                <span class="icon" style="color: white; font-weight: bold; font-size: 10px;">&#128218; VIEW PROFILE</span> 
                            </button>
                        </a>
                    </div>
                </div>
            </div><!-- End Team Member -->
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
                    <a href="mariam_details.php">
                            <button class="view-profile-button">
                                <span class="icon" style="color: white; font-weight: bold; font-size: 10px;">&#128218; VIEW PROFILE</span> 
                            </button>
                        </a>
                    </div>
                </div>
                </div><!-- End Team Member -->
                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                        <div class="team-member">
                            <div class="member-img">
                                <img src="assets/images/members/6.png" class="img-fluid" alt="">
                                <div class="social">
                                    <a href=""><i class="bi bi-twitter"></i></a>
                                    <a href=""><i class="bi bi-facebook"></i></a>
                                    <a href=""><i class="bi bi-instagram"></i></a>
                                    <a href=""><i class="bi bi-linkedin"></i></a>
                                </div>
                            </div>
                            <div class="member-info">
                            <h4><a href="carine_details.php" class="text-decoration-none">Carine Bukene</a></h4>
                            <span style="color: black; font-weight: bold; font-size: 15px;">Legal Counsel.</span>
                            <a href="carine_details.php">
                                <button class="view-profile-button">
                                    <span class="icon" style="color: white; font-weight: bold; font-size: 10px;">&#128218; VIEW PROFILE</span> 
                                </button>
                            </a>
                            </div>
                        </div>
                    </div><!-- End Team Member -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/2.png" class="img-fluid" alt="">
                        <div class="social">
                            <a href=""><i class="bi bi-twitter"></i></a>
                            <a href=""><i class="bi bi-facebook"></i></a>
                            <a href=""><i class="bi bi-instagram"></i></a>
                            <a href=""><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                    <div class="member-info">
                    <h4><a href="catherine_details.php" class="text-decoration-none">Catherine Vincent Mhina</a></h4>
                    <span style="color: black; font-weight: bold; font-size: 15px;">Legal Counsel</span>
                    <a href="catherine_details.php">
                            <button class="view-profile-button">
                                <span class="icon" style="color: white; font-weight: bold; font-size: 10px;">&#128218; VIEW PROFILE</span> 
                            </button>
                        </a>
                    </div>
                </div>
            </div><!-- End Team Member -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/1.jpg" class="img-fluid" alt="">
                        <div class="social">
                            <a href=""><i class="bi bi-twitter"></i></a>
                            <a href=""><i class="bi bi-facebook"></i></a>
                            <a href=""><i class="bi bi-instagram"></i></a>
                            <a href=""><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                    <div class="member-info">
                    <h4><a href="rose_details.php" class="text-decoration-none">Rose Joshua Milimo</a></h4>
                    <span style="color: black; font-weight: bold; font-size: 15px;">Legal Counsel Trainee</span>
                    <a href="rose_details.php">
                            <button class="view-profile-button">
                                <span class="icon" style="color: white; font-weight: bold; font-size: 10px;">&#128218; VIEW PROFILE</span> 
                            </button>
                        </a>
                    </div>
                </div>
            </div><!-- End Team Member -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/8.png" class="img-fluid" alt="">
                        <div class="social">
                            <a href=""><i class="bi bi-twitter"></i></a>
                            <a href=""><i class="bi bi-facebook"></i></a>
                            <a href=""><i class="bi bi-instagram"></i></a>
                            <a href=""><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                    <div class="member-info">
                    <h4><a href="faustine_details.php" class="text-decoration-none">Faustine Q. Mbunda</a></h4>
                    <span style="color: black; font-weight: bold; font-size: 15px;">Legal Counsel Trainee</span>
                    <a href="faustine_details.php">
                            <button class="view-profile-button">
                                <span class="icon" style="color: white; font-weight: bold; font-size: 10px;">&#128218; VIEW PROFILE</span> 
                            </button>
                        </a>
                    </div>
                </div>
            </div><!-- End Team Member -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/i.png" class="img-fluid" alt="">
                        <div class="social">
                            <a href=""><i class="bi bi-twitter"></i></a>
                            <a href=""><i class="bi bi-facebook"></i></a>
                            <a href=""><i class="bi bi-instagram"></i></a>
                            <a href=""><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                    <div class="member-info">
                    <h4><a href="godfrey_details.php" class="text-decoration-none">Godfrey Silvester</a></h4>
                    <span style="color: black; font-weight: bold; font-size: 15px;">Legal Officer</span>
                    <a href="godfrey_details.php">
                            <button class="view-profile-button">
                                <span class="icon" style="color: white; font-weight: bold; font-size: 10px;">&#128218; VIEW PROFILE</span> 
                            </button>
                        </a>
                    </div>
                </div>
            </div><!-- End Team Member -->
        </div>
        <div class="row gy-4 mt-2 mb-5" id="our_supporting_staffs" style="display: none;">
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/0.png" class="img-fluid" alt="">
                        <div class="social">
                            <a href=""><i class="bi bi-twitter"></i></a>
                            <a href=""><i class="bi bi-facebook"></i></a>
                            <a href=""><i class="bi bi-instagram"></i></a>
                            <a href=""><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                    <div class="member-info">
                    <h4><a href="michelle_details.php" class="text-decoration-none">Michelle Boikhutswane</a></h4>
                    <span style="color: black; font-weight: bold; font-size: 15px;">Corporate Affairs Manager</span>
                    <a href="michelle_details.php">
                            <button class="view-profile-button">
                                <span class="icon" style="color: white; font-weight: bold; font-size: 10px;">&#128218; VIEW PROFILE</span> 
                            </button>
                        </a>
                    </div>
                </div>
            </div><!-- End Team Member -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/18.jpg" class="img-fluid" alt="">
                        <div class="social">
                            <a href=""><i class="bi bi-twitter"></i></a>
                            <a href=""><i class="bi bi-facebook"></i></a>
                            <a href=""><i class="bi bi-instagram"></i></a>
                            <a href=""><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                    <div class="member-info">
                    <h4><a href="rahma_details.php" class="text-decoration-none">Rahma Semkiwa</a></h4>
                    <span style="color: black; font-weight: bold; font-size: 15px;">Finance Manager</span>
                    <a href="rahma_details.php">
                            <button class="view-profile-button">
                                <span class="icon" style="color: white; font-weight: bold; font-size: 10px;">&#128218; VIEW PROFILE</span> 
                            </button>
                        </a>
                    </div>
                </div>
            </div><!-- End Team Member -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/11.png" class="img-fluid" alt="">
                        <div class="social">
                            <a href=""><i class="bi bi-twitter"></i></a>
                            <a href=""><i class="bi bi-facebook"></i></a>
                            <a href=""><i class="bi bi-instagram"></i></a>
                            <a href=""><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                    <div class="member-info">
                    <h4><a href="martha_details.php" class="text-decoration-none">Martha Emilian Komba</a></h4>
                    <span style="color: black; font-weight: bold; font-size: 15px;">Registry officer</span>
                    <a href="martha_details.php">
                            <button class="view-profile-button">
                                <span class="icon" style="color: white; font-weight: bold; font-size: 10px;">&#128218; VIEW PROFILE</span> 
                            </button>
                        </a>
                    </div>
                </div>
            </div><!-- End Team Member -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/12.png" class="img-fluid" alt="">
                        <div class="social">
                            <a href=""><i class="bi bi-twitter"></i></a>
                            <a href=""><i class="bi bi-facebook"></i></a>
                            <a href=""><i class="bi bi-instagram"></i></a>
                            <a href=""><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                    <div class="member-info">
                        <h4><a href="rama_details.php" class="text-decoration-none">Ramadhani Muhidini</a></h4>
                        <span style="color: black; font-weight: bold; font-size: 15px;">Dipatch Rider</span>
                        <a href="ramadhani_details.php">
                            <button class="view-profile-button">
                                <span class="icon" style="color: white; font-weight: bold; font-size: 10px;">&#128218; VIEW PROFILE</span> 
                            </button>
                        </a>
                    </div>
                </div>
            </div><!-- End Team Member -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/10.png" class="img-fluid" alt="">
                        <div class="social">
                            <a href=""><i class="bi bi-twitter"></i></a>
                            <a href=""><i class="bi bi-facebook"></i></a>
                            <a href=""><i class="bi bi-instagram"></i></a>
                            <a href=""><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                    <div class="member-info">
                    <h4><a href="rehema_details.php" class="text-decoration-none">Rehema Ally</a></h4>
                    <span style="color: black; font-weight: bold; font-size: 15px;">Procurement, transport and logistics, Office and Hospitality</span>
                    <a href="rehema_details.php">
                            <button class="view-profile-button">
                                <span class="icon" style="color: white; font-weight: bold; font-size: 10px;">&#128218; VIEW PROFILE</span> 
                            </button>
                        </a>
                    </div>
                </div>
            </div><!-- End Team Member -->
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
        document.getElementById('show-lawyers').addEventListener('click', function(event) {
    event.preventDefault();
    document.getElementById('our_lawyers').style.display = 'flex';
    document.getElementById('our_supporting_staffs').style.display = 'none';
    document.getElementById('show-lawyers').classList.add('active');
    document.getElementById('show-supporting-staff').classList.remove('active');
    });
    document.getElementById('show-supporting-staff').addEventListener('click', function(event) {
        event.preventDefault();
        document.getElementById('our_supporting_staffs').style.display = 'flex';
        document.getElementById('our_lawyers').style.display = 'none';
        document.getElementById('show-supporting-staff').classList.add('active');
        document.getElementById('show-lawyers').classList.remove('active');
    });
    </script>
</body>
</html>