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
    $career_title = htmlspecialchars($_POST['career_title']);
    $career_location = htmlspecialchars($_POST['career_location']);
    $career_type = htmlspecialchars($_POST['career_type']); // New field
    $career_post = htmlspecialchars($_POST['career_post']); // New field
    $career_desc = htmlspecialchars($_POST['career_desc']); // New field
    $career_file = $_FILES['career_file'];
    $career_expire = htmlspecialchars($_POST['career_expire']);

    // Validate form data
    if (empty($career_title) || empty($career_location) || empty($career_type) || empty($career_post) || empty($career_desc) || empty($career_file['name']) || empty($career_expire)) {
        echo '<script>alert("Please fill all the fields."); window.location.href="careers.php";</script>';
        exit();
    }

    // Handle file upload
    $upload_dir = 'assets/images/career_data/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    $upload_file = $upload_dir . basename($career_file['name']);
    $file_type = strtolower(pathinfo($upload_file, PATHINFO_EXTENSION));
    $allowed_types = array('pdf');
    if (!in_array($file_type, $allowed_types)) {
        echo '<script>alert("Invalid file type. Only PDF files are allowed."); window.location.href="careers.php";</script>';
        exit();
    }

    // Check if file upload was successful
    if (!move_uploaded_file($career_file['tmp_name'], $upload_file)) {
        echo '<script>alert("Failed to upload file."); window.location.href="careers.php";</script>';
        exit();
    }

    // Prepare and execute SQL query to insert article
    $query = "INSERT INTO careers_tbl (career_title, career_location, career_post, career_type, career_desc, career_file, career_expire, career_date) VALUES (?, ?, ?, ?, ?, ?,?, NOW())";
    $stmt = $connection->prepare($query);
    if ($stmt) {
        $stmt->bind_param("sssssss", $career_title, $career_location, $career_type, $career_post,$career_desc, $upload_file, $career_expire);
        if ($stmt->execute()) {
            header("Location: careers.php?status=success");
            exit();
        } else {
            echo '<script>alert("Error: ' . $stmt->error . '"); window.location.href="careers.php";</script>';
        }
        $stmt->close();
    } else {
        echo '<script>alert("Error: ' . $connection->error . '"); window.location.href="careers.php";</script>';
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
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add new Careers</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="form">
                            <label class="form-label">Career's Title</label>
                            <input type="text" name="career_title" class="form-control" placeholder="Career name" required>
                        </div>
                        <div class="form">
                            <label class="form-label">Career's Location</label>
                            <input type="text" name="career_location" class="form-control" placeholder="Career location" required>
                        </div>
                        <div class="form">
                            <label class="form-label">Career's Description</label>
                            <textarea name="career_desc" class="form-control" placeholder="Career description" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Career's Post Number</label>
                                <select name="career_post" class="form-control">
                                    <option disabled selected>-------Select----------</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Career's Type</label>
                                <select name="career_type" class="form-control">
                                    <option disabled selected>-------Select----------</option>
                                    <option value="Field">Field</option>
                                    <option value="Internship">Internship</option>
                                    <option value="Fulltime">Fulltime</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Career's File</label>
                                <input type="file" name="career_file" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Career's Expire Date</label>
                                <input type="date" name="career_expire" class="form-control" required>
                            </div>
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
            <h6 class="mb-0 p-3"><a href="dashboard.php" class="text-primary text-decoration-none">Dashboard</a> / Careers</h6>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
            <i class="bi bi-plus fw-bold"></i> Add Careers
        </button>
        <div class="row">
            <div class="col-lg-12 col-md-8 mt-3 table-container">
            <?php
                $query = "SELECT * FROM careers_tbl";
                $course_run = mysqli_query($connection, $query);
                if ($course_run) {
                    echo '<table id="article_tbl" class="table table-bordered table-hover">';
                    echo '<thead>';
                    echo '<tr>';
                    echo '<th>S.no</th>';
                    echo '<th>Job Title</th>';
                    echo '<th>Job Type</th>';
                    echo '<th>Job Location</th>';
                    echo '<th>Job Post</th>';
                    echo '<th>Description</th>';
                    echo '<th>Expire Date</th>';
                    echo '<th>Date</th>';
                    echo '<th>Action</th>';
                    echo '</tr>';
                    echo '</thead>';
                    echo '<tbody>';
                    $counter = 1;
                    while ($row = mysqli_fetch_assoc($course_run)) {
                        $id = $row['id'];
                        $career_title = $row['career_title'];
                        $career_post = $row['career_post'];
                        $career_title = $row['career_title'];
                        $career_location = $row['career_location'];
                        $career_type = $row['career_type'];
                        $career_desc = $row['career_desc'];
                        $career_expire = $row['career_expire'];
                        $article_date = $row['career_date'];
                        echo '<tr>';
                        echo '<td>' . $counter . '</td>';
                        echo '<td>' . htmlspecialchars($career_title) . '</td>';
                        echo '<td>' . htmlspecialchars($career_post) . '</td>';
                        echo '<td>' . htmlspecialchars($career_location) . '</td>';
                        echo '<td>' . htmlspecialchars($career_type) . '</td>';
                        echo '<td>' . htmlspecialchars($career_desc) . '</td>';
                        echo '<td>' . htmlspecialchars($career_expire) . '</td>';
                        echo '<td>' . htmlspecialchars($article_date) . '</td>';
                        echo '<td>';
                        // echo '<a href="#" class="btn btn-sm btn-success">View</a>';
                        echo '<a href="edit_career.php?id=' . $id . '" class="btn btn-sm btn-info"><i class="bi bi-pencil-square"></i></a>';
                        echo '<a href="delete_carrer.php?id=' . $id . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure you want to delete this Career?\')"><i class="bi bi-trash"></i></a>';
                        echo '</td>';
                        echo '</tr>';
                        $counter++;
                    }
                    echo '</tbody>';
                    echo '</table>';
                } else {
                    echo '<div class="alert alert-danger" role="alert">Error: ' . mysqli_error($connection) . '</div>';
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
