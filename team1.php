<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lawhill - Team</title>
    <link rel="stylesheet" type="text/css" href="assets/css/main.css">
    <link rel="stylesheet" type="text/css" href="others.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <?php include_once 'include/links.php'; ?>
    <link href="assets/swiper/swiper-bundle.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="assets/images/lawhill_icon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;700&display=swap" rel="stylesheet">


</head>
<style>
    /* Basic Styles */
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

    .team-section {
        padding: 50px 20px;
        text-align: center;
    }

    h2 {
        margin-bottom: 30px;
        font-size: 2em;
        color: #333;
    }

    .team-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        /* 4 columns for full rows */
        gap: 20px;
        justify-content: center;
        /* This will center the items if there are fewer than 4 columns */
        margin-bottom: 50px;
    }

    .team-member {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        position: relative;
        transition: transform 0.3s ease;
    }

    .team-member:hover {
        transform: translateY(-10px);
    }

    .team-member img {
        width: 100%;
        height: 450px;
        object-fit: cover;
    }

    .team-member h3 {
        margin: 15px 0;
        font-size: 1.5em;
        color: #333;
    }

    .team-member p {
        font-size: 1em;
        color: #777;
        margin-bottom: 20px;
    }

    /* Style for the View Profile button */
.view-profile-button {
    position: relative;
    background-color: #2e5072;
    color: white;
    padding: 10px 20px;
    font-size: 16px;
    font-weight: bold;
    border: none;
    border-radius: 5px;
    text-transform: uppercase;
    cursor: pointer;
    overflow: hidden;
    display: inline-block;
    transition: background-color 0.3s ease, transform 0.3s ease;
}

.view-profile-button:hover {
    background-color: #333;
    transform: translateY(-3px);
}

/* Icon style within the button */
.view-profile-button .icon {
    margin-right: 8px;
}

/* Top-left line */
.view-profile-button::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 40px;
    height: 3px;
    background-color: #00d4d4;
}

.view-profile-button::after {
    content: '';
    position: absolute;
    bottom: 0;
    right: 0;
    width: 40px;
    height: 3px;
    background-color: #00d4d4;
}

/* Bottom-right line */
.view-profile-button::after {
    content: '';
    position: absolute;
    bottom: 0;
    right: 0;
    width: 40px;
    height: 3px;
    background-color: #00d4d4;
    transition: width 0.3s ease;
}

.view-profile-button:hover::before,
.view-profile-button:hover::after {
    width: 100%;
}

    .overlay {
        position: relative;
    }

    .social-icons {
        display: none;
        position: absolute;
        top: 10px;
        right: 10px;
    }

    .team-member:hover .social-icons {
        display: flex;
        flex-direction: column;
    }

    .social-icons a {
        margin: 5px 0;
        color: #fff;
        background-color: #0077b5;
        /* LinkedIn Color */
        padding: 10px;
        border-radius: 50%;
        text-decoration: none;
    }

    .social-icons a:hover {
        opacity: 0.8;
    }

    /* Modal Styling */
    .modal {
        display: none;
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.6);
    }

    .modal-content {
        background-color: white;
        margin: 15% auto;
        padding: 20px;
        width: 80%;
        max-width: 600px;
        border-radius: 10px;
        position: relative;
        text-align: left;
    }

    .close {
        position: absolute;
        right: 20px;
        top: 20px;
        font-size: 1.5em;
        cursor: pointer;
    }

    /* Responsive Adjustments */
    @media screen and (max-width: 1200px) {
        .team-grid {
            grid-template-columns: repeat(3, 1fr);
            /* 3 columns on large tablets */
            justify-content: center;
            /* Center items if there are fewer than 3 columns */
        }
    }

    @media screen and (max-width: 900px) {
        .team-grid {
            grid-template-columns: repeat(2, 1fr);
            /* 2 columns on tablets */
            justify-content: center;
            /* Center items if there are fewer than 2 columns */
        }
    }

    @media screen and (max-width: 600px) {
        .team-grid {
            grid-template-columns: repeat(1, 1fr);
            /* 1 column on mobile */
            justify-content: center;
            /* Center the single column */
        }
    }
</style>
</head>

<body>
    <?php include_once 'include/top-social.php'; ?>
    <?php include_once 'include/header.php'; ?>
    <div class="container-fluid">
        <div class="jumbotron jumbotron p-5" id="team">
            <div class="container">
                <h1 class="display-4 text-white text-center p-2">Our Team</h1>
                <p class="lead text-white text-center"><a href="index.php" class="text-decoration-none text-white">Home</a> / <a href="team.php" class="text-decoration-none">Our Team</a></p>
            </div>
        </div>
    </div>

    <div class="container" data-aos="fade-up">
            <div class="section-header mt-4">
                <h3 class="text-center fw-bold" style="color: #2e5072">Our Team</h3>
                <hr class="m-auto" style="width: 80px; position: center; color: #2e5072;">
            </div>
            <p class="text-justify mt-2">These are the people who are all at your service, individually and collectively. At Lawhill & Co. Advocates, we will put together the team bespoke to your needs, in terms of our expertise to suit your peculiar needs. Behind the partners, there are dedicated Associates and Legal Counsels who are well versed with the various aspects of law that befits your needs. We are proud of highly knowledgeable and ethical lawyers. At Lawhill & Co. Advocates, you will be served by the following</p>
        </div>

    <!-- Partners Section -->
    <section class="container team-section">
        <h2>The Partners</h2>
        <div class="team-grid">
            <div class="team-member" onclick="openModal('partner1')">
                <div class="overlay">
                    <img src="assets/images/members/a.png" alt="Partner Name">
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <h3>Dr. Erasmo Nyika</h3>
                <p>Principal Partner</p>
                <a href="erasmon_details.php">
                    <button class="view-profile-button">
                        <span class="icon" style="color: white; font-weight: bold; font-size: 15px;">&#128218; VIEW PROFILE</span> 
                    </button>
                </a>
            </div>

            <div class="team-member" onclick="openModal('partner2')">
                <div class="overlay">
                    <img src="assets/images/members/c.png" alt="Partner Name">
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <h3>Dr. Aron Kinunda</h3>
                <p>Senior Partner</p>
                <a href="aron_details.php">
                    <button class="view-profile-button">
                        <span class="icon" style="color: white; font-weight: bold; font-size: 15px;">&#128218; VIEW PROFILE</span> 
                    </button>
                </a>
            </div>

            <div class="team-member" onclick="openModal('partner3')">
                <div class="overlay">
                    <img src="assets/images/members/d.png" alt="Partner Name">
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <h3>Yohanes Konda</h3>
                <p>Senior Partner</p>
                <a href="yohanes_details.php">
                    <button class="view-profile-button">
                        <span class="icon" style="color: white; font-weight: bold; font-size: 15px;">&#128218; VIEW PROFILE</span> 
                    </button>
                </a>
            </div>

            <div class="team-member" onclick="openModal('partner4')">
                <div class="overlay">
                    <img src="assets/images/members/b.png" alt="Partner Name">
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <h3>Thompson Mathew Luhanga</h3>
                <p>Senior Partner</p>
                <a href="thompson_details.php">
                    <button class="view-profile-button">
                        <span class="icon" style="color: white; font-weight: bold; font-size: 15px;">&#128218; VIEW PROFILE</span> 
                    </button>
                </a>
            </div>
            <!-- Add more partners similarly -->
        </div>
    </section>

    <!-- Lawyers Section -->
    <section class="container team-section">
        <h2>The Lawyers</h2>
        <div class="team-grid">

            <div class="team-member" onclick="openModal('lawyer1')">
                <div class="overlay">
                    <img src="assets/images/members/f.png" alt="Lawyer Name 1">
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <h3>Chacha Mairo</h3>
                <p>Partner</p>
                <a href="chacha_details.php">
                    <button class="view-profile-button">
                        <span class="icon" style="color: white; font-weight: bold; font-size: 15px;">&#128218; VIEW PROFILE</span> 
                    </button>
                </a>
            </div>

            <div class="team-member" onclick="openModal('lawyer2')">
                <div class="overlay">
                    <img src="assets/images/members/h1.png" alt="Lawyer Name 2">
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <h3>Butogwa Eliezer Mbuki</h3>
                <p>Partner</p>
                <a href="butogwa_details.php">
                    <button class="view-profile-button">
                        <span class="icon" style="color: white; font-weight: bold; font-size: 15px;">&#128218; VIEW PROFILE</span> 
                    </button>
                </a>
            </div>

            <div class="team-member" onclick="openModal('lawyer3')">
                <div class="overlay">
                    <img src="assets/images/members/g.png" alt="Lawyer Name 2">
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <h3>Bedda Kapinga</h3>
                <p>Associate</p>
                <a href="bedda_details.php">
                    <button class="view-profile-button">
                        <span class="icon" style="color: white; font-weight: bold; font-size: 15px;">&#128218; VIEW PROFILE</span> 
                    </button>
                </a>
            </div>

            <div class="team-member" onclick="openModal('lawyer4')">
                <div class="overlay">
                    <img src="assets/images/members/j.png" alt="Lawyer Name 2">
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <h3>Mariam Selemi</h3>
                <p>Legal Counsel</p>
                <a href="mariam_details.php">
                    <button class="view-profile-button">
                        <span class="icon" style="color: white; font-weight: bold; font-size: 15px;">&#128218; VIEW PROFILE</span> 
                    </button>
                </a>
            </div>

            <div class="team-member" onclick="openModal('lawyer5')">
                <div class="overlay">
                    <img src="assets/images/members/6.png" alt="Lawyer Name 2">
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <h3>Carine Bukene</h3>
                <p>Legal Counsel</p>
                <a href="carine_details.php">
                    <button class="view-profile-button">
                        <span class="icon" style="color: white; font-weight: bold; font-size: 15px;">&#128218; VIEW PROFILE</span> 
                    </button>
                </a>
            </div>

            <div class="team-member" onclick="openModal('lawyer6')">
                <div class="overlay">
                    <img src="assets/images/members/2.png" alt="Lawyer Name 2">
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <h3>Catherine Vincent Mhina</h3>
                <p>Legal Counsel</p>
                <a href="carherine_details.php">
                    <button class="view-profile-button">
                        <span class="icon" style="color: white; font-weight: bold; font-size: 15px;">&#128218; VIEW PROFILE</span> 
                    </button>
                </a>
            </div>

            <div class="team-member" onclick="openModal('lawyer7')">
                <div class="overlay">
                    <img src="assets/images/members/1.jpg" alt="Lawyer Name 2">
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <h3>Rose Joshua Milimo</h3>
                <p>Legal Counsel</p>
                <a href="rose_details.php">
                    <button class="view-profile-button">
                        <span class="icon" style="color: white; font-weight: bold; font-size: 15px;">&#128218; VIEW PROFILE</span> 
                    </button>
                </a>
            </div>

            <div class="team-member" onclick="openModal('lawyer8')">
                <div class="overlay">
                    <img src="assets/images/members/8.png" alt="Lawyer Name 2">
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <h3>Faustine Mbunda</h3>
                <p>Legal Counsel</p>
                <a href="faustine_details.php">
                    <button class="view-profile-button">
                        <span class="icon" style="color: white; font-weight: bold; font-size: 15px;">&#128218; VIEW PROFILE</span> 
                    </button>
                </a>
            </div>

            <div class="team-member" onclick="openModal('lawyer9')">
                <div class="overlay">
                    <img src="assets/images/members/i.png" alt="Lawyer Name 2">
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <h3>Godfrey Silvester</h3>
                <p>Legal Officer</p>
                <a href="godfrey_details.php">
                    <button class="view-profile-button">
                        <span class="icon" style="color: white; font-weight: bold; font-size: 15px;">&#128218; VIEW PROFILE</span> 
                    </button>
                </a>
            </div>
        </div>
    </section>

    <!-- Support Staff Section -->
    <section class="container team-section">
        <h2>Support Staff</h2>
        <div class="team-grid">

            <div class="team-member" onclick="openModal('staff1')">
                <div class="overlay">
                    <img src="assets/images/members/0.png" alt="Staff Name">
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <h3>Michelle Boikhutswane</h3>
                <p>Corporate Affairs Manager</p>
                <a href="michelle_details.php">
                    <button class="view-profile-button">
                        <span class="icon" style="color: white; font-weight: bold; font-size: 15px;">&#128218; VIEW PROFILE</span> 
                    </button>
                </a>
            </div>

            <div class="team-member" onclick="openModal('staff2')">
                <div class="overlay">
                    <img src="assets/images/members/18.jpg" alt="Staff Name">
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <h3>Rahma Semkiwa</h3>
                <p>Finance Manager</p>
                <a href="rahma_details.php">
                    <button class="view-profile-button">
                        <span class="icon" style="color: white; font-weight: bold; font-size: 15px;">&#128218; VIEW PROFILE</span> 
                    </button>
                </a>
            </div>

            <div class="team-member" onclick="openModal('staff3')">
                <div class="overlay">
                    <img src="assets/images/members/11.png" alt="Staff Name">
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <h3>Martha Emilian Komba</h3>
                <p>Registry officer</p>
                <a href="martha_details.php">
                    <button class="view-profile-button">
                        <span class="icon" style="color: white; font-weight: bold; font-size: 15px;">&#128218; VIEW PROFILE</span> 
                    </button>
                </a>
            </div>

            <div class="team-member" onclick="openModal('staff4')">
                <div class="overlay">
                    <img src="assets/images/members/12.png" alt="Staff Name">
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <h3>Ramadhani Muhidini</h3>
                <p>Dipatch Rider</p>
                <a href="ramadhani_details.php">
                    <button class="view-profile-button">
                        <span class="icon" style="color: white; font-weight: bold; font-size: 15px;">&#128218; VIEW PROFILE</span> 
                    </button>
                </a>
            </div>

            <div class="team-member" onclick="openModal('staff5')">
                <div class="overlay">
                    <img src="assets/images/members/10.png" alt="Staff Name">
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <h3>Rehema Ally</h3>
                <p>Front Desk Officer</p>
                <a href="rehema_details.php">
                    <button class="view-profile-button">
                        <span class="icon" style="color: white; font-weight: bold; font-size: 15px;">&#128218; VIEW PROFILE</span> 
                    </button>
                </a>
            </div>
            <!-- Add more staff similarly -->
        </div>
    </section>

    <!-- Profile Modal Template -->
    <div id="modal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <div id="modal-body"></div>
        </div>
    </div>

    <script src="script.js">
        function openModal(memberId) {
            var modal = document.getElementById('modal');
            var modalBody = document.getElementById('modal-body');

            // Here you can dynamically add the member details into the modal
            modalBody.innerHTML = '<h2>' + memberId + '</h2><p>More details about ' + memberId + '</p>';
            modal.style.display = "block";
        }

        function closeModal() {
            document.getElementById('modal').style.display = "none";
        }

        // Close modal when clicking outside of it
        window.onclick = function(event) {
            var modal = document.getElementById('modal');
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>


    <section class="footer mt-2" style="background-color: #2e5072">
        <div class="row">
            <?php require("include/footer.php"); ?>
        </div>
    </section>

    <script src="assets/swiper/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
    <?php include_once 'include/scripts.php'; ?>
</body>

</html>