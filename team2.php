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

    <style>
        /* Basic Styles */
        body {
  font-family: 'Lora', serif;
}
/* Specific styling for titles */
h1, h2, h3, h4, h5, h6 {
  font-family: 'Lora', serif;
  font-weight: 600; /* Use bold for headings */
}
/* Paragraphs and general text */
p {
  font-family: 'Times New Roman', sans-serif;
  font-weight: 400;
} 
.cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
  padding: 20px;
}

.card {
  background-color: #fff;
  padding: 20px;
  text-align: center;
  border-radius: 10px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  transition: background-color 0.3s ease, transform 0.3s ease;
}

.card:hover {
  background-color: #800020; /* Dark red background */
  color: #fff;
  transform: scale(1.05);
}

.card h3 {
  color: #800020; /* Default title color */
  transition: color 0.3s ease;
}

.card:hover h3 {
  color: #fff; /* Title color changes on hover */
}

.icon img {
  max-width: 50px;
  margin-bottom: 15px;
}

.card p {
  color: #333;
  margin-top: 10px;
}

    </style>

    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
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

    <div class="cards">
  <div class="card"> <!-- Card 1 -->
    <div class="icon"><img src="icon1.png" alt="Results Driven"></div>
    <h3>Results Driven</h3>
    <p>Our clients' success is our ultimate goal</p>
  </div>
  <div class="card"> <!-- Card 2 -->
    <div class="icon"><img src="icon2.png" alt="Experience"></div>
    <h3>Experience</h3>
    <p>Over 20 years of experience and 100+ cases</p>
  </div>
  <div class="card"> <!-- Card 3 -->
    <div class="icon"><img src="icon3.png" alt="Internship"></div>
    <h3>Internship</h3>
    <p>We offer great internship programs to learn from the best in the business</p>
  </div>
  <div class="card"> <!-- Card 4 -->
    <div class="icon"><img src="icon4.png" alt="Integrity"></div>
    <h3>Integrity</h3>
    <p>Our experience and expertise are guarded by integrity</p>
  </div>
  <div class="card"> <!-- Card 5 -->
    <div class="icon"><img src="icon5.png" alt="Free Consultation"></div>
    <h3>Free Consultation</h3>
    <p>Get a professional insight before venturing into legal solutions</p>
  </div>
  <div class="card"> <!-- Card 6 -->
    <div class="icon"><img src="icon6.png" alt="Leadership"></div>
    <h3>Leadership</h3>
    <p>Visionary leaders who inspire, motivate, and drive the organisation</p>
  </div>
</div>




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