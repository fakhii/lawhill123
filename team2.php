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
    <style>
        body {
            font-family: 'Times New Roman', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        h2, h3, h4, h5, h6 {
            font-family: 'Times New Roman', sans-serif;
            font-weight: 700;
            text-align: center;
        }

        p {
            font-family: 'Times New Roman', sans-serif;
            font-weight: 400;
            text-align: center;
        }

        .team-section {
            padding: 60px 20px;
        }

        .section-header {
            margin-bottom: 40px;
        }

        .team-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
        }

        .team-member {
            position: relative;
            overflow: hidden;
            width: 250px;
            height: 350px;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .team-member:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .team-member img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 15px 15px 0 0;
        }

        .member-info {
            padding: 1opx;
            text-align: center;
        }

        .member-info h4 {
            margin: 10px 0 5px;
            font-size: 18px;
        }

        .member-info span {
            font-size: 14px;
            color: #888;
        }

        /* Hover overlay effect */
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
            border-radius: 15px;
        }

        .team-member:hover .overlay {
            opacity: 1;
        }

        .overlay-content {
            text-align: center;
        }

        .overlay-content h4 {
            margin-bottom: 10px;
            font-size: 20px;
        }

        .overlay-content p {
            font-size: 14px;
            margin-bottom: 10px;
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
        </section>

<section class="container-fluid">
    <section class="team-section" id="partners">
        <div class="section-header">
            <h3  style="color: #2e5072">Partners</h3>
        </div>
        <div class="team-grid">
            <!-- Team Member 1 -->
            <div class="team-member">
                <img src="assets/images/members/a.png" alt="Dr. Erasmo Nyika">
                <div class="member-info">
                    <h4></h4>
                    
                </div>
                <div class="overlay">
                    <div class="overlay-content">
                        <!-- <h4>Dr. Erasmo Nyika</h4> -->
                        <h4><a href="erasmon_details.php" class="text-decoration-none">Dr. Erasmo Nyika<br>
                                <span>Principal Partner</span>
                            </a>
                        </h4>
                    </div>
                </div>
            </div>

            <!-- Team Member 2 -->
            <div class="team-member">
                <img src="assets/images/members/c.png" alt="Dr. Aron Kinunda">
                <!-- <div class="member-info">
                    <h4>Dr. Aron Kinunda</h4>
                    <span>Senior Partner</span>
                </div> -->
                <div class="overlay">
                    <div class="overlay-content">
                    <h4><a href="aron_details.php" class="text-decoration-none">Dr. Aron Kinunda<br>
                    <span>Senior Partner</span>
                        <!-- <h4>Dr. Aron Kinunda</h4> -->
                        <!-- <p>Expert in Real Estate, EPC, and Data Protection.</p>
                        <div class="social-icons">
                            <a href="#" class="fa fa-linkedin"></a>
                            <a href="#" class="fa fa-twitter"></a>
                        </div> -->
                    </div>
                </div>
            </div>

            <!-- Team Member 3 -->
            <div class="team-member">
                <img src="assets/images/members/d.png" alt="Yohanes Konda">
                <!-- <div class="member-info">
                    <h4></h4>
                    
                </div> -->
                <div class="overlay">
                    <div class="overlay-content">
                        <!-- <h4>Yohanes Konda</h4> -->
                        <h4><a href="yohanes_details.php" class="text-decoration-none">Yohanes Konda<br>
                                <span>Senior Partner</span>
                            </a>
                        </h4>
                    </div>
                </div>
            </div>

            <!-- Team Member 4 -->
            <div class="team-member">
                <img src="assets/images/members/b.png" alt="Thompson Mathew Luhanga">
                <!-- <div class="member-info">
                    <h4>Thompson Mathew Luhanga</h4>
                    <span>Senior Partner</span>
                </div> -->
                <div class="overlay">
                    <div class="overlay-content">
                    <h4><a href="thompson_details.php" class="text-decoration-none">Thompson Mathew Luhanga<br>
                    <span>Senior Partner</span>
                        <!-- <h4>Thompson Mathew Luhanga</h4> -->
                        <!-- <p>Telecommunication, Investment, Corporate and Commercial</p>
                        <div class="social-icons">
                            <a href="#" class="fa fa-linkedin"></a>
                            <a href="#" class="fa fa-twitter"></a>
                        </div> -->
                    </div>
                </div>
            </div>
            

            <!-- More team members can be added similarly -->
        </div>
    </section>

    <section class="team-section" id="Associates">
        <div class="section-header">
            <h3  style="color: #2e5072">Associates</h3>
        </div>
        <div class="team-grid">
            <!-- Team Member 1 -->
            <div class="team-member">
                <img src="assets/images/members/f.png" alt="Chacha Mairo">
                <!-- <div class="member-info">
                    <h4>Chacha Mairo</h4>
                    <span>Practice Head, Partner</span>
                </div> -->
                <div class="overlay">
                    <div class="overlay-content">
                        <!-- <h4>Chacha Mairo</h4> -->
                        <h4><a href="chacha_details.php" class="text-decoration-none">Chacha Mairo<br>
                                <span> Associate Partner</span>
                                <!-- <h4>Chacha Mairo</h4> -->
                        <!-- <p>Aviation, Capital Markets & Securities and M & As</p>
                        <div class="social-icons">
                            <a href="#" class="fa fa-linkedin"></a>
                            <a href="#" class="fa fa-twitter"></a>
                        </div> -->
                            </a>
                        </h4>
                    </div>
                </div>
            </div>

            <!-- Team Member 2 -->
            <div class="team-member">
                <img src="assets/images/members/h1.png" alt="Butogwa Eliezer Mbuki">
                <!-- <div class="member-info">
                    <h4>Butogwa Eliezer Mbuki</h4>
                    <span>Practice Head, Partner</span>
                </div> -->
                <div class="overlay">
                    <div class="overlay-content">
                    <h4><a href="butogwa_details.php" class="text-decoration-none">Butogwa Eliezer Mbuki<br>
                    <span>Associate Partner</span>
                        <!-- <h4>Butogwa Eliezer Mbuki</h4> -->
                        <!-- <p>Banking and Financial Institutions & Corporate Financing.</p>
                        <div class="social-icons">
                            <a href="#" class="fa fa-linkedin"></a>
                            <a href="#" class="fa fa-twitter"></a>
                        </div> -->
                    </div>
                </div>
            </div>

            <!-- Team Member 3 -->
            <div class="team-member">
                <img src="assets/images/members/g.png" alt="Bedda Kapinga">
                <!-- <div class="member-info">
                    <h4>Bedda Kapinga</h4>
                    <span>Associate</span>
                </div> -->
                <div class="overlay">
                    <div class="overlay-content">
                        <!-- <h4>Bedda Kapinga</h4> -->
                        <h4><a href="bedda_details.php" class="text-decoration-none">Bedda Kapinga<br>
                                <span>Associate Partner</span>
                                <!-- <h4>Bedda Kapinga</h4> -->
                        <!-- <p>Dispute Resolution, Corporate & Commercial Law.</p>
                        <div class="social-icons">
                            <a href="#" class="fa fa-linkedin"></a>
                            <a href="#" class="fa fa-twitter"></a>
                        </div> -->
                            </a>
                        </h4>
                    </div>
                </div>
            </div>

            <!-- More team members can be added similarly -->
        </div>
    </section>

    <section class="team-section" id="Lawyers">
        <div class="section-header">
            <h3  style="color: #2e5072">Lawyers</h3>
        </div>
        <div class="team-grid">
            <!-- Team Member 1 -->
            <div class="team-member">
                <img src="assets/images/members/j.png" alt="Mariam Selemi">
                <!-- <div class="member-info">
                    <h4>Mariam Selemi</h4>
                    <span>Legal Counsel</span>
                </div> -->
                <div class="overlay">
                    <div class="overlay-content">
                        <!-- <h4>Mariam Selemi</h4> -->
                        <h4><a href="mariam_details.php" class="text-decoration-none">Mariam Selemi<br>
                                <span>Legal Counsel</span>
                                <!-- <h4>Mariam Selemi</h4> -->
                        <!-- <p>Corporate & Commercial Law and Intellectual Property</p>
                        <div class="social-icons">
                            <a href="#" class="fa fa-linkedin"></a>
                            <a href="#" class="fa fa-twitter"></a>
                        </div> -->
                            </a>
                        </h4>
                    </div>
                </div>
            </div>

            <!-- Team Member 2 -->
            <div class="team-member">
                <img src="assets/images/members/6.png" alt="Carine Bukene">
                <!-- <div class="member-info">
                    <h4>Carine Bukene</h4>
                    <span>Legal Counsel</span>
                </div> -->
                <div class="overlay">
                    <div class="overlay-content">
                    <h4><a href="carine_details.php" class="text-decoration-none">Carine Bukene<br>
                    <span>Legal Counsel</span>
                        <!-- <h4>Carine Bukene</h4> -->
                        <!-- <p>Tax Law and Contracts.</p>
                        <div class="social-icons">
                            <a href="#" class="fa fa-linkedin"></a>
                            <a href="#" class="fa fa-twitter"></a>
                        </div> -->
                    </div>
                </div>
            </div>

            <!-- Team Member 3 -->
            <div class="team-member">
                <img src="assets/images/members/2.png" alt="Catherine Vincent Mhina">
                <!-- <div class="member-info">
                    <h4>Catherine Vincent Mhina</h4>
                    <span>Legal Counsel</span>
                </div> -->
                <div class="overlay">
                    <div class="overlay-content">
                        <!-- <h4>Catherine Vincent Mhina</h4> -->
                        <h4><a href="catherine_details.php" class="text-decoration-none">Catherine Vincent Mhina<br>
                                <span>Legal Counsel</span>
                                <!-- <h4>Catherine Vincent Mhina</h4> -->
                        <!-- <p>Banking, Corporate & Commercial.</p>
                        <div class="social-icons">
                            <a href="#" class="fa fa-linkedin"></a>
                            <a href="#" class="fa fa-twitter"></a>
                        </div> -->
                            </a>
                        </h4>
                    </div>
                </div>
            </div>

            <!-- Team Member 4 -->
            <div class="team-member">
                <img src="assets/images/members/1.jpg" alt="Rose Joshua Milimo">
                <!-- <div class="member-info">
                    <h4>Rose Joshua Milimo</h4>
                    <span>Legal Counsel Trainee</span>
                </div> -->
                <div class="overlay">
                    <div class="overlay-content">
                        <!-- <h4>Rose Joshua Milimo</h4> -->
                        <h4><a href="rose_details.php" class="text-decoration-none">Rose Milimo<br>
                                <span>Legal Counsel Trainee</span>
                                <!-- <h4>Rose Joshua Milimo</h4> -->
                        <!-- <p>Tax Law, Data Protection and Dispute Resolution.</p>
                        <div class="social-icons">
                            <a href="#" class="fa fa-linkedin"></a>
                            <a href="#" class="fa fa-twitter"></a>
                        </div> -->
                            </a>
                        </h4>
                    </div>
                </div>
            </div>

            <!-- Team Member 5 -->
            <div class="team-member">
                <img src="assets/images/members/8.png" alt="Faustine Q. Mbunda">
                <!-- <div class="member-info">
                    <h4>Faustine Q. Mbunda</h4>
                    <span>Legal Counsel Trainee</span>
                </div> -->
                <div class="overlay">
                    <div class="overlay-content">
                        <!-- <h4>Faustine Q. Mbunda</h4> -->
                        <h4><a href="faustine_details.php" class="text-decoration-none">Faustine Mbunda<br>
                                <span>Legal Counsel Trainee</span>
                                <!-- <h4>Faustine Q. Mbunda</h4> -->
                        <!-- <p>Dispute Resolution and Tax Law.</p>
                        <div class="social-icons">
                            <a href="#" class="fa fa-linkedin"></a>
                            <a href="#" class="fa fa-twitter"></a>
                        </div> -->
                            </a>
                        </h4>
                    </div>
                </div>
            </div>

            <!-- Team Member 5 -->
            <div class="team-member">
                <img src="assets/images/members/i.png" alt="Godfrey Silvester">
                <!-- <div class="member-info">
                    <h4>Godfrey Silvester</h4>
                    <span>Legal Officer</span>
                </div> -->
                <div class="overlay">
                    <div class="overlay-content">
                        <!-- <h4>Godfrey Silvester</h4> -->
                        <h4><a href="godfrey_details.php" class="text-decoration-none">Godfrey Silvester<br>
                                <span>Legal Officer</span>
                                <!-- <h4>Godfrey Silvester</h4> -->
                        <!-- <p>Telecommunication law, Conveyancing, Employment law, Media law, and Investment law and Procedures.</p>
                        <div class="social-icons">
                            <a href="#" class="fa fa-linkedin"></a>
                            <a href="#" class="fa fa-twitter"></a>
                        </div> -->
                            </a>
                        </h4>
                    </div>
                </div>
            </div>

            <!-- More team members can be added similarly -->
        </div>
    </section>
</section>
    <!-- Similar sections for Associates, Lawyers, and Supporting Staff -->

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
