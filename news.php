<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lawhill - News & Events</title>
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
                <p class="lead text-white text-center"><a href="index.php" class="text-decoration-none text-white">Home</a> / <a href="news.php" class="text-decoration-none">News & Events</a></p>
            </div>
        </div>
    </div>

    <section class="container-fluid team">
        <div class="container" data-aos="fade-up">
            <div class="section-header mt-4">
                <h4 class="text-center fw-bold" style="color: #2e5072">Latest News</h4>
                <hr class="w-25 m-auto mt-2">
            </div>
            
        </div>
        <section class="py-3 py-md-5 py-xl-8">

        <div class="container bg-light">
            <div class="row justify-content-md-center">
                <div class="col-12 col-md-10 col-lg-8 col-xl-7 col-xxl-6" data-aos="fade-up" data-aos-delay="500" data-aos-duration="1000">
                    <!-- <h2 class="display-5 text-center text-primary">Latest News</h2> -->
                    <p class="text-secondary  text-center lead fs-5">
                        On 25th July 2024, the LAWHILL team had the honor of attending a remarkable conference that
                         brought together local investors across Tanzania
                    </p>
                    <hr class="w-50 mx-auto mb-3 mb-xl-9 border-dark-subtle">
                </div>
            </div>
            <div class="row">
            <div class="col-8 col-md-6 col-lg-7 mb-3" data-aos="fade-right" data-aos-delay="500" data-aos-duration="1000">
                <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    </div>
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="assets/images/team/e.jpeg" class="d-block" alt="..." style="height: auto;">
                            <div class="carousel-caption d-none d-md-block">
                                <!-- <h5>First slide label</h5> -->
                                <p>Some representative placeholder content for the first slide.</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="assets/images/team/ee.jpeg" class="d-block" alt="..." style="height: auto;">
                            <div class="carousel-caption d-none d-md-block">
                                <!-- <h5>Second slide label</h5> -->
                                <p>Some representative placeholder content for the second slide.</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="assets/images/team/ee.jpeg" class="d-block" alt="..." style="height: auto;">
                            <div class="carousel-caption d-none d-md-block">
                                <!-- <h5>Third slide label</h5> -->
                                <p>Some representative placeholder content for the third slide.</p>
                            </div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
                <br>
            </div>
                <!-- Modal for Image Zoom -->
                <div class="modal fade" id="imageZoomModal" tabindex="-1" aria-labelledby="imageZoomModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-body">
                                <img src="" id="zoomedImage" class="img-fluid" alt="Zoomed Image">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4 col-md-6 col-lg-5 mb-3" data-aos="fade-left" data-aos-delay="500" data-aos-duration="1000">
                <p style="text-align: justify;">
                    The main objective was to discuss the current improvements in investment sector brought about by the new Tanzania Investment Act no. 38 of 2022 and its regulations. 🤝✨
                    The event was organized by the Tanzania Investment Center (TIC) particularly for local investors who have registered their projects with the TIC but also with an involvement of investment stakeholders such as local government authorities, private sectors who are service providers, and other government institutions in facilitating the investment for local investors in Tanzania.
                    As investment service providers, we engaged in inspiring discussions about areas and procedures for investment, fiscal and non-fiscal incentives available under TIC, administrative and tax policy reforms. We shared valuable insights, challenges facing local investors, and explored collaborative opportunities that will drive progress and growth.
                    A huge thank you to the TIC for organizing such a brilliant event with the main focus of increasing the number of local investors in Tanzania who are knowledgeable on where, how, and when to invest for economic growth.
                </p>
                </div>
            </div>
        </div><br><br>

        <div class="container bg-light">
            <div class="row justify-content-md-center">
                <div class="col-12 col-md-10 col-lg-8 col-xl-7 col-xxl-6" data-aos="fade-up" data-aos-delay="500" data-aos-duration="1000">
                    <!-- <h2 class="display-5 text-center text-primary">Latest News</h2> -->
                    <p class="text-secondary  text-center lead fs-5">
                        On 25th July 2024, the LAWHILL team had the honor of attending a remarkable conference that
                         brought together local investors across Tanzania
                    </p>
                    <hr class="w-50 mx-auto mb-3 mb-xl-9 border-dark-subtle">
                </div>
            </div>
            <div class="row">
            <div class="col-8 col-md-6 col-lg-7 mb-3" data-aos="fade-right" data-aos-delay="500" data-aos-duration="1000">
                <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    </div>
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="assets/images/team/d.jpeg" class="d-block w-100" alt="..." style="height: auto;">
                            <div class="carousel-caption d-none d-md-block">
                                <!-- <h5>First slide label</h5> -->
                                <p>Some representative placeholder content for the first slide.</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="assets/images/team/dd.jpg" class="d-block w-100" alt="..." style="height: auto;">
                            <div class="carousel-caption d-none d-md-block">
                                <!-- <h5>Second slide label</h5> -->
                                <p>Some representative placeholder content for the second slide.</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="assets/images/team/ddd.jpg" class="d-block w-100" alt="..." style="height: auto;">
                            <div class="carousel-caption d-none d-md-block">
                                <!-- <h5>Third slide label</h5> -->
                                <p>Some representative placeholder content for the third slide.</p>
                            </div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
                <br>
            </div>
                <!-- Modal for Image Zoom -->
                <div class="modal fade" id="imageZoomModal" tabindex="-1" aria-labelledby="imageZoomModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-body">
                                <img src="" id="zoomedImage" class="img-fluid" alt="Zoomed Image">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4 col-md-6 col-lg-5 mb-3" data-aos="fade-left" data-aos-delay="500" data-aos-duration="1000">
                <p style="text-align: justify;">
                    The main objective was to discuss the current improvements in investment sector brought about by the new Tanzania Investment Act no. 38 of 2022 and its regulations. 🤝✨
                    The event was organized by the Tanzania Investment Center (TIC) particularly for local investors who have registered their projects with the TIC but also with an involvement of investment stakeholders such as local government authorities, private sectors who are service providers, and other government institutions in facilitating the investment for local investors in Tanzania.
                    As investment service providers, we engaged in inspiring discussions about areas and procedures for investment, fiscal and non-fiscal incentives available under TIC, administrative and tax policy reforms. We shared valuable insights, challenges facing local investors, and explored collaborative opportunities that will drive progress and growth.
                    A huge thank you to the TIC for organizing such a brilliant event with the main focus of increasing the number of local investors in Tanzania who are knowledgeable on where, how, and when to invest for economic growth.
                </p>
                </div>
            </div>
        </div><br><br>

        <div class="container bg-light">
            <div class="row justify-content-md-center">
                <div class="col-12 col-md-10 col-lg-8 col-xl-7 col-xxl-6" data-aos="fade-up" data-aos-delay="500" data-aos-duration="1000">
                    <!-- <h2 class="display-5 text-center text-primary">Latest News</h2> -->
                    <p class="text-secondary  text-center lead fs-5">On the 20th July 2024 on a Sarturday ,our Corporate Affairs Manager attended
                         the Networking and strategic event hosted by the Connectors Club Tz
                          at Julius Nyerere Convention Center on behalf of the firm.</p>
                    <hr class="w-50 mx-auto mb-3 mb-xl-9 border-dark-subtle">
                </div>
            </div>
            <div class="row">
            <div class="col-8 col-md-6 col-lg-7 mb-3" data-aos="fade-right" data-aos-delay="500" data-aos-duration="1000">
                <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    </div>
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="assets/images/team/a.jpeg" class="d-block" alt="..." style="height: auto;">
                            <div class="carousel-caption d-none d-md-block">
                                <!-- <h5>First slide label</h5> -->
                                <p>Some representative placeholder content for the first slide.</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="assets/images/team/b.jpeg" class="d-block" alt="..." style="height: auto;">
                            <div class="carousel-caption d-none d-md-block">
                                <!-- <h5>Second slide label</h5> -->
                                <p>Some representative placeholder content for the second slide.</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="assets/images/team/c.jpeg" class="d-block" alt="..." style="height: auto;">
                            <div class="carousel-caption d-none d-md-block">
                                <!-- <h5>Third slide label</h5> -->
                                <p>Some representative placeholder content for the third slide.</p>
                            </div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
                <br>
            </div>
                <!-- Modal for Image Zoom -->
                <div class="modal fade" id="imageZoomModal" tabindex="-1" aria-labelledby="imageZoomModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-body">
                                <img src="" id="zoomedImage" class="img-fluid" alt="Zoomed Image">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4 col-md-6 col-lg-5 mb-3" data-aos="fade-left" data-aos-delay="500" data-aos-duration="1000">
                <p style="text-align: justify;">
                    The Guest of honor during the event is one of the most influential motivational speaker in Africa, who is also an entrepreneur from South Africa by the name Vusi Thembekwayo. 
                    During this networking session Vusi touched on the importance of networking, how to build relationships and strategies used for companies to grow. 
                    As one of the most influential Business and Tax Law in the city of Dar Es Salaam, Tanzania we felt the importance of attending this event as a networking learning curve to keep growing internally and ensure we offer nothing but the best services to our clients. 
                    The best part of the event was the dinner where our Corporate Affairs Manager got to have dinner with Vusi and different stakeholders who where present at Hayyat Kilimanjaro where she got to ask Vusi a few questions and interact
                     with CEOs and founders of different companies in the world. We are not only a firm based in Tanzania but a firm working towards building cross boarder relationships and learning everyday.
                </p>
                </div>
            </div>
        </div>
    </section>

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
