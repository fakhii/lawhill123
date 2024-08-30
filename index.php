<?php
require ("admin_lawhill/include/connection.php");

// Pagination variables
$articlesPerPage = 4;
$totalArticlesQuery = "SELECT COUNT(*) AS total FROM article_tbl";
$totalArticlesResult = mysqli_query($connection, $totalArticlesQuery);
$totalArticlesRow = mysqli_fetch_assoc($totalArticlesResult);
$totalArticles = $totalArticlesRow['total'];

$totalPages = ceil($totalArticles / $articlesPerPage);

$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$currentPage = max(1, min($totalPages, $currentPage)); // Ensure current page is within valid range

$offset = ($currentPage - 1) * $articlesPerPage;

// Fetch articles for the current page
$query = "SELECT * FROM article_tbl ORDER BY article_date DESC LIMIT $articlesPerPage OFFSET $offset";
$result = mysqli_query($connection, $query);

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Lawhill - Home</title>
	<link rel="stylesheet" type="text/css" href="assets/css/main.css">
	<?php include_once 'include/links.php'; ?>
  <link rel="stylesheet" type="text/css" href="others.css">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
	<link rel="icon" type="image/x-icon" href="assets/images/lawhill_icon.ico">
  <script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>

</head>
<style type="text/css">
  

/* Default border style for active nav items */
.nav-item.active > .nav-link, 
.nav-item.dropdown.active > .nav-link {
  border: 2px solid #2e5072;
  border-radius: 5px;
}

/* Adjust border style for smaller devices */
@media (max-width: 767.98px) {
  .nav-item.active > .nav-link, 
  .nav-item.dropdown.active > .nav-link {
    border: 1px solid #2e5072; /* Smaller border */
    border-radius: 3px; /* Smaller border-radius */
  }
}
.custom-image {
  width: 100%; /* Fixed width for the image */
  height: auto; /* Maintain aspect ratio */
}

@media (max-width: 576px) {
  .custom-image {
    width: 100px; /* Adjust width for extra small devices */
  }
}


</style>
<body>
	<?php include_once 'include/top-social.php'; ?>
	<?php include_once 'include/header.php'; ?>
	<div class="container-fluid">
  <section id="hero" class="hero d-flex align-items-center" style="background-image: url('assets/images/others/ab.jpeg');">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-xl-4 text-center">
          <h3 id="typing" class="text-white"></h3>
          <hr class="w-25 m-auto text-bold" style="color: #FFFFFF;">
          <h2 id="hero-title" data-aos="fade-up">Premier Tax & Corporate Attorneys</h2>
          <blockquote data-aos="fade-up" data-aos-delay="100">
            <p id="hero-description">LAWHILL is a fully fledged Tax and Corporate Law Firm based in Dar es Salaam, the Tanzania’s business city.</p>
          </blockquote>
          <div class="d-flex justify-content-center" data-aos="fade-up" data-aos-delay="200">
            <a id="hero-button" href="" class="btn text-decoration-none" style="background-color: #2e5072; color: white;">Home</a>
          </div>
        </div>
      </div>
    </div>
  </section>
	</div>
	

	<section class="about my-5" id="about">
    <div class="container">
      <div class="row">
      <div class="text-center my-5">
                <h2 data-aos="fade-up" data-aos-delay="500" data-aos-duration="1000"><span style="color: #2e5072" class="fw-bold">Get to Know Us More</span></h2>
                <hr class="w-25 m-auto">
            </div>
        <div class="col-sm-12 col-md-4 col-lg-7 col-12 mb-2">
        <p style="text-align: justify;"><span style="color: #2e5072">LAWHILL</span> is a fully fledged Tax and Corporate Law Firm based in Dar es Salaam, the Tanzania’s business city. 
        The Firm has been established to cater for the acute needs of multi-jurisdictional clients in various sectors, on a wide range of policy and legal issues. 
        It is a one-stop centre for your corporate and tax services for both, those intending to set up businesses and those with existing business establishments. 
        The Firm is well placed to service regional and international markets leveraging on its well-established contacts with local law firms in various jurisdiction 
        and through collaborating and member firms of Andersen Global.<br><br>
        The Firm is comprised of reputable and highly ranked and experienced attorneys with vast experiences in their areas of specialization who are dedicated in offering quality,
        cost effective and efficient services at the acceptable international standards. At LAWHILL, you will be attended to and served by the finest legal minds who are highly specialized in their respective areas of practices.
          We attract and recruit the finest legal minds, attentive to details and who provides solutions to your troubling issues.<br><br>
          <a href="about_us.php" class="btn text-decoration-none" style="background-color: #2e5072; color: white;">
                  <span>Read More</span>
                <i class="bi bi-arrow-right"></i> 
              </a>
      </p>
        </div>
        <div class="col-sm-12 col-md-4 col-lg-5 col-12 mb-2">
          <div class="card">
            <div class="card-body">
              <img src="assets/images/others/about-image.jpg" class="img-fluid custom-image" width="0">
            </div>
          </div>
        </div>
      </div>
    </div>
  
		<div class="container">
			<div class="text-center my-5">
				<h4 data-aos="fade-up" data-aos-delay="500" data-aos-duration="1000"> <span style="color: #2e5072">Recent Posts</span></h4>
				<hr class="w-25 m-auto">
			</div>
		</div>
    <div class="container">
    <div class="row gy-5">
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $article_name = htmlspecialchars($row['article_name']);
                $article_desc = htmlspecialchars($row['article_desc']);
                $article_img = htmlspecialchars($row['article_img']);
                $article_date = htmlspecialchars(date("jS F Y", strtotime($row['article_date'])));
                $article_id = $row['id'];
                ?>
                <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="100" style="text-align: justify;">
                    <div class="post-box shadow p-3">
                        <div class="post-img">
                          <?php echo '<img src="admin_lawhill/' . htmlspecialchars($row['article_img']) . '" class="img-fluid" alt="Article Image">';?>
                        </div>
                        <div class="meta">
                            <span class="post-date"><?php echo $article_date; ?></span>
                            <span class="post-author"> / Issued on this</span>
                        </div>
                        <h6 class="post-title"><?php echo $article_name; ?></h6>
                        <p class="text-sm-start fs-6"><?php echo substr($article_desc, 0, 100); ?>...</p>
                        <a href="blog-details.php?id=<?php echo $article_id; ?>" class="btn text-decoration-none" style="background-color: #2e5072; color: white;">
                            <span>Read More</span>
                        </a>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p>No articles found.</p>";
        }
        ?>
    </div>

    <div class="pagination mt-4">
        <ul class="pagination justify-content-center">
            <?php if ($currentPage > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $currentPage - 1; ?>" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?php if ($i == $currentPage) echo 'active'; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>

            <?php if ($currentPage < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $currentPage + 1; ?>" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
    </div>
	</section>
	<section id="features" class="features">
      <div class="container" data-aos="fade-up">
        <div class="row">
          <div class="col-lg-12" data-aos="fade-up" data-aos-delay="100">
            <h4 class="text-center" style="color: #2e5072">Our Practise Area</h4>
            <hr class="w-25 m-auto">
            <div class="row gy-4 mt-3">
              <div class="col-md-6">
                <div class="icon-list d-flex">
                  <i class="bi bi-credit-card-2-front" style="color: #ffbb2c;"></i>
                  <span>Taxation</span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="icon-list d-flex">
                  <i class="bi bi-clipboard-data" style="color: #5578ff;"></i>
                  <span>Oil and Gas</span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="icon-list d-flex">
                  <i class="bi bi-calendar3-range" style="color: #e80368;"></i>
                  <span>Corporate & Commercial Transaction</span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="icon-list d-flex">
                  <i class="bi bi-brush" style="color: #e361ff;"></i>
                  <span>Employment, Labour & Immigration</span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="icon-list d-flex">
                  <i class="bi bi-database" style="color: #47aeff;"></i>
                  <span>Construction Engineering & Infrastructure</span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="icon-list d-flex">
                  <i class="bi bi-receipt" style="color: #ffa76e;"></i>
                  <span>Investment and International Trade</span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="icon-list d-flex">
                <i class="bi bi-file-earmark" style="color: #11dbcf;"></i>
                  <span>Project Finance & Banking</span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="icon-list d-flex">
                  <i class="bi bi-pc-horizontal" style="color: #ff5828;"></i>
                  <span>Telecommunications Law</span>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-5 position-relative" data-aos="fade-up" data-aos-delay="200">
          </div>
        </div>
      </div>
    </section><br><br>
    
	<section class="footer mt-2" style="background-color: #2e5072">
		<div class="row">
			<?php require("include/footer.php"); ?>
		</div>
		
	</section>
	<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
	<script> AOS.init(); </script>
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const images = [
        "assets/images/others/ab.jpeg",
        "assets/images/others/aa.jpg",
        "assets/images/others/aaaa.png"
      ];

      const contents = [
        {
          typingText: 'Welcome to LAWHILL',
          title: 'Premier Tax & Corporate Attorneys',
          description: 'LAWHILL is a fully fledged Tax and Corporate Law Firm based in Dar es Salaam, the Tanzania’s business city.',
          buttonText: 'Home',
          buttonLink: 'index.php'
        },
        {
          typingText: 'Expert Legal Advisors',
          title: 'Expert Legal Advisors',
          description: 'We provide expert legal advice to help you navigate complex legal matters.',
          buttonText: 'Expert',
          buttonLink: 'http://localhost/lawhill/expertise.php'
        },
        {
          typingText: 'Your Trusted Partners',
          title: 'Your Trusted Partners',
          description: 'Trust us to be your reliable partners in all your legal needs.',
          buttonText: 'Contact Us',
          buttonLink: 'http://localhost/lawhill/contact.php'
        }
      ];

      let currentIndex = 0;
      const heroElement = document.getElementById('hero');
      const heroTitle = document.getElementById('hero-title');
      const heroDescription = document.getElementById('hero-description');
      const heroButton = document.getElementById('hero-button');

      // Initialize Typed.js
      var typed = new Typed("#typing", {
        strings: [contents[0].typingText],
        typeSpeed: 50,
        showCursor: false
      });

      function changeBackgroundAndContent() {
        currentIndex = (currentIndex + 1) % images.length;
        heroElement.style.backgroundImage = `url(${images[currentIndex]})`;

        const content = contents[currentIndex];
        heroTitle.innerText = content.title;
        heroDescription.innerText = content.description;
        heroButton.innerText = content.buttonText;
        heroButton.href = content.buttonLink;

        // Re-initialize Typed.js for new content
        typed.destroy();
        typed = new Typed("#typing", {
          strings: [content.typingText],
          typeSpeed: 50,
          showCursor: false
        });
      }

      setInterval(changeBackgroundAndContent, 5000); // Change image and content every 2 seconds
    });
  </script>
	<?php include_once 'include/scripts.php'; ?>

</body>
</html>