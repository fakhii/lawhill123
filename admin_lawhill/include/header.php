<style>
  .active-link {
    color: #2e5072 !important;
    text-decoration: underline;
    font-weight: bold;
    text-underline-offset: 4px;
  }
</style>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand me-5 fw-bold fs-3" href="dashboard.php">
      <img src="assets/images/newlawhill.png" class="img-fluid" width="100" alt="Brand Logo">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link text-dark <?php if(basename($_SERVER['PHP_SELF']) == 'dashboard.php'){echo 'active-link';} ?>" href="dashboard.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark <?php if(basename($_SERVER['PHP_SELF']) == 'articles.php' || basename($_SERVER['PHP_SELF']) == 'edit_article.php'){echo 'active-link';} ?>" href="articles.php">Articles</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark <?php if(basename($_SERVER['PHP_SELF']) == 'news.php' || basename($_SERVER['PHP_SELF']) == 'edit_news.php'){echo 'active-link';} ?>" href="news.php">News</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark <?php if(basename($_SERVER['PHP_SELF']) == 'events.php' || basename($_SERVER['PHP_SELF']) == 'edit_event.php'){echo 'active-link';} ?>" href="events.php">Events</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark <?php if(basename($_SERVER['PHP_SELF']) == 'careers.php' || basename($_SERVER['PHP_SELF']) == 'edit_careers.php'){echo 'active-link';} ?>" href="careers.php">Careers</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark <?php if(basename($_SERVER['PHP_SELF']) == 'profile.php'){echo 'active-link';} ?>" href="profile.php">My Account</a>
        </li>
        <li class="nav-item ms-5">
          <a class="nav-link text-white btn btn-danger" href="logout.php">Logout <i class="bi bi-arrow-right-circle-fill"></i></a>
        </li>
      </ul>
    </div>
  </div>
</nav>
