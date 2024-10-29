<style>
  /* Change background color and text color on hover for the dropdown */
.navbar-nav .dropdown:hover .dropdown-toggle {
  background-color: #f8f9fa; /* Light background on hover */
  color: #007bff; /* Change text color */
}

/* Display dropdown on hover */
.navbar-nav .dropdown:hover .dropdown-menu {
  display: block;
  margin-top: 0; /* Remove margin for smooth dropdown */
}

/* Optional: Add transition for smooth hover effect */
.navbar-nav .dropdown .dropdown-toggle {
  transition: background-color 0.3s ease, color 0.3s ease;
}
</style>
<nav class="navbar navbar-expand-lg navbar-light bg-white px-5 shadow sticky-top">
  <div class="container">
    <a class="navbar-brand me-3" href="index.php">
        <img src="assets/images/newlawhill.png" class="img-fluid" width="150" alt="Brand Logo">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'index.php')
                   || (basename($_SERVER['PHP_SELF']) == 'news_details.php') ? 'active' : ''; ?>">
          <a class="nav-link text-dark" href="index.php">Home</a>
        </li>
        <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'about_us.php') ? 'active' : ''; ?>">
          <a class="nav-link text-dark" href="about_us.php">About us</a>
        </li>
        <li class="nav-item dropdown <?= (basename($_SERVER['PHP_SELF']) == 'expertise.php')
                                || (basename($_SERVER['PHP_SELF']) == 'oil.php')
                                || (basename($_SERVER['PHP_SELF']) == 'sector.php')
                                || (basename($_SERVER['PHP_SELF']) == 'private.php')
                                || (basename($_SERVER['PHP_SELF']) == 'project.php')
                                || (basename($_SERVER['PHP_SELF']) == 'taxation.php')
                                || (basename($_SERVER['PHP_SELF']) == 'investment.php')
                                || (basename($_SERVER['PHP_SELF']) == 'employment.php')
                                || (basename($_SERVER['PHP_SELF']) == 'corporate.php')
                                || (basename($_SERVER['PHP_SELF']) == 'costruction.php')
                                || (basename($_SERVER['PHP_SELF']) == 'intellectual.php')
                                || (basename($_SERVER['PHP_SELF']) == 'mining.php')
                                || (basename($_SERVER['PHP_SELF']) == 'litigation.php')
                                || (basename($_SERVER['PHP_SELF']) == 'competition.php')
                                || (basename($_SERVER['PHP_SELF']) == 'insurance.php')
                                || (basename($_SERVER['PHP_SELF']) == 'capital.php')
                                || (basename($_SERVER['PHP_SELF']) == 'finance.php')
                                || (basename($_SERVER['PHP_SELF']) == 'environment.php')
                                || (basename($_SERVER['PHP_SELF']) == 'telecommunication.php')
                                || (basename($_SERVER['PHP_SELF']) == 'data.php')
                                || (basename($_SERVER['PHP_SELF']) == 'aviation.php')
                                || (basename($_SERVER['PHP_SELF']) == 'energy.php')
                                || (basename($_SERVER['PHP_SELF']) == 'financial.php')
                                || (basename($_SERVER['PHP_SELF']) == 'hotel.php')
                                || (basename($_SERVER['PHP_SELF']) == 'industrial.php')
                                || (basename($_SERVER['PHP_SELF']) == 'infrastructure.php')
                                || (basename($_SERVER['PHP_SELF']) == 'private_equity.php')
                                || (basename($_SERVER['PHP_SELF']) == 'real.php')
                                || (basename($_SERVER['PHP_SELF']) == 'retail.php')
                                || (basename($_SERVER['PHP_SELF']) == 'telecom.php')
        ? 'active' : ''; ?>">
          <a class="nav-link dropdown-toggle text-dark" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          Expertise
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="practise1.php">Practise Area</a></li>
            <li><a class="dropdown-item" href="sector.php">Sectors involved</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          
        </li>
        <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'team.php')
                   || (basename($_SERVER['PHP_SELF']) == 'erasmon_details.php')
                   || (basename($_SERVER['PHP_SELF']) == 'aron_details.php')
                   || (basename($_SERVER['PHP_SELF']) == 'yohanes_details.php')
                   || (basename($_SERVER['PHP_SELF']) == 'thompson_details.php')
                   || (basename($_SERVER['PHP_SELF']) == 'chacha_details.php')
                   || (basename($_SERVER['PHP_SELF']) == 'butogwa_details.php')
                   || (basename($_SERVER['PHP_SELF']) == 'bedda_details.php')
                   || (basename($_SERVER['PHP_SELF']) == 'mariam_details.php')
                   || (basename($_SERVER['PHP_SELF']) == 'catherine_details.php')
                   || (basename($_SERVER['PHP_SELF']) == 'godfrey_details.php')
                   || (basename($_SERVER['PHP_SELF']) == 'carine_details.php')
                   || (basename($_SERVER['PHP_SELF']) == 'catherine_details.php')
                   || (basename($_SERVER['PHP_SELF']) == 'rose_details.php')
                   || (basename($_SERVER['PHP_SELF']) == 'faustine_details.php')
                   || (basename($_SERVER['PHP_SELF']) == 'michelle_details.php')
                   || (basename($_SERVER['PHP_SELF']) == 'rahma_details.php')
                   || (basename($_SERVER['PHP_SELF']) == 'martha_details.php')
                   || (basename($_SERVER['PHP_SELF']) == 'rehema_details.php')  ? 'active' : ''; ?>">
          <a class="nav-link text-dark" href="team.php">Team</a>
        </li>
        <li class="nav-item dropdown  <?= (basename($_SERVER['PHP_SELF']) == 'articles.php')
                  || (basename($_SERVER['PHP_SELF']) == 'news.php')
                  || (basename($_SERVER['PHP_SELF']) == 'article-details.php')
                  || (basename($_SERVER['PHP_SELF']) == 'event_news_details.php')  ? 'active' : ''; ?>">
          <a class="nav-link dropdown-toggle text-dark" href="#" id="insightsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Insights
          </a>
          <ul class="dropdown-menu" aria-labelledby="insightsDropdown">
            <li><a class="dropdown-item" href="articles.php">Articles</a></li>
            <li><a class="dropdown-item" href="news.php">News & Events</a></li>
          </ul>
        </li>
        <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'career.php') ? 'active' : ''; ?>">
          <a class="nav-link text-dark" href="career.php">Careers</a>
        </li>
        <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'contact.php') ? 'active' : ''; ?>">
          <a class="nav-link text-dark" href="contact.php">Contact us</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
