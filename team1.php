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
#show-lawyers.active, #show-supporting-staff.active {
    border-bottom: 2px solid #2e5072;
    padding-bottom: 5px;
}


</style>
<body>
    <?php include_once 'include/top-social.php'; ?>
    <?php include_once 'include/header.php'; ?>

    <div class="container-fluid">
        <div class="jumbotron jumbotron p-5" id="team">
            <div class="container">
                <h1 class="display-4 text-white text-center p-2">Our Team</h1>
                <p class="lead text-white text-center">
                    <a href="index.php" class="text-decoration-none text-white">Home</a> /
                    <a href="team.php" class="text-decoration-none">Our Team</a>
                </p>
            </div>
        </div>
    </div>

    <section class="container team">
        <div class="container" data-aos="fade-up">
            <div class="section-header mt-4">
                <h3 class="text-center fw-bold" style="color: #2e5072;">Our Team</h3>
                <hr class="m-auto" style="width: 80px; color: #2e5072;">
                <p class="text-justify mt-2">These are the people who are all at your service, individually and collectively. At Lawhill & Co. Advocates, we will put together the team bespoke to your needs, in terms of our expertise to suit your peculiar needs. Behind the partners, there are dedicated Associates and Legal Counsels who are well versed with the various aspects of law that befits your needs. We are proud of highly knowledgeable and ethical lawyers. At Lawhill & Co. Advocates, you will be served by the following</p>
            </div>

            <!-- Filter Buttons -->
            <div class="row text-center mb-4">
                <div class="col">
                    <button class="btn btn-outline-primary active" id="show-partners">Partners</button>
                    <button class="btn btn-outline-primary" id="show-associates">Associate Partners</button>
                    <button class="btn btn-outline-primary" id="show-lawyers">Lawyers</button>
                    <button class="btn btn-outline-primary" id="show-supporting-staff">Supporting Staff</button>
                </div>
            </div>
        </div>

        <!-- Partners Section -->
        <div class="row gy-4" id="partners-section">
            <div class="col-lg-3 col-md-6">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/a.png" class="img-fluid" alt="">
                    </div>
                    <div class="member-info">
                    <h4><a href="erasmon_details.php" class="text-decoration-none">Dr. Erasmo Nyika</a></h4>
                    <span style="color: black; font-weight: bold; font-size: 15px;">Practice Head, Principal Partner</span>
                    <span style="color: black;">Taxation, Energy, Mining & Government Relations</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/c.png" class="img-fluid" alt="">
                    </div>
                    <div class="member-info">
                    <h4><a href="aron_details.php" class="text-decoration-none">Dr. Aron Kinunda</a></h4>
                        <span style="color: black; font-weight: bold; font-size: 15px;">Practice Head, Senior Partner</span>
                        <span style="color: black;">Real Estate, EPC, Data Protection and FDI</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/d.png" class="img-fluid" alt="">
                    </div>
                    <div class="member-info">
                    <h4><a href="yohanes_details.php" class="text-decoration-none">Yohanes Konda</a></h4>
                        <span style="color: black; font-weight: bold; font-size: 15px;">Practice Head, Senior Partner</span>
                        <span style="color: black;">Competition and Dispute Resolutions</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/b.png" class="img-fluid" alt="">
                    </div>
                    <div class="member-info">
                    <h4><a href="thompson_details.php" class="text-decoration-none">Thompson Mathew Luhanga</a></h4>
                            <span style="color: black; font-weight: bold; font-size: 15px;">Practice Head, Senior Partner</span>
                            <span style="color: black;">Telecommunication, Investment, Corporate and Commercial</span>
                    </div>
                </div>
            </div>
            <!-- Add more partner cards here -->
        </div>

        <!-- Associate Partners Section -->
        <div class="row gy-4" id="associates-section" style="display: none;">
            <div class="col-lg-3 col-md-6">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/f.png" class="img-fluid" alt="">
                    </div>
                    <div class="member-info">
                        <h4><a href="chacha_details.php" class="text-decoration-none">Chacha Mairo</a></h4>
                            <span style="color: black; font-weight: bold; font-size: 15px;">Practice Head, Partner</span>
                            <span style="color: black;">Aviation, Capital Markets & Securities and M & As</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/h1.png" class="img-fluid" alt="">
                    </div>
                    <div class="member-info">
                        <h4><a href="butogwa_details.php" class="text-decoration-none">Butogwa Eliezer Mbuki</a></h4>
                            <span style="color: black; font-weight: bold; font-size: 15px;">Practice Head, Partner</span>
                            <span style="color: black;">Banking and Financial Institutions & Corporate Financing</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/g.png" class="img-fluid" alt="">
                    </div>
                    <div class="member-info">
                        <h4><a href="bedda_details.php" class="text-decoration-none">Bedda Kapinga</a></h4>
                            <span style="color: black; font-weight: bold; font-size: 15px;">Associate</span>
                            <span style="color: black;">Dispute Resolution, Corporate & Commercial Law</span>
                    </div>
                </div>
            </div>
            <!-- Add more associate partner cards here -->
        </div>

        <!-- Lawyers Section -->
        <div class="row gy-4" id="lawyers-section" style="display: none;">
            <div class="col-lg-3 col-md-6">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/j.png" class="img-fluid" alt="">
                    </div>
                    <div class="member-info">
                        <h4><a href="mariam_details.php" class="text-decoration-none">Mariam Selemi</a></h4>
                            <span style="color: black; font-weight: bold; font-size: 15px;">Legal Counsel</span>
                            <span style="color: black;">Corporate & Commercial Law and Intellectual Property</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/6.png" class="img-fluid" alt="">
                    </div>
                    <div class="member-info">
                    <h4><a href="carine_details.php" class="text-decoration-none">Carine Bukene</a></h4>
                            <span style="color: black; font-weight: bold; font-size: 15px;">Legal Counsel.</span>
                            <span style="color: black;">Tax Law and Contracts.
                            </span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/2.png" class="img-fluid" alt="">
                    </div>
                    <div class="member-info">
                        <h4><a href="catherine_details.php" class="text-decoration-none">Catherine Vincent Mhina</a></h4>
                            <span style="color: black; font-weight: bold; font-size: 15px;">Legal Counsel</span>
                            <span style="color: black;">Banking, Corporate & Commercial</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/1.jpg" class="img-fluid" alt="">
                    </div>
                    <div class="member-info">
                        <h4><a href="rose_details.php" class="text-decoration-none">Rose Joshua Milimo</a></h4>
                            <span style="color: black; font-weight: bold; font-size: 15px;">Legal Counsel Trainee</span>
                            <span style="color: black;">Tax Law, Data Protection and Dispute Resolution</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/8.png" class="img-fluid" alt="">
                    </div>
                    <div class="member-info">
                        <h4><a href="faustine_details.php" class="text-decoration-none">Faustine Q. Mbunda</a></h4>
                            <span style="color: black; font-weight: bold; font-size: 15px;">Legal Counsel Trainee</span>
                            <span style="color: black;">Dispute Resolution and Tax Law.</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/i.png" class="img-fluid" alt="">
                    </div>
                    <div class="member-info">
                        <h4><a href="godfrey_details.php" class="text-decoration-none">Godfrey Silvester</a></h4>
                            <span style="color: black; font-weight: bold; font-size: 15px;">Legal Officer</span>
                            <span style="color: black;">Telecommunication law, Conveyancing, Employment law, Media law, and Investment law
                            and Procedures.</span>
                    </div>
                </div>
            </div>
            <!-- Add more lawyer cards here -->
        </div>

        <!-- Supporting Staff Section -->
        <div class="row gy-4" id="supporting-staff-section" style="display: none;">
            <div class="col-lg-3 col-md-6">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/0.png" class="img-fluid" alt="">
                    </div>
                    <div class="member-info">
                        <h4><a href="michelle_details.php" class="text-decoration-none">Michelle Boikhutswane</a></h4>
                        <span style="color: black; font-weight: bold; font-size: 15px;">Corporate Affairs Manager.</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/18.jpg" class="img-fluid" alt="">
                    </div>
                    <div class="member-info">
                        <h4><a href="rahma_details.php" class="text-decoration-none">Rahma Semkiwa</a></h4>
                        <span style="color: black; font-weight: bold; font-size: 15px;">Finance Manager.</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/11.png" class="img-fluid" alt="">
                    </div>
                    <div class="member-info">
                        <h4><a href="martha_details.php" class="text-decoration-none">Martha Emilian Komba</a></h4>
                        <span style="color: black; font-weight: bold; font-size: 15px;">Registry officer.</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="team-member">
                    <div class="member-img">
                        <img src="assets/images/members/12.png" class="img-fluid" alt="">
                    </div>
                    <div class="member-info">
                        <h4><a href="rama_details.php" class="text-decoration-none">Ramadhani Muhidini</a></h4>
                        <span style="color: black; font-weight: bold; font-size: 15px;">Dispatch Rider.</span>
                    </div>
                </div>
            </div>
            <!-- Add more supporting staff cards here -->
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
        // Toggle Sections Based on Button Clicks
        document.getElementById('show-partners').addEventListener('click', function() {
            showSection('partners-section');
            setActiveButton('show-partners');
        });

        document.getElementById('show-associates').addEventListener('click', function() {
            showSection('associates-section');
            setActiveButton('show-associates');
        });

        document.getElementById('show-lawyers').addEventListener('click', function() {
            showSection('lawyers-section');
            setActiveButton('show-lawyers');
        });

        document.getElementById('show-supporting-staff').addEventListener('click', function() {
            showSection('supporting-staff-section');
            setActiveButton('show-supporting-staff');
        });

        function showSection(sectionId) {
            document.getElementById('partners-section').style.display = 'none';
            document.getElementById('associates-section').style.display = 'none';
            document.getElementById('lawyers-section').style.display = 'none';
            document.getElementById('supporting-staff-section').style.display = 'none';
            document.getElementById(sectionId).style.display = 'flex';
        }

        function setActiveButton(buttonId) {
            document.querySelectorAll('.btn').forEach(btn => btn.classList.remove('active'));
            document.getElementById(buttonId).classList.add('active');
        }
    </script>
</body>
</html>
