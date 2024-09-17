<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lawhill - Contact</title>
    <link rel="stylesheet" type="text/css" href="assets/css/main.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <?php include_once 'include/links.php'; ?>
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
</style>
<body>
    <?php include_once 'include/top-social.php'; ?>
    <?php include_once 'include/header.php'; ?>
    <div class="container-fluid">
        <div class="jumbotron jumbotron p-5" id="contact" style="background: linear-gradient(rgba(27, 47, 69, 0.8), rgba(27, 47, 69, 0.8)), url('assets/images/others/11.png') center center; background-size: cover;padding: 100px 0;">
            <div class="container">
                <h1 class="display-4 text-white text-center">Contact us</h1>
                <p class="lead text-white text-center"><a href="index.php" class="text-decoration-none text-white">Home</a> / <a href="contact.php" class="text-decoration-none">Contact Us</a></p>
            </div>
        </div>
    </div>

    <section class="about my-5" id="about">
        <div class="container">
            <div class="text-center my-5">
                <h4 data-aos="fade-up" data-aos-delay="500" data-aos-duration="1000"><span style="color: #2e5072" class="text-uppercase fw-bold">Get in Touch with us</span></h4>
                <hr class="w-25 m-auto">
            </div>

            <div class="row mt-4 justify-content-center bg-light shadow-none p-4" data-aos="fade-right" data-aos-delay="500" data-aos-duration="1000">
                <div class="col-md-3 text-center p-3">
                    <i class="bi bi-phone fw-bold" style="color: #2e5072"></i>
                    <h6>Phone Number</h6>
                    <a href="tel:+255759247118" class="text-decoration-none" style="color: #2e5072">+255 (0) 222 700 594</a>
                </div>

                <div class="col-md-3 text-center p-3">
                    <i class="bi bi-envelope fw-bold" style="color: #2e5072"></i>
                    <h6>Email</h6>
                    <a href="mailto:info@lawhill.co.tz" class="text-decoration-none" style="color: #2e5072">info@lawhill.co.tz</a>
                </div>

                <div class="col-md-3 text-justify p-3">
                    <i class="bi bi-geo-alt fw-bold" style="color: #2e5072"></i>
                    <h6>Address</h6>
                    <p style="color: #2e5072">14112 | Regent Estate | Mikocheni Lukuledi Street<br>
                         Plot No. 198 | House No. 12.<br>
                         P.O.Box 105646, Dar es Salaam.</p>
                </div>

                <div class="col-md-3 text-center p-3">
                    <i class="bi bi-clock fw-bold" style="color: #2e5072"></i>
                    <h6>Working Hours</h6>
                    <p style="color: #2e5072">Monday - Friday (08:00 AM to 17:00 PM).<br>Saturday, Sunday & Public Holidays: Closed</p>
                </div>
            </div>
        </div>
    </section>

    <div class="section container mt-5" id="contact">
        <div class="row">
            <div class="mt-5 text-center" data-aos="fade-up" data-aos-delay="500" data-aos-duration="1000">
                <h3 class="fw-bold" style="color: #2e5072">Let's Talk</h3>
                <hr class="w-25 m-auto">
                <p>Get in touch with us using the enquiry form or contact details below</p>
            </div>
            <div class="col-lg-6 col-md-6 mb-5 bg-white shadow" data-aos="zoom-in" data-aos-delay="500" data-aos-duration="1000" style="border-bottom: 3px solid #2e5072;">
                <h5 class="m-4">Send message</h5>
                <form class="p-4">
                    <div class="mb-3">
                        <label for="sendername" class="form-label">Name</label>
                        <input type="text" class="form-control" id="sendername" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success" style="background-color: #2e5072; border: none;">Send</button>
                </form>
            </div>

            <div class="col-lg-6 col-md-5 mb-5" data-aos="zoom-in" data-aos-delay="500" data-aos-duration="1000">
                <div class="shadow p-2" style="border-top: 3px solid #2e5072;">
                    <div class="info">
                        <div class="address row align-items-center mt-3">
                            <div class="col-auto pe-2">
                                <i class="bi bi-geo-alt" style="font-size: 30px; color: #2e5072;"></i>
                            </div>
                            <div class="col ps-2">
                                <h6 class="mb-1" style="color: #2e5072;">Location:</h6>
                                <p class="mb-0">Dar es Salaam Lukuledi Street Plot No. 198 | House No. 12</p>
                            </div>
                        </div>
                        <div class="address row align-items-center mt-3">
                            <div class="col-auto pe-2">
                                <i class="bi bi-telephone-fill" style="font-size: 30px; color: #2e5072;"></i>
                            </div>
                            <div class="col ps-2">
                                <h6 class="mb-1" style="color: #2e5072;">Call us:</h6>
                                <a href="tel:+255759247118" class="d-inline-block text-dark text-decoration-none">+255 759 247 118</a><br>
                                <a href="tel:+255682497475" class="d-inline-block text-dark text-decoration-none">+255 682 497 475</a>
                            </div>
                        </div>
                        <div class="address row align-items-center mt-3">
                            <div class="col-auto pe-2">
                                <i class="bi bi-envelope" style="font-size: 30px; color: #2e5072;"></i>
                            </div>
                            <div class="col ps-2">
                                <h6 class="mb-1" style="color: #2e5072;">Email us:</h6>
                                <a href="mailto:info@lawhill.co.tz" class="d-inline-block text-dark text-decoration-none">info@lawhill.co.tz</a>
                            </div>
                        </div>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.9746451010237!2d39.257410174995194!3d-6.772940193223914!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x185c4dcc50c194ff%3A0x47a798eac7e9678d!2sLawhill%20%26%20Co.%20Advocates!5e0!3m2!1sen!2stz!4v1716571335375!5m2!1sen!2stz" width="100%" height="290" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" style="border:0; width: 100%; height: 290px;"></iframe>

                        <!-- <iframe class="mt-2" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d12097.433213460943!2d-74.0062269!3d40.7101282!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xb89d1fe6bc499443!2sDowntown+Conference+Center!5e0!3m2!1smk!2sbg!4v1539943755621" frameborder="0" style="border:0; width: 100%; height: 290px;" allowfullscreen></iframe> -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="footer mt-2" style="background-color: #2e5072">
        <div class="row">
            <?php require("include/footer.php"); ?>
        </div>
    </section>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
	<script> AOS.init(); </script>
    <?php include_once 'include/scripts.php'; ?>
</body>
</html>
