<?php
require("admin_lawhill/include/connection.php");
$query = "SELECT id, event_title, event_img, event_details, category, event_date FROM events_tbl ORDER BY event_date DESC LIMIT 3";
$result = mysqli_query($connection, $query);
$events = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $events[] = [
            'id' => $row['id'],
            'event_title' => $row['event_title'],
            'event_img' => $row['event_img'],
            'event_details' => $row['event_details'],
            'category' => $row['category'],
            'event_date' => $row['event_date'],
            
        ];
    }
} else {
    echo "Error: " . mysqli_error($connection);
}
?>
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
.title {
    position: absolute;
    bottom: 20px;
    left: 20px;
    background: rgba(0, 0, 0, 0.5);
    color: #fff;
    padding: 10px;
    font-size: 18px;
}
</style>
<body>
<div class="modal fade" id="applyModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Application Form</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="">
          <p>Fill form below to complete application and provide certified copies of certificates in a single pdf</p>
            <div class="row">
              <div class="col-12">
                <div class="form">
                  <label class="form">Enter Email</label>
                  <input type="text" name="applyemail" placeholder="Enter Email" class="form-control">
                </div>
                <div class="form mt-2">
                  <label class="form">Upload file <span class="fw-bold">(Max: 1MB)</span></label>
                  <input type="file" name="applyfile" placeholder="Attach File" class="form-control">
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-outline-primary">Submit</button>
        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="tipsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Application Requirements</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="">
          <p>Applicants should prepare a PDF file that includes a copy of the following certified attachments</p>
            <div class="">
              <ol type="number" class="fw-bold">
                <li>Application Letter</li>
                <li>Curriculum Vitae (CV)</li>
                <li>Certified Education Certificates</li>
                <li>Certified Birth Certificate</li>
                <li>Certified NIDA (National Identification Card)</li>
                <li>And other professional Certified Certificate</li>
              </ol>
            </div>
            <p>Please!, close this tab and Click the apply button to apply or use this email </p>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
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
                        echo '<a href="" class="btn btn-info mr-2" data-toggle="modal" data-target="#tipsModal">Tips!</a>';
                        echo '<a href="admin_lawhill/' . htmlspecialchars($row['career_file']) . '" class="btn btn-info me-2" download>Read More</a>';
                        echo '<a href="" class="btn btn-info" data-toggle="modal" data-target="#applyModal">Apply Now</a>';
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