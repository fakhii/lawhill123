<?php
require("include/connection.php");
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

// Handle form submission
if (isset($_POST['submit_article'])) {
    // Retrieve and sanitize form data
    $article_name = htmlspecialchars($_POST['article_name']);
    $article_desc = htmlspecialchars($_POST['article_desc']);
    $article_publisher = htmlspecialchars($_POST['article_publisher']);
    $article_declimer =htmlspecialchars($_POST['article_declimer']);
    $article_img = $_FILES['article_img'];

    // Validate form data
    if (empty($article_name) || empty($article_desc) || empty($article_publisher) || empty($article_declimer) ||empty($article_img['name'])) {
        echo '<script>alert("Please fill all the fields."); window.location.href="articles.php";</script>';
        exit();
    }

    // Handle file upload
    $upload_dir = 'assets/images/article_img/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    $upload_file = $upload_dir . basename($article_img['name']);
    $file_type = strtolower(pathinfo($upload_file, PATHINFO_EXTENSION));
    $allowed_types = array('jpg', 'jpeg', 'png', 'gif');
    if (!in_array($file_type, $allowed_types)) {
        echo '<script>alert("Invalid file type. Only JPG, JPEG, PNG, and GIF files are allowed."); window.location.href="articles.php";</script>';
        exit();
    }

    // Check if file upload was successful
    if (!move_uploaded_file($article_img['tmp_name'], $upload_file)) {
        echo '<script>alert("Failed to upload file."); window.location.href="articles.php";</script>';
        exit();
    }

    // Prepare and execute SQL query to insert article
    $query = "INSERT INTO article_tbl (article_name, article_desc,article_publisher, article_declimer, article_img, article_date) VALUES (?, ?, ?, ?, ?, NOW())";
    $stmt = $connection->prepare($query);
    if ($stmt) {
        $stmt->bind_param("sssss", $article_name, $article_desc,$article_publisher, $article_declimer, $upload_file);
        if ($stmt->execute()) {
            header("Location: articles.php?status=success");
            exit();
        } else {
            echo '<script>alert("Error: ' . $stmt->error . '"); window.location.href="articles.php";</script>';
        }
        $stmt->close();
    } else {
        echo '<script>alert("Error: ' . $connection->error . '"); window.location.href="articles.php";</script>';
    }

    // Close the database connection
    $connection->close();
}

// Fetch admin name
$email = $_SESSION['email'];
$query = "SELECT fullname FROM admin_tbl WHERE email = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$fullname = $row['fullname'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lawhill - Control Panel</title>
    <?php require('include/links.php'); ?>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="assets/images/lawhill_icon.ico">
    <!-- Include DataTables CSS and JS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.1.0/css/buttons.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.1.0/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.1.0/js/buttons.html5.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.1.0/js/buttons.print.min.js"></script>
    <link href="assets/css/main.css" rel="stylesheet">
</head>
<body>
    <?php require('include/header.php'); ?>

    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add new article</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="form">
                            <label class="form-label">Article Name</label>
                            <input type="text" name="article_name" class="form-control" placeholder="Article name" required>
                        </div>
                        <div class="form">
                            <label class="form-label">Article Description</label>
                            <textarea name="article_desc" class="form-control" placeholder="Article description" required></textarea>
                        </div>
                        <div class="form">
                            <label class="form-label">Article Publisher</label>
                            <input type="text" name="article_publisher" class="form-control" placeholder="Article Publisher" required>
                        </div>
                        <div class="form">
                            <label class="form-label">Article Declimer</label>
                            <input type="text" name="article_declimer" class="form-control" placeholder="Article Declimer" required>
                        </div>
                        <div class="form">
                            <label class="form-label">Article Image</label>
                            <input type="file" name="article_img" class="form-control" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" name="submit_article" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center">
            <h6 class="mb-0 p-3"><span class="fw-bold">Hello: </span> <?php echo htmlspecialchars($fullname); ?></h6>
            <h6 class="mb-0 p-3"><a href="dashboard.php" class="text-primary text-decoration-none">Dashboard</a> / Articles</h6>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
            <i class="bi bi-plus fw-bold"></i> Add Article
        </button>
        <div class="row">
            <div class="col-lg-12 col-md-8 mt-3 table-container">
                <?php
                $query = "SELECT * FROM article_tbl";
                $course_run = mysqli_query($connection, $query);
                if ($course_run) {
                    echo '<table id="article_tbl" class="table table-bordered table-hover">';
                    echo '<thead>';
                    echo '<tr>';
                    echo '<th>S.no</th>';
                    echo '<th>Image</th>';
                    echo '<th>Name</th>';
                    echo '<th style="width: 400px;">Description</th>';
                    echo '<th>Date</th>';
                    echo '<th>Action</th>';
                    echo '</tr>';
                    echo '</thead>';
                    echo '<tbody>';
                    $counter = 1;
                    while ($row = mysqli_fetch_assoc($course_run)) {
                        $id = $row['id'];
                        $article_img = $row['article_img'];
                        $article_name = $row['article_name'];
                        $article_desc = $row['article_desc'];
                        $article_date = $row['article_date'];
                        echo '<tr>';
                        echo '<td>' . $counter . '</td>';
                        echo '<td><img src="' . htmlspecialchars($article_img) . '" alt="' . htmlspecialchars($article_name) . '" style="width:100px; height:auto;"></td>';
                        echo '<td>' . htmlspecialchars($article_name) . '</td>';
                        echo '<td>' . htmlspecialchars($article_desc) . '</td>';
                        echo '<td>' . htmlspecialchars($article_date) . '</td>';
                        echo '<td>';
                        echo '<a href="edit_article.php?id=' . urlencode($id) . '" class="btn btn-outline-info"><i class="bi bi-pencil-square"></i></a> ';
                        echo '<a href="delete_article.php?id=' . urlencode($id) . '" class="btn btn-outline-danger"><i class="bi bi-trash"></i></a>';
                        echo '</td>';
                        echo '</tr>';

                        $counter++;
                    }
                    echo '</tbody>';
                    echo '</table>';
                } else {
                    echo "Error: " . mysqli_error($connection);
                }
                ?>
            </div>
        </div>
    </div>
    <script>
    $(document).ready(function () {
        // Initialize DataTable with export buttons
        var table = $('#article_tbl').DataTable({
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'copy',
                    title: 'Custom Title - Copy',
                },
                {
                    extend: 'csv',
                    title: 'Custom Title - CSV',
                },
                {
                    extend: 'excel',
                    title: 'Custom Title - Excel',
                },
                {
                    extend: 'pdf',
                    title: 'Custom Title - PDF',
                },
                {
                    extend: 'print',
                    title: '', // Empty string for no title
                    customize: function (win) {
                        // Hide the action column during printing
                        $(win.document.body).find('table th:last-child, table td:last-child').css('display', 'none');
                    }
                }
            ],
            "pagingType": "full_numbers",
            "pageLength": 3, // Set the number of rows per page
        });

        // Add the search functionality
        $("#searchInput").on("keyup", function () {
            var value = $(this).val().toLowerCase();
            table.search(value).draw();
        });
    });
    </script>
    <script>
    // Check if the URL contains a status query parameter
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('status') === 'success') {
        alert('Submission successful!');
    }
    </script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script> AOS.init(); </script>
    <?php include_once 'include/scripts.php'; ?>
</body>
</html>
