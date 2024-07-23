<div class="">		
	<nav class="navbar navbar-expand-lg navbar-dark  bg-light px-lg-3 py-lg-2 shadow-none sticky-top border-3 border-bottom">
		  <div class="container-fluid">
		    <a class="navbar-brand me-5 fw-bold fs-3" href="dashboard.php" ><img src="assets/images/newlawhill.png" class="img-fluid" width="100" alt="Brand Logo"></a>
		    <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
		      <span class="navbar-toggler-icon"></span>
		    </button>
		    <div class="collapse navbar-collapse" id="navbarSupportedContent">
		      <div class="d-flex ms-auto">
		      	<h6 class="me-5 mt-2 text-dark">Hello, <?php echo $_SESSION['email']; ?></h6>
		        <a href="logout.php" class="btn btn-outline-danger">Logout <i class="bi bi-person"></i></a>
		      </div>
		    </div>
		</div>
	</nav>
    