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


<li class="nav-item dropdown <?= (in_array(basename($_SERVER['PHP_SELF']), ['insights.php', 'briefs.php'])) ? 'active' : ''; ?>">
          <a class="nav-link dropdown-toggle text-dark" href="#" id="insightsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Insights & Briefs
          </a>
          <ul class="dropdown-menu" aria-labelledby="insightsDropdown">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        </li>