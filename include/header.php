<nav class="navbar navbar-expand-lg navbar-light bg-white px-5 shadow sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php"><img src="assets/images/newlawhill.png" class="img-fluid" width="100" alt="Brand Logo"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>">
          <a class="nav-link text-dark" href="index.php">Home</a>
        </li>
        <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'about_us.php') ? 'active' : ''; ?>">
          <a class="nav-link text-dark" href="about_us.php">About us</a>
        </li>
        <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'expertise.php') ? 'active' : ''; ?>">
          <a class="nav-link text-dark" href="expertise.php">Expertise</a>
        </li>
        <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'team.php') ? 'active' : ''; ?>">
          <a class="nav-link text-dark" href="team.php">Team</a>
        </li>
        
        <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'contact.php') ? 'active' : ''; ?>">
          <a class="nav-link text-dark" href="contact.php">Contact us</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
