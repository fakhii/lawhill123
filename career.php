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
  .nav-item.active > .nav-link, .nav-item.dropdown.active > .nav-link {
  border: 2px solid #2e5072;
  border-radius: 5px;
}
#show-lawyers.active, #show-supporting-staff.active {
    border-bottom: 2px solid #2e5072;
    padding-bottom: 5px;
}

.slideshow-container {
    position: relative;
    width: 100%;
    max-width: 800px;
    margin: auto;
    overflow: hidden;
}

.slideshow-wrapper {
    display: flex;
    transition: transform 0.5s ease-in-out;
}

.slideshow-item {
    min-width: 100%;
    box-sizing: border-box;
    position: relative;
}

.slideshow-item img {
    width: 100%;
    height: auto;
}

.title {
    position: absolute;
    bottom: 20px;
    left: 20px;
    background: rgba(0, 0, 0, 0.5);
    color: #fff;
    padding: 10px;
    font-size: 18px;
}

.cta-btn {
    display: block;
    text-decoration: none;
}

.prev, .next {
    cursor: pointer;
    position: absolute;
    top: 50%;
    width: auto;
    padding: 16px;
    margin-top: -22px;
    color: white;
    font-weight: bold;
    font-size: 24px;
    transition: background-color 0.6s ease;
    border-radius: 0 3px 3px 0;
    user-select: none;
    background-color: rgba(0, 0, 0, 0.5);
}

.next {
    right: 0;
    border-radius: 3px 0 0 3px;
}

.lifestyle .lifestyle-item {
    position: relative;
    overflow: hidden;
}

.lifestyle .lifestyle-item img {
    transition: 0.5s;
}

.lifestyle .lifestyle-item:hover img {
    transform: scale(1.2);
}

.lifestyle .lifestyle-item .lifestyle-content {
    position: absolute;
    width: 100%; 
    height: 100%; 
    top: 0; 
    left: 0; 
    padding: 20px; 
    display: flex; 
    flex-direction: column; 
    background: rgba(0, 0, 0, 0.3);
    border-radius: 10px;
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
            <div class="section-header mt-4" data-aos="fade-up" data-aos-delay="500" data-aos-duration="1000">
                <h3 class="text-center fw-bold" style="color: #2e5072">Careers</h3>
                <hr class="m-auto" style="width: 60px; position: center; color: #2e5072;">
            </div>
            
        </div>
        <div class="row px-4">
        </div><br>
        <div class="container bg-light p-3 d-flex justify-content-center" data-aos="fade-down" data-aos-delay="500" data-aos-duration="1000">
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

        <div class="container mt-5">
            <h4 class="mb-4" data-aos="fade-up" data-aos-delay="500" data-aos-duration="1000">Job Opportunities Offered</h4>

            <div id="career-list">
                <?php
                require("admin_lawhill/include/connection.php");

                // Define how many results you want per page
                $results_per_page = 4;

                // Find out the number of results stored in the database
                $query = "SELECT COUNT(*) AS total FROM careers_tbl";
                $result = mysqli_query($connection, $query);
                $row = mysqli_fetch_assoc($result);
                $total_results = $row['total'];

                // Determine the total number of pages available
                $total_pages = ceil($total_results / $results_per_page);

                // Determine which page number the visitor is currently on
                if (!isset($_GET['page']) || $_GET['page'] < 1 || $_GET['page'] > $total_pages) {
                    $page = 1;
                } else {
                    $page = (int)$_GET['page'];
                }

                // Determine the SQL LIMIT starting number for the results on the displaying page
                $starting_limit = ($page - 1) * $results_per_page;

                // Retrieve selected results from database and display them on the page, ordered by career_date
                $query = "SELECT career_title, career_location, career_desc, career_post, career_type, career_date, career_file, career_expire 
                        FROM careers_tbl 
                        ORDER BY career_date DESC 
                        LIMIT $starting_limit, $results_per_page";
                $result = mysqli_query($connection, $query);

                // Debugging: Check if the query executed successfully
                if (!$result) {
                    die('Query failed: ' . mysqli_error($connection));
                }

                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        // Start of a new career box
                        echo '<div class="border p-4 mb-4" style="color: #2e5072;" data-aos="fade-right" data-aos-delay="500" data-aos-duration="1000">';
                        
                        echo '<div class="row mb-3">';
                        
                        echo '<div class="col-md-3">';
                        echo '<p class="mb-1"><strong>Job Title:</strong> ' . htmlspecialchars($row['career_title']) . '</p>';
                        echo '</div>';
                        
                        echo '<div class="col-md-3">';
                        echo '<p class="mb-1"><strong>Location:</strong> ' . htmlspecialchars($row['career_location']) . '</p>';
                        echo '</div>';

                        echo '<div class="col-md-3">';
                        echo '<p class="mb-1"><strong>Job Type:</strong> ' . htmlspecialchars($row['career_post']) . '</p>';
                        echo '</div>';

                        echo '<div class="col-md-3">';
                        echo '<p class="mb-1"><strong>Job Post:</strong> ' . htmlspecialchars($row['career_type']) . '</p>';
                        echo '</div>';
                        
                        echo '<div class="col-md-3">';
                        echo '<p class="mb-1"><strong>Job Posted:</strong> ' . htmlspecialchars($row['career_date']) . '</p>';
                        echo '</div>';
                        
                        echo '<div class="col-md-6">';
                        echo '<p class="mb-1"><strong>Job Post Expiry:</strong> ' . htmlspecialchars($row['career_expire']) . '</p>';
                        echo '</div>';

                        echo '<div class="col-md-12">';
                        echo '<p class="mb-1"><strong>Job Description:</strong> ' . htmlspecialchars($row['career_desc']) . '</p>';
                        echo '</div>';
                        
                        echo '</div>';
                        
                        // Button Container for Download and Apply Now
                        echo '<div class="d-flex justify-content-end">';
                        echo '<a href="admin_lawhill/' . htmlspecialchars($row['career_file']) . '" class="btn btn-info me-2" download>Read More</a>';
                        echo '<a href="apply_form.php" class="btn btn-info">Apply Now</a>';
                        echo '</div>';

                        echo '</div>';
                    }
                } else {
                    echo '<p>No career opportunities available at the moment.</p>';
                }

                // Display links to the pages
                echo '<nav aria-label="Page navigation example">';
                echo '<ul class="pagination justify-content-center">';

                for ($i = 1; $i <= $total_pages; $i++) {
                    echo '<li class="page-item mr-1' . ($i == $page ? ' active' : '') . '"><a class="page-link" href="career.php?page=' . $i . '">' . $i . '</a></li>';
                }

                echo '</ul>';
                echo '</nav>';
                ?>
            </div>
        </div>
    </section>

                <!-- New Section with Images -->
<section class="container mt-5">
    <h4 class="mb-1 text-center" data-aos="fade-down" data-aos-delay="500" data-aos-duration="1000">Areas of Practice</h4>
    <hr class="m-auto" style="width: 100px; position: center; color: #2e5072;">
    <div class="slideshow-container mt-3" data-aos="fade-up" data-aos-delay="500" data-aos-duration="1000">
        <div class="slideshow-wrapper">
            <div class="slideshow-item">
                <img src="assets/images/others/1.jpg" alt="Image 1">
                <a class="cta-btn text-decoration-none" href="taxation.php">
                    <div class="title">Taxation</div>
                </a>
            </div>
            <div class="slideshow-item">
                <img src="assets/images/others/2.jpg" alt="Image 2">
                <a class="cta-btn text-decoration-none" href="oil.php">
                    <div class="title">Oil & Gas Law</div>
                </a>
            </div>
            <div class="slideshow-item">
                <img src="assets/images/others/3.jpg" alt="Image 3">
                <a class="cta-btn text-decoration-none" href="corporate.php">
                    <div class="title">Corporate & Commercial Transactions</div>
                </a>
            </div>
            <!-- Add more items as needed -->
        </div>
        <a class="prev" onclick="moveSlide(-1)">&#10094;</a>
        <a class="next" onclick="moveSlide(1)">&#10095;</a>
    </div>
</section>


<section class="container team">
  <div class="container" data-aos="fade-up">
    <div class="section-header mt-4">
      <h4 class="text-center fw-bold" style="color: #2e5072">Latest Events & News</h4>
      <hr class="m-auto" style="width: 180px; color: #2e5072;">
    </div>
  </div>

  <!-- Events & News Section -->
  <section class="py-3 py-md-5 py-xl-8">
    <div class="mt-1 lifestyle">
      <div class="row g-4">
        <!-- Event Item 1 -->
        <div class="col-lg-4 col-md-3 col-sm-12">
          <div class="lifestyle-item rounded">
            <img src="assets/images/others/1.jpg" class="img-fluid w-100 rounded" alt="Event Title 1">
            <div class="lifestyle-content">
              <div class="mt-auto">
                <a href="taxation.php" class="h4 text-white link-hover text-decoration-none">Event Title 1</a>
                <p class="small text-white">Brief details of the event will go here. This can be a description of what the event is about.</p>
                <div class="d-flex justify-content-between mt-4">
                  <span class="small text-white">Category 1</span>
                  <small class="text-white d-block">
                    <i class="bi bi-calendar-event"></i> 23/09/2024
                  </small>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Event Item 2 -->
        <div class="col-lg-4 col-md-3 col-sm-12">
          <div class="lifestyle-item rounded">
            <img src="assets/images/others/2.jpg" class="img-fluid w-100 rounded" alt="Event Title 2">
            <div class="lifestyle-content">
              <div class="mt-auto">
                <a href="oil.php" class="h4 text-white link-hover text-decoration-none">Event Title 2</a>
                <p class="small text-white">Details for the second event go here. Summarize the key points or description.</p>
                <div class="d-flex justify-content-between mt-4">
                  <span class="small text-white">Category 2</span>
                  <small class="text-white d-block">
                    <i class="bi bi-calendar-event"></i> 24/09/2024
                  </small>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Event Item 3 -->
        <div class="col-lg-4 col-md-3 col-sm-12">
          <div class="lifestyle-item rounded">
            <img src="assets/images/others/3.jpg" class="img-fluid w-100 rounded" alt="Event Title 3">
            <div class="lifestyle-content">
              <div class="mt-auto">
                <a href="corporate.php" class="h4 text-white link-hover text-decoration-none">Event Title 3</a>
                <p class="small text-white">Details for the third event can be placed here. You can explain the event briefly.</p>
                <div class="d-flex justify-content-between mt-4">
                  <span class="small text-white">Category 3</span>
                  <small class="text-white d-block">
                    <i class="bi bi-calendar-event"></i> 25/09/2024
                  </small>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Pagination (Static Example) -->
  <div class="pagination mt-4">
    <nav aria-label="Page navigation">
      <ul class="pagination justify-content-center">
        <li class="page-item">
          <a class="page-link" href="?page=1" aria-label="Previous">
            <span aria-hidden="true">&laquo;</span>
          </a>
        </li>
        <li class="page-item active"><a class="page-link" href="?page=1">1</a></li>
        <li class="page-item"><a class="page-link" href="?page=2">2</a></li>
        <li class="page-item">
          <a class="page-link" href="?page=2" aria-label="Next">
            <span aria-hidden="true">&raquo;</span>
          </a>
        </li>
      </ul>
    </nav>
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
    <script>
        let slideIndex = 0;
const slides = document.querySelectorAll('.slideshow-item');
const totalSlides = slides.length;

function showSlides() {
    for (let i = 0; i < totalSlides; i++) {
        slides[i].style.display = 'none';
    }
    slideIndex++;
    if (slideIndex > totalSlides) { slideIndex = 1; }
    slides[slideIndex - 1].style.display = 'block';
}

function moveSlide(n) {
    slideIndex += n;
    if (slideIndex > totalSlides) { slideIndex = 1; }
    if (slideIndex < 1) { slideIndex = totalSlides; }
    showSlides();
}

// Initialize the slideshow
showSlides();
setInterval(() => moveSlide(1), 3000); // Change slide every 3 seconds
    </script>
</body>
</html>
