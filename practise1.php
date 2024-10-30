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
.practice-areas {
    text-align: center;
    font-family: 'Lora', serif;
}

.practice-areas h2 {
    font-size: 2em;
    margin-bottom: 1em;
}

/* Grid Layout for Practice Area Cards */
.practice-area-cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin: 0 auto;
    max-width: 1200px; /* Keeps the layout centered */
}

/* Card Styles */
.card {
    background-color: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    padding: 20px;
    text-align: center;
    position: relative;
    transition: transform 0.3s, box-shadow 0.3s;
}

.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
}

/* Image Container Styles */
.image-container {
    position: relative;
    overflow: hidden;
    border-radius: 8px;
}

.image-container img {
    width: 100%;
    height: 200px; /* Fixed height for uniformity */
    object-fit: cover;
    transition: transform 0.3s ease;
}

.image-container:hover img {
    transform: scale(1.1);
}

/* Card Heading and Paragraph Styles */
.card h3 {
    color: #2e5072;
    font-size: 1.2em;
    margin: 15px 0 10px;
}

.card p {
    color: #333;
    font-size: 0.95em;
}

/* Responsive Adjustments */
@media (max-width: 1024px) {
    /* Two columns on tablets */
    .practice-area-cards {
        grid-template-columns: repeat(2, 1fr); /* 2 columns */
    }
}

@media (max-width: 768px) {
    /* Single column on mobile */
    .practice-area-cards {
        grid-template-columns: 1fr; /* 1 column */
    }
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
        </div>
        <div class="practice-areas">
                <div class="practice-area-cards">
                    <div class="card">
                        <div class="image-container">
                            <img src="assets/images/others/1.jpg" alt="Taxation">
                        </div>
                        <a href="taxation.php" class=" text-decoration-none"><h3>Taxation</h3>
                            <p>With a highly skilled and unassailable tax team, LAWHILL tax department provides top-notch
                                legal services on a wide range of tax issues to multinational corporations, partnerships, family
                                businesses, non-profit institutions, foreign missions as well as the government of Tanzania.
                            </p>
                        </a>
                    </div>
                    <div class="card">
                        <div class="image-container">
                            <img src="assets/images/others/2.jpg" alt="Oil & Gas Law">
                        </div>
                        <a href="oil.php" class=" text-decoration-none"><h3>Oil & Gas Law</h3>
                            <p>With an increasing interest among International Oil Companies (IOCs) in oil and gas
                                exploration and development activities in Tanzania, Lawhill & Co. Advocates provides
                                services to companies engaging in the upstream, midstream, and downstream activities at
                                international standards.
                            </p>
                        </a>
                    </div>
                    <div class="card">
                        <div class="image-container">
                            <img src="assets/images/others/3.jpg" alt="Corporate & Commercial Transactions">
                        </div>
                        <a href="corporate.php" class=" text-decoration-none"><h3>Corporate & Commercial Transactions</h3>
                            <p>Key partners of the Firm lead all transactions and remain actively engaged with the client,
                                providing innovative solutions during the registration process, growing, and maintaining
                                successful businesses.
                            </p>
                        </a>
                    </div>
                    <div class="card">
                        <div class="image-container">
                            <img src="assets/images/members/emp.jpg" alt="Employment, Labour & Immigration">
                        </div>
                        <a href="employment.php" class=" text-decoration-none"><h3>Employment, Labour & Immigration</h3>
                            <p>LAWHILL handles employment, labour and immigration cases having accumulated extensive
                                experience and knowledge of Tanzania’s employment and labour laws. The Firm serves any
                                industry and in connection with all aspects related to recruitment, immigration,
                            </p>
                        </a>
                    </div>
                    <div class="card">
                        <div class="image-container">
                            <img src="assets/images/members/cons.jpeg" alt="Construction Engineering & Infrastructure">
                        </div>
                        <a href="costruction.php" class=" text-decoration-none"><h3>Construction Engineering & Infrastructure</h3>
                            <p>Lawhill & Co. Advocates manages legal aspects of major construction initiatives,
                                infrastructure projects, as well as providing counsel to developers, architects, insurance
                                carriers, contractors, and lenders.
                            </p>
                        </a>
                    </div>
                    <div class="card">
                        <div class="image-container">
                            <img src="assets/images/members/inv2.jpg" alt="Investment & International Trade">
                        </div>
                        <a href="investment.php" class=" text-decoration-none"><h3>Investment & International Trade</h3>
                            <p>We have a high-quality investment and international trade legal team, focused on helping
                                organizations attain their international business goals. The Firm’s services extends beyond the
                                leading trade blocks including, SADC, EAC and COMESA, and AGOA
                            </p>
                        </a>
                    </div>
                    <div class="card">
                        <div class="image-container">
                            <img src="assets/images/members/proj.png" alt="Project Finance & Banking">
                        </div>
                        <a href="project.php" class=" text-decoration-none"><h3>Project Finance & Banking</h3>
                            <p>We represent organizations and financial institutions in aspects of capital debt markets, capital
                                lending, private and public securities, lease finance, project finance and debt fund management
                            </p>
                        </a>
                    </div>
                    <div class="card">
                        <div class="image-container">
                            <img src="assets/images/members/ppp.jpg" alt="Private Public Partnership (P3s)">
                        </div>
                        <a href="private.php" class=" text-decoration-none"><h3>Private Public Partnership (P3s)</h3>
                            <p>With vast private public partnership practical work experience, the Firm has vast skills in
                                representing clients in P3 throughout the country. We provide legal advice on structuring;
                                development; construction; financing; procurement; dispute resolution; and taxation issues
                            </p>
                        </a>
                    </div>
                    <div class="card">
                        <div class="image-container">
                            <img src="assets/images/others/int1.jpg" alt="Intellectual Property Law">
                        </div>
                        <a href="intellectual.php" class=" text-decoration-none"><h3>Intellectual Property Law</h3>
                            <p>We provide full-service trademark prosecution and litigation practice. The Firm’s clients come
                                from diverse industries with a wide variety of trademark issues. In addition, the legal team
                                administers international trademark registration programs.
                            </p>
                        </a>
                    </div>
                    <div class="card">
                        <div class="image-container">
                            <img src="assets/images/members/min1.jpg" alt="Mining">
                        </div>
                        <a href="mining.php" class=" text-decoration-none"><h3>Mining</h3>
                            <p>We provide legal services to all aspects of mining explorations activities and related business
                                matters, international deal structure, planning and negotiation, acquisition and disposition of
                                mining assets, confidentiality agreements, services agreements (drilling surveys).
                            </p>
                        </a>
                    </div>
                    <div class="card">
                        <div class="image-container">
                            <img src="assets/images/others/lig.jpg" alt="Litigation & Arbitration">
                        </div>
                        <a href="litigation.php" class=" text-decoration-none"><h3>Litigation & Arbitration</h3>
                            <p>LAWHILL is reputed in general commercial litigation areas, both locally and internationally -
                                having amassed vast experience in a wide range of civil and criminal litigation, including
                                actions involving banking, securities, healthcare, insurance, real estate and construction.
                            </p>
                        </a>
                    </div>
                    <div class="card">
                        <div class="image-container">
                            <img src="assets/images/others/comp.jpg" alt="Competition">
                        </div>
                        <a href="competition.php" class=" text-decoration-none"><h3>Competition</h3>
                            <p>We advices clients on a broad range of matters relating to potentially anti-competitive
                                agreements and practices, as well as conducting audits on business practices and arrangements.
                            </p>
                        </a>
                    </div>
                    <div class="card">
                        <div class="image-container">
                            <img src="assets/images/others/ins.jpg" alt="Insurance">
                        </div>
                        <a href="insurance.php" class=" text-decoration-none"><h3>Insurance</h3>
                            <p>We deal with and understand the legal and institutional framework that surrounds the insurance
                                business as well as the legal issues that underpin the insurance sector. We offer a full range of
                                legal insurance services, including, commercial dispute resolution, claims.
                            </p>
                        </a>
                    </div>
                    <div class="card">
                        <div class="image-container">
                            <img src="assets/images/others/cap.jpg" alt="Capital Markets & Securities">
                        </div>
                        <a href="capital.php" class=" text-decoration-none"><h3>Capital Markets & Securities</h3>
                            <p>We are proud and confident in our capital markets practice which covers the full range of
                                capital markets products and incorporates specialists in equity, debt, regulatory capital and
                                equity-linked (convertible and exchangeable) bond issues.
                            </p>
                        </a>
                    </div>
                    <div class="card">
                        <div class="image-container">
                            <img src="assets/images/members/leas.jpg" alt="Finance Leasing">
                        </div>
                        <a href="finance.php" class=" text-decoration-none"><h3>Finance Leasing</h3>
                            <p>The Firm’s legal team provides innovative finance leasing solutions to banks, lessees, lessors
                                and arranges relation to all types of local and cross-border financing of large and medium
                                assets and projects.
                            </p>
                        </a>
                    </div>
                    <div class="card">
                        <div class="image-container">
                            <img src="assets/images/others/env1.jpeg" alt="Environment Litigation, Policy, and Regulation">
                        </div>
                        <a href="environment.php" class=" text-decoration-none"><h3>Environment Litigation, Policy, and Regulation</h3>
                            <p>We provide administrative, civil, and criminal enforcement actions, and defend and prosecute
                                cases, including class action, cost recovery, and other complex litigation. The Firm defends or
                                prosecutes cost recovery claims, negotiating regulatory requirements.
                            </p>
                        </a>
                    </div>
                    <div class="card">
                        <div class="image-container">
                            <img src="assets/images/others/tel1.jpg" alt="Telecommunications Law">
                        </div>
                        <a href="telecommunication.php" class=" text-decoration-none"><h3>Telecommunications Law</h3>
                            <p>LAWHILL has in-depth legal experience in representing telecommunication corporations and
                                continuous monitoring the market to keep abreast with the rapid developing of the industry.
                            </p>
                        </a>
                    </div>
                    <div class="card">
                        <div class="image-container">
                            <img src="assets/images/others/data.jpg" alt="Data Protection & Data Justice">
                        </div>
                        <a href="data.php" class=" text-decoration-none"><h3>Data Protection & Data Justice</h3>
                            <p>With the increasingly pressing regulation and protection of Personal data, LAWHILL as a data
                                processor and data controller of personal data provides advisory to entities on compliances
                                under Tanzanian data protection regime.
                            </p>
                        </a>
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