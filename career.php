<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lawhill - Career</title>
    <link rel="stylesheet" type="text/css" href="assets/css/main.css">
    <link rel="stylesheet" type="text/css" href="others.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <?php include_once 'include/links.php'; ?>
    <link href="assets/swiper/swiper-bundle.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="assets/images/lawhill_icon.ico">
</head>
<style type="text/css">  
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
                <h1 class="display-4 text-white text-center p-2">Careers</h1>
                <p class="lead text-white text-center"><a href="index.php" class="text-decoration-none text-white">Home</a> / <a href="career.php" class="text-decoration-none">Careers</a></p>
            </div>
        </div>
    </div>

    <section class="container-fluid team">
        <div class="container" data-aos="fade-up">
            <div class="section-header mt-4">
                <h4 class="text-center fw-bold" style="color: #2e5072">Careers</h4>
                <hr class="w-25 m-auto mt-2">
            </div>
            
        </div>
        <div class="row px-4">
            <!-- <span class="d-flex">
                <h6 class="me-5"> 
                    <a href="" id="show-lawyers" class="d-inline-block text-decoration-none" style="color: #2e5072">Careers</a>
                </h6>
            </span> -->

        </div><br>

        <div class="container d-flex justify-content-center">
            <div>
                <p style="text-align: justify;">
                        As a Premier Tax and Corporate Attorneys – Our principal rallying call, whether you are an experienced lawyer, a judicial clerk, or a law student, if you believe in our principal rallying
                        call, you are indeed our ideal candidate. We continuously seek to recruit ambitious, committed, enthusiastic and initiative legal minds to our team.<br><br>
                        The Firm is an equal opportunity employer and devotes significant resources to attract the brightest and finest legal talents.<br><br>
                        We seek individuals with good interpersonal skills, of sound judgment and technical competence - individuals with ability to master complex problems - identify and isolate the
                        fundamental issue using the power of reason, have the ability to delegate, motivate and to bring matters to a successful (and satisfying) conclusion.
                        At the same time, you must enjoy working as a team - co-operating with other team members to accomplish objectives. <br><br>
                        The Firm seeks to recruit lawyers who are attentive to details, effective in personal time management and confident communicators as well as knowledge and maturity to know when to exercise tacit and discretion.<br><br>
                            <h5>HOW TO APPLY</h5>
                        If you possess these qualities, are up to the challenges, please send a resume, demic credentials and cover letter stating practice areas to:<br>
                        <span><i class="bi bi-envelope" style="font-size: 15px; color: #2e5072;"></i> Email: <a href="mailto:info@lawhill.co.tz" class="d-inline-block text-dark text-decoration-none">info@lawhill.co.tz</a></span><br>
                </p>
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
